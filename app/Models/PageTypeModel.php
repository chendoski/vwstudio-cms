<?php

namespace App\Models;

use CodeIgniter\Model;

class PageTypeModel extends Model
{
    protected $table      = 'page_types';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title',
        'slug',
        'description',
        'stream_id',
        'theme_layout',
        'body',
        'css',
        'js',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_robots_no_index',
        'meta_robots_no_follow',
        'theme_layout',
    ];

    public $timestamps = false;

    public function getWithStream(): array
    {
        return $this->select('page_types.*, data_streams.stream_slug')
            ->join('data_streams', 'data_streams.id = page_types.stream_id', 'left')
            ->orderBy('page_types.title', 'ASC')
            ->findAll();
    }
}
