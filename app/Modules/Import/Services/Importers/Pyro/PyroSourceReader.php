<?php

declare(strict_types=1);

namespace App\Modules\Import\Services\Importers\Pyro;

use App\Modules\Import\Support\SqlDumpReader;

/**
 * Thin source adapter for PyroCMS 2.x SQL dumps.
 *
 * This class centralizes table names and exposes the subset of legacy data
 * the VWStudio importer cares about, while staying small and predictable.
 */
class PyroSourceReader
{
    private const TABLE_PAGES = 'default_pages';
    private const TABLE_PAGE_TYPES = 'default_page_types';
    private const TABLE_PAGE_FIELDS = 'default_def_page_fields';
    private const TABLE_NAV_GROUPS = 'default_navigation_groups';
    private const TABLE_NAV_LINKS = 'default_navigation_links';
    private const TABLE_VARIABLES = 'default_variables';
    private const TABLE_FILE_FOLDERS = 'default_file_folders';
    private const TABLE_FILES = 'default_files';

    private ?string $sqlPath = null;

    public function __construct(
        private readonly SqlDumpReader $reader,
    ) {
    }

    public function load(string $sqlPath): self
    {
        $this->sqlPath = $sqlPath;

        return $this;
    }

    /**
     * @return list<string>
     */
    public function availableTables(): array
    {
        return $this->reader->tables($this->path());
    }

    public function hasPages(): bool
    {
        return $this->hasTable(self::TABLE_PAGES);
    }

    public function hasMedia(): bool
    {
        return $this->hasTable(self::TABLE_FILE_FOLDERS)
            || $this->hasTable(self::TABLE_FILES);
    }

    public function hasNavigation(): bool
    {
        return $this->hasTable(self::TABLE_NAV_GROUPS)
            || $this->hasTable(self::TABLE_NAV_LINKS);
    }

    public function hasVariables(): bool
    {
        return $this->hasTable(self::TABLE_VARIABLES);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function pages(): array
    {
        $rows = $this->rows(self::TABLE_PAGES);

        usort($rows, static function (array $a, array $b): int {
            $aOrder = (int) ($a['order'] ?? 0);
            $bOrder = (int) ($b['order'] ?? 0);

            if ($aOrder === $bOrder) {
                return (int) ($a['id'] ?? 0) <=> (int) ($b['id'] ?? 0);
            }

            return $aOrder <=> $bOrder;
        });

        return $rows;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function pagesById(): array
    {
        return $this->keyedRows(self::TABLE_PAGES, 'id');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function pageTypes(): array
    {
        return $this->rows(self::TABLE_PAGE_TYPES);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function pageTypesById(): array
    {
        return $this->keyedRows(self::TABLE_PAGE_TYPES, 'id');
    }

    /**
     * Returns raw page field rows from Pyro's default page fields stream.
     *
     * @return list<array<string, mixed>>
     */
    public function pageFields(): array
    {
        return $this->rows(self::TABLE_PAGE_FIELDS);
    }

    /**
     * Returns page field rows keyed by page id.
     *
     * @return array<int, array<string, mixed>>
     */
    public function pageFieldsByPageId(): array
    {
        $grouped = [];

        foreach ($this->pageFields() as $row) {
            $pageId = (int) ($row['page_id'] ?? 0);
            if ($pageId <= 0) {
                continue;
            }

            $grouped[$pageId] = $row;
        }

        return $grouped;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function navigationGroups(): array
    {
        return $this->rows(self::TABLE_NAV_GROUPS);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function navigationGroupsById(): array
    {
        return $this->keyedRows(self::TABLE_NAV_GROUPS, 'id');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function navigationLinks(): array
    {
        $rows = $this->rows(self::TABLE_NAV_LINKS);

        usort($rows, static function (array $a, array $b): int {
            $aParent = (int) ($a['parent_id'] ?? 0);
            $bParent = (int) ($b['parent_id'] ?? 0);

            if ($aParent !== $bParent) {
                return $aParent <=> $bParent;
            }

            $aOrder = (int) ($a['position'] ?? $a['order'] ?? 0);
            $bOrder = (int) ($b['position'] ?? $b['order'] ?? 0);

            if ($aOrder === $bOrder) {
                return (int) ($a['id'] ?? 0) <=> (int) ($b['id'] ?? 0);
            }

            return $aOrder <=> $bOrder;
        });

        return $rows;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function variables(): array
    {
        return $this->rows(self::TABLE_VARIABLES);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function variablesBySlug(): array
    {
        return $this->keyedRows(self::TABLE_VARIABLES, 'name');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function fileFolders(): array
    {
        return $this->rows(self::TABLE_FILE_FOLDERS);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function fileFoldersById(): array
    {
        return $this->keyedRows(self::TABLE_FILE_FOLDERS, 'id');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function files(): array
    {
        return $this->rows(self::TABLE_FILES);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function filesById(): array
    {
        return $this->keyedRows(self::TABLE_FILES, 'id');
    }

    /**
     * Convenience summary for validation/logging before a run starts.
     *
     * @return array<string, int>
     */
    public function summary(): array
    {
        return [
            'pages' => count($this->pages()),
            'page_types' => count($this->pageTypes()),
            'page_fields' => count($this->pageFields()),
            'navigation_groups' => count($this->navigationGroups()),
            'navigation_links' => count($this->navigationLinks()),
            'variables' => count($this->variables()),
            'file_folders' => count($this->fileFolders()),
            'files' => count($this->files()),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function rows(string $table): array
    {
        if (! $this->hasTable($table)) {
            return [];
        }

        return $this->reader->rowsForTable($this->path(), $table);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function keyedRows(string $table, string $key): array
    {
        if (! $this->hasTable($table)) {
            return [];
        }

        return $this->reader->keyedRowsForTable($this->path(), $table, $key);
    }

    private function hasTable(string $table): bool
    {
        return $this->reader->hasTable($this->path(), $table);
    }

    private function path(): string
    {
        if ($this->sqlPath === null || $this->sqlPath === '') {
            throw new \RuntimeException('PyroSourceReader has not been loaded with an SQL dump path.');
        }

        return $this->sqlPath;
    }
}
