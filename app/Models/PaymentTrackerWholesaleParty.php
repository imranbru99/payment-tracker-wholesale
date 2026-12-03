<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerWholesaleParty extends Model
{
    protected $table = 'b0788_party';

    protected $fillable = ['account_name', 'contact_name', 'priority_band', 'window_end', 'balance_due', 'condition_note'];

    protected $casts = ['window_end' => 'datetime', 'balance_due' => 'decimal:2'];
}
