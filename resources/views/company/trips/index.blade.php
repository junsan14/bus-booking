@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">My Trips</h1>
    <a href="{{ route('company.trips.create') }}"
       class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
        + Add Trip
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

{{-- Filters --}}
<div class="bg-white p-4 rounded shadow mb-6">
    <form method="GET" action="{{ route('company.trips.index') }}"
          class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-semibold mb-1">Date</label>
            <input type="date" name="date" value="{{ request('date') }}"
                   class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Route</label>
            <select name="route_id" class="w-full border rounded p-2">
                <option value="">All routes</option>
                @foreach($routes as $r)
                    <option value="{{ $r->id }}" @selected(request('route_id') == $r->id)>
                        {{ $r->from }} → {{ $r->to }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-end gap-3">
            <button class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                Filter
            </button>
            <a href="{{ route('company.trips.index') }}" class="text-blue-600 underline">
                Reset
            </a>
        </div>
    </form>
</div>

@if($trips->count() === 0)
    <div class="bg-white p-6 rounded shadow">
        No trips yet.
    </div>
@else
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-700">
                <tr>
                    <th class="text-left p-3">Route</th>
                    <th class="text-left p-3">Date</th>
                    <th class="text-left p-3">Time</th>
                    <th class="text-left p-3">Bus</th>
                    <th class="text-left p-3">Price</th>
                    <th class="text-left p-3">Booked</th>
                </tr>
            </thead>
            <tbody>
                @foreach($trips as $trip)
                    @php
                        $available = $trip->bus->capacity - $trip->booked_count;
                    @endphp
                    <tr class="border-t">
                        <td class="p-3 font-semibold">
                            {{ $trip->route->from }} → {{ $trip->route->to }}
                        </td>
                        <td class="p-3">{{ $trip->travel_date }}</td>
                        <td class="p-3">{{ $trip->departure_time }}</td>
                        <td class="p-3">{{ $trip->bus->name }}</td>
                        <td class="p-3">{{ $trip->price_rwf }} RWF</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-xs
                                {{ $available > 5 ? 'bg-green-100 text-green-700' : ($available > 0 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                {{ $trip->booked_count }}/{{ $trip->bus->capacity }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $trips->links() }}
    </div>
@endif
@endsection
