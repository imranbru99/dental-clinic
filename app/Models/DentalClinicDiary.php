<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DentalClinicDiary extends Model
{
    protected $table = 'b0894_diary';

    protected $fillable = ['next_step', 'diary_note', 'closed_flag', 'entry_body', 'severity', 'minutes_spent'];

    protected $casts = ['closed_flag' => 'boolean'];
}
