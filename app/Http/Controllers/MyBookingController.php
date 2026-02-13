<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class MyBookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['trip.route', 'trip.bus.company', 'payment'])
            ->where('user_id', auth()->id())
            ->orderByDesc('id')
            ->paginate(10);

        return view('my_bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);

        $booking->load(['trip.route', 'trip.bus.company', 'payment', 'user']);

        return view('my_bookings.show', compact('booking'));
    }
}
