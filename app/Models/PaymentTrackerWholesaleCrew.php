<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerWholesaleCrew extends Model
{
    protected $table = 'b0788_crew';

    protected $fillable = ['phone_no', 'station_name', 'skill_name', 'review_on', 'language_name', 'shift_name'];

    protected $casts = ['review_on' => 'date'];
}
