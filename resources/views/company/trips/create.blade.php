@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Add Trip</h1>
        <p class="text-sm text-gray-600 mt-1">Create a new schedule for your buses.</p>
    </div>
    <a href="{{ route('company.trips.index') }}" class="text-blue-600 underline">Back</a>
</div>

@if ($errors->any())
    <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
        <div class="font-semibold mb-2">Please fix the following:</div>
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="max-w-2xl">
    <div class="bg-white p-6 rounded-lg shadow">
        @if($buses->isEmpty())
            <div class="bg-yellow-100 text-yellow-800 p-4 rounded">
                You have no buses yet. Please create a bus first.
                <div class="mt-2">
                    <a class="underline" href="{{ route('company.buses.create') }}">+ Add Bus</a>
                </div>
            </div>
        @else
            <form method="POST" action="{{ route('company.trips.store') }}" class="space-y-5">
                @csrf

                {{-- Route --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">Route</label>
                    <select
                        name="route_id"
                        class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-black/20"
                    >
                        @foreach($routes as $r)
                            <option value="{{ $r->id }}" @selected(old('route_id') == $r->id)>
                                {{ $r->from }} → {{ $r->to }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Choose the travel route (A → B).</p>
                </div>

                {{-- Bus --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">Bus</label>
                    <select
                        name="bus_id"
                        class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-black/20"
                    >
                        @foreach($buses as $b)
                            <option value="{{ $b->id }}" @selected(old('bus_id') == $b->id)>
                                {{ $b->name }} (cap: {{ $b->capacity }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Only your buses are shown here.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Date --}}
                    <div>
                        <label class="block text-sm font-semibold mb-1">Travel Date</label>
                        <input
                            type="date"
                            name="travel_date"
                            value="{{ old('travel_date') }}"
                            class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-black/20"
                        >
                    </div>

                    {{-- Time --}}
                    <div>
                        <label class="block text-sm font-semibold mb-1">Departure Time</label>
                        <input
                            type="time"
                            name="departure_time"
                            value="{{ old('departure_time', '08:00') }}"
                            class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-black/20"
                        >
                    </div>
                </div>

                {{-- Price --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">Price (RWF)</label>
                    <input
                        type="number"
                        name="price_rwf"
                        value="{{ old('price_rwf', 3000) }}"
                        min="100"
                        max="200000"
                        class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-black/20"
                        placeholder="e.g. 3500"
                    >
                    <p class="text-xs text-gray-500 mt-1">Set a realistic fare in RWF.</p>
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button class="bg-black text-white px-5 py-2.5 rounded-lg hover:bg-gray-800 transition">
                        Create Trip
                    </button>

                    <a href="{{ route('company.trips.index') }}"
                       class="px-5 py-2.5 rounded-lg border hover:bg-gray-50 transition">
                        Cancel
                    </a>
                </div>
            </form>
        @endif
    </div>

    <div class="mt-4 text-xs text-gray-500">
        Tip: You can manage your buses in
        <a class="underline" href="{{ route('company.buses.index') }}">My Buses</a>.
    </div>
</div>
@endsection
