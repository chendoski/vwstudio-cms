<?php

namespace App\Modules\Streams\Models;

use CodeIgniter\Model;

/**
 * Legacy-compatible Fields model.
 *
 * With DBPrefix=default_ this targets `default_data_fields` from the legacy SQL.
 */
class FieldModel extends Model
{
    protected $table = 'data_fields';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'field_name',
        'field_slug',
        'field_namespace',
        'field_type',
        'field_data',
        'view_options',
        'is_locked',
    ];
}
