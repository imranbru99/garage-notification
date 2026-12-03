<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageNotificationDiary extends Model
{
    protected $table = 'b0748_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'witness_name', 'minutes_spent', 'next_step', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_at' => 'datetime'];
}
