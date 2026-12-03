<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesEducationSupply extends Model
{
    protected $table = 'b0385_supply';

    protected $fillable = ['contact_name', 'contract_until', 'quality_ok', 'supply_note', 'currency_code', 'pack_qty'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
