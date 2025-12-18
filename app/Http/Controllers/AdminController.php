<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index() {
        $recipes = Recipe::with(['category', 'types'])->latest()->take(16)->get();
        return view('admin.dashboard',compact('recipes'));
    }


}
