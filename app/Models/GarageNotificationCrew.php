<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageNotificationCrew extends Model
{
    protected $table = 'b0748_crew';

    protected $fillable = ['phone_no', 'hours_week', 'crew_note', 'language_name', 'shift_name', 'hourly_rate'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
