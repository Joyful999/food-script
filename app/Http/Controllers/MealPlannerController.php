<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MealPlannerController extends Controller
{
     public function mealPlanner()
    {
        // $mealplans = MealPlan::latest()->get();

        // $mealTypes = ['Breakfast', 'Lunch', 'Dinner'];
        // $plans = MealPlan::where('user_id', Auth::id())->get()->groupBy('day');

        // return view('user.meal-planner', compact('mealplans', 'mealTypes', 'plans'));

        //  $user = auth()->user();
        // $mealPlans = MealPlan::where('user_id', $user->id)->get()->keyBy('day');

        // $days = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];

        return view('user.meal-planner');
    }




    public function store(Request $request)
    {
        // $request->validate([
        //     'day' => 'required',
        //     'meal_type' => 'required',
        //     'meal_name' => 'required'
        // ]);

        // MealPlan::updateOrCreate(
        //     [
        //         'user_id' => Auth::id(),
        //         'day' => $request->day,
        //         'meal_type' => $request->meal_type
        //     ],
        //     ['meal_name' => $request->meal_name]
        // );

             $request->validate([
            'breakfast' => 'required|string',
            'lunch' => 'required|string',
            'dinner' => 'required|string',
        ]);


        // $user = auth()->user();

        // foreach ($request->meals as $day => $mealTypes) {



        $mealPlan = new MealPlan();

        $mealPlan->user_id = Auth::id();
        $mealPlan->breakfast = $request->breakfast;
        $mealPlan->lunch = $request->lunch;
        $mealPlan->dinner = $request->dinner;
        $mealPlan->save();

        //}

        return redirect()->back()->with('success', 'Meal plan saved!');
    }
}
