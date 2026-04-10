<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFormsModuleTables extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists($this->db->prefixTable('forms'))) {
            $this->forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 10,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'name' => ['type' => 'VARCHAR', 'constraint' => 255],
                'slug' => ['type' => 'VARCHAR', 'constraint' => 120],
                'description' => ['type' => 'TEXT', 'null' => true],
                'success_message' => ['type' => 'TEXT', 'null' => true],
                'submit_label' => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'Submit'],
                'theme_view' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'settings_json' => ['type' => 'LONGTEXT', 'null' => true],
                'is_active' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('slug');
            $this->forge->createTable('forms');
        }

        if (! $this->db->tableExists($this->db->prefixTable('form_fields'))) {
            $this->forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 10,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'form_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
                'label' => ['type' => 'VARCHAR', 'constraint' => 255],
                'slug' => ['type' => 'VARCHAR', 'constraint' => 120],
                'type' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'text'],
                'placeholder' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'help_text' => ['type' => 'TEXT', 'null' => true],
                'options_json' => ['type' => 'LONGTEXT', 'null' => true],
                'validation_rules' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'default_value' => ['type' => 'TEXT', 'null' => true],
                'width' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'col-md-12'],
                'sort_order' => ['type' => 'INT', 'constraint' => 10, 'default' => 0],
                'is_required' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'is_enabled' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('form_id');
            $this->forge->addKey(['form_id', 'slug']);
            $this->forge->createTable('form_fields');
        }
    }

    public function down()
    {
        $this->forge->dropTable('form_fields', true);
        $this->forge->dropTable('forms', true);
    }
}
