<html>
<head>
    <title>Create Category</title>
</head>
<body>
    <h1>Editar categoria</h1>
    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="name_category">Category Name:</label>
        <input type="text"  name="name_category" value="{{ $category->name_category }}">
        <br>
        <label for="description">Description:</label>
        <input type="text" name="description" value="{{ $category->description }}">
        <br>
        <input type="submit">
    </form>
    <button><a href="{{ route('categories.index') }}">Voltar para categorias</a></button>
</body>
</html>