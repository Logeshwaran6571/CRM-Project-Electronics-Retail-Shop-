<?php

namespace App\Models;

use CodeIgniter\Model;

class ShopSettingModel extends Model
{
    protected $table            = 'shop_settings';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['shop_name', 'address', 'phone', 'gst_in', 'state'];
    protected $useTimestamps    = true;
}
