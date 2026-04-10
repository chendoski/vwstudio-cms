<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Legacy PyroCMS Variables table.
 *
 * Table: default_variables
 */
class VariableModel extends Model
{
    protected $table            = 'default_variables';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['name', 'data'];
    protected $useTimestamps    = false;
}
