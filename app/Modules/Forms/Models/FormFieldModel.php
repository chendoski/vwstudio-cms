<?php

namespace App\Modules\Forms\Models;

use CodeIgniter\Model;

class FormFieldModel extends Model
{
    protected $table = 'form_fields';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $allowedFields = [
        'form_id',
        'label',
        'slug',
        'type',
        'placeholder',
        'help_text',
        'options_json',
        'validation_rules',
        'default_value',
        'width',
        'sort_order',
        'is_required',
        'is_enabled',
    ];

    public function forForm(int $formId): array
    {
        return $this->where('form_id', $formId)
            ->where('is_enabled', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    public function allForForm(int $formId): array
    {
        return $this->where('form_id', $formId)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
