<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusCompany;




class CompanyController extends Controller
{
    public function index()
    {
        $companies = BusCompany::all();
        return view('admin.companies.index', compact('companies'));
    }

    public function create()
    {
        return view('admin.companies.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'phone' => 'nullable'
        ]);

        BusCompany::create($data);

        return redirect()->route('companies.index');
    }
}
