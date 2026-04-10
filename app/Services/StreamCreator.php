<?php

namespace App\Services;

use App\Models\StreamModel;
use CodeIgniter\Database\BaseConnection;

class StreamCreator
{
    protected BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function createPageTypeStream(string $pageTypeSlug, string $pageTypeTitle): int
    {
        $streamSlug = 'pages_' . $pageTypeSlug;

        // 1. Create stream record
        $streamModel = new StreamModel();
        $streamId = $streamModel->insert([
            'stream_name'      => $pageTypeTitle,
            'stream_slug'      => $streamSlug,
            'stream_namespace' => 'pages',
            'about'            => 'Auto-created page type stream'
        ], true);

        // 2. Create entry table
        $table = $this->db->getPrefix() . $streamSlug;

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `$table` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `created` DATETIME NULL,
                `updated` DATETIME NULL,
                `created_by` INT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        // 3. Assign default fields
        $this->assignDefaultFields($streamId);

        return $streamId;
    }

    protected function assignDefaultFields(int $streamId): void
    {
        $fields = [
            [
                'name'       => 'Title',
                'slug'       => 'title',
                'type'       => 'text',
                'required'   => 1,
                'unique'     => 0,
            ],
            [
                'name'       => 'Slug',
                'slug'       => 'slug',
                'type'       => 'slug',
                'required'   => 1,
                'unique'     => 1,
            ],
            [
                'name'       => 'Body',
                'slug'       => 'body',
                'type'       => 'textarea',
                'required'   => 0,
                'unique'     => 0,
            ],
        ];

        foreach ($fields as $order => $field) {
            // Insert field if not exists
            $fieldRow = $this->db->table('data_fields')
                ->where('field_slug', $field['slug'])
                ->get()
                ->getRowArray();

            if (!$fieldRow) {
                $this->db->table('data_fields')->insert([
                    'field_name'   => $field['name'],
                    'field_slug'   => $field['slug'],
                    'field_type'   => $field['type'],
                    'is_locked' => 1,
                ]);

                $fieldId = $this->db->insertID();
            } else {
                $fieldId = $fieldRow['id'];
            }

            // Assign field to stream
            $this->db->table('data_field_assignments')->insert([
                'stream_id'  => $streamId,
                'field_id'   => $fieldId,
                'is_required'   => $field['required'],
                'is_unique'     => $field['unique'],
                'sort_order' => $order + 1,
            ]);
        }
    }
}
