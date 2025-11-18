<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\MealPlan;
use App\Models\Recipe;
use Illuminate\Http\Request;

class PlanMealController extends Controller
{
    public function mealPlanner()
    {
         $user = Auth::user();

        // If user is not logged in
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }


            if (!Auth::user()->pro_access_expires_at || Auth::user()->pro_access_expires_at->isPast()) {
           return redirect()->route('paystack.payment')->with('error', 'Please subscribe to access this feature.');
            }

        return view('user.meal-planner');
    }


    


     public function generate(Request $request)
    {

         // load categories and key them by lowercase name
        $categories = Category::all()
            ->mapWithKeys(function ($c) {
                return [strtolower(trim($c->name)) => $c];
            });



        // get category IDs
        $breakfastId = $categories['breakfast']->id;
        $lunchId     = $categories['lunch']->id;
        $dinnerId    = $categories['dinner']->id;

$days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

        $mealPlan = [];

        foreach ($days as $day) {
            $mealPlan[$day] = [
                'breakfast' => Recipe::where('category_id', $breakfastId)->inRandomOrder()->first(),
                'lunch'     => Recipe::where('category_id', $lunchId)->inRandomOrder()->first(),
                'dinner'    => Recipe::where('category_id', $dinnerId)->inRandomOrder()->first(),
            ];
        }

        return view('user.meal-plan-generated', compact('mealPlan'));

    }


}
