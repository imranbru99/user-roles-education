<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesEducationDiary extends Model
{
    protected $table = 'b0385_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'entry_body', 'severity', 'cost_impact', 'public_flag'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
