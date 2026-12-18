<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table            = 'invoice_services';
    protected $primaryKey       = 'service_no';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'invoice_no',
        'service_description',
        'service_amount',
    ];
}
