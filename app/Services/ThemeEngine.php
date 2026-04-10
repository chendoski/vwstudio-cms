<?php

namespace App\Services;

use App\Models\SettingModel;
use App\Modules\Forms\Services\FormsService;
use App\Modules\Navigation\Services\NavigationResolver;

class ThemeEngine
{
    protected ThemeService $themes;
    protected SettingModel $settings;
    protected NavigationResolver $navigation;
    protected FormsService $forms;

    public function __construct()
    {
        $this->themes = new ThemeService();
        $this->settings = new SettingModel();
        $this->navigation = new NavigationResolver();
        $this->forms = new FormsService();
    }

    public function activeThemeSlug(): string
    {
        foreach (['default_theme', 'site_theme'] as $key) {
            $row = $this->settings->find($key);
            if (! $row) {
                continue;
            }
            $value = trim((string) ($row['value'] ?? $row['default'] ?? ''));
            if ($value !== '') {
                return $value;
            }
        }

        $themes = $this->themes->listThemes();
        return array_key_first($themes) ?: 'minimal';
    }

    public function render(array $resolved): string
    {
        $resolved = array_replace_recursive($this->sharedData(), $resolved);

        $slug = $this->activeThemeSlug();
        $theme = $this->themes->listThemes()[$slug] ?? null;

        $layout = $resolved['layout'] ?? 'default';
        if (! $theme) {
            return view('theme/layouts/' . $layout, $resolved);
        }

        $layoutPath = $this->locateLayoutFile($theme['path'], $layout);
        if (! $layoutPath) {
            return view('theme/layouts/' . $layout, $resolved);
        }

        $template = (string) file_get_contents($layoutPath);
        return $this->renderString($template, $resolved, $slug, dirname(dirname($layoutPath)));
    }

    protected function sharedData(): array
    {
        return [
            'nav' => [
                'header' => $this->safeNav('header'),
                'footer' => $this->safeNav('footer'),
            ],
        ];
    }

    protected function safeNav(string $group): array
    {
        try {
            return $this->navigation->treeByAbbrev($group);
        } catch (\Throwable $e) {
            log_message('error', 'Theme nav injection failed for [' . $group . ']: ' . $e->getMessage());
            return [];
        }
    }

    protected function locateLayoutFile(string $themePath, string $layout): ?string
    {
        $candidates = [
            rtrim($themePath, '/') . '/views/layouts/' . $layout . '.html',
            rtrim($themePath, '/') . '/views/layouts/' . $layout . '.php',
            rtrim($themePath, '/') . '/views/layouts/default.html',
            rtrim($themePath, '/') . '/views/layouts/default.php',
        ];

        foreach ($candidates as $file) {
            if (is_file($file)) {
                return $file;
            }
        }

        return null;
    }

    protected function renderString(string $template, array $resolved, string $slug, string $viewsBase): string
    {
        $context = $this->buildContext($resolved, $slug, $viewsBase);

        $template = preg_replace_callback(
            '/\{\{\s*theme:partial\s+name="([^"]+)"\s*\}\}/',
            function (array $m) use ($resolved, $slug, $viewsBase) {
                $name = $m[1];
                $partial = rtrim($viewsBase, '/') . '/partials/' . $name . '.html';
                if (! is_file($partial)) {
                    $partial = rtrim($viewsBase, '/') . '/partials/' . $name . '.php';
                }
                if (! is_file($partial)) {
                    return '';
                }
                return $this->renderString((string) file_get_contents($partial), $resolved, $slug, $viewsBase);
            },
            $template
        ) ?? $template;

        $template = preg_replace_callback(
            '/\{\{\s*navigation:links\s+group="([^"]+)"([^}]*)\}\}/',
            function (array $m) {
                $group = $m[1];
                $attrs = $this->parseAttributes($m[2] ?? '');
                return $this->renderNavigation($group, $attrs);
            },
            $template
        ) ?? $template;

        $template = preg_replace_callback(
            '/\{\{\s*forms:render\s+(?:slug|key)="([^"]+)"\s*\}\}/',
            fn(array $m) => $this->forms->render($m[1]),
            $template
        ) ?? $template;

        $template = preg_replace_callback(
            '/\{\{\s*(theme|asset):css\s+file="([^"]+)"\s*\}\}/',
            fn(array $m) => '<link rel="stylesheet" href="' . esc($this->themeAssetUrl($slug, $m[2])) . '">',
            $template
        ) ?? $template;

        $template = preg_replace_callback(
            '/\{\{\s*(theme|asset):js\s+file="([^"]+)"\s*\}\}/',
            fn(array $m) => '<script src="' . esc($this->themeAssetUrl($slug, $m[2])) . '"></script>',
            $template
        ) ?? $template;

        $template = preg_replace_callback(
            '/\{\{\s*theme:image\s+file="([^"]+)"([^}]*)\}\}/',
            function (array $m) use ($slug) {
                $attrs = $this->parseAttributes($m[2] ?? '');
                $attrHtml = '';
                foreach ($attrs as $k => $v) {
                    $attrHtml .= ' ' . esc($k) . '="' . esc($v) . '"';
                }
                return '<img src="' . esc($this->themeAssetUrl($slug, $m[1])) . '"' . $attrHtml . '>';
            },
            $template
        ) ?? $template;

        $replacements = [
            '{{ template:body }}' => (string) ($context['template']['body'] ?? ''),
            '{{ template:title }}' => esc((string) ($context['template']['title'] ?? '')),
            '{{ template:metadata }}' => (string) ($context['template']['metadata'] ?? ''),
            '{{ asset:render_css }}' => '',
            '{{ asset:render_js }}' => '',
            '{{ integration:analytics }}' => '',
            '{{ session:messages success="alert alert-success" notice="alert alert-block" error="alert alert-error" }}' => '',
            '{{ url:base }}' => rtrim(base_url(), '/') . '/',
            '{{ url:site }}' => site_url('/'),
            '{{ url:current }}' => current_url(),
        ];
        $template = strtr($template, $replacements);

        $template = preg_replace_callback(
            '/\{\{\s*helper:date\s+format="([^"]+)"\s*\}\}/',
            fn(array $m) => date($m[1]),
            $template
        ) ?? $template;

        $template = preg_replace_callback(
            '/\{\{\s*settings:([a-zA-Z0-9_\-]+)\s*\}\}/',
            fn(array $m) => esc((string) ($context['settings'][$m[1]] ?? '')),
            $template
        ) ?? $template;

        $template = preg_replace_callback(
            '/\{\{\s*url:(site|base)(?:\s+uri=\'([^\']*)\')?\s*\}\}/',
            function (array $m) {
                $uri = $m[2] ?? '';
                return $m[1] === 'base' ? base_url($uri) : site_url($uri);
            },
            $template
        ) ?? $template;

        return $template;
    }

    protected function buildContext(array $resolved, string $slug, string $viewsBase): array
    {
        $entry = $resolved['entry'] ?? [];
        $page = $resolved['page'] ?? [];
        $meta = $resolved['meta'] ?? [];

        $settings = [];
        foreach ($this->settings->findAll() as $row) {
            $settings[$row['slug']] = (string) ($row['value'] ?: $row['default'] ?: '');
        }

        $body = (string) ($entry['body'] ?? $page['body'] ?? '');
        if ($body === '' && ! empty($entry)) {
            foreach (['content', 'intro', 'description'] as $field) {
                if (! empty($entry[$field])) {
                    $body = (string) $entry[$field];
                    break;
                }
            }
        }
        $body = $this->renderContentString($body);

        return [
            'settings' => $settings,
            'theme_slug' => $slug,
            'template' => [
                'title' => (string) ($meta['title'] ?? $page['title'] ?? ''),
                'body' => $body,
                'metadata' => $this->buildMetadata($meta),
            ],
            'page' => $page,
            'entry' => $entry,
        ];
    }


    protected function renderContentString(string $content): string
    {
        $content = preg_replace_callback(
            '/\{\{\s*forms:render\s+(?:slug|key)="([^"]+)"\s*\}\}/',
            fn(array $m) => $this->forms->render($m[1]),
            $content
        ) ?? $content;

        return $content;
    }

    protected function buildMetadata(array $meta): string
    {
        $out = [];
        foreach (['description', 'keywords'] as $key) {
            if (! empty($meta[$key])) {
                $out[] = '<meta name="' . esc($key) . '" content="' . esc((string) $meta[$key]) . '">';
            }
        }
        return implode("\n", $out);
    }

    protected function parseAttributes(string $raw): array
    {
        preg_match_all('/([a-zA-Z0-9_:-]+)="([^"]*)"/', $raw, $matches, PREG_SET_ORDER);
        $attrs = [];
        foreach ($matches as $match) {
            $attrs[$match[1]] = $match[2];
        }
        return $attrs;
    }

    protected function renderNavigation(string $group, array $attrs = []): string
    {
        $items = $this->safeNav($group);
        if ($items === []) {
            return '';
        }

        $class = trim((string) ($attrs['class'] ?? 'nav'));
        $html = '<ul class="' . esc($class) . '">';
        foreach ($items as $item) {
            $url = ! empty($item['is_external']) ? (string) $item['url'] : site_url((string) ($item['url'] ?? ''));
            $html .= '<li><a href="' . esc($url) . '">' . esc((string) ($item['title'] ?? '')) . '</a></li>';
        }
        $html .= '</ul>';
        return $html;
    }

    protected function themeAssetUrl(string $slug, string $file): string
    {
        return base_url('themes/' . trim($slug, '/') . '/' . ltrim($file, '/'));
    }
}
