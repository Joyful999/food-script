<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function ingredients()
    {
        return $this->hasMany(Ingredient::class);
    }

    public function directions()
    {
        return $this->hasMany(Direction::class);
    }

    // public function types()
    // {
    //     return $this->belongsToMany(RecipeType::class);
    // }

    public function types()
    {
        return $this->belongsToMany(RecipeType::class, 'recipe_recipe_type', 'recipe_id', 'recipe_type_id');
    }
}
