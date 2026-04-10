<?php

declare(strict_types=1);

namespace App\Modules\Import\Services\Importers\Pyro;

/**
 * Top-level orchestrator for importing a PyroCMS 2.x site into VWStudio.
 *
 * v1 responsibilities:
 * - load the SQL dump
 * - read legacy source tables
 * - map variables, media, pages, and navigation
 * - return a structured import plan/report
 *
 * Notes:
 * - this class currently prepares payloads; persistence/importers can be wired in next
 * - themeZip/assetsZip are accepted now so the public API is stable, even though
 *   extraction is intentionally deferred to a later pass
 */
class PyroImporter
{
    public function __construct(
        private readonly PyroSourceReader $sourceReader,
        private readonly PyroVariableMapper $variableMapper,
        private readonly PyroMediaMapper $mediaMapper,
        private readonly PyroPageMapper $pageMapper,
        private readonly PyroNavigationMapper $navigationMapper,
    ) {
    }

    /**
     * Build a full import plan from a PyroCMS SQL dump.
     *
     * @return array<string, mixed>
     */
    public function run(string $sqlPath, ?string $themeZip = null, ?string $assetsZip = null): array
    {
        $this->sourceReader->load($sqlPath);

        $summary = $this->sourceReader->summary();
        $warnings = [];
        $steps = [];

        $variables = $this->sourceReader->variables();
        $variableResult = $this->importSettings($variables);
        $warnings = array_merge($warnings, $variableResult['warnings']);
        $steps[] = [
            'step' => 'settings',
            'status' => 'prepared',
            'count' => count($variableResult['settings']),
        ];

        $folders = $this->sourceReader->fileFolders();
        $files = $this->sourceReader->files();
        $mediaResult = $this->importMedia($folders, $files, $this->determineExtractPath($themeZip, $assetsZip));
        $warnings = array_merge($warnings, $mediaResult['warnings']);
        $steps[] = [
            'step' => 'media',
            'status' => 'prepared',
            'collections' => count($mediaResult['collections']),
            'media' => count($mediaResult['media']),
        ];

        $pages = $this->sourceReader->pages();
        $pageFields = $this->sourceReader->pageFieldsByPageId();
        $pageResult = $this->importPages($pages, $pageFields, []);
        $warnings = array_merge($warnings, $pageResult['warnings']);
        $steps[] = [
            'step' => 'pages',
            'status' => 'prepared',
            'count' => count($pageResult['pages']),
        ];

        $navGroups = $this->sourceReader->navigationGroups();
        $navLinks = $this->sourceReader->navigationLinks();
        $navigationResult = $this->importNavigation($navGroups, $navLinks, $pageResult['page_lookup']);
        $warnings = array_merge($warnings, $navigationResult['warnings']);
        $steps[] = [
            'step' => 'navigation',
            'status' => 'prepared',
            'menus' => count($navigationResult['menus']),
        ];

        return [
            'status' => 'prepared',
            'source' => [
                'sql_path' => $sqlPath,
                'theme_zip' => $themeZip,
                'assets_zip' => $assetsZip,
                'extract_path' => $this->determineExtractPath($themeZip, $assetsZip),
                'available_tables' => $this->sourceReader->availableTables(),
                'summary' => $summary,
            ],
            'steps' => $steps,
            'payloads' => [
                'settings' => $variableResult,
                'media' => $mediaResult,
                'pages' => $pageResult,
                'navigation' => $navigationResult,
            ],
            'warnings' => array_values(array_unique($warnings)),
        ];
    }

    /**
     * @param list<array<string, mixed>> $variables
     * @return array<string, mixed>
     */
    protected function importSettings(array $variables): array
    {
        $result = $this->variableMapper->map($variables);

        return [
            'settings' => $result['settings'] ?? [],
            'custom_settings' => $result['custom_settings'] ?? [],
            'legacy_map' => $result['legacy_map'] ?? [],
            'warnings' => $result['warnings'] ?? [],
        ];
    }

    /**
     * @param list<array<string, mixed>> $folders
     * @param list<array<string, mixed>> $files
     * @return array<string, mixed>
     */
    protected function importMedia(array $folders, array $files, string $extractPath): array
    {
        $folderResult = $this->mediaMapper->mapFolders($folders);
        $fileResult = $this->mediaMapper->mapFiles(
            $files,
            $folderResult['legacy_map'] ?? [],
            $extractPath
        );

        return [
            'collections' => $folderResult['collections'] ?? [],
            'media' => $fileResult['media'] ?? [],
            'legacy_folder_map' => $folderResult['legacy_map'] ?? [],
            'legacy_file_map' => $fileResult['legacy_map'] ?? [],
            'warnings' => array_merge(
                $folderResult['warnings'] ?? [],
                $fileResult['warnings'] ?? []
            ),
        ];
    }

    /**
     * @param list<array<string, mixed>> $pages
     * @param array<int, array<string, mixed>>|list<array<string, mixed>> $pageFields
     * @param array<string|int, int> $legacyMediaMap
     * @return array<string, mixed>
     */
    protected function importPages(array $pages, array $pageFields, array $legacyMediaMap): array
    {
        $result = $this->pageMapper->map($pages, $pageFields, $legacyMediaMap);

        return [
            'pages' => $result['pages'] ?? [],
            'legacy_map' => $result['legacy_map'] ?? [],
            'page_lookup' => $this->buildPageLookup($result['pages'] ?? []),
            'warnings' => $result['warnings'] ?? [],
        ];
    }

    /**
     * @param list<array<string, mixed>> $navGroups
     * @param list<array<string, mixed>> $navLinks
     * @param array<int|string, mixed> $pageMap
     * @return array<string, mixed>
     */
    protected function importNavigation(array $navGroups, array $navLinks, array $pageMap = []): array
    {
        $result = $this->navigationMapper->map($navGroups, $navLinks, $pageMap);

        return [
            'menus' => $result['menus'] ?? [],
            'legacy_map' => $result['legacy_map'] ?? [],
            'warnings' => $result['warnings'] ?? [],
        ];
    }

    /**
     * Build a lookup keyed by legacy page id for nav/page cross-references.
     *
     * @param list<array<string, mixed>> $pages
     * @return array<int, array<string, mixed>>
     */
    private function buildPageLookup(array $pages): array
    {
        $lookup = [];

        foreach ($pages as $page) {
            $legacyId = (int) ($page['legacy_id'] ?? 0);
            if ($legacyId <= 0) {
                continue;
            }

            $lookup[$legacyId] = $page;
        }

        return $lookup;
    }

    /**
     * Determine where extracted files are expected to live.
     *
     * This is a placeholder for now. Once archive extraction is implemented,
     * this method can be replaced with the real job-specific extraction path.
     */
    private function determineExtractPath(?string $themeZip, ?string $assetsZip): string
    {
        foreach ([$assetsZip, $themeZip] as $path) {
            if ($path !== null && $path !== '') {
                $dir = dirname($path);
                if ($dir !== '' && $dir !== '.') {
                    return $dir;
                }
            }
        }

        return getcwd() ?: '.';
    }
}
