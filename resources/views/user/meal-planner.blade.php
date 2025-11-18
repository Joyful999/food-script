<x-app-layout>




    <div class="max-w-5xl mx-auto p-4">
    {{-- <h1 class="text-2xl font-bold text-center mb-6">Weekly Meal Planner</h1> --}}

    @if(session('success'))
        <div class="bg-green-200 p-2 text-green-800 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- <form action="{{ route('user.meal-planner-store') }}" method="POST" class="mb-6">
        @csrf
        <div class="grid grid-cols-3 gap-4 mb-4">


            <select name="day" class="border p-2" required>
                <option value="">Select Day</option>

                    <option value="Sunday">Sunday</option>
                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednessday">Wednessday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                    <option value="Sartuday">Sartuday</option>

            </select>

            <select name="meal_type" class="border p-2" required>
                <option value="">Select Meal Type</option>
                @foreach($mealTypes as $type)
                    <option value="{{ $type }}">{{ $type }}</option>
                @endforeach
            </select>

            <input type="text" name="meal_name" placeholder="Enter meal (e.g. Rice & Beans)" class="border p-2" required>
        </div>







        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Save Meal</button>
    </form> --}}

    {{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($mealplans as $mealplan)
            <div class="bg-white rounded shadow p-4">
                <h2 class="text-xl font-semibold mb-2">{{ $mealplan->day }}</h2>
                @foreach($mealTypes as $type)
                    <p><strong>{{ $type }}:</strong>
                        {{ $plans[$mealplan->day]->firstWhere('meal_type', $type)->meal_name ?? 'Not set' }}
                    </p>
                @endforeach
            </div>
        @endforeach
    </div> --}}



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
