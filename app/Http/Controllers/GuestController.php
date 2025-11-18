<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\RecipeType;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index(){
        $categories = Category::latest()->get();

        $popularRecipes = RecipeType::where('name', 'Popular')->first()?->recipes()->latest()->take(3)->get();
        $trendingRecipes = RecipeType::where('name', 'Trending')->first()?->recipes()->latest()->take(6)->get();
        $fastRecipes = RecipeType::where('name', 'Fast')->first()?->recipes()->latest()->take(5)->get();
        $digitalRecipes = RecipeType::where('name', 'Digital')->first()?->recipes()->latest()->take(3)->get();
      return view('welcome',compact('popularRecipes', 'trendingRecipes', 'fastRecipes', 'digitalRecipes', 'categories'));
    }

    public function category(){
        $recipes = Recipe::with(['category', 'types'])->latest()->get();
      return view('category',compact('recipes'));
    }

    public function contact(){
      return view('contact');
    }
}
