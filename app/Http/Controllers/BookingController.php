<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function store(Trip $trip)
    {
        $booking = DB::transaction(function () use ($trip) {

            // Lock the trip row (very important)
            $lockedTrip = Trip::where('id', $trip->id)
                ->lockForUpdate()
                ->first();

            $capacity = $lockedTrip->bus->capacity;

            if ($lockedTrip->booked_count >= $capacity) {
                abort(409, 'Sold out');
            }

            // Increase booked count
            $lockedTrip->increment('booked_count');

            // Create booking
            return Booking::create([
                'user_id' => auth()->id(),
                'trip_id' => $lockedTrip->id,
                'status' => 'PENDING_PAYMENT',
                'code' => Str::uuid(),
                'expires_at' => now()->addMinutes(10),
                'amount_rwf' => $lockedTrip->price_rwf,
            ]);
        });

        return redirect()->route('bookings.pay', $booking);
    }
}
