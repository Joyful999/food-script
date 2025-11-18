<x-app-layout>
   <div style="max-width: 800px; margin: 30px auto; padding: 30px; background-color: #fff; border-radius: 10px; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">

    <h1 style="font-size: 28px; font-weight: bold; color: #c00; margin-bottom: 20px;">
        Recipe Generator
    </h1>

    <p style="margin-bottom: 25px; font-size: 18px; color: #444; line-height: 1.6;">
        Discover new and exciting recipes in just one click!<br>
        Choose your recipe type and let <span style="color:#c00; font-weight: bold;">FoodScript</span> surprise you. 
    </p>

    <!-- Form to choose type -->
    <form action="{{ route('user.recipe-generator-generate') }}" method="POST" style="margin-bottom: 30px;">
        @csrf
        <div style="margin-bottom: 20px; text-align: left;">
            <label style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">
                Select Recipe Type:
            </label>
            <select id="type_id" name="type_id"
                style="width: 100%; padding: 12px; border: 2px solid #c00; border-radius: 6px; font-size: 16px; outline: none;"
                required>
                <option value=""> Choose Recipe Type </option>
                @foreach($types as $type)
                    <option value="{{ $type->id }}" {{ (isset($selectedType) && $selectedType == $type->id) ? 'selected' : '' }}>
                        {{ ucfirst($type->name) }}
                    </option>
                @endforeach
            </select>
        </div>

        <button id="generateBtn" type="submit"
            style="background-color: #c00; color: #fff; padding: 12px 25px; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background 0.3s;">
            Generate Recipe
        </button>
    </form>

    <!-- Show generated recipe if exists -->

</div>

<br><br>

<div id="recipesContainer" class="grid grid-cols-1 md:grid-cols-2 gap-6">
@if(isset($recipe))

        @if($recipe->image)


 <div  class="col-lg-4 col-md-6 col-sm-6 col-12">
     <div  class="category-box-layout1">
         <figure class="item-figure"><a href="{{route('user.recipe-detail', $recipe->id)}}"><img src="{{ asset('image/' . $recipe->image) }}" style="width: 400px; height: 300px;"
                     alt="Product"></a></figure>
         <div class="item-content">
             <h3 class="item-title"><a href="{{route('user.recipe-detail', $recipe->id)}}">{{ $recipe->title }}</a></h3>
             <span class="sub-title">{{ $recipe->category->name }}</span>
         </div>
     </div>


    </div>

        @endif



@endif
</div>

<script>
document.getElementById('generateBtn').addEventListener('click', function() {
    let typeId = document.getElementById('type_id').value;
    if (!typeId) {
        alert("Please select a recipe type first.");
        return;
    }

    fetch("{{ route('user.recipe-generator-generate') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json"
        },
        body: JSON.stringify({ type_id: typeId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.html) {
            document.getElementById('recipesContainer').insertAdjacentHTML('beforeend', data.html);
        } else {
            alert("No recipe found.");
        }
    })
    .catch(err => console.error(err));
});
</script>
</x-app-layout>

{{-- <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                        <div class="category-box-layout1">
                            <figure class="item-figure"><a href="{{route('user.recipe-detail', $recipe->id)}}"><img src="{{ asset('image/' . $recipe->image) }}" style="width: 400px; height: 300px;"
                                        alt="Product"></a></figure>
                            <div class="item-content">
                                <h3 class="item-title"><a href="{{route('user.recipe-detail', $recipe->id)}}">{{ $recipe->title }}</a></h3>
                                <span class="sub-title">{{ $recipe->category->name }}</span>
                            </div>
                        </div>
                    </div> --}}
