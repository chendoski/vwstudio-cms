<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Legacy PyroCMS Pages table (used by Sitemap).
 *
 * Table: default_pages
 */
class PageModel extends Model
{
    protected $table            = 'default_pages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'slug','class','title','uri','parent_id','type_id','entry_id',
        'css','js','meta_title','meta_keywords','meta_robots_no_index','meta_robots_no_follow',
        'meta_description','rss_enabled','comments_enabled','status','created_on','updated_on',
        'restricted_to','is_home','strict_uri','order',
    ];
    protected $useTimestamps = false;
}
