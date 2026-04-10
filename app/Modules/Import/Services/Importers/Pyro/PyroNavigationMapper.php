<?php

declare(strict_types=1);

namespace App\Modules\Import\Services\Importers\Pyro;

/**
 * Maps PyroCMS navigation groups and links into VWStudio menu payloads.
 *
 * Assumptions for v1:
 * - links belong to groups via `navigation_group_id`
 * - nesting is expressed with `parent_id`
 * - page-backed links may expose `page_id`
 * - ordering uses `position` first, then `order`
 */
class PyroNavigationMapper
{
    /**
     * @param list<array<string, mixed>> $groups
     * @param list<array<string, mixed>> $links
     * @param array<int|string, mixed> $pageMap Legacy page id => mapped page payload, slug, uri, or new page id
     * @return array<string, mixed>
     */
    public function map(array $groups, array $links, array $pageMap = []): array
    {
        $groupedLinks = $this->groupLinksByNavigationGroup($links);

        $menus = [];
        $warnings = [];
        $legacyMap = [];

        foreach ($groups as $group) {
            $groupId = (int) ($group['id'] ?? 0);
            if ($groupId <= 0) {
                $warnings[] = 'Encountered navigation group row without a valid legacy id.';
                continue;
            }

            $menuSlug = $this->menuSlug($group);
            $menuTitle = $this->menuTitle($group);

            $menuLinks = $groupedLinks[$groupId] ?? [];
            $tree = $this->buildTree($menuLinks, $pageMap, $warnings, $legacyMap);

            $menus[] = [
                'legacy_group_id' => $groupId,
                'slug' => $menuSlug,
                'title' => $menuTitle,
                'items' => $tree,
            ];
        }

        // Handle orphaned links when the dump has links but no matching group row.
        foreach ($groupedLinks as $groupId => $menuLinks) {
            if ($this->groupExists($groups, $groupId)) {
                continue;
            }

            $warnings[] = sprintf(
                'Navigation links found for missing group id %d. Imported into fallback menu slug "%s".',
                $groupId,
                'menu-' . $groupId
            );

            $menus[] = [
                'legacy_group_id' => $groupId,
                'slug' => 'menu-' . $groupId,
                'title' => 'Menu ' . $groupId,
                'items' => $this->buildTree($menuLinks, $pageMap, $warnings, $legacyMap),
            ];
        }

        usort($menus, static fn (array $a, array $b): int => strcmp((string) $a['slug'], (string) $b['slug']));

        return [
            'menus' => $menus,
            'legacy_map' => $legacyMap,
            'warnings' => array_values(array_unique($warnings)),
        ];
    }

    /**
     * @param list<array<string, mixed>> $links
     * @param array<int|string, mixed> $pageMap
     * @param list<string> $warnings
     * @param array<int, array<string, mixed>> $legacyMap
     * @return list<array<string, mixed>>
     */
    protected function buildTree(array $links, array $pageMap, array &$warnings = [], array &$legacyMap = []): array
    {
        $normalized = [];

        foreach ($links as $link) {
            $legacyId = (int) ($link['id'] ?? 0);
            if ($legacyId <= 0) {
                $warnings[] = 'Encountered navigation link row without a valid legacy id.';
                continue;
            }

            $normalized[$legacyId] = [
                'legacy_id' => $legacyId,
                'legacy_parent_id' => $this->positiveIntOrNull($link['parent_id'] ?? null),
                'sort_order' => (int) ($link['position'] ?? $link['order'] ?? 0),
                'item' => $this->mapLink($link, $pageMap, $warnings),
                'children' => [],
            ];
        }

        $tree = [];

        foreach ($normalized as $legacyId => &$node) {
            $legacyMap[$legacyId] = [
                'title' => $node['item']['title'],
                'slug' => $node['item']['slug'],
            ];

            $parentId = $node['legacy_parent_id'];
            if ($parentId !== null && isset($normalized[$parentId])) {
                $normalized[$parentId]['children'][] = &$node;
                continue;
            }

            if ($parentId !== null && ! isset($normalized[$parentId])) {
                $warnings[] = sprintf(
                    'Navigation item %d references missing parent_id %d and was imported at the root level.',
                    $legacyId,
                    $parentId
                );
            }

            $tree[] = &$node;
        }
        unset($node);

        $tree = $this->finalizeTree($tree);

        return $tree;
    }

    /**
     * @param array<string, mixed> $link
     * @param array<int|string, mixed> $pageMap
     * @param list<string> $warnings
     * @return array<string, mixed>
     */
    private function mapLink(array $link, array $pageMap, array &$warnings): array
    {
        $title = $this->linkTitle($link);
        $slug = $this->slugify($title !== '' ? $title : ('nav-' . (string) ($link['id'] ?? 'item')));

        $pageId = $this->positiveIntOrNull($link['page_id'] ?? null);
        $resolvedPage = $pageId !== null ? ($pageMap[$pageId] ?? null) : null;

        $target = $this->extractTarget($link, $resolvedPage);
        $targetType = $this->determineTargetType($link, $resolvedPage, $target);

        if ($pageId !== null && $resolvedPage === null) {
            $warnings[] = sprintf(
                'Navigation item %d (%s) references page_id %d but no mapped page was found.',
                (int) ($link['id'] ?? 0),
                $title !== '' ? $title : 'Untitled',
                $pageId
            );
        }

        return [
            'title' => $title !== '' ? $title : 'Untitled',
            'slug' => $slug,
            'target_type' => $targetType,
            'target' => $target,
            'page_legacy_id' => $pageId,
            'css_class' => $this->nullableString($link['class'] ?? null),
            'details' => [
                'legacy_uri' => $this->nullableString($link['uri'] ?? null),
                'legacy_url' => $this->nullableString($link['url'] ?? null),
                'legacy_module_name' => $this->nullableString($link['module_name'] ?? null),
                'legacy_link_type' => $this->nullableString($link['link_type'] ?? null),
                'window_target' => $this->nullableString($link['target'] ?? null),
            ],
        ];
    }

    /**
     * @param array<string, mixed> $link
     * @param mixed $resolvedPage
     */
    private function extractTarget(array $link, mixed $resolvedPage): ?string
    {
        if (is_array($resolvedPage)) {
            foreach (['uri', 'slug'] as $candidate) {
                $value = trim((string) ($resolvedPage[$candidate] ?? ''));
                if ($value !== '') {
                    return $value;
                }
            }
        }

        if (is_string($resolvedPage)) {
            $value = trim($resolvedPage);
            if ($value !== '') {
                return $value;
            }
        }

        if (is_int($resolvedPage)) {
            return (string) $resolvedPage;
        }

        foreach (['uri', 'url'] as $candidate) {
            $value = trim((string) ($link[$candidate] ?? ''));
            if ($value !== '') {
                return $value;
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed> $link
     * @param mixed $resolvedPage
     */
    private function determineTargetType(array $link, mixed $resolvedPage, ?string $target): string
    {
        if ($resolvedPage !== null || $this->positiveIntOrNull($link['page_id'] ?? null) !== null) {
            return 'page';
        }

        $linkType = strtolower(trim((string) ($link['link_type'] ?? '')));
        $url = trim((string) ($link['url'] ?? ''));
        $uri = trim((string) ($link['uri'] ?? ''));

        if ($linkType === 'module') {
            return 'module';
        }

        if ($url !== '' && preg_match('/^https?:\/\//i', $url) === 1) {
            return 'external_url';
        }

        if ($target !== null && $target !== '') {
            return 'url';
        }

        if ($uri !== '') {
            return 'url';
        }

        return 'custom';
    }

    /**
     * @param list<array<string, mixed>> $nodes
     * @return list<array<string, mixed>>
     */
    private function finalizeTree(array $nodes): array
    {
        usort($nodes, static function (array $a, array $b): int {
            $aOrder = (int) ($a['sort_order'] ?? 0);
            $bOrder = (int) ($b['sort_order'] ?? 0);

            if ($aOrder !== $bOrder) {
                return $aOrder <=> $bOrder;
            }

            return (int) ($a['legacy_id'] ?? 0) <=> (int) ($b['legacy_id'] ?? 0);
        });

        $final = [];

        foreach ($nodes as $node) {
            $item = $node['item'];
            $children = $this->finalizeTree($node['children']);

            $item['children'] = $children;
            $item['sort_order'] = (int) ($node['sort_order'] ?? 0);
            $item['legacy_id'] = (int) ($node['legacy_id'] ?? 0);

            $final[] = $item;
        }

        return $final;
    }

    /**
     * @param list<array<string, mixed>> $links
     * @return array<int, list<array<string, mixed>>>
     */
    private function groupLinksByNavigationGroup(array $links): array
    {
        $grouped = [];

        foreach ($links as $link) {
            $groupId = (int) ($link['navigation_group_id'] ?? 0);
            if ($groupId <= 0) {
                $groupId = 0;
            }

            $grouped[$groupId][] = $link;
        }

        ksort($grouped);

        return $grouped;
    }

    /**
     * @param list<array<string, mixed>> $groups
     */
    private function groupExists(array $groups, int $groupId): bool
    {
        foreach ($groups as $group) {
            if ((int) ($group['id'] ?? 0) === $groupId) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array<string, mixed> $group
     */
    private function menuSlug(array $group): string
    {
        foreach (['abbrev', 'slug', 'title', 'name'] as $candidate) {
            $value = trim((string) ($group[$candidate] ?? ''));
            if ($value !== '') {
                return $this->slugify($value);
            }
        }

        return 'menu-' . (string) ((int) ($group['id'] ?? 0));
    }

    /**
     * @param array<string, mixed> $group
     */
    private function menuTitle(array $group): string
    {
        foreach (['title', 'name', 'abbrev', 'slug'] as $candidate) {
            $value = trim((string) ($group[$candidate] ?? ''));
            if ($value !== '') {
                return $value;
            }
        }

        return 'Menu ' . (string) ((int) ($group['id'] ?? 0));
    }

    /**
     * @param array<string, mixed> $link
     */
    private function linkTitle(array $link): string
    {
        foreach (['title', 'label', 'name'] as $candidate) {
            $value = trim((string) ($link[$candidate] ?? ''));
            if ($value !== '') {
                return $value;
            }
        }

        return '';
    }

    private function slugify(string $value): string
    {
        $slug = strtolower(trim($value));
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug) ?? '';
        $slug = trim($slug, '-');

        return $slug !== '' ? $slug : 'item';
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
