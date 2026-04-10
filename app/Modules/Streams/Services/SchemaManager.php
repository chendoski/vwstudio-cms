<?php

namespace App\Modules\Streams\Services;

use Config\Database;

class SchemaManager
{
    private string $prefix = 'streams_';

    public function streamTable(string $streamSlug): string
    {
        return $this->prefix . $streamSlug;
    }

    public function createStreamTable(string $streamSlug): void
    {
        $db = Database::connect();
        $forge = Database::forge();
        $table = $this->streamTable($streamSlug);

        if ($db->tableExists($table)) {
            return;
        }

        $forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $forge->addKey('id', true);
        $forge->addKey('created_at');
        $forge->createTable($table, true);
    }

    /**
     * Add columns to a stream table.
     * $columns format matches CI4 Forge column definition array.
     */
    public function addColumns(string $streamSlug, array $columns): void
    {
        $forge = Database::forge();
        $table = $this->streamTable($streamSlug);
        $forge->addColumn($table, $columns);
    }
}
