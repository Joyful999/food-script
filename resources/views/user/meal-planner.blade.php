<x-app-layout>




    <div class="max-w-5xl mx-auto p-4">
    {{-- <h1 class="text-2xl font-bold text-center mb-6">Weekly Meal Planner</h1> --}}

    @if(session('success'))
        <div class="bg-green-200 p-2 text-green-800 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

   


    <div class="container">

        <h1 style="color: #e3342f; text-align: center">Weekly Meal Planner</h1>

         <div   style="max-width: 800px; margin: 50px auto; text-align: center; padding: 20px; background: #fff; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <h1 style="color: #e3342f;">Plan Your Meals Effortlessly </h1>
        <p style="font-size: 18px; margin-bottom: 20px;">Welcome to your <strong>FoodScript Meal Planner</strong>. With one click, generate a personalized weekly meal plan with delicious recipes for <strong>breakfast, lunch, and dinner</strong>.</p>

        <form method="POST" action="{{ route('user.meal-planner-generate') }}">
            @csrf
            <button type="submit" style="background: #e3342f; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-size: 16px;">Generate My Meal Plan</button>
        </form>
    </div>
    </div>
<br><br>

    <div class="container">

        <h1 style="color: #e3342f; text-align: center">Recipe Generator</h1>

         <div   style="max-width: 800px; margin: 50px auto; text-align: center; padding: 20px; background: #fff; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <h1 style="color: #e3342f;">Genrate Your Recipes Effortlessly </h1>
        <p style="font-size: 18px; margin-bottom: 20px;">Welcome to your <strong>FoodScript Recipe Generator</strong></p>

        <form action="{{ route('user.recipe-generator') }}">

            <button type="submit" style="background: #e3342f; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-size: 16px;">Generate My Recipe</button>
        </form>
    </div>
    </div>



</div>

</x-app-layout>
