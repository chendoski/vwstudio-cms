<?php

namespace App\Modules\Pages\Models;

use CodeIgniter\Model;

class PageModel extends Model
{
    protected $table      = 'pages'; // uses DBPrefix (legacy: default_pages)
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'slug','class','title','uri','parent_id','type_id','entry_id',
        'css','js',
        'meta_title','meta_keywords','meta_robots_no_index','meta_robots_no_follow','meta_description',
        'rss_enabled','comments_enabled',
        'status','created_on','updated_on',
        'restricted_to','is_home','strict_uri','order',
    ];

    public function ordered(): self
    {
        return $this->orderBy('parent_id', 'ASC')->orderBy('`order`', 'ASC')->orderBy('id', 'ASC');
    }

    public function live(): self
    {
        return $this->where('status', 'live');
    }
}
