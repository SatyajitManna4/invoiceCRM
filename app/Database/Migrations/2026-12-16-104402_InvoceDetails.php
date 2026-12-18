<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class InvoceDetails extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'invoice_no' => [
                'type' => 'INT',
                'auto_increment' => true

            ],

            'project_name' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => false

            ],

            'project_code' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => false
            ],

            'invoice_date' => [
                'type' => 'DATE',
                'null' => false
            ],

            'address' => [
                'type' => 'VARCHAR',
                'constraint' => 250,
                'null' => false
            ],
            'phone' => [
                'type' => 'INT',
                'constraint' => 20,
                'null' => false
            ],

            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => false
            ],

        ]);

        $this->forge->addPrimaryKey('invoice_no');

        $this->forge->addForeignKey('s_no', 'servicedata', 's_no');


        $this->forge->createTable('InvoceDetails');



    }

    public function down()
    {
        //
    }
}
