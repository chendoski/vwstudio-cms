<?php

namespace App\Models;

use CodeIgniter\Model;

class StreamModel extends Model
{
    protected $table      = 'data_streams';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'stream_name',
        'stream_slug',
        'stream_namespace',
        'about',
        'prefix',
        'view_options',
        'title_column',
        'created_on',
        'updated_on',
    ];

    protected $returnType = 'array';
    public $timestamps   = false;

    /**
     * Pyro convenience helper
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->where('stream_slug', $slug)->first();
    }

    public function forNamespace(string $namespace): array
    {
        return $this->where('stream_namespace', $namespace)
            ->orderBy('stream_name', 'ASC')
            ->findAll();
    }

}
