<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'booking_reference',
        'reservation_date',
        'reservation_time',
        'guest_count',
        'contact_name',
        'phone',
        'email',
        'special_requests',
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'guest_count' => 'integer',
    ];
}
