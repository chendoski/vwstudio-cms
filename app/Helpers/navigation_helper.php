<?php

use App\Modules\Navigation\Models\NavigationGroupModel;
use App\Modules\Navigation\Models\NavigationLinkModel;
use App\Modules\Pages\Models\PageModel;

if (! function_exists('render_navigation')) {
    /**
     * Render a navigation group as HTML <ul>.
     * Pass group abbrev (recommended) or numeric ID.
     * usage render_navigation('main', ['class' => 'navbar-nav']);

     */
    function render_navigation(string|int $groupRef, array $options = []): string
    {
        $class = $options['class'] ?? 'nav';
        $ulId  = $options['id'] ?? null;

        $groupModel = new NavigationGroupModel();

        $group = is_numeric($groupRef)
            ? $groupModel->find((int)$groupRef)
            : $groupModel->where('abbrev', (string)$groupRef)->first();

        if (! $group) {
            return '';
        }

        $groupId = (int)$group['id'];

        $links = (new NavigationLinkModel())
            ->where('navigation_group_id', $groupId)
            ->orderBy('position', 'ASC')
            ->findAll();

        if (! $links) {
            return '';
        }

        // Build lookup arrays
        $byParent = [];
        $pageIds = [];
        foreach ($links as $l) {
            $pid = (int)($l['parent'] ?? 0);
            $byParent[$pid][] = $l;
            if (($l['link_type'] ?? '') === 'page' && ! empty($l['page_id'])) {
                $pageIds[] = (int)$l['page_id'];
            }
        }

        // Resolve pages in one query
        $pagesById = [];
        if ($pageIds) {
            $pages = (new PageModel())->whereIn('id', array_values(array_unique($pageIds)))->findAll();
            foreach ($pages as $p) $pagesById[(int)$p['id']] = $p;
        }

        $buildUrl = function(array $l) use ($pagesById): string {
            $type = $l['link_type'] ?? 'uri';

            if ($type === 'url') {
                return (string)($l['url'] ?? '');
            }

            if ($type === 'page') {
                $pid = (int)($l['page_id'] ?? 0);
                $page = $pagesById[$pid] ?? null;
                if (! $page) return '#';
                $uri = $page['uri'] ?: ($page['slug'] ?? '');
                return site_url(ltrim((string)$uri, '/'));
            }

            if ($type === 'module') {
                // Keep it simple: module_name treated as a URI base
                $m = trim((string)($l['module_name'] ?? ''));
                return $m !== '' ? site_url($m) : '#';
            }

            // default: uri
            $uri = (string)($l['uri'] ?? '');
            return site_url(ltrim($uri, '/'));
        };

        $renderTree = function(int $parentId) use (&$renderTree, &$byParent, $buildUrl): string {
            $items = $byParent[$parentId] ?? [];
            if (! $items) return '';

            $out = '<ul class="nav-sub">';
            foreach ($items as $l) {
                $id = (int)$l['id'];

                $title = esc($l['title'] ?? '');
                $href  = esc($buildUrl($l), 'attr');
                $target = !empty($l['target']) ? ' target="'.esc($l['target'],'attr').'"' : '';
                $class  = trim((string)($l['class'] ?? ''));
                $classAttr = $class !== '' ? ' class="'.esc($class,'attr').'"' : '';

                $out .= '<li'.$classAttr.'>';
                $out .= '<a href="'.$href.'"'.$target.'>'.$title.'</a>';
                $out .= $renderTree($id);
                $out .= '</li>';
            }
            $out .= '</ul>';

            return $out;
        };

        $root = $byParent[0] ?? $byParent[(int)null] ?? [];
        if (! $root) {
            // If legacy data stored NULL parent, treat it as root
            $root = $byParent[0] ?? [];
        }

        $html = '<ul class="'.esc($class,'attr').'"'.($ulId ? ' id="'.esc($ulId,'attr').'"' : '').'>';
        foreach ($byParent[0] ?? [] as $l) {
            $id = (int)$l['id'];

            $title = esc($l['title'] ?? '');
            $href  = esc($buildUrl($l), 'attr');
            $target = !empty($l['target']) ? ' target="'.esc($l['target'],'attr').'"' : '';
            $liClass  = trim((string)($l['class'] ?? ''));
            $liClassAttr = $liClass !== '' ? ' class="'.esc($liClass,'attr').'"' : '';

            $html .= '<li'.$liClassAttr.'>';
            $html .= '<a href="'.$href.'"'.$target.'>'.$title.'</a>';
            $html .= $renderTree($id);
            $html .= '</li>';
        }
        $html .= '</ul>';

        return $html;
    }
}
