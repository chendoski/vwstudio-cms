<?php

namespace App\Models;

use CodeIgniter\Model;

class BlogCategoryModel extends Model
{
    protected $table      = 'default_blog_categories';
    protected $primaryKey = 'id';

    protected $returnType = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = ['slug', 'title', 'ordering_count'];
}
