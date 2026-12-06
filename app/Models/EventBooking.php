<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventBooking extends Model
{
    protected $fillable = [
        'booking_reference',
        'event_type',
        'event_date',
        'event_time',
        'guest_count',
        'contact_name',
        'phone',
        'email',
        'special_requests',
    ];

    protected $casts = [
        'event_date' => 'date',
        'guest_count' => 'integer',
    ];
}
