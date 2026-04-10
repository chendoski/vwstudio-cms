<?php

namespace App\Modules\Streams\Models;

use CodeIgniter\Model;

/**
 * Legacy-compatible Streams model.
 *
 * With DBPrefix=default_ this targets `default_data_streams` from the legacy SQL.
 */
class StreamModel extends Model
{
    protected $table = 'data_streams';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;

    // Legacy columns
    protected $allowedFields = [
        'stream_name',
        'stream_slug',
        'stream_namespace',
        'stream_prefix',
        'about',
        'view_options',
        'title_column',
        'sorting',
        'permissions',
        'is_hidden',
        'menu_path',
    ];
}
