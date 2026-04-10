<?php

namespace App\Database\Migrations;

use App\Modules\Streams\Services\SchemaManager;
use CodeIgniter\Database\Migration;

class CreateFormSubmissionsStream extends Migration
{
    private string $streamSlug = 'form_submissions';
    private string $streamNamespace = 'forms';

    public function up()
    {
        $streamTable = $this->db->prefixTable('data_streams');
        $existing = $this->db->table($streamTable)
            ->where('stream_slug', $this->streamSlug)
            ->where('stream_namespace', $this->streamNamespace)
            ->get()
            ->getRowArray();

        if (! $existing) {
            $this->db->table('data_streams')->insert([
                'stream_name'      => 'Form Submissions',
                'stream_slug'      => $this->streamSlug,
                'stream_namespace' => $this->streamNamespace,
                'stream_prefix'    => null,
                'about'            => 'Stores front-end form submissions for contact, quote, newsletter, and custom forms.',
                'view_options'     => serialize([]),
                'title_column'     => 'name',
                'sorting'          => 'title',
                'permissions'      => null,
                'is_hidden'        => 'no',
                'menu_path'        => 'content/forms/submissions',
            ]);
        }

        $schema = new SchemaManager();
        $schema->createStreamTable($this->streamSlug);

        $table = $schema->streamTable($this->streamSlug);
        $columns = [
            'form_key' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'form_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'company' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'subject' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'message' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'page_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'referer_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'ip_address' => [
                'type'       => 'VARCHAR',
                'constraint' => 45,
                'null'       => true,
            ],
            'user_agent' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'submitted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'new',
            ],
            'is_read' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ];

        foreach ($columns as $column => $definition) {
            if (! $this->db->fieldExists($column, $table)) {
                $this->forge->addColumn($table, [$column => $definition]);
            }
        }

        foreach (['submitted_at', 'status', 'is_read', 'email', 'form_key'] as $indexColumn) {
            $indexName = $table . '_' . $indexColumn . '_idx';
            try {
                $this->db->query('CREATE INDEX ' . $indexName . ' ON ' . $this->db->protectIdentifiers($table) . ' (' . $this->db->protectIdentifiers($indexColumn) . ')');
            } catch (\Throwable $e) {
                // Ignore duplicate index errors to keep migration idempotent.
            }
        }
    }

    public function down()
    {
        $schema = new SchemaManager();
        $table = $schema->streamTable($this->streamSlug);

        if ($this->db->tableExists($table)) {
            $this->forge->dropTable($table, true);
        }

        $stream = $this->db->table('data_streams')
            ->where('stream_slug', $this->streamSlug)
            ->where('stream_namespace', $this->streamNamespace)
            ->get()
            ->getRowArray();

        if ($stream) {
            $streamId = (int) $stream['id'];
            $fieldIds = array_map(
                static fn(array $row): int => (int) $row['field_id'],
                $this->db->table('data_field_assignments')->select('field_id')->where('stream_id', $streamId)->get()->getResultArray()
            );

            $this->db->table('data_field_assignments')->where('stream_id', $streamId)->delete();
            if ($fieldIds !== []) {
                $this->db->table('data_fields')->whereIn('id', $fieldIds)->where('field_namespace', $this->streamNamespace)->delete();
            }
            $this->db->table('data_streams')->where('id', $streamId)->delete();
        }
    }
}
