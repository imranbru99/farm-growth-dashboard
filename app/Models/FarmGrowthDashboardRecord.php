<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmGrowthDashboardRecord extends Model
{
    protected $table = 'b0523_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'window_start', 'external_ref', 'sequence_no'];

    protected $casts = ['irrigated' => 'boolean', 'window_start' => 'datetime'];
}
