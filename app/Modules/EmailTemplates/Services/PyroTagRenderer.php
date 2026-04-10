<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Services;

/**
 * Minimal compatibility renderer for PyroCMS-style tags.
 *
 * Supports:
 *  - {{ var }} from $data['var']
 *  - {{ namespace:key }} using resolvers
 */
class PyroTagRenderer
{
    /** @var array<string, callable(string, array): mixed> */
    private array $resolvers;

    /**
     * @param array<string, callable(string, array): mixed> $resolvers
     */
    public function __construct(array $resolvers = [])
    {
        $this->resolvers = $resolvers + [
            'settings' => function (string $key, array $data) {
                // Integrate with your Settings service.
                // Expected: {{ settings:site_name }} etc.
                return $data['settings'][$key] ?? '';
            },
            'url' => function (string $key, array $data) {
                // Expected: {{ url:site }}
                if ($key === 'site') {
                    return $data['base_url'] ?? '';
                }
                return '';
            },
            'user' => function (string $key, array $data) {
                // Expected: {{ user:first_name }}, {{ user:id }}, etc.
                return $data['user'][$key] ?? '';
            },
        ];
    }

    public function render(string $template, array $data = []): string
    {
        return preg_replace_callback(
            '/\{\{\s*([^}]+?)\s*\}\}/',
            function (array $m) use ($data) {
                $expr = trim($m[1]);
                if ($expr === '') {
                    return '';
                }

                // namespace:key
                if (strpos($expr, ':') !== false) {
                    [$ns, $key] = array_map('trim', explode(':', $expr, 2));
                    if ($ns !== '' && isset($this->resolvers[$ns])) {
                        $val = ($this->resolvers[$ns])($key, $data);
                        return is_scalar($val) ? (string) $val : '';
                    }
                    return '';
                }

                // plain variable
                $val = $data[$expr] ?? '';
                return is_scalar($val) ? (string) $val : '';
            },
            $template
        ) ?? $template;
    }
}
