<?php

declare(strict_types=1);

namespace App\Modules\Import\Services\Importers\Pyro;

/**
 * Maps PyroCMS file folders/files into a VWStudio media import manifest.
 *
 * v1 goals:
 * - normalize legacy folders into target collections
 * - normalize legacy files into importable payload rows
 * - preserve a legacy id map for later token/page resolution
 * - avoid hard-failing when a file is missing on disk
 */
class PyroMediaMapper
{
    /**
     * @param list<array<string, mixed>> $folders
     * @return array<string, mixed>
     */
    public function mapFolders(array $folders): array
    {
        $collections = [];
        $legacyMap = [];
        $warnings = [];

        foreach ($folders as $folder) {
            $legacyId = (int) ($folder['id'] ?? 0);
            if ($legacyId <= 0) {
                $warnings[] = 'Encountered file folder row without a valid legacy id.';
                continue;
            }

            $name = $this->folderName($folder);
            $slug = $this->folderSlug($folder);

            $row = [
                'legacy_id' => $legacyId,
                'name' => $name,
                'slug' => $slug,
                'parent_legacy_id' => $this->positiveIntOrNull($folder['parent_id'] ?? null),
                'description' => $this->nullableString($folder['description'] ?? null),
            ];

            $collections[] = $row;
            $legacyMap[$legacyId] = $slug;
        }

        usort($collections, static function (array $a, array $b): int {
            $aParent = (int) ($a['parent_legacy_id'] ?? 0);
            $bParent = (int) ($b['parent_legacy_id'] ?? 0);

            if ($aParent !== $bParent) {
                return $aParent <=> $bParent;
            }

            return (int) ($a['legacy_id'] ?? 0) <=> (int) ($b['legacy_id'] ?? 0);
        });

        return [
            'collections' => $collections,
            'legacy_map' => $legacyMap,
            'warnings' => $warnings,
        ];
    }

    /**
     * @param list<array<string, mixed>> $files
     * @param array<int|string, string> $folderMap Legacy folder id => target collection slug
     * @return array<string, mixed>
     */
    public function mapFiles(array $files, array $folderMap, string $extractPath): array
    {
        $media = [];
        $legacyMap = [];
        $warnings = [];

        foreach ($files as $file) {
            $legacyId = $this->legacyFileId($file);
            if ($legacyId === null) {
                $warnings[] = 'Encountered file row without a usable legacy id.';
                continue;
            }

            $folderId = $this->positiveIntOrNull($file['folder_id'] ?? null);
            $collection = $folderId !== null && isset($folderMap[$folderId])
                ? (string) $folderMap[$folderId]
                : 'general';

            if ($folderId !== null && ! isset($folderMap[$folderId])) {
                $warnings[] = sprintf(
                    'File %s references unknown folder_id %d. Falling back to general collection.',
                    $legacyId,
                    $folderId
                );
            }

            $candidatePaths = $this->candidatePaths($file, $extractPath, $collection);
            $resolvedPath = $this->resolveExistingPath($candidatePaths);

            if ($resolvedPath === null) {
                $warnings[] = sprintf(
                    'Could not resolve an on-disk file for legacy file %s (%s).',
                    $legacyId,
                    (string) ($file['name'] ?? $file['filename'] ?? 'unknown')
                );
            }

            $filename = $this->originalFilename($file);
            $storedName = $this->storedFilename($file, $filename);
            $extension = pathinfo($storedName !== '' ? $storedName : $filename, PATHINFO_EXTENSION);

            $row = [
                'legacy_id' => $legacyId,
                'folder_legacy_id' => $folderId,
                'collection' => $collection,
                'title' => $this->nullableString($file['name'] ?? null),
                'original_name' => $filename,
                'stored_name' => $storedName,
                'extension' => $extension !== '' ? strtolower($extension) : null,
                'path' => $resolvedPath,
                'relative_path' => $resolvedPath !== null ? $this->relativePath($resolvedPath, $extractPath) : null,
                'description' => $this->nullableString($file['description'] ?? null),
                'alt_text' => $this->nullableString($file['alt_attribute'] ?? $file['alt_text'] ?? null),
                'width' => $this->positiveIntOrNull($file['width'] ?? null),
                'height' => $this->positiveIntOrNull($file['height'] ?? null),
                'filesize_kb' => $this->fileSizeKb($file),
                'mime_type' => $this->nullableString($file['mimetype'] ?? $file['mime_type'] ?? null),
            ];

            $media[] = $row;
            $legacyMap[$legacyId] = $legacyId;
        }

        usort($media, static function (array $a, array $b): int {
            $collectionCompare = strcmp((string) ($a['collection'] ?? ''), (string) ($b['collection'] ?? ''));
            if ($collectionCompare !== 0) {
                return $collectionCompare;
            }

            return strcmp((string) ($a['stored_name'] ?? ''), (string) ($b['stored_name'] ?? ''));
        });

        return [
            'media' => $media,
            'legacy_map' => $legacyMap,
            'warnings' => $warnings,
        ];
    }

    /**
     * Build a post-import map from legacy ids to new VWStudio media ids.
     *
     * @param list<array<string, mixed>> $importedMedia
     * @return array<string, int>
     */
    public function buildLegacyIdMap(array $importedMedia): array
    {
        $map = [];

        foreach ($importedMedia as $row) {
            $legacyId = $row['legacy_id'] ?? null;
            $newId = $row['id'] ?? $row['media_id'] ?? null;

            if ($legacyId === null || $newId === null) {
                continue;
            }

            $map[(string) $legacyId] = (int) $newId;
        }

        return $map;
    }

    /**
     * @param array<string, mixed> $folder
     */
    private function folderName(array $folder): string
    {
        foreach (['name', 'title', 'slug'] as $candidate) {
            $value = trim((string) ($folder[$candidate] ?? ''));
            if ($value !== '') {
                return $value;
            }
        }

        return 'Folder ' . (string) ((int) ($folder['id'] ?? 0));
    }

    /**
     * @param array<string, mixed> $folder
     */
    private function folderSlug(array $folder): string
    {
        $source = '';

        foreach (['name', 'slug', 'title'] as $candidate) {
            $value = trim((string) ($folder[$candidate] ?? ''));
            if ($value !== '') {
                $source = $value;
                break;
            }
        }

        if ($source === '') {
            $source = 'folder-' . (string) ((int) ($folder['id'] ?? 0));
        }

        $slug = strtolower($source);
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug) ?? '';
        $slug = trim($slug, '-');

        return $slug !== '' ? $slug : 'folder-' . (string) ((int) ($folder['id'] ?? 0));
    }

    /**
     * @param array<string, mixed> $file
     */
    private function legacyFileId(array $file): ?string
    {
        foreach (['id', 'file_id', 'filename'] as $candidate) {
            if (! array_key_exists($candidate, $file)) {
                continue;
            }

            $value = trim((string) $file[$candidate]);
            if ($value !== '') {
                return $value;
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed> $file
     */
    private function originalFilename(array $file): string
    {
        foreach (['name', 'filename'] as $candidate) {
            $value = trim((string) ($file[$candidate] ?? ''));
            if ($value !== '') {
                return $value;
            }
        }

        return 'file';
    }

    /**
     * @param array<string, mixed> $file
     */
    private function storedFilename(array $file, string $fallback): string
    {
        foreach (['filename', 'name'] as $candidate) {
            $value = trim((string) ($file[$candidate] ?? ''));
            if ($value !== '') {
                return $value;
            }
        }

        return $fallback;
    }

    /**
     * Build a few likely file-system paths from the dump row and extracted directory.
     *
     * @param array<string, mixed> $file
     * @return list<string>
     */
    private function candidatePaths(array $file, string $extractPath, string $collection): array
    {
        $extractPath = rtrim($extractPath, DIRECTORY_SEPARATOR);

        $filename = trim((string) ($file['filename'] ?? ''));
        $name = trim((string) ($file['name'] ?? ''));

        $candidates = [];

        foreach ([$filename, $name] as $basename) {
            if ($basename === '') {
                continue;
            }

            $candidates[] = $extractPath . DIRECTORY_SEPARATOR . $basename;
            $candidates[] = $extractPath . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'default' . DIRECTORY_SEPARATOR . 'files' . DIRECTORY_SEPARATOR . $basename;
            $candidates[] = $extractPath . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $basename;
            $candidates[] = $extractPath . DIRECTORY_SEPARATOR . 'files' . DIRECTORY_SEPARATOR . $basename;
            $candidates[] = $extractPath . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . $basename;
            $candidates[] = $extractPath . DIRECTORY_SEPARATOR . $collection . DIRECTORY_SEPARATOR . $basename;
        }

        return array_values(array_unique($candidates));
    }

    /**
     * @param list<string> $candidatePaths
     */
    private function resolveExistingPath(array $candidatePaths): ?string
    {
        foreach ($candidatePaths as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    private function relativePath(string $absolutePath, string $extractPath): string
    {
        $extractPath = rtrim(str_replace('\\', '/', $extractPath), '/');
        $absolutePath = str_replace('\\', '/', $absolutePath);

        if (str_starts_with($absolutePath, $extractPath . '/')) {
            return substr($absolutePath, strlen($extractPath) + 1);
        }

        return basename($absolutePath);
    }

    /**
     * @param array<string, mixed> $file
     */
    private function fileSizeKb(array $file): ?int
    {
        foreach (['filesize', 'file_size', 'size'] as $candidate) {
            if (! array_key_exists($candidate, $file)) {
                continue;
            }

            $raw = $file[$candidate];
            if ($raw === null || $raw === '') {
                return null;
            }

            $value = (float) $raw;
            if ($value <= 0) {
                return null;
            }

            // Pyro dumps usually store bytes; normalize to KB for the manifest.
            if ($value > 1024) {
                return (int) round($value / 1024);
            }

            return (int) round($value);
        }

        return null;
    }

    private function positiveIntOrNull(mixed $value): ?int
    {
        $int = (int) $value;
        return $int > 0 ? $int : null;
    }

    private function nullableString(mixed $value): ?string
    {
        $string = trim((string) $value);
        return $string === '' ? null : $string;
    }
}
