<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesEducationCash extends Model
{
    protected $table = 'b0385_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'currency_code', 'due_on', 'tax_amount'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
