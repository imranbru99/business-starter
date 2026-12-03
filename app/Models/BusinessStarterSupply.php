<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessStarterSupply extends Model
{
    protected $table = 'b0984_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'warehouse_name', 'tax_number', 'currency_code'];

    protected $casts = [];
}
