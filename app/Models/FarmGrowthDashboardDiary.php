<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmGrowthDashboardDiary extends Model
{
    protected $table = 'b0523_diary';

    protected $fillable = ['entry_title', 'happened_at', 'closed_flag', 'entry_body', 'attachment_ref', 'public_flag'];

    protected $casts = ['happened_at' => 'datetime', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
