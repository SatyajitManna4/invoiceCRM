<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameServiceIdToServiceNo extends Migration
{
    public function up()
    {
        if (
            $this->db->tableExists('invoice_services')
            && $this->db->fieldExists('service_id', 'invoice_services')
            && ! $this->db->fieldExists('service_no', 'invoice_services')
        ) {
            $this->forge->modifyColumn('invoice_services', [
                'service_id' => [
                    'name'           => 'service_no',
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
            ]);
        }
    }

    public function down()
    {
        if (
            $this->db->tableExists('invoice_services')
            && $this->db->fieldExists('service_no', 'invoice_services')
            && ! $this->db->fieldExists('service_id', 'invoice_services')
        ) {
            $this->forge->modifyColumn('invoice_services', [
                'service_no' => [
                    'name'           => 'service_id',
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
            ]);
        }
    }
}
