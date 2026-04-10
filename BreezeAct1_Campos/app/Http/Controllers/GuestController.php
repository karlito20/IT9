<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::all();
        return view('guests', compact('guests'));
    }
    public function store()
    {
        Guest::create([
            'first_name' => request('guest_first_name'),
            'last_name' => request('guest_last_name'),
            'email' => request('guest_email'),
            'phone' => request('guest_phone'),
        ]);

        $start_date = \Carbon\Carbon::parse(request('start_time'))->format('Y-m-d');
        $end_date = \Carbon\Carbon::parse(request('end_time'))->format('Y-m-d');
        $start_time = \Carbon\Carbon::parse(request('start_time'))->format('H:i:s');
        $end_time = \Carbon\Carbon::parse(request('end_time'))->format('H:i:s');

        Booking::create([
            'room_type' => request('room_type'),
            'check_in_date' => $start_date,
            'check_out_date' => $end_date,
            'check_in_time' => $start_time,
            'check_out_time' => $end_time,
            'guest_first_name' => request('guest_first_name'),
            'guest_last_name' => request('guest_last_name'),
            'guest_email' => request('guest_email'),
            'guest_phone' => request('guest_phone'),
        ]);

        return redirect()->route('book');


    }
}
