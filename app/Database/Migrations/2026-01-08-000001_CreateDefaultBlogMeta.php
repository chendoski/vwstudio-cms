<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDefaultBlogMeta extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('default_blog_meta')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'blog_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'data' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],
            'updated' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('blog_id', true); // index
        $this->forge->addUniqueKey('blog_id'); // one row per post
        $this->forge->createTable('default_blog_meta', true);
    }

    public function down()
    {
        $this->forge->dropTable('default_blog_meta', true);
    }
}
