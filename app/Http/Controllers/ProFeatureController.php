<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProFeatureController extends Controller
{
    public function proFeature() {
         $user = Auth::user();

        // Check if user has an active subscription
        if ($user->pro_access_expires_at && !$user->pro_access_expires_at->isPast()) {
            // Redirect subscribed users to meal planner directly
            return redirect()->route('user.meal-planner');
        }

        // Otherwise, show the payment page
        return view('user.pro-feature');
    
        // return view('user.pro-feature');
    }
}
