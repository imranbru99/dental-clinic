<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DentalClinicSupply extends Model
{
    protected $table = 'b0894_supply';

    protected $fillable = ['contact_name', 'quality_ok', 'warehouse_name', 'supply_note', 'lead_days', 'preferred'];

    protected $casts = ['quality_ok' => 'boolean', 'preferred' => 'boolean'];
}
