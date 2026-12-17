<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table = 'InvoceDetails';
    protected $primaryKey = 'invoice_no';
    protected $allowedFields = [
        'project_name',
        'project_code',
        'invoice_date',
        'address',
        'phone',
        'email',

    ];
}



?>