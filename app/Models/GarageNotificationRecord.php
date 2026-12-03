<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageNotificationRecord extends Model
{
    protected $table = 'b0748_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'channel_name', 'quantity_count', 'sequence_no'];

    protected $casts = ['due_on' => 'date'];
}
