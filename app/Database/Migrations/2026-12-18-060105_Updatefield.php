<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Updatefield extends Migration
{
    public function up()
    {
        $fields = [

            's_no' => [
                'type' => 'INT',
                'null' => false,
            ],
        ];

        $this->forge->addColumn('invocedetails', $fields);
    }

    public function down()
    {
        //
    }
}
