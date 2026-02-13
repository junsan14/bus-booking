@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4 text-green-600">
    🎟 Ticket Confirmed
</h1>

<div class="bg-white p-6 rounded shadow">
    <p><strong>Ticket Code:</strong> {{ $booking->code }}</p>
    <p><strong>Name:</strong> {{ $booking->user->name }}</p>

    <hr class="my-4">

    <p><strong>Route:</strong>
        {{ $booking->trip->route->from }} →
        {{ $booking->trip->route->to }}
    </p>

    <p><strong>Date:</strong> {{ $booking->trip->travel_date }}</p>
    <p><strong>Departure:</strong> {{ $booking->trip->departure_time }}</p>

    <p class="mt-4 text-lg font-bold">
        {{ $booking->amount_rwf }} RWF
    </p>
</div>
@endsection
