<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmGrowthDashboardParty extends Model
{
    protected $table = 'b0523_party';

    protected $fillable = ['account_name', 'contact_name', 'account_note', 'reference_code', 'due_on', 'handler_name'];

    protected $casts = ['due_on' => 'date'];
}
