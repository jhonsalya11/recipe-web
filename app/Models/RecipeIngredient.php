<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecipeIngredient extends Model
{
    protected $fillable = ['recipe_id', 'ingredient_master_id', 'quantity', 'unit_master_id'];

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    public function ingredientMaster(): BelongsTo
    {
        return $this->belongsTo(IngredientMaster::class);
    }

    public function unitMaster(): BelongsTo
    {
        return $this->belongsTo(UnitMaster::class);
    }
}
