<x-app-layout>

     <style>

        tr:nth-child(even) { background: #f8f9fa; }
        a { color: #0000009d; text-decoration: none; font-weight: bold; }
    </style>



    <div style="max-width: 1100px; margin: 30px auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <h1 style="text-align: center; color: #e3342f; margin-bottom: 20px;"> Your Weekly Meal Plan</h1>
        <h4 style="text-align: center; color: #e3342f; margin-bottom: 20px;">Click on each Recipe for full Recipe detail</h4>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <tr >
                <th style="border: 1px solid #ddd; padding: 15px; text-align: center; background: #e3342f; color: white;">Day</th>
                <th style="border: 1px solid #ddd; padding: 15px; text-align: center; background: #e3342f; color: white;">Breakfast</th>
                <th style="border: 1px solid #ddd; padding: 15px; text-align: center; background: #e3342f; color: white;">Lunch</th>
                <th style="border: 1px solid #ddd; padding: 15px; text-align: center; background: #e3342f; color: white;">Dinner</th>
            </tr>
            @foreach($mealPlan as $day => $meals)
            <tr>
                <td style="border: 1px solid #ddd; padding: 15px; text-align: center;"><strong>{{ $day }}</strong></td>

                <td style="border: 1px solid #ddd; padding: 15px; text-align: center;">
                    <a href="{{ route('user.recipe-detail', $meals['breakfast']->id) }}"
                               class="text-red-600 hover:underline"> {{ $meals['breakfast']->title }} </a></td>

                <td style="border: 1px solid #ddd; padding: 15px; text-align: center;">  <a href="{{ route('user.recipe-detail', $meals['lunch']->id) }}"
                               class="text-red-600 hover:underline">{{ $meals['lunch']->title }}</a></td>

                <td style="border: 1px solid #ddd; padding: 15px; text-align: center;">  <a href="{{ route('user.recipe-detail', $meals['dinner']->id) }}"
                               class="text-red-600 hover:underline"> {{ $meals['dinner']->title }} </a></td>
            </tr>
            @endforeach
        </table>
    </div>

</x-app-layout>
