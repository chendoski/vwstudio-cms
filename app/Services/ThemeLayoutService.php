<?php

namespace App\Services;

class ThemeLayoutService
{
    public function getLayouts(): array
    {
        $path = APPPATH . 'Views/theme/layouts';

        if (!is_dir($path)) {
            return [];
        }

        $files = glob($path . '/*.php');

        return array_map(function ($file) {
            return basename($file, '.php');
        }, $files);
    }
}
