<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerWholesaleCash extends Model
{
    protected $table = 'b0788_cash';

    protected $fillable = ['reference_code', 'late_fee', 'money_note', 'issued_on', 'net_amount', 'paid_amount'];

    protected $casts = ['late_fee' => 'decimal:2', 'issued_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
