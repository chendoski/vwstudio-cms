<?php

namespace App\Models;

use CodeIgniter\Model;

class CmsFileFolderModel extends Model
{
    protected $table            = 'cms_file_folders';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['parent_id', 'name', 'slug', 'path', 'created_at', 'updated_at'];

    public function byId(int $id): ?array
    {
        $row = $this->find($id);
        return $row ?: null;
    }

    public function childrenOf(?int $parentId): array
    {
        return $this->where('parent_id', $parentId)->orderBy('name', 'ASC')->findAll();
    }

    public function buildTree(?int $parentId = null): array
    {
        $children = $this->childrenOf($parentId);
        foreach ($children as &$c) {
            $c['children'] = $this->buildTree((int) $c['id']);
        }
        return $children;
    }

    public function folderPath(array $folder): string
    {
        $p = trim((string)($folder['path'] ?? ''), '/');
        return $p === '' ? '' : $p;
    }
}
