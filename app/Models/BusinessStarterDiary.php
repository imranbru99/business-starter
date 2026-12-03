<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessStarterDiary extends Model
{
    protected $table = 'b0984_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'severity', 'next_step', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime'];
}
