<?php

declare(strict_types=1);

namespace App\Modules\Forms;

class Module
{
    public string $slug = 'forms';
    public string $name = 'Forms';
    public string $description = 'Manage reusable front-end forms with themed rendering and Streams-based submissions.';
    public string $menu = 'content';
    public string $icon = 'bi-ui-checks-grid';
    public int $order = 35;

    public function routes(): string
    {
        return __DIR__ . '/Config/Routes.php';
    }

    public function navigation(): array
    {
        return [
            'section' => $this->menu,
            'slug'    => $this->slug,
            'title'   => $this->name,
            'icon'    => $this->icon,
            'order'   => $this->order,
            'url'     => '/admin/content/forms',
        ];
    }

    public function permissions(): array
    {
        return [
            'forms.view',
            'forms.create',
            'forms.edit',
            'forms.delete',
        ];
    }

    public function seeders(): array
    {
        return [
            \App\Database\Seeds\FormsModuleSeeder::class,
        ];
    }
}
