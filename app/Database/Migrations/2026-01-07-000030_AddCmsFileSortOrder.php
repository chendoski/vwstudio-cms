<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCmsFileSortOrder extends Migration
{
    public function up()
    {
        $table = $this->db->prefixTable('cms_files');
        if (! $this->db->tableExists($table)) {
            return;
        }

        // Add sort_order if missing
        $fields = $this->db->getFieldNames($table);
        if (! in_array('sort_order', $fields, true)) {
            $this->forge->addColumn('cms_files', [
                'sort_order' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => false,
                    'default' => 0,
                    'after' => 'is_public',
                ],
            ]);

            // Backfill a stable order for existing rows
            $this->db->query('UPDATE ' . $table . ' SET sort_order = id WHERE sort_order = 0');
        }

        // Helpful index for folder ordering
        // (MySQL will ignore if already exists)
        try {
            $this->db->query('CREATE INDEX idx_cms_files_folder_sort ON ' . $table . ' (folder_id, sort_order)');
        } catch (\Throwable $e) {
            // ignore
        }
    }

    public function down()
    {
        $table = $this->db->prefixTable('cms_files');
        if (! $this->db->tableExists($table)) {
            return;
        }

        $fields = $this->db->getFieldNames($table);
        if (in_array('sort_order', $fields, true)) {
            $this->forge->dropColumn('cms_files', 'sort_order');
        }

        try {
            $this->db->query('DROP INDEX idx_cms_files_folder_sort ON ' . $table);
        } catch (\Throwable $e) {
            // ignore
        }
    }
}
