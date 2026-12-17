<?php

namespace App\Models;
use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table = 'servicedata';
    protected $primaryKey = 's_no';
    protected $allowedFields = [
        'desof_service',
        'amount',
    ];

}

?>