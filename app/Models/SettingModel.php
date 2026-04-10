<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Legacy PyroCMS settings table.
 *
 * Table: default_settings
 * PK: slug
 */
class SettingModel extends Model
{
    protected $table            = 'default_settings';
    protected $primaryKey       = 'slug';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'slug',
        'title',
        'description',
        'type',
        'default',
        'value',
        'options',
        'is_required',
        'is_gui',
        'module',
        'order',
    ];
}
