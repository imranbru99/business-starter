<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessStarterParty extends Model
{
    protected $table = 'b0984_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'handler_name', 'approved_flag', 'source_name'];

    protected $casts = ['approved_flag' => 'boolean'];
}
