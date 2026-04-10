<?php

namespace App\Modules\Streams\Models;

use CodeIgniter\Model;

/**
 * Legacy-compatible Field Assignments model.
 *
 * With DBPrefix=default_ this targets `default_data_field_assignments`.
 */
class AssignmentModel extends Model
{
    protected $table = 'data_field_assignments';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'sort_order',
        'stream_id',
        'field_id',
        'is_required',
        'is_unique',
        'instructions',
        'field_name',
    ];
}
