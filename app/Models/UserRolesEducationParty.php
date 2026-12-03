<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesEducationParty extends Model
{
    protected $table = 'b0385_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'active_student', 'channel_name', 'money_amount'];

    protected $casts = ['active_student' => 'boolean', 'money_amount' => 'decimal:2'];
}
