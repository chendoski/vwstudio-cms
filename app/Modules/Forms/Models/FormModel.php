<?php

namespace App\Modules\Forms\Models;

use CodeIgniter\Model;

class FormModel extends Model
{
    protected $table = 'forms';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'name',
        'slug',
        'description',
        'success_message',
        'submit_label',
        'theme_view',
        'settings_json',
        'is_active',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;

    public function findBySlug(string $slug, bool $activeOnly = true): ?array
    {
        $builder = $this->where('slug', $slug);

        if ($activeOnly) {
            $builder = $builder->where('is_active', 1);
        }

        $row = $builder->first();

        return $row ?: null;
    }
}