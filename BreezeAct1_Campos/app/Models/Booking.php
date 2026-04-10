<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';
    protected $fillable = [
        'room_type',
        'check_in_date',
        'check_out_date',
        'check_in_time',
        'check_out_time',
        'guest_first_name',
        'guest_last_name',
        'guest_email',
        'guest_phone',
    ];
}
