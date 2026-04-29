<?php

namespace App\Models;

use CodeIgniter\Model;

class SalesModel extends Model
{
    protected $table            = 'sales';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['lead_id', 'invoice_no', 'total_amount', 'payment_type', 'status'];
    protected $useTimestamps    = true;
}
