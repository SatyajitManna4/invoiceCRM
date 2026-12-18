<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Servicedata extends Migration
{
    public function up()
    {
        $this->forge->addField([

            's_no' => [
                'type' => 'INT',
                'auto_increment' => true,
                'null' => false,
            ],

            'desof_service' => [
                'type' => 'VARCHAR',
                'constraint' => '300',
                'null' => false,
            ],

            'amount' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => false
            ]
        ]);

        $this->forge->addPrimaryKey('s_no');



        $this->forge->createTable('servicedata');
    }

    public function down()
    {
        //
    }
}
