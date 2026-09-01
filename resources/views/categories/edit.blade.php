<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование категории</title>
</head>
<body>

    <h1>Редактирование категории</h1>

    <form
        action="{{ route('categories.update', $category) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div>
            <label for="name">Название категории:</label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $category->name) }}"
            >

            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">
            Сохранить изменения
        </button>
    </form>

    <br>

    <a href="{{ route('categories.index') }}">
        Назад к списку
    </a>

</body>
</html>