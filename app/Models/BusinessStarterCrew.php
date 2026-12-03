<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessStarterCrew extends Model
{
    protected $table = 'b0984_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'hired_on', 'review_on', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'review_on' => 'date'];
}
