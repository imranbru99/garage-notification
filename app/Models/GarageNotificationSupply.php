<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageNotificationSupply extends Model
{
    protected $table = 'b0748_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'lead_days', 'preferred', 'min_order', 'warehouse_name'];

    protected $casts = ['preferred' => 'boolean'];
}
