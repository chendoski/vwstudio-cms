<?php

namespace App\Services;

use App\Models\SettingModel;

class SettingsService
{
    public function __construct(
        protected SettingModel $settings,
        protected ThemeService $themes,
    ) {
    }

    /**
     * PyroCMS-style "options" strings are commonly in the form:
     *   key=Label|key2=Label2
     * or a function marker:
     *   func:get_supported_lang
     */
    public function optionsFor(string $options): array
    {
        $options = trim((string) $options);
        if ($options === '') {
            return [];
        }

        if (str_starts_with($options, 'func:')) {
            $fn = substr($options, 5);
            return $this->optionsFromFunc($fn);
        }

        $out = [];
        foreach (explode('|', $options) as $pair) {
            $pair = trim($pair);
            if ($pair === '') {
                continue;
            }
            if (!str_contains($pair, '=')) {
                $out[$pair] = $pair;
                continue;
            }
            [$k, $v] = array_map('trim', explode('=', $pair, 2));
            $out[$k] = $v;
        }
        return $out;
    }

    protected function optionsFromFunc(string $fn): array
    {
        return match ($fn) {
            'get_supported_lang' => $this->supportedLanguages(),
            'get_themes' => array_map(fn($t) => $t['name'], $this->themes->listThemes()),
            default => [],
        };
    }

    protected function supportedLanguages(): array
    {
        // Keep it simple for now; can be expanded by scanning app/Language.
        $langs = [];
        $path = APPPATH . 'Language';
        if (is_dir($path)) {
            foreach (glob(rtrim($path, '/') . '/*', GLOB_ONLYDIR) ?: [] as $dir) {
                $slug = basename($dir);
                $langs[$slug] = strtoupper($slug);
            }
        }
        if (empty($langs)) {
            $langs = ['en' => 'EN'];
        }
        ksort($langs);
        return $langs;
    }

    /**
     * Normalizes posted values for checkbox + multi-select types.
     */
    public function normalizePostedValue(string $type, mixed $posted): string
    {
        $type = (string) $type;
        if ($type === 'checkbox' || $type === 'select-multiple') {
            if (is_array($posted)) {
                return implode(',', array_map('strval', $posted));
            }
            return (string) ($posted ?? '');
        }
        return (string) ($posted ?? '');
    }
}
