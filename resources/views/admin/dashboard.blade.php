<x-admin-layout>
     <main class="body-content">
    <!-- Navigation Bar -->
  
    <div class="ms-content-wrapper">
      <div class="row">
        <div class="col-md-12">
          <h1 class="db-header-title">Welcome, {{Auth::user()->name}}</h1>


<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form><br>


        </div>



        <!-- Food Orders -->
        <div class="col-md-12">
          <div class="ms-panel">
            <div class="ms-panel-header">
              <h6>Recent Recipes</h6>
            </div>
            <div class="ms-panel-body">
              <div class="row">
@foreach ($recipes as $recipe)

<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
  <div class="ms-card no-margin">
    <div class="ms-card-img">
      <img src="{{ asset('image/' . $recipe->image) }}" alt="card_img" style="width: 200px; height: 150px;">
    </div>
    <div class="ms-card-body">
      <div class="ms-card-heading-title">
        <h6>{{ $recipe->title }}</h6>
        {{-- <span class="green-text"><strong>$25.00</strong></span> --}}
      </div>

      <div class="ms-card-heading-title">
        @foreach($recipe->types as $type)
        <p>Type <span class="red-text">{{ $type->name }}</span></p>
        @endforeach
        <p>Category <span class="red-text">{{ $recipe->category->name }}</span></p>
      </div>
    </div>
  </div>
</div>
@endforeach


              </div>
            </div>
          </div>
        </div>
        <!-- END/Food Orders -->


      </div>
    </div>
  </main>
</x-admin-layout>
