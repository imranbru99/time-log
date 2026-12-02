<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeNote extends Model
{
    protected $table = 'time_notes';

    protected $fillable = ['for_date', 'hour_block', 'spent_on', 'worth'];

    protected $casts = ['for_date' => 'date', 'worth' => 'boolean'];
}
