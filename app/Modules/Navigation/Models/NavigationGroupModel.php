<?php

namespace App\Modules\Navigation\Models;

use CodeIgniter\Model;

class NavigationGroupModel extends Model
{
    protected $table = 'default_navigation_groups';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'abbrev'];
}
