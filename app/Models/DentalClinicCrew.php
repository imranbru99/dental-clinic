<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DentalClinicCrew extends Model
{
    protected $table = 'b0894_crew';

    protected $fillable = ['station_name', 'emergency_name', 'language_name', 'hired_on', 'hours_week', 'active_crew'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
