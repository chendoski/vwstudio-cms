<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePageViewsTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists($this->db->prefixTable('page_views'))) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'constraint' => 20,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'page_id' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'default' => 0,
            ],
            'uri' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'referrer' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
            ],
            'ip_address' => [
                'type' => 'VARCHAR',
                'constraint' => 45,
                'null' => true,
            ],
            'user_agent' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'viewed_at' => [
                'type' => 'DATETIME',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('page_id');
        $this->forge->addKey('uri');
        $this->forge->addKey('viewed_at');
        $this->forge->createTable('page_views', true);
    }

    public function down()
    {
        $this->forge->dropTable('page_views', true);
    }
}
