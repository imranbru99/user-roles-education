<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesEducationCrew extends Model
{
    protected $table = 'b0385_crew';

    protected $fillable = ['station_name', 'badge_code', 'emergency_name', 'language_name', 'hourly_rate', 'hours_week'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
