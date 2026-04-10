<?php

namespace App\Models;

use CodeIgniter\Model;

class BlogPostModel extends Model
{
    protected $table      = 'default_blog';
    protected $primaryKey = 'id';

    protected $returnType = 'array';
    protected $useTimestamps = false; // legacy fields handle time

    protected $allowedFields = [
        'created', 'updated', 'created_by', 'ordering_count',
        'intro', 'title', 'slug', 'category_id',
        'body', 'parsed', 'keywords',
        'author_id', 'created_on', 'updated_on',
        'comments_enabled', 'status', 'type',
        'preview_hash', 'blog_image'
    ];
}
