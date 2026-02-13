@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">My Bookings</h1>
    <a href="/" class="text-blue-600 underline">Search Trips</a>
</div>

@if($bookings->count() === 0)
    <div class="bg-white p-6 rounded shadow">
        You have no bookings yet.
    </div>
@else
    <div class="space-y-4">
        @foreach($bookings as $booking)
            @php
                $trip = $booking->trip;
                $status = $booking->status;
                $badge = match($status) {
                    'CONFIRMED' => 'bg-green-100 text-green-700',
                    'PENDING_PAYMENT' => 'bg-yellow-100 text-yellow-700',
                    'CANCELLED' => 'bg-red-100 text-red-700',
                    default => 'bg-gray-100 text-gray-700'
                };
            @endphp

            <div class="bg-white p-5 rounded-lg shadow flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="font-bold text-lg">
                            {{ $trip->route->from }} → {{ $trip->route->to }}
                        </span>
                        <span class="text-xs px-2 py-1 rounded {{ $badge }}">
                            {{ $status }}
                        </span>
                    </div>

                    <div class="text-sm text-gray-600">
                        {{ $trip->bus->company->name }} •
                        {{ $trip->travel_date }} •
                        {{ $trip->departure_time }}
                    </div>

                    <div class="text-sm mt-2">
                        Amount: <span class="font-semibold">{{ $booking->amount_rwf }} RWF</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('my.bookings.show', $booking) }}"
                       class="px-4 py-2 rounded border hover:bg-gray-50">
                        Details
                    </a>

                    @if($status === 'CONFIRMED')
                        <a href="{{ route('ticket.show', $booking->code) }}"
                           class="px-4 py-2 rounded bg-black text-white hover:bg-gray-800">
                            Open Ticket
                        </a>
                    @elseif($status === 'PENDING_PAYMENT')
                        <a href="{{ route('bookings.pay', $booking) }}"
                           class="px-4 py-2 rounded bg-black text-white hover:bg-gray-800">
                            Pay Now
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $bookings->links() }}
    </div>
@endif
@endsection
