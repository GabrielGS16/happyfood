<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>categories-index</title>
</head>
<body>
    <h1>categoria</h1>
    <ul>
        @foreach($categories as $category)
            <li>{{ $category->name_category }} - {{ $category->description }} <a href="{{ route('categories.edit', $category->id) }}">Edit</a>| <form action="{{ route('categories.destroy', $category->id) }}" method="POST">@csrf @method('DELETE')<input type="submit" value="excluir"></form>
</li>
        @endforeach
    </ul>
         <button><a href="{{ route('categories.create') }}">Create New Category</a></button>
</body>
</html> 