<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class InvoceDetails extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'invoice_no' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'project_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => false,
            ],
            'project_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'invoice_date' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'billing_address' => [
                'type'       => 'VARCHAR',
                'constraint' => 250,
                'null'       => false,
            ],
            'contact_phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => false,
            ],
            'contact_email' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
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

        $this->forge->addPrimaryKey('invoice_no');
        $this->forge->createTable('invoice_details', true);
    }

    public function down()
    {
        $this->forge->dropTable('invoice_details', true);
        $this->forge->dropTable('InvoceDetails', true);
    }
}
