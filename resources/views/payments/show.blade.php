@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Payment</h1>

<div class="bg-white p-6 rounded shadow">
    <p><strong>Route:</strong> 
        {{ $booking->trip->route->from }} → {{ $booking->trip->route->to }}
    </p>

    <p><strong>Date:</strong> {{ $booking->trip->travel_date }}</p>
    <p><strong>Departure:</strong> {{ $booking->trip->departure_time }}</p>
    <p><strong>Amount:</strong> {{ $booking->amount_rwf }} RWF</p>

    <form method="POST" action="{{ route('bookings.process', $booking) }}">
        @csrf
        <button class="mt-4 bg-black text-white px-4 py-2 rounded">
            Pay Now (Simulated)
        </button>
    </form>
</div>
@endsection
