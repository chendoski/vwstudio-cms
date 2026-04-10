<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Models;

use CodeIgniter\Model;

class EmailTemplateModel extends Model
{
    protected $table          = 'email_templates';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'slug',
        'name',
        'description',
        'subject',
        'body',
        'lang',
        'is_default',
        'module',
    ];

    protected $validationRules = [
        'name'        => 'required|min_length[1]|max_length[100]',
        'slug'        => 'required|alpha_dash|max_length[100]',
        'description' => 'required|max_length[255]',
        'subject'     => 'required|max_length[255]',
        'body'        => 'required',
        'lang'        => 'permit_empty|alpha|max_length[2]',
        'is_default'  => 'permit_empty|in_list[0,1]',
        'module'      => 'permit_empty|max_length[50]',
    ];

    /**
     * Returns templates for a slug keyed by language.
     *
     * @return array<string|null, array>
     */
    public function getTemplatesBySlug(string $slug): array
    {
        $rows = $this->where('slug', $slug)->findAll();
        $out = [];
        foreach ($rows as $row) {
            $out[$row['lang'] ?? null] = $row;
        }
        return $out;
    }

    public function isDefault(int $id): bool
    {
        $row = $this->select('is_default')->find($id);
        return ! empty($row) && (int) $row['is_default'] === 1;
    }

    public function deleteIfNotDefault(int $id): bool
    {
        if ($this->isDefault($id)) {
            return false;
        }
        return (bool) $this->delete($id);
    }
}
