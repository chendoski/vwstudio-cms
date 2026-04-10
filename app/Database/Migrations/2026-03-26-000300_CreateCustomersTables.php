<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCustomersTables extends Migration
{
    public function up()
    {
        /*
        |--------------------------------------------------------------------------
        | Customers
        |--------------------------------------------------------------------------
        */
        if (! $this->db->tableExists('customers')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 10,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'phone' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                ],
                'company' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'first_seen_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'last_seen_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->createTable('customers', true);
        }

        /*
        |--------------------------------------------------------------------------
        | Customer Emails (1:N relationship)
        |--------------------------------------------------------------------------
        */
        if (! $this->db->tableExists('customer_emails')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 10,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'customer_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'email' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'is_primary' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->addKey('customer_id');
            $this->forge->addUniqueKey('email'); // prevents duplicates across customers
            $this->forge->createTable('customer_emails', true);
        }

        /*
        |--------------------------------------------------------------------------
        | Add customer_id to submissions
        |--------------------------------------------------------------------------
        */
        if ($this->db->tableExists('streams_form_submissions')) {
            $fields = $this->db->getFieldData('streams_form_submissions');
            $exists = array_filter($fields, fn($f) => $f->name === 'customer_id');

            if (empty($exists)) {
                $this->forge->addColumn('streams_form_submissions', [
                    'customer_id' => [
                        'type'       => 'INT',
                        'constraint' => 10,
                        'unsigned'   => true,
                        'null'       => true,
                        'after'      => 'id',
                    ],
                ]);
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('customer_emails', true);
        $this->forge->dropTable('customers', true);

        if ($this->db->tableExists('streams_form_submissions')) {
            $this->forge->dropColumn('streams_form_submissions', 'customer_id');
        }
    }
}