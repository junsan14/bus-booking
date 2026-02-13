<?php

namespace App\Http\Controllers;
use App\Models\Trip;
use Illuminate\Http\Request;
use App\Models\Route as BusRoute;


class TripController extends Controller
{
    public function index(Request $request)
    {
        // For dropdown options
        $fromOptions = BusRoute::query()
            ->select('from')
            ->distinct()
            ->orderBy('from')
            ->pluck('from');

        $toOptions = BusRoute::query()
            ->select('to')
            ->distinct()
            ->orderBy('to')
            ->pluck('to');

        // Base query
        $query = Trip::query()->with(['route', 'bus.company']);

        // Filters
        if ($request->filled('from')) {
            $query->whereHas('route', fn($q) => $q->where('from', $request->string('from')));
        }

        if ($request->filled('to')) {
            $query->whereHas('route', fn($q) => $q->where('to', $request->string('to')));
        }

        if ($request->filled('date')) {
            $query->whereDate('travel_date', $request->date('date'));
        }

        // Approx time filter (choose one)
        // option A: time range by "time_slot" (morning/afternoon/evening)
        if ($request->filled('time_slot')) {
            $slot = $request->string('time_slot');

            if ($slot === 'morning') {
                $query->whereBetween('departure_time', ['05:00:00', '11:59:59']);
            } elseif ($slot === 'afternoon') {
                $query->whereBetween('departure_time', ['12:00:00', '16:59:59']);
            } elseif ($slot === 'evening') {
                $query->whereBetween('departure_time', ['17:00:00', '22:59:59']);
            }
        }

        // option B (optional): around a specific time (e.g., 08:00 +- 1 hour)
        if ($request->filled('around_time')) {
            $t = $request->string('around_time'); // "08:00"
            // crude but simple: +- 1 hour window
            $start = date('H:i:s', strtotime($t . ' -1 hour'));
            $end   = date('H:i:s', strtotime($t . ' +1 hour'));
            $query->whereBetween('departure_time', [$start, $end]);
        }

        $trips = $query
            ->orderBy('travel_date')
            ->orderBy('departure_time')
            ->get();

        return view('trips.index', [
            'trips' => $trips,
            'fromOptions' => $fromOptions,
            'toOptions' => $toOptions,
            'filters' => $request->only(['from', 'to', 'date', 'time_slot', 'around_time']),
        ]);
    }

public function show(Trip $trip)
{
    $trip->load(['route','bus.company']);

    $availableSeats = $trip->bus->capacity - $trip->booked_count;

    return view('trips.show', compact('trip','availableSeats'));
}
}
