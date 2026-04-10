<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterBlogMetaForJson extends Migration
{
    public function up()
    {
        $db = db_connect();

        // If your environment uses DBPrefix, ensure this matches the real table name being used.
        $table = 'blog_meta';

        if (! $db->tableExists($table)) {
            // If it somehow doesn't exist, create it in the shape Blog.php expects.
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
            $this->forge->addKey('blog_id');
            $this->forge->createTable($table, true);

            return;
        }

        // Add missing columns that Blog.php uses.
        $fieldsToAdd = [];

        if (! $db->fieldExists('blog_id', $table)) {
            $fieldsToAdd['blog_id'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id',
            ];
        }

        if (! $db->fieldExists('data', $table)) {
            $fieldsToAdd['data'] = [
                'type' => 'LONGTEXT',
                'null' => true,
            ];
        }

        if (! $db->fieldExists('updated', $table)) {
            $fieldsToAdd['updated'] = [
                'type' => 'DATETIME',
                'null' => true,
            ];
        }

        if (! empty($fieldsToAdd)) {
            $this->forge->addColumn($table, $fieldsToAdd);
        }

        // Optional: backfill JSON "data" from older columns if they exist.
        $hasMetaTitle = $db->fieldExists('meta_title', $table);
        $hasMetaDesc  = $db->fieldExists('meta_description', $table);
        $hasEntryId   = $db->fieldExists('entry_id', $table);

        if ($hasEntryId && $db->fieldExists('blog_id', $table)) {
            // Copy entry_id -> blog_id when blog_id is null
            $db->query("UPDATE {$table} SET blog_id = entry_id WHERE blog_id IS NULL AND entry_id IS NOT NULL");
        }

        if ($db->fieldExists('data', $table) && ($hasMetaTitle || $hasMetaDesc)) {
            // If data is empty, build a minimal JSON object from existing columns
            // (MySQL JSON functions vary, so do a simple PHP-ish approach is harder here;
            // we'll do a best-effort SQL string build.)
            $titleExpr = $hasMetaTitle ? "meta_title" : "''";
            $descExpr  = $hasMetaDesc ? "meta_description" : "''";

            $db->query("
                UPDATE {$table}
                SET data = CONCAT(
                    '{\"meta_title\":',  JSON_QUOTE(COALESCE({$titleExpr}, '')),
                    ',\"meta_description\":', JSON_QUOTE(COALESCE({$descExpr}, '')),
                    '}'
                )
                WHERE (data IS NULL OR data = '' OR data = 'null')
            ");
        }

        // Optional: make blog_id NOT NULL once populated
        // $this->forge->modifyColumn($table, ['blog_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>false]]);
    }

    public function down()
    {
        // Down migrations here are tricky because we don't want to drop data.
        // Keep it non-destructive.
    }
}
