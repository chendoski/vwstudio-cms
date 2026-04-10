<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCmsFiles extends Migration
{
    public function up()
    {
        // Folders
        if (! $this->db->tableExists($this->db->prefixTable('cms_file_folders'))) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'parent_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'name' => ['type' => 'VARCHAR', 'constraint' => 150],
                'slug' => ['type' => 'VARCHAR', 'constraint' => 150],
                // path like: "images/products"
                'path' => ['type' => 'VARCHAR', 'constraint' => 500, 'default' => ''],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('parent_id');
            $this->forge->addUniqueKey('path');
            $this->forge->createTable('cms_file_folders', true);
        }

        // Files
        if (! $this->db->tableExists($this->db->prefixTable('cms_files'))) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'folder_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'stored_name' => ['type' => 'VARCHAR', 'constraint' => 255],
                'original_name' => ['type' => 'VARCHAR', 'constraint' => 255],
                'extension' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => ''],
                'mime' => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => ''],
                'size' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],

                'title' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
                'alt' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
                'caption' => ['type' => 'TEXT', 'null' => true],

                'is_public' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('folder_id');
            $this->forge->addKey('original_name');
            $this->forge->createTable('cms_files', true);
        }

        // Ensure root folder exists
        $folders = $this->db->table('cms_file_folders');
        $exists = $folders->where('path', '')->countAllResults() > 0;
        if (! $exists) {
            $folders->insert([
                'parent_id' => null,
                'name' => 'Uploads',
                'slug' => 'uploads',
                'path' => '',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('cms_files', true);
        $this->forge->dropTable('cms_file_folders', true);
    }
}
