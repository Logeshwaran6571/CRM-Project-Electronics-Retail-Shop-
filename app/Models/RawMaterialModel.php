<?php

namespace App\Models;

use CodeIgniter\Model;

class RawMaterialModel extends Model
{
    protected $table            = 'raw_materials';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['name', 'stock'];
    protected $useTimestamps    = true;
}
