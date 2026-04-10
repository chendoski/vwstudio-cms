<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDefaultBlogMeta extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('default_blog_meta')) {
            $this->forge->addField([
                'blog_id' => ['type' => 'INT', 'unsigned' => true],
                'data'    => ['type' => 'LONGTEXT', 'null' => true], // JSON
                'updated' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('blog_id', true);
            $this->forge->createTable('default_blog_meta', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('default_blog_meta', true);
    }
}
