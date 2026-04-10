<?php

namespace App\Modules\Pages\Models;

use CodeIgniter\Model;

class PageTypeModel extends Model
{
    protected $table      = 'page_types'; // DBPrefix => default_page_types
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'title','slug','description','stream_id','ordering_count',
        'body','css','js','theme_layout',
        'meta_title','meta_description','meta_keywords','meta_robots_no_index','meta_robots_no_follow',
        'updated_on','created_on',
        'content_label','title_label',
    ];
}
