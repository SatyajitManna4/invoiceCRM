<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table = 'invoice_details';
    protected $primaryKey = 'invoice_no';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;

    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'project_name',
        'project_code',
        'invoice_date',
        'billing_address',
        'contact_phone',
        'contact_email',
    ];
}
