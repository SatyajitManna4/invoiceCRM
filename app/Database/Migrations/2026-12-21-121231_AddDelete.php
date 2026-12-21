<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDelete extends Migration
{
    public function up()
    {
        $field = [
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null,
            ],
        ];

        $this->forge->addColumn('invoice_details', $field);
    }

    public function down()
    {
        //
    }
}
