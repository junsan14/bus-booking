<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Show payment page
    public function show(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('payments.show', compact('booking'));
    }

    // Simulate payment success (temporary)
    public function process(Request $request, Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        // Create payment record
        Payment::create([
            'booking_id' => $booking->id,
            'method' => 'SIMULATED',
            'status' => 'SUCCESS',
        ]);

        // Confirm booking
        $booking->update([
            'status' => 'CONFIRMED'
        ]);

        return redirect()->route('ticket.show', $booking->code);
    }

    // Ticket page
    public function ticket($code)
    {
        $booking = Booking::where('code', $code)
            ->where('status', 'CONFIRMED')
            ->firstOrFail();

        return view('ticket.show', compact('booking'));
    }
}
