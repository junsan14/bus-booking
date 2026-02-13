@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Add Bus</h1>
        <p class="text-sm text-gray-600 mt-1">Create a bus with name and capacity.</p>
    </div>
    <a href="{{ route('company.buses.index') }}" class="text-blue-600 underline">Back</a>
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

<div class="max-w-xl">
    <div class="bg-white p-6 rounded-lg shadow">
        <form method="POST" action="{{ route('company.buses.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold mb-1">Bus Name</label>
                <input
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="e.g. Volcano Express Bus 1"
                    class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-black/20"
                >
                <p class="text-xs text-gray-500 mt-1">Use a name your staff can recognize.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Capacity</label>
                <input
                    name="capacity"
                    type="number"
                    value="{{ old('capacity', 30) }}"
                    min="1"
                    max="80"
                    class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-black/20"
                >
                <p class="text-xs text-gray-500 mt-1">Typical range: 25–50 seats.</p>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button
                    class="bg-black text-white px-5 py-2.5 rounded-lg hover:bg-gray-800 transition"
                >
                    Save Bus
                </button>

                <a href="{{ route('company.buses.index') }}"
                   class="px-5 py-2.5 rounded-lg border hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <div class="mt-4 text-xs text-gray-500">
        After creating a bus, you can create trips in
        <a class="underline" href="{{ route('company.trips.create') }}">Add Trip</a>.
    </div>
</div>
@endsection
