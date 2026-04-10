<?php

declare(strict_types=1);

namespace App\Services;

use DirectoryIterator;
use RuntimeException;

class ModuleLoader
{
    protected string $modulesPath;

    public function __construct(?string $modulesPath = null)
    {
        $this->modulesPath = rtrim($modulesPath ?? APPPATH . 'Modules', DIRECTORY_SEPARATOR);
    }

    /**
     * @return array<int, object>
     */
    public function discover(): array
    {
        if (! is_dir($this->modulesPath)) {
            return [];
        }

        $modules = [];

        foreach (new DirectoryIterator($this->modulesPath) as $dir) {
            if ($dir->isDot() || ! $dir->isDir()) {
                continue;
            }

            $class = sprintf('App\\Modules\\%s\\Module', $dir->getBasename());

            if (! class_exists($class)) {
                continue;
            }

            $modules[] = new $class();
        }

        usort($modules, static function (object $a, object $b): int {
            $aOrder = property_exists($a, 'order') ? (int) $a->order : 999;
            $bOrder = property_exists($b, 'order') ? (int) $b->order : 999;

            return [$aOrder, $a->name ?? ''] <=> [$bOrder, $b->name ?? ''];
        });

        return $modules;
    }

    public function registerRoutes($routes): void
    {
        foreach ($this->discover() as $module) {
            if (! method_exists($module, 'routes')) {
                continue;
            }

            $routesFile = $module->routes();

            if (! is_file($routesFile)) {
                throw new RuntimeException(sprintf('Module routes file not found: %s', $routesFile));
            }

            require $routesFile;
        }
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function navigation(): array
    {
        $groups = [];

        foreach ($this->discover() as $module) {
            if (! method_exists($module, 'navigation')) {
                continue;
            }

            $entry = $module->navigation();
            $section = $entry['section'] ?? 'content';
            unset($entry['section']);
            $groups[$section][] = $entry;
        }

        foreach ($groups as &$items) {
            usort($items, static function (array $a, array $b): int {
                return [($a['order'] ?? 999), ($a['title'] ?? '')] <=> [($b['order'] ?? 999), ($b['title'] ?? '')];
            });
        }

        return $groups;
    }

    /**
     * @return array<int, string>
     */
    public function permissions(): array
    {
        $permissions = [];

        foreach ($this->discover() as $module) {
            if (! method_exists($module, 'permissions')) {
                continue;
            }

            $permissions = array_merge($permissions, $module->permissions());
        }

        return array_values(array_unique($permissions));
    }

    /**
     * @return array<int, string>
     */
    public function seeders(): array
    {
        $seeders = [];

        foreach ($this->discover() as $module) {
            if (! method_exists($module, 'seeders')) {
                continue;
            }

            $seeders = array_merge($seeders, $module->seeders());
        }

        return array_values(array_unique($seeders));
    }
}
