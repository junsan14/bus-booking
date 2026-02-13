@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">My Buses</h1>
        <p class="text-sm text-gray-600 mt-1">Manage your buses (capacity, names) for creating trips.</p>
    </div>

    <a href="{{ route('company.buses.create') }}"
       class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
        + Add Bus
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if($buses->isEmpty())
    <div class="bg-white p-6 rounded shadow">
        No buses yet. Click <strong>+ Add Bus</strong> to create one.
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($buses as $bus)
            <div class="bg-white p-5 rounded-lg shadow hover:shadow-md transition">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-lg font-bold">{{ $bus->name }}</div>

                        <div class="text-sm text-gray-600 mt-1">
                            Capacity: <span class="font-semibold">{{ $bus->capacity }}</span>
                        </div>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="text-xs px-2 py-1 rounded bg-gray-100 text-gray-700">
                                Trips: <span class="font-semibold">{{ $bus->trips_count }}</span>
                            </span>

                            <span class="text-xs px-2 py-1 rounded bg-gray-100 text-gray-700">
                                Bus ID: <span class="font-semibold">{{ $bus->id }}</span>
                            </span>
                        </div>
                    </div>

                    <span class="text-xs px-2 py-1 rounded bg-gray-50 text-gray-600">
                        Created {{ $bus->created_at->format('Y-m-d') }}
                    </span>
                </div>

                {{-- optional footer area --}}
                <div class="mt-4 text-xs text-gray-500">
                    Tip: Create trips using this bus from <a class="underline" href="{{ route('company.trips.create') }}">Add Trip</a>.
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
