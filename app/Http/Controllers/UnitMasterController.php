<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUnitMasterRequest;
use App\Models\UnitMaster;

class UnitMasterController extends Controller
{
    public function index()
    {
        $units = UnitMaster::orderBy('name')->get();

        return view('master.units.index', compact('units'));
    }

    public function store(StoreUnitMasterRequest $request)
    {
        UnitMaster::create($request->validated());

        return redirect()->route('master.units.index')->with('success', 'Unit added successfully!');
    }
}
