<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category->name }}</title>
</head>
<body>

    <h1>{{ $category->name }}</h1>

    <p>
        ID категории: {{ $category->id }}
    </p>

    <p>
        Создана: {{ $category->created_at }}
    </p>

    <a href="{{ route('categories.edit', $category) }}">
        Редактировать
    </a>

    <br><br>

    <a href="{{ route('categories.index') }}">
        Назад к списку
    </a>

</body>
</html>