<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmGrowthDashboardSupply extends Model
{
    protected $table = 'b0523_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'lead_days', 'next_delivery', 'preferred', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
