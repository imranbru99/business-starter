<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessStarterCash extends Model
{
    protected $table = 'b0984_cash';

    protected $fillable = ['money_title', 'payer_name', 'money_state', 'receipt_sent', 'currency_code', 'approved_flag'];

    protected $casts = ['receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
