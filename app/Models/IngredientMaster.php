<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientMaster extends Model
{
    protected $table = 'ingredient_masters';

    protected $fillable = ['name', 'type'];
}
