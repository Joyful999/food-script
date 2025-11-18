<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Recipe;
use App\Models\RecipeType;
use Illuminate\Http\Request;

class RecipeGeneratorController extends Controller
{
    public function recipeGenerator()
    {
         if (!Auth::user()->pro_access_expires_at || Auth::user()->pro_access_expires_at->isPast()) {
    return redirect()->route('paystack.payment')->with('error', 'Please subscribe to access this feature.');
}
        // Show intro page
        $types = RecipeType::all(); // Popular, Trending, Fast, Digital
        return view('user.recipe-generator', compact('types'));
    }

    


    public function generate(Request $request)
    {
        // $request->validate([
        //     'type_id' => 'required|exists:types,id',
        // ]);

        // Fetch one random recipe for this type
        $recipe = Recipe::whereHas('types', function($q) use ($request) {
        $q->where('recipe_types.id', $request->type_id); // ✅ use recipe_types table
        })->inRandomOrder()->first();

        $types = RecipeType::all();

        return view('user.recipe-generator', compact('types', 'recipe'))
            ->with('selectedType', $request->type_id);
    }

   

}
