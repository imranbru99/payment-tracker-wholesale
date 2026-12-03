<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerWholesaleDiary extends Model
{
    protected $table = 'b0788_diary';

    protected $fillable = ['attachment_ref', 'minutes_spent', 'cost_impact', 'next_step', 'happened_at', 'follow_up_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
