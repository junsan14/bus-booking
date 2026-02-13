@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Booking Details</h1>
    <a href="{{ route('my.bookings') }}" class="text-blue-600 underline">Back</a>
</div>

@php
    $trip = $booking->trip;
@endphp

<div class="bg-white p-6 rounded shadow space-y-3">
    <div class="flex items-center gap-2">
        <span class="text-sm text-gray-500">Status:</span>
        <span class="font-semibold">{{ $booking->status }}</span>
    </div>

    <div>
        <div class="font-bold text-lg">{{ $trip->route->from }} → {{ $trip->route->to }}</div>
        <div class="text-sm text-gray-600">
            Company: {{ $trip->bus->company->name }} /
            Bus: {{ $trip->bus->name }}
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
        <div><span class="text-gray-500">Date:</span> {{ $trip->travel_date }}</div>
        <div><span class="text-gray-500">Departure:</span> {{ $trip->departure_time }}</div>
        <div><span class="text-gray-500">Amount:</span> {{ $booking->amount_rwf }} RWF</div>
        <div><span class="text-gray-500">Ticket Code:</span> {{ $booking->code }}</div>
    </div>

    @if($booking->payment)
        <div class="pt-3 border-t text-sm">
            <div class="text-gray-500 mb-1">Payment</div>
            <div>Method: {{ $booking->payment->method }}</div>
            <div>Status: {{ $booking->payment->status }}</div>
        </div>
    @endif

    <div class="pt-4 flex gap-3">
        @if($booking->status === 'CONFIRMED')
            <a href="{{ route('ticket.show', $booking->code) }}"
               class="px-4 py-2 rounded bg-black text-white hover:bg-gray-800">
                Open Ticket
            </a>
        @elseif($booking->status === 'PENDING_PAYMENT')
            <a href="{{ route('bookings.pay', $booking) }}"
               class="px-4 py-2 rounded bg-black text-white hover:bg-gray-800">
                Pay Now
            </a>
        @endif
    </div>
</div>
@endsection
