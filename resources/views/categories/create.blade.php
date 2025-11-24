<html>
<head>
    <title>Create Category</title>
</head>
<body>
    <h1>Create a New Category</h1>
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <label for="name_category">Category Name:</label>
        <input type="text"  name="name_category" >
        <br>
        <label for="description">Description:</label>
        <input type="text" name="description">
        <br>
        <input type="submit">
    </form>
    <button><a href="{{ route('categories.index') }}">Back to Categories</a></button>''
</body>
</html>