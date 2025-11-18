


<x-admin-layout>
    <main class="body-content"> <br><br><br><br>

        <style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #fff;
        color: #333;
        padding: 30px;
    }

    form {
        max-width: 700px;
        margin: auto;
        background: #fff0f0;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(255, 0, 0, 0.1);
        border: 1px solid #ffcccc;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    select,
    textarea {
        width: 100%;
        padding: 14px 16px;
        margin: 10px 0 20px;
        border: 1px solid #ff6666;
        border-radius: 8px;
        font-size: 16px;
        background-color: #fff;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    label {
        font-weight: bold;
        display: block;
        margin-top: 20px;
        color: #b30000;
    }

    input[type="checkbox"] {
        transform: scale(1.3);
        margin-right: 10px;
        accent-color: red;
    }

    button {
        background-color: #e60000;
        color: white;
        padding: 12px 24px;
        font-size: 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s ease;
        margin-top: 15px;
    }

    button:hover {
        background-color: #cc0000;
    }

    h2 {
        color: #e60000;
        text-align: center;
        margin-bottom: 30px;
    }
</style>

<h2>Create a New Recipe</h2>

<form action="{{route('admin.add-recipe')}}" method="POST" enctype="multipart/form-data">
    @csrf

    <label for="title">Recipe Title</label>
    <input type="text" name="title" id="title" placeholder="Recipe Title" required>

    <label for="description">Short Description</label>
    <textarea name="description" id="description" placeholder="Short Description"></textarea>

    <label for="cook_time">Cook Time (minutes)</label>
    <input type="number" name="cook_time" id="cook_time" placeholder="Cook Time (minutes)" required>

    <label for="image">Upload Image</label>
    <input type="file" name="image" id="image">

    <label for="category_id">Category</label>
    <select name="category_id" id="category_id" required>
        <option value="">Select Category</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>

    <label>Recipe Types</label>
    @foreach($types as $type)
        <div>
            <input type="checkbox" name="types[]" value="{{ $type->id }}" id="type_{{ $type->id }}">
            <label for="type_{{ $type->id }}" style="display: inline; font-weight: normal;">{{ $type->name }}</label>
        </div>
    @endforeach

    <label>Ingredients</label>
    <div id="ingredients-wrapper">
        <input type="text" name="ingredients[]" placeholder="Ingredient 1">
    </div>
    <button type="button" onclick="addIngredient()">Add More Ingredients</button>

    <label>Directions</label>
    <div id="directions-wrapper">
        <textarea name="directions[]" placeholder="Step 1"></textarea>
    </div>
    <button type="button" onclick="addDirection()">Add More Steps</button> <br>

    <button type="submit">Save Recipe</button>
</form>

<script>
    let ingredientCount = 1;
    let directionCount = 1;

    function addIngredient() {
        ingredientCount++;
        const wrapper = document.getElementById('ingredients-wrapper');
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'ingredients[]';
        input.placeholder = `Ingredient ${ingredientCount}`;
        wrapper.appendChild(input);
    }

    function addDirection() {
        directionCount++;
        const wrapper = document.getElementById('directions-wrapper');
        const textarea = document.createElement('textarea');
        textarea.name = 'directions[]';
        textarea.placeholder = `Step ${directionCount}`;
        wrapper.appendChild(textarea);
    }
</script>



    </main>
</x-admin-layout>

















