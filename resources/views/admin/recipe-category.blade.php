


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

<h2>Add Recipe Category</h2>

<form action="{{route('admin.add-recipe-category')}}" method="POST">
    @csrf

    <label for="title">Recipe Category Name</label>
    <input type="text" name="name" id="title" placeholder="Recipe Type Name" required>

     <label for="title">Recipe Category Slug</label>
    <input type="text" name="slug" id="title" placeholder="Recipe Type Slug" required>




    <button type="submit">Add Recipe Category</button>
</form>





    </main>
</x-admin-layout>

















