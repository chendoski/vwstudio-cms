<?php

namespace App\Services;

use CodeIgniter\Files\File;

class ThemeService
{
    /**
     * Where Torched themes live.
     *
     * This keeps parity with the legacy idea of "theme folders", while
     * allowing you to keep public assets in /public/themes/<slug>.
     */
    public function themePaths(): array
    {
        return array_values(array_filter([
            APPPATH . 'Themes',
            ROOTPATH . 'themes',
            ROOTPATH . 'public/themes',
        ], static fn($p) => is_dir($p)));
    }

    /**
     * Returns an array of themes keyed by slug.
     *
     * A theme is simply a directory under one of themePaths(). Optionally it
     * may contain a theme.json with metadata.
     */
    public function listThemes(): array
    {
        $themes = [];

        foreach ($this->themePaths() as $base) {
            $dirs = glob(rtrim($base, '/') . '/*', GLOB_ONLYDIR) ?: [];
            foreach ($dirs as $dir) {
                $slug = basename($dir);
                if (isset($themes[$slug])) {
                    continue;
                }

                $meta = [
                    'slug' => $slug,
                    'path' => $dir,
                    'name' => ucwords(str_replace(['-', '_'], ' ', $slug)),
                    'description' => '',
                    'version' => '',
                    'author' => '',
                    'website' => '',
                    'is_public_assets' => str_starts_with($dir, rtrim(ROOTPATH, '/') . '/public'),
                ];

                $json = rtrim($dir, '/') . '/theme.json';
                if (is_file($json)) {
                    $decoded = json_decode((string) file_get_contents($json), true);
                    if (is_array($decoded)) {
                        $meta = array_merge($meta, array_intersect_key($decoded, $meta));
                        // allow theme.json to set display name
                        if (!empty($decoded['name'])) {
                            $meta['name'] = (string) $decoded['name'];
                        }
                    }
                }

                $themes[$slug] = $meta;
            }
        }

        ksort($themes);
        return $themes;
    }
}
