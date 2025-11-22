<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Direction;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\RecipeType;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function createRecipe() {
        $categories = Category::all();
        $types = RecipeType::all();
        return view('admin.create-recipe',compact('categories', 'types'));
    }

    public function recipeCategory() {
        return view('admin.recipe-category');
    }

    public function recipeList() {
        $recipes = Recipe::with(['category', 'types'])->latest()->get();
        return view('admin.recipe-list',compact('recipes'));
    }

    public function addRecipeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:225',
            'slug' => 'required|string|max:225',
        ]);

        $recipeType = new Category();
        $recipeType->name = $request->name;
        $recipeType->slug = $request->slug;
        $recipeType->save();

        return redirect()->route('admin.recipe-category')->with('success', 'Recipe Category added successfully!');
    }



    public function addRecipeType(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:225',
            'slug' => 'required|string|max:225',
        ]);

        $recipeType = new RecipeType();
        $recipeType->name = $request->name;
        $recipeType->slug = $request->slug;
        $recipeType->save();

        return redirect()->route('admin.recipe-type')->with('success', 'Recipe Type added successfully!');
    }

    public function recipeType() {
        return view('admin.recipe-type');
    }

    public function addRecipe(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'cook_time' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|mimes:jpg,png,jpeg',
        'ingredients' => 'required|array',
        'ingredients.*' => 'required|string',
        'directions' => 'required|array',
        'directions.*' => 'required|string',
        'types' => 'nullable|array',
        'types.*' => 'exists:recipe_types,id',
    ]);

    // Handle image upload
    $newImageName = time() . '-' . $request->name . '-' . $request->image->extension();
        $request->image->move(public_path('image'), $newImageName);

    // Create Recipe
    $recipe = Recipe::create([
        'title' => $request->title,
        'description' => $request->description,
        'cook_time' => $request->cook_time,
        'category_id' => $request->category_id,
        'image' => $newImageName,
    ]);

    // Add Ingredients
    foreach ($request->ingredients as $ingredient) {
        Ingredient::create([
            'recipe_id' => $recipe->id,
            'name' => $ingredient,
        ]);
    }

    // Add Directions
    foreach ($request->directions as $index => $step) {
        Direction::create([
            'recipe_id' => $recipe->id,
            'step_number' => $index + 1,
            'step' => $step,
        ]);
    }

    // Attach Recipe Types
    if ($request->has('types')) {
        $recipe->types()->attach($request->types);
    }

    return redirect()->route('admin.create-recipe')->with('success', 'Recipe added successfully!');
}

}
