<?php

declare(strict_types=1);

namespace App\Modules\Import\Services\Importers\Pyro;

/**
 * Maps PyroCMS pages + page field rows into normalized VWStudio page payloads.
 *
 * Assumptions for v1:
 * - one field row per page in default_def_page_fields
 * - body content is stored in a `body` column when present
 * - optional sidebar image is stored in `right_image`
 * - template choice is driven by page title/slug/home flag first, then fields
 */
class PyroPageMapper
{
    /**
     * @param list<array<string, mixed>> $pages
     * @param array<int, array<string, mixed>>|list<array<string, mixed>> $pageFields
     * @param array<string|int, int> $legacyMediaMap Legacy file id => new VWStudio media id
     * @return array<string, mixed>
     */
    public function map(array $pages, array $pageFields, array $legacyMediaMap = []): array
    {
        $fieldMap = $this->normalizeFieldMap($pageFields);

        $payload = [];
        $legacyMap = [];
        $warnings = [];

        foreach ($pages as $page) {
            $legacyId = (int) ($page['id'] ?? 0);
            if ($legacyId <= 0) {
                $warnings[] = 'Encountered page row without a valid legacy id.';
                continue;
            }

            $fields = $fieldMap[$legacyId] ?? [];
            $template = $this->mapTemplate($page, $fields);
            $sidebarImageId = $this->mapSidebarImageId($fields, $legacyMediaMap);

            if (($fields['right_image'] ?? null) !== null && $sidebarImageId === null) {
                $warnings[] = sprintf(
                    'Page %d (%s) references sidebar image %s but no media mapping was found.',
                    $legacyId,
                    (string) ($page['title'] ?? 'Untitled'),
                    (string) $fields['right_image']
                );
            }

            $row = [
                'legacy_id' => $legacyId,
                'title' => $this->stringOrFallback($page['title'] ?? null, 'Untitled'),
                'slug' => $this->deriveSlug($page),
                'uri' => $this->deriveUri($page),
                'parent_legacy_id' => $this->positiveIntOrNull($page['parent_id'] ?? null),
                'status' => $this->mapStatus($page['status'] ?? null),
                'template' => $template,
                'meta_title' => $this->nullableString($page['meta_title'] ?? null),
                'meta_description' => $this->nullableString($page['meta_description'] ?? null),
                'meta_keywords' => $this->nullableString($page['meta_keywords'] ?? null),
                'body' => $this->mapBody($fields),
                'sidebar_image_id' => $sidebarImageId,
                'sort_order' => (int) ($page['order'] ?? 0),
                'is_home' => $this->isHome($page),
                'legacy_page_type_id' => $this->positiveIntOrNull($page['type_id'] ?? null),
            ];

            $payload[] = $row;
            $legacyMap[$legacyId] = $row['slug'];
        }

        usort($payload, static function (array $a, array $b): int {
            $aParent = (int) ($a['parent_legacy_id'] ?? 0);
            $bParent = (int) ($b['parent_legacy_id'] ?? 0);

            if ($aParent !== $bParent) {
                return $aParent <=> $bParent;
            }

            $aOrder = (int) ($a['sort_order'] ?? 0);
            $bOrder = (int) ($b['sort_order'] ?? 0);

            if ($aOrder !== $bOrder) {
                return $aOrder <=> $bOrder;
            }

            return (int) ($a['legacy_id'] ?? 0) <=> (int) ($b['legacy_id'] ?? 0);
        });

        return [
            'pages' => $payload,
            'legacy_map' => $legacyMap,
            'warnings' => $warnings,
        ];
    }

    /**
     * @param array<int, array<string, mixed>>|list<array<string, mixed>> $pageFields
     * @return array<int, array<string, mixed>>
     */
    private function normalizeFieldMap(array $pageFields): array
    {
        $normalized = [];

        foreach ($pageFields as $key => $row) {
            if (! is_array($row)) {
                continue;
            }

            if (is_int($key) && isset($row['page_id'])) {
                $pageId = (int) $row['page_id'];
            } elseif (is_int($key)) {
                $pageId = 0;
            } else {
                $pageId = (int) $key;
            }

            if ($pageId <= 0) {
                continue;
            }

            $normalized[$pageId] = $row;
        }

        return $normalized;
    }

    /**
     * @param array<string, mixed> $page
     * @param array<string, mixed> $fields
     */
    protected function mapTemplate(array $page, array $fields): string
    {
        if ($this->isHome($page)) {
            return 'home';
        }

        $title = strtolower(trim((string) ($page['title'] ?? '')));
        $slug = strtolower(trim((string) ($page['slug'] ?? '')));
        $uri = strtolower(trim((string) ($page['uri'] ?? '')));

        if ($title === 'projects' || $slug === 'projects' || $uri === 'projects') {
            return 'projects_index';
        }

        if ($title === 'contact' || $slug === 'contact' || $uri === 'contact') {
            return 'contact';
        }

        if ($title === 'our team' || $slug === 'our-team' || $uri === 'about-us/our-team') {
            return 'team';
        }

        if ($this->hasMeaningfulValue($fields['right_image'] ?? null)) {
            return 'standard_sidebar';
        }

        return 'standard_full';
    }

    /**
     * @param array<string, mixed> $fields
     */
    protected function mapBody(array $fields): ?string
    {
        foreach (['body', 'content', 'intro', 'description'] as $candidate) {
            if (! array_key_exists($candidate, $fields)) {
                continue;
            }

            $value = trim((string) ($fields[$candidate] ?? ''));
            if ($value !== '') {
                return $value;
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed> $fields
     * @param array<string|int, int> $legacyMediaMap
     */
    protected function mapSidebarImageId(array $fields, array $legacyMediaMap): ?int
    {
        $legacyValue = $fields['right_image'] ?? null;
        if (! $this->hasMeaningfulValue($legacyValue)) {
            return null;
        }

        $raw = trim((string) $legacyValue);

        if (isset($legacyMediaMap[$raw])) {
            return (int) $legacyMediaMap[$raw];
        }

        if (ctype_digit($raw) && isset($legacyMediaMap[(int) $raw])) {
            return (int) $legacyMediaMap[(int) $raw];
        }

        return null;
    }

    /**
     * @param array<string, mixed> $page
     */
    private function deriveSlug(array $page): string
    {
        $slug = trim((string) ($page['slug'] ?? ''));
        if ($slug !== '') {
            return $slug;
        }

        $title = trim((string) ($page['title'] ?? 'page'));
        $slug = strtolower($title);
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug) ?? 'page';
        $slug = trim($slug, '-');

        return $slug !== '' ? $slug : 'page';
    }

    /**
     * @param array<string, mixed> $page
     */
    private function deriveUri(array $page): string
    {
        $uri = trim((string) ($page['uri'] ?? ''));
        if ($uri !== '') {
            return trim($uri, '/');
        }

        if ($this->isHome($page)) {
            return '/';
        }

        return $this->deriveSlug($page);
    }

    private function mapStatus(mixed $status): string
    {
        $value = strtolower(trim((string) $status));

        return match ($value) {
            'live', 'published', 'active' => 'published',
            'draft' => 'draft',
            default => 'draft',
        };
    }

    /**
     * @param array<string, mixed> $page
     */
    private function isHome(array $page): bool
    {
        $flag = $page['is_home'] ?? $page['home'] ?? null;
        if ((string) $flag === '1') {
            return true;
        }

        $slug = strtolower(trim((string) ($page['slug'] ?? '')));
        $uri = strtolower(trim((string) ($page['uri'] ?? '')));
        $title = strtolower(trim((string) ($page['title'] ?? '')));

        return $slug === 'home' || $uri === 'home' || $title === 'home';
    }

    private function nullableString(mixed $value): ?string
    {
        $string = trim((string) $value);
        return $string === '' ? null : $string;
    }

    private function positiveIntOrNull(mixed $value): ?int
    {
        $int = (int) $value;
        return $int > 0 ? $int : null;
    }

    private function stringOrFallback(mixed $value, string $fallback): string
    {
        $string = trim((string) $value);
        return $string !== '' ? $string : $fallback;
    }

    private function hasMeaningfulValue(mixed $value): bool
    {
        return trim((string) $value) !== '';
    }
}
