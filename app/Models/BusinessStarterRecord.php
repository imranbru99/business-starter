<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessStarterRecord extends Model
{
    protected $table = 'b0984_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'opened_on', 'balance_due', 'external_ref'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'opened_on' => 'date', 'balance_due' => 'decimal:2'];
}
