<?php

namespace App\Models;

use CodeIgniter\Model;

class CmsFileModel extends Model
{
    protected $table         = 'cms_files';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'folder_id', 'stored_name', 'original_name', 'extension', 'mime', 'size',
        'title', 'alt', 'caption', 'is_public', 'sort_order', 'created_at', 'updated_at',
    ];

    public function inFolder(?int $folderId): array
    {
        return $this->where('folder_id', $folderId)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    public function search(string $q, int $limit = 50): array
    {
        $q = trim($q);
        if ($q === '') return [];
        return $this->groupStart()
                ->like('original_name', $q)
                ->orLike('title', $q)
                ->orLike('alt', $q)
            ->groupEnd()
            ->orderBy('id', 'DESC')
            ->findAll($limit);
    }
}
