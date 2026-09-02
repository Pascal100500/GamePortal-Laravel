<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Категории</title>
</head>
<body>

    <h1>Категории игр</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('categories.create') }}">
        Добавить категорию
    </a>
    <a href="{{ route('home') }}">
        На главную
    </a>

    <hr>

    @forelse($categories as $category)
        <div>
            <strong>{{ $category->name }}</strong>

            <a href="{{ route('categories.show', $category) }}">
                Подробнее
            </a>

            <a href="{{ route('categories.edit', $category) }}">
                Редактировать
            </a>

            <form
                action="{{ route('categories.destroy', $category) }}"
                method="POST"
                style="display:inline;"
            >
                @csrf
                @method('DELETE')

                <button type="submit">
                    Удалить
                </button>
            </form>
        </div>
    @empty
        <p>Категорий пока нет.</p>
    @endforelse

</body>
</html>