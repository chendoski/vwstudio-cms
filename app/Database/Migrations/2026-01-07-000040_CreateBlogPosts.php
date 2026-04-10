<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBlogPosts extends Migration
{
    public function up()
    {
        $streamsTable = $this->db->prefixTable('data_streams');
        $fieldsTable  = $this->db->prefixTable('data_fields');
        $assignTable  = $this->db->prefixTable('data_field_assignments');

        // 1) Ensure stream exists
        $stream = $this->db->table($streamsTable)->where('stream_slug', 'blog')->get()->getRowArray();
        if (! $stream) {
            $nowUnix = time();
            $nowDt   = date('Y-m-d H:i:s');

            $data = [
                'stream_name' => 'Blog Posts',
                'stream_slug' => 'blog',
                'about'       => 'Blog posts stream',

                // timestamps (filtered to existing cols)
                'created'     => $nowUnix,
                'updated'     => $nowUnix,
                'created_at'  => $nowDt,
                'updated_at'  => $nowDt,
            ];

            $data = $this->filterToExistingColumns($streamsTable, $data);
            $this->db->table($streamsTable)->insert($data);

            $stream = $this->db->table($streamsTable)->where('stream_slug', 'blog')->get()->getRowArray();
        }

        $streamId = (int) ($stream['id'] ?? 0);

        // 2) Ensure fields exist
        $titleFieldId   = $this->ensureField($fieldsTable, 'title', 'text', 'Title');
        $slugFieldId    = $this->ensureField($fieldsTable, 'slug', 'slug', 'Slug');
        $statusFieldId  = $this->ensureField($fieldsTable, 'status', 'choice', 'Status', [
            'choices' => ['draft' => 'Draft', 'live' => 'Live'],
            'default' => 'draft',
        ]);
        $contentFieldId = $this->ensureField($fieldsTable, 'content', 'wysiwyg', 'Content', [
            'editor' => 'tinymce',
        ]);

        // 3) Ensure assignments exist
        if ($streamId > 0 && $this->db->tableExists($assignTable)) {
            $this->ensureAssignment($assignTable, $streamId, $titleFieldId, 1, true);
            $this->ensureAssignment($assignTable, $streamId, $slugFieldId, 2, true);
            $this->ensureAssignment($assignTable, $streamId, $statusFieldId, 3, true);
            $this->ensureAssignment($assignTable, $streamId, $contentFieldId, 4, false);
        }

        // 4) Ensure entries table exists (unprefixed, Pyro-style)
        $entriesTable = 'streams_blog';
        if (! $this->db->tableExists($entriesTable)) {
            $forge = \Config\Database::forge();

            $forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'title' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'slug' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'draft',
                ],
                'content' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $forge->addKey('id', true);
            $forge->addKey('slug', false, true);
            $forge->createTable($entriesTable, true);
        }
    }

    public function down()
    {
        // non-destructive
    }

    private function ensureField(string $fieldsTable, string $slug, string $type, string $name, array $config = []): int
    {
        $row = $this->db->table($fieldsTable)->where('field_slug', $slug)->get()->getRowArray();
        if ($row) {
            return (int) $row['id'];
        }

        $serialized = serialize($config);

        $data = [
            'field_name'      => $name,
            'field_slug'      => $slug,
            'field_namespace' => null,
            'field_type'      => $type,

            // config columns across variants (filtered)
            'field_data' => $serialized,
            'data'       => $serialized,
            'settings'   => $serialized,

            // common
            'is_locked' => 'no',
        ];

        $data = $this->filterToExistingColumns($fieldsTable, $data);

        $this->db->table($fieldsTable)->insert($data);

        $row = $this->db->table($fieldsTable)->where('field_slug', $slug)->get()->getRowArray();
        return (int) ($row['id'] ?? 0);
    }

    private function ensureAssignment(string $assignTable, int $streamId, int $fieldId, int $sortOrder, bool $required): void
    {
        if ($fieldId <= 0) return;

        $existing = $this->db->table($assignTable)
            ->where('stream_id', $streamId)
            ->where('field_id', $fieldId)
            ->get()->getRowArray();

        if ($existing) return;

        $data = [
            'stream_id'    => $streamId,
            'field_id'     => $fieldId,
            'sort_order'   => $sortOrder,
            'is_required'  => $required ? 'yes' : 'no',

            // optional/common variants (filtered)
            'is_unique'     => 'no',
            'is_locked'     => 'no',
            'instructions'  => null,
            'field_slug'    => null,
        ];

        $data = $this->filterToExistingColumns($assignTable, $data);

        $this->db->table($assignTable)->insert($data);
    }

    private function filterToExistingColumns(string $table, array $data): array
    {
        try {
            $cols = $this->db->getFieldNames($table);
            if (! is_array($cols) || empty($cols)) return $data;
            return array_intersect_key($data, array_flip($cols));
        } catch (\Throwable $e) {
            return $data;
        }
    }
}
