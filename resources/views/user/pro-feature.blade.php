<x-app-layout>
     <section class="inner-page-banner bg-common" data-bg-image="img/figure/inner-page-banner1.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumbs-area">
                            <h1>Recipe Generator & Meal Planner (Pro Feature)</h1>
                            <ul>
                                <li>
                                    <a href="{{route('user.dashboard')}}">Home</a>
                                </li>
                                <li>Pro feature</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>


      <div class="min-h-screen flex items-center justify-center bg-red-100 p-6">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl text-center p-10 border border-red-200">
        <h1 class="text-4xl font-extrabold text-red-600 mb-4" style="margin-top: 20px;">Go Pro with FoodScript</h1>
        <h3 class="text-lg text-gray-700 mb-6">
            Supercharge your cooking game with our all-in-one
            <span class="text-red-500 font-semibold">Meal Planner</span> &
            <span class="text-red-500 font-semibold">Recipe Generator</span>.
            Make every meal count
        </h3>

        <div class="bg-red-50 p-6 rounded-xl text-left mb-6 mx-auto w-full max-w-md" >
            <ul class="space-y-3 text-gray-800 text-base" style="text-align: center;">
               <h4><li> <strong>Weekly Meal Planner</strong> – Plan 3-square meals with ease</li></h4>
               <h4><li> <strong>Recipe Generator</strong> – Generate Recipe by Type</li></h4>
               <h4><li> <strong>One Time Subscription</strong> – Unlock both features instantly</li></h4>
            </ul>
        </div>

        <form action="{{route('paystack.initialize')}}" method="POST">
            @csrf
            {{-- <a href="{{route('user.meal-planner')}}"> --}}

                <button style="color: white; background: red; cursor: pointer; border: none; height: 50px; width: 300px; font-size: 20px; font-family: 'Times New Roman', Times, serif">
                     Unlock All – $100 / month
                </button>
            </a>
        </form>
{{-- ₦ --}}
        <h6 class="mt-4 text-sm text-gray-500">
            {{-- Cancel anytime. Enjoy full access to premium tools that makes cooking smarter. --}}
        </h6>
    </div>
</div>



</x-app-layout>
