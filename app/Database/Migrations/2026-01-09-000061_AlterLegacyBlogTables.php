<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterLegacyBlogTables extends Migration
{
    public function up()
    {
        // 1) Widen default_blog.keywords for comma-separated tags
        // Original: VARCHAR(32) NOT NULL DEFAULT ''
        // New: TEXT NULL (safe; preserves existing values)
        if ($this->db->tableExists('default_blog') && $this->db->fieldExists('keywords', 'default_blog')) {
            // Only run if not already TEXT
            $field = $this->db->query("SHOW COLUMNS FROM `default_blog` LIKE 'keywords'")->getRowArray();
            $type  = strtolower((string)($field['Type'] ?? ''));

            if ($type !== '' && strpos($type, 'text') === false) {
                $this->db->query("ALTER TABLE `default_blog` MODIFY `keywords` TEXT NULL");
            }
        }

        // 2) Add ordering_count to categories for drag-and-drop sorting
        if ($this->db->tableExists('default_blog_categories') && ! $this->db->fieldExists('ordering_count', 'default_blog_categories')) {
            $this->db->query("ALTER TABLE `default_blog_categories` ADD `ordering_count` INT NULL");
        }
    }

    public function down()
    {
        // Rolling back data-structure changes is risky (may truncate tags).
        // We'll only remove the ordering_count column if it exists.
        if ($this->db->tableExists('default_blog_categories') && $this->db->fieldExists('ordering_count', 'default_blog_categories')) {
            $this->db->query("ALTER TABLE `default_blog_categories` DROP COLUMN `ordering_count`");
        }

        // We won't shrink keywords back to VARCHAR(32) to avoid data loss.
    }
}
