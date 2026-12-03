<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerWholesaleSupply extends Model
{
    protected $table = 'b0788_supply';

    protected $fillable = ['sku_code', 'lead_days', 'next_delivery', 'contract_until', 'quality_ok', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
