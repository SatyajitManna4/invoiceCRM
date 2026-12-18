<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Updatefield extends Migration
{
    public function up()
    {
        // Fresh migrations already create invoice_details and invoice_services cleanly.
        if ($this->db->tableExists('invoice_details') && $this->db->tableExists('invoice_services')) {
            return;
        }

        // Upgrade legacy tables if the earlier migrations had already run.
        if (($this->db->tableExists('InvoceDetails') || $this->db->tableExists('invocedetails')) && ! $this->db->tableExists('invoice_details')) {
            $oldInvoiceTable = $this->db->tableExists('InvoceDetails') ? 'InvoceDetails' : 'invocedetails';

            if ($this->db->fieldExists('s_no', $oldInvoiceTable)) {
                $this->forge->dropColumn($oldInvoiceTable, 's_no');
            }

            $this->forge->renameTable($oldInvoiceTable, 'invoice_details');

            $this->forge->modifyColumn('invoice_details', [
                'invoice_no' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'address' => [
                    'name'       => 'billing_address',
                    'type'       => 'VARCHAR',
                    'constraint' => 250,
                    'null'       => false,
                ],
                'phone' => [
                    'name'       => 'contact_phone',
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => false,
                ],
                'email' => [
                    'name'       => 'contact_email',
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => false,
                ],
            ]);

            if (! $this->db->fieldExists('created_at', 'invoice_details')) {
                $this->forge->addColumn('invoice_details', [
                    'created_at' => ['type' => 'DATETIME', 'null' => true],
                    'updated_at' => ['type' => 'DATETIME', 'null' => true],
                ]);
            }
        }

        if ($this->db->tableExists('servicedata') && ! $this->db->tableExists('invoice_services')) {
            $this->forge->renameTable('servicedata', 'invoice_services');

            $this->forge->modifyColumn('invoice_services', [
                's_no' => [
                    'name'           => 'service_no',
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'desof_service' => [
                    'name'       => 'service_description',
                    'type'       => 'VARCHAR',
                    'constraint' => 300,
                    'null'       => false,
                ],
                'amount' => [
                    'name'       => 'service_amount',
                    'type'       => 'DECIMAL',
                    'constraint' => '10,2',
                    'null'       => false,
                ],
            ]);

            if (! $this->db->fieldExists('invoice_no', 'invoice_services')) {
                $this->forge->addColumn('invoice_services', [
                    'invoice_no' => [
                        'type'       => 'INT',
                        'constraint' => 11,
                        'unsigned'   => true,
                        'null'       => false,
                        'after'      => 'service_no',
                    ],
                ]);
            }

            if (! $this->db->fieldExists('created_at', 'invoice_services')) {
                $this->forge->addColumn('invoice_services', [
                    'created_at' => ['type' => 'DATETIME', 'null' => true],
                    'updated_at' => ['type' => 'DATETIME', 'null' => true],
                ]);
            }

            // Remove orphan rows so adding the foreign key succeeds on legacy data.
            $this->db->query(
                'DELETE FROM `invoice_services` WHERE `invoice_no` NOT IN (SELECT `invoice_no` FROM `invoice_details`)'
            );

            $this->forge->addForeignKey('invoice_no', 'invoice_details', 'invoice_no', 'CASCADE', 'CASCADE');
            $this->forge->processIndexes('invoice_services');
        }
    }

    public function down()
    {
        // Handled by Servicedata::down() and InvoceDetails::down().
    }
}
