<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmGrowthDashboardCrew extends Model
{
    protected $table = 'b0523_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'hired_on', 'overtime_ok', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
