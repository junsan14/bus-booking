<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Trip;
use App\Models\Route as BusRoute;
use Illuminate\Http\Request;

class CompanyTripController extends Controller
{
    public function index(Request $request)
    {
        $companyId = auth()->user()->bus_company_id;

        $query = Trip::query()
            ->with(['route', 'bus'])
            ->whereHas('bus', fn ($q) => $q->where('bus_company_id', $companyId));

        // Optional filters (nice for company)
        if ($request->filled('date')) {
            $query->whereDate('travel_date', $request->date('date'));
        }
        if ($request->filled('route_id')) {
            $query->where('route_id', $request->integer('route_id'));
        }

        $trips = $query
            ->orderByDesc('travel_date')
            ->orderByDesc('departure_time')
            ->paginate(15)
            ->withQueryString();

        $routes = BusRoute::orderBy('from')->orderBy('to')->get();

        return view('company.trips.index', compact('trips', 'routes'));
    }

    public function create()
    {
        $companyId = auth()->user()->bus_company_id;

        // Only buses owned by this company
        $buses = Bus::query()
            ->where('bus_company_id', $companyId)
            ->orderBy('name')
            ->get();

        $routes = BusRoute::query()
            ->orderBy('from')
            ->orderBy('to')
            ->get();

        return view('company.trips.create', compact('buses', 'routes'));
    }

    public function store(Request $request)
    {
        $companyId = auth()->user()->bus_company_id;

        $data = $request->validate([
            'route_id' => ['required', 'integer', 'exists:routes,id'],
            'bus_id' => ['required', 'integer', 'exists:buses,id'],
            'travel_date' => ['required', 'date'],
            'departure_time' => ['required', 'date_format:H:i'],
            'price_rwf' => ['required', 'integer', 'min:100', 'max:200000'],
        ]);

        // Security: ensure the selected bus belongs to this company
        $ownsBus = Bus::query()
            ->where('id', $data['bus_id'])
            ->where('bus_company_id', $companyId)
            ->exists();

        abort_if(!$ownsBus, 403, 'You cannot use a bus that does not belong to your company.');

        // Prevent duplicate trip: same bus + date + time (optional but recommended)
        $exists = Trip::query()
            ->where('bus_id', $data['bus_id'])
            ->whereDate('travel_date', $data['travel_date'])
            ->whereTime('departure_time', $data['departure_time'] . ':00')
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['departure_time' => 'This bus already has a trip at the same date/time.'])
                ->withInput();
        }

        Trip::create([
            'route_id' => $data['route_id'],
            'bus_id' => $data['bus_id'],
            'travel_date' => $data['travel_date'],
            'departure_time' => $data['departure_time'] . ':00',
            'price_rwf' => $data['price_rwf'],
            'booked_count' => 0,
        ]);

        return redirect()
            ->route('company.trips.index')
            ->with('success', 'Trip created successfully.');
    }
}
