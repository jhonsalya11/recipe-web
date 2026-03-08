<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRecipeRequest;
use App\Models\IngredientMaster;
use App\Models\Recipe;
use App\Models\UnitMaster;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::latest()->get();

        return view('recipes.index', compact('recipes'));
    }

    public function create()
    {
        $ingredients = IngredientMaster::orderBy('name')->get();
        $units = UnitMaster::orderBy('name')->get();

        return view('recipes.create', compact('ingredients', 'units'));
    }

    public function store(StoreRecipeRequest $request)
    {
        $recipe = DB::transaction(function () use ($request) {
            $recipe = Recipe::create($request->only('title', 'description'));

            foreach ($request->input('ingredients') as $ingredient) {
                $recipe->ingredients()->create([
                    'ingredient_master_id' => $ingredient['ingredient_master_id'],
                    'quantity'             => $ingredient['quantity'],
                    'unit_master_id'       => $ingredient['unit_master_id'],
                ]);
            }

            foreach ($request->input('steps') as $index => $step) {
                $recipe->steps()->create([
                    'step_number'  => $index + 1,
                    'instruction'  => $step['instruction'],
                ]);
            }

            return $recipe;
        });

        return redirect()->route('recipes.show', $recipe)->with('success', 'Recipe created successfully!');
    }

    public function show(Recipe $recipe)
    {
        $recipe->load(['ingredients.ingredientMaster', 'ingredients.unitMaster', 'steps']);

        return view('recipes.show', compact('recipe'));
    }
}
