@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-xl font-bold">
        {{ $trip->route->from }} → {{ $trip->route->to }}
    </h1>

    <p>Company: {{ $trip->bus->company->name }}</p>
    <p>Date: {{ $trip->travel_date }}</p>
    <p>Departure: {{ $trip->departure_time }}</p>
    <p>Available Seats: {{ $availableSeats }}</p>
    <p>Price: {{ $trip->price_rwf }} RWF</p>

    @auth
        @if($availableSeats > 0)
            <form method="POST" action="{{ route('trips.book', $trip) }}">
                @csrf
                <button class="bg-black text-white px-4 py-2 mt-3">
                    Book 1 Seat
                </button>
            </form>
        @else
            <p class="text-red-600 mt-3">Sold Out</p>
        @endif
    @else
        <p class="mt-3">
            <a href="/login" class="underline">Login to Book</a>
        </p>
    @endauth
</div>
@endsection
