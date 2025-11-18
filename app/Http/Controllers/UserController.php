<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ContactUs;
use App\Models\NewsLater;
use App\Models\Recipe;
use App\Models\RecipeType;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() {
        $categories = Category::latest()->get();

        $popularRecipes = RecipeType::where('name', 'Popular')->first()?->recipes()->latest()->take(3)->get();
        $trendingRecipes = RecipeType::where('name', 'Trending')->first()?->recipes()->latest()->take(6)->get();
        $fastRecipes = RecipeType::where('name', 'Fast')->first()?->recipes()->latest()->take(5)->get();
        $digitalRecipes = RecipeType::where('name', 'Digital')->first()?->recipes()->latest()->take(3)->get();


        // $recipes = Recipe::with(['category', 'types'])->latest()->take(3)->get();
        return view('user.dashboard',compact('popularRecipes', 'trendingRecipes', 'fastRecipes', 'digitalRecipes', 'categories'));
    }

    public function category() {
        $recipes = Recipe::with(['category', 'types'])->latest()->get();
        return view('user.category',compact('recipes'));
    }

     public function contact() {
        return view('user.contact');
    }

    public function recipeDetail($id) {
        $categories = Category::latest()->get();
        $recipes = Recipe::with(['category', 'types'])->latest()->take(5)->get();
        $recipe = Recipe::with(['category', 'types', 'ingredients', 'directions'])->findOrFail($id);
        return view('user.recipe-detail',compact('recipe','recipes', 'categories'));
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscribers,email',
        ]);

        $subscribers = new Subscriber();
        $subscribers->email = $request->email;
        $subscribers->save();

        return back()->with('success', 'Thanks for subscribing to our newsletter!');
    }

    public function contactUs(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string',
            'message' => 'required|string',
        ]);

        $contact_us = new ContactUs();
        $contact_us->name = $request->name;
        $contact_us->email = $request->email;
        $contact_us->message = $request->message;
        $contact_us->save();

        return back()->with('success', 'Thanks for contacting us');
    }
}
