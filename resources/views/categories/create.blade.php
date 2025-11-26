<html>
<head>
    <title>Create Category</title>
</head>
<body>
    <h1>Criar nova categoria</h1>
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
    <button><a href="{{ route('categories.index') }}">Voltar para categorias</a></button>
</body>
</html>