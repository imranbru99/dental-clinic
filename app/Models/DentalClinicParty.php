<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DentalClinicParty extends Model
{
    protected $table = 'b0894_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'since_on', 'due_on', 'source_name'];

    protected $casts = ['since_on' => 'date', 'due_on' => 'date'];
}
