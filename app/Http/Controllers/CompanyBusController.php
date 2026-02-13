<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;

class CompanyBusController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->bus_company_id;

        $buses = Bus::query()
            ->where('bus_company_id', $companyId)
            ->withCount('trips')
            ->orderByDesc('id')
            ->get();

        return view('company.buses.index', compact('buses'));
    }


    public function create()
    {
        return view('company.buses.create');
    }

    public function store(Request $request)
    {
        $companyId = auth()->user()->bus_company_id;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1', 'max:80'],
        ]);

        Bus::create([
            'bus_company_id' => $companyId,
            'name' => $data['name'],
            'capacity' => $data['capacity'],
        ]);

        return redirect()
            ->route('company.buses.index')
            ->with('success', 'Bus created successfully.');
    }
}
