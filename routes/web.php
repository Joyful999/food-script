<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\MealPlannerController;
use App\Http\Controllers\PlanMealController;
use App\Http\Controllers\ProFeatureController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RecipeGeneratorController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [GuestController::class, 'index'])->name('welcome');

Route::get('/dashboard',  function () {
    $user = Auth::user();
     if($user->role == 'user'){
        return redirect()->route('user.dashboard');
     }elseif ($user->role == 'admin') {
        return redirect()->route('admin.dashboard');
     }else {
        return redirect()->route('welcome');
     }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/category', [GuestController::class, 'category'])->name('category');
Route::get('/contact', [GuestController::class, 'contact'])->name('contact');





Route::middleware(['auth'])->group(function () {
    Route::get('/paystack/payment', [PaymentController::class, 'showPaymentPage'])->name('paystack.payment');
    Route::post('/paystack/initialize', [PaymentController::class, 'initialize'])->name('paystack.initialize');
    Route::get('/paystack/callback', [PaymentController::class, 'callback'])->name('paystack.callback');
});




Route::prefix('admin')->middleware(['auth', ])->group(function () {
   Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
   Route::get('/create-recipe', [RecipeController::class, 'createRecipe'])->name('admin.create-recipe');
   Route::post('/create-recipe', [RecipeController::class, 'addRecipe'])->name('admin.add-recipe');
   Route::get('/recipe-type', [RecipeController::class, 'recipeType'])->name('admin.recipe-type');
   Route::post('/add-recipe-type', [RecipeController::class, 'addRecipeType'])->name('admin.add-recipe-type');
   Route::get('/recipe-category', [RecipeController::class, 'recipeCategory'])->name('admin.recipe-category');
   Route::post('/add-recipe-category', [RecipeController::class, 'addRecipeCategory'])->name('admin.add-recipe-category');
   Route::get('/recipe-list', [RecipeController::class, 'recipeList'])->name('admin.recipe-list');
});


Route::prefix('user')->middleware(['auth', ])->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/category', [UserController::class, 'category'])->name('user.category');
    Route::get('/contact', [UserController::class, 'contact'])->name('user.contact');
    Route::get('/recipe-detail/{id}', [UserController::class, 'recipeDetail'])->name('user.recipe-detail');
    Route::post('/subscribe', [UserController::class, 'subscribe'])->name('user.subscribe');
    Route::post('/contact-us', [UserController::class, 'contactUs'])->name('user.contact-us');
    Route::get('/pro-feature', [ProFeatureController::class, 'proFeature'])->name('user.pro-feature');
    Route::get('/meal-planner', [PlanMealController::class, 'mealPlanner'])->name('user.meal-planner');
    Route::post('/meal-planner/generate', [PlanMealController::class, 'generate'])->name('user.meal-planner-generate');
    Route::get('/meal-plan-generated', [PlanMealController::class, 'mealGenerated'])->name('user.meal-plan-generated');
    Route::get('/recipe-generator', [RecipeGeneratorController::class, 'recipeGenerator'])->name('user.recipe-generator');
    Route::post('/recipe-generator/generate', [RecipeGeneratorController::class, 'generate'])->name('user.recipe-generator-generate');
});


require __DIR__.'/auth.php';
