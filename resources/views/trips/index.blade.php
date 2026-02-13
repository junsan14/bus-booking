@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Search Bus Trips</h1>

<div class="bg-white p-5 rounded shadow mb-6">
    <form method="GET" action="{{ route('trips.search') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
        {{-- From --}}
        <div>
            <label class="block text-sm font-semibold mb-1">From</label>
            <select name="from" class="w-full border rounded p-2">
                <option value="">Any</option>
                @foreach($fromOptions as $from)
                    <option value="{{ $from }}" @selected(($filters['from'] ?? '') === $from)>{{ $from }}</option>
                @endforeach
            </select>
        </div>

        {{-- To --}}
        <div>
            <label class="block text-sm font-semibold mb-1">To</label>
            <select name="to" class="w-full border rounded p-2">
                <option value="">Any</option>
                @foreach($toOptions as $to)
                    <option value="{{ $to }}" @selected(($filters['to'] ?? '') === $to)>{{ $to }}</option>
                @endforeach
            </select>
        </div>

        {{-- Date --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Date</label>
            <input type="date" name="date"
                   value="{{ $filters['date'] ?? '' }}"
                   class="w-full border rounded p-2">
        </div>

        {{-- Approx time (slot) --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Approx. departure</label>
            <select name="time_slot" class="w-full border rounded p-2">
                <option value="">Any</option>
                <option value="morning" @selected(($filters['time_slot'] ?? '') === 'morning')>Morning</option>
                <option value="afternoon" @selected(($filters['time_slot'] ?? '') === 'afternoon')>Afternoon</option>
                <option value="evening" @selected(($filters['time_slot'] ?? '') === 'evening')>Evening</option>
            </select>
            <p class="text-xs text-gray-500 mt-1">or use “Around time” below</p>
        </div>

        {{-- Search button --}}
        <div class="flex items-end gap-2">
            <button class="bg-black text-white px-4 py-2 rounded w-full">
                Search
            </button>
        </div>

        {{-- Around time (optional) --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold mb-1">Around time (optional)</label>
            <input type="time" name="around_time"
                   value="{{ $filters['around_time'] ?? '' }}"
                   class="w-full border rounded p-2">
            <p class="text-xs text-gray-500 mt-1">Matches approx ±1 hour</p>
        </div>

        <div class="md:col-span-3 flex items-end">
            <a href="{{ route('trips.search') }}" class="text-sm underline text-blue-600">
                Reset filters
            </a>
        </div>
    </form>
</div>

<h2 class="text-xl font-bold mb-3">Available Trips</h2>

@if($trips->isEmpty())
    <div class="bg-white p-5 rounded shadow">
        No trips found. Try changing filters.
    </div>
@else
    @foreach($trips as $trip)
        @php
            $availableSeats = $trip->bus->capacity - $trip->booked_count;
        @endphp

        <div class="border p-4 mb-4 rounded bg-white shadow">
            <h3 class="font-bold text-lg">
                {{ $trip->route->from }} → {{ $trip->route->to }}
            </h3>

            <p>Company: {{ $trip->bus->company->name }}</p>
            <p>Date: {{ $trip->travel_date }} / Time: {{ $trip->departure_time }}</p>
            <p>Price: {{ $trip->price_rwf }} RWF</p>
            <p class="{{ $availableSeats > 0 ? 'text-green-700' : 'text-red-700' }}">
                Seats: {{ $availableSeats }} / {{ $trip->bus->capacity }}
            </p>

            <a href="{{ route('trips.show', $trip) }}" class="inline-block mt-2 text-blue-600 underline">
                View & Book
            </a>
        </div>
    @endforeach
@endif
@endsection
