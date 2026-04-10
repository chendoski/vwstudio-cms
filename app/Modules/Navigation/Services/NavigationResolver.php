<?php

namespace App\Modules\Navigation\Services;

use App\Modules\Navigation\Models\NavigationGroupModel;
use App\Modules\Navigation\Models\NavigationLinkModel;

class NavigationResolver
{
    public function treeByAbbrev(string $abbrev): array
    {
        $group = (new NavigationGroupModel())->where('abbrev', $abbrev)->first();
        if (! $group) return [];

        $links = (new NavigationLinkModel())
            ->where('navigation_group_id', (int)$group['id'])
            ->orderBy('position', 'ASC')
            ->findAll();

        $byParent = [];
        foreach ($links as $l) {
            $byParent[(int)($l['parent'] ?? 0)][] = $l;
        }

        $build = function (int $parentId) use (&$build, $byParent): array {
            $out = [];
            foreach ($byParent[$parentId] ?? [] as $l) {
                $l['_children'] = $build((int)$l['id']);
                $l['_href'] = $this->linkToHref($l);
                $out[] = $l;
            }
            return $out;
        };

        return $build(0);
    }

    private function linkToHref(array $l): string
    {
        if (($l['link_type'] ?? '') === 'url' && !empty($l['url'])) {
            return $l['url'];
        }

        if (($l['link_type'] ?? '') === 'module') {
            return '/' . trim(($l['module_name'] ?? '') . '/' . ($l['uri'] ?? ''), '/');
        }

        return '/' . ltrim((string)($l['uri'] ?? ''), '/');
    }

    public function resolve(string $abbrev): array
    {
        return $this->treeByAbbrev($abbrev);
    }
}
