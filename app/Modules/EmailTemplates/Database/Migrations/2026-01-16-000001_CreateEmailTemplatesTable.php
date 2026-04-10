<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmailTemplatesTable extends Migration
{
    public function up(): void
    {
        // Preserve legacy PyroCMS 2.3.4 schema 1:1
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 100],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255],
            'subject' => ['type' => 'VARCHAR', 'constraint' => 255],
            'body' => ['type' => 'TEXT'],
            'lang' => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
            'is_default' => ['type' => 'INT', 'constraint' => 1, 'default' => 0],
            'module' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => ''],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['slug', 'lang'], 'slug_lang');
        $this->forge->createTable('email_templates', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('email_templates', true);
    }
}
