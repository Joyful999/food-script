<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeType extends Model
{
    protected $guarded = [];

    // public function recipes()
    // {
    //     return $this->belongsToMany(Recipe::class);
    // }

    public function recipes()
    {
           return $this->belongsToMany(Recipe::class, 'recipe_recipe_type', 'recipe_type_id', 'recipe_id');
    }

}
