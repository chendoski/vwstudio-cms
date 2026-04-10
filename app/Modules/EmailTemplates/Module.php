<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates;

class Module
{
    public string $slug = 'templates';
    public string $name = 'Email Templates';
    public string $description = 'Manage editable email templates with Pyro-compatible schema and tag rendering.';
    public string $menu = 'structure';
    public string $icon = 'fa-envelope';
    public int $order = 30;

    public function routes(): string
    {
        return __DIR__ . '/Config/Routes.php';
    }

    public function migrationsPath(): string
    {
        return __DIR__ . '/Database/Migrations';
    }

    /**
     * @return array<int, string>
     */
    public function seeders(): array
    {
        return [
            \App\Modules\EmailTemplates\Database\Seeds\EmailTemplatesDefaultsSeeder::class,
        ];
    }

    /**
     * @return array<int, string>
     */
    public function permissions(): array
    {
        return [
            'templates.view',
            'templates.create',
            'templates.edit',
            'templates.delete',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function navigation(): array
    {
        return [
            'section' => $this->menu,
            'slug'    => $this->slug,
            'title'   => $this->name,
            'icon'    => $this->icon,
            'order'   => $this->order,
            'url'     => '/admin/templates',
        ];
    }
}
