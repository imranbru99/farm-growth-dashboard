<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmGrowthDashboardCash extends Model
{
    protected $table = 'b0523_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'paid_amount', 'receipt_sent', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
