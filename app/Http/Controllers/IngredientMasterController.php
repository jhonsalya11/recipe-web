<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIngredientMasterRequest;
use App\Models\IngredientMaster;

class IngredientMasterController extends Controller
{
    public function index()
    {
        $ingredients = IngredientMaster::orderBy('name')->get();

        return view('master.ingredients.index', compact('ingredients'));
    }

    public function store(StoreIngredientMasterRequest $request)
    {
        IngredientMaster::create($request->validated());

        return redirect()->route('master.ingredients.index')->with('success', 'Ingredient added successfully!');
    }
}
