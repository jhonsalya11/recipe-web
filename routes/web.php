<?php

use App\Http\Controllers\IngredientMasterController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\UnitMasterController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Authentication routes (registration disabled)
Auth::routes(['register' => false]);

// All app routes require authentication
Route::middleware('auth')->group(function () {

    // Homepage = recipe listing
    Route::get('/', [RecipeController::class, 'index'])->name('recipes.index');

    // Recipe routes
    Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
    Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');
    Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');

    // Master Data — Ingredients
    Route::get('/master/ingredients', [IngredientMasterController::class, 'index'])->name('master.ingredients.index');
    Route::post('/master/ingredients', [IngredientMasterController::class, 'store'])->name('master.ingredients.store');

    // Master Data — Units
    Route::get('/master/units', [UnitMasterController::class, 'index'])->name('master.units.index');
    Route::post('/master/units', [UnitMasterController::class, 'store'])->name('master.units.store');
});
