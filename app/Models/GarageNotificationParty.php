<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageNotificationParty extends Model
{
    protected $table = 'b0748_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'location_name', 'approved_flag', 'condition_note'];

    protected $casts = ['due_on' => 'date', 'approved_flag' => 'boolean'];
}
