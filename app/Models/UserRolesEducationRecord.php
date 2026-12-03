<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesEducationRecord extends Model
{
    protected $table = 'b0385_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'reference_code', 'opened_on', 'source_name'];

    protected $casts = ['session_on' => 'date', 'opened_on' => 'date'];
}
