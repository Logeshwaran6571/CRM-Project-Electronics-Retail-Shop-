<?php

namespace App\Models;

use CodeIgniter\Model;

class CreditModel extends Model
{
    protected $table            = 'credits';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['sale_id', 'lead_id', 'total_amount', 'paid_amount', 'balance_amount', 'due_date', 'status'];
    protected $useTimestamps    = true;
}
