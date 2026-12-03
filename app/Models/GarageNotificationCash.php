<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageNotificationCash extends Model
{
    protected $table = 'b0748_cash';

    protected $fillable = ['payer_name', 'money_state', 'reference_code', 'chase_on', 'currency_code', 'late_fee'];

    protected $casts = ['chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
