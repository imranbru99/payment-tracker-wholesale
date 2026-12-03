<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerWholesaleRecord extends Model
{
    protected $table = 'b0788_record';

    protected $fillable = ['order_no', 'account_name', 'priority_band', 'money_amount', 'window_start', 'external_ref'];

    protected $casts = ['money_amount' => 'decimal:2', 'window_start' => 'datetime'];
}
