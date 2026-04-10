<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStreamsMetadata extends Migration
{
    public function up()
    {
        // If we are running with the legacy PyroCMS schema (DBPrefix=default_),
        // then the ImportLegacySchema migration creates the Streams tables with
        // legacy column names (stream_name, stream_slug, about, etc.).
        // Creating the CI-style metadata tables here would conflict and cause
        // runtime errors (e.g. inserting created_at into legacy tables).
        $db = \Config\Database::connect();
        if ($db->getPrefix() === 'default_') {
            return;
        }

        // data_streams
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 150],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('data_streams', true);

        // data_fields
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 150],
            'type' => ['type' => 'VARCHAR', 'constraint' => 80],
            'config' => ['type' => 'JSON', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('data_fields', true);

        // data_field_assignments
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'stream_slug' => ['type' => 'VARCHAR', 'constraint' => 150],
            'field_slug' => ['type' => 'VARCHAR', 'constraint' => 150],
            'field_label' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'required' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'unique' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'sort_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'instructions' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['stream_slug', 'field_slug']);
        $this->forge->createTable('data_field_assignments', true);
    }

    public function down()
    {
        $db = \Config\Database::connect();
        if ($db->getPrefix() === 'default_') {
            return;
        }

        $this->forge->dropTable('data_field_assignments', true);
        $this->forge->dropTable('data_fields', true);
        $this->forge->dropTable('data_streams', true);
    }
}
