<?php

namespace App\Modules\Navigation\Models;

use CodeIgniter\Model;

class NavigationLinkModel extends Model
{
    protected $table = 'default_navigation_links';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title','parent','link_type','page_id','module_name',
        'url','uri','navigation_group_id','position',
        'target','restricted_to','class'
    ];
}
