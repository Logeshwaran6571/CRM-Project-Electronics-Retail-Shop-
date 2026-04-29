<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table            = 'invoices';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'sale_id', 'invoice_date', 'shop_details', 'customer_details', 
        'cgst', 'sgst', 'igst', 'total_tax', 'grand_total', 'qr_code'
    ];
    protected $useTimestamps    = true;
}
