<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Servicedata extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'service_no' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'invoice_no' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'service_description' => [
                'type'       => 'VARCHAR',
                'constraint' => 300,
                'null'       => false,
            ],
            'service_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => false,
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

        $this->forge->addPrimaryKey('service_no');
        $this->forge->addForeignKey('invoice_no', 'invoice_details', 'invoice_no', 'CASCADE', 'CASCADE');
        $this->forge->createTable('invoice_services', true);
    }

    public function down()
    {
        $this->forge->dropTable('invoice_services', true);
        $this->forge->dropTable('servicedata', true);
    }
}
