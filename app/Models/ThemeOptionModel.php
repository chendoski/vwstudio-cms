<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Legacy PyroCMS Theme Options table.
 *
 * Table: default_theme_options
 */
class ThemeOptionModel extends Model
{
    protected $table            = 'default_theme_options';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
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
        'theme',
    ];
}
