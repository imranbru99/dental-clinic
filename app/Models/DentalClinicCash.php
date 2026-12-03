<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DentalClinicCash extends Model
{
    protected $table = 'b0894_cash';

    protected $fillable = ['currency_code', 'net_amount', 'method_name', 'money_state', 'chase_on', 'receipt_sent'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
