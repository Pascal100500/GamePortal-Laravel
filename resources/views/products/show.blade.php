<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->title }}</title>
</head>
<body>

    <h1>{{ $product->title }}</h1>

    <p>
        <strong>Категория:</strong>
        {{ $product->category?->name ?? 'Без категории' }}
    </p>

    <p>
        <strong>Краткое описание:</strong>
        {{ $product->short_description }}
    </p>

    <p>
        <strong>Полное описание:</strong>
        {{ $product->full_description }}
    </p>

    <p>
        <strong>Цена:</strong>
        {{ $product->price }} руб.
    </p>

    <p>
        <strong>Возраст:</strong>
        {{ $product->age_limit }}+
    </p>

    <p>
        <strong>Активна:</strong>
        {{ $product->is_active ? 'Да' : 'Нет' }}
    </p>

    <p>
        <strong>Со скидкой:</strong>
        {{ $product->is_on_sale ? 'Да' : 'Нет' }}
    </p>

    <p>
        <strong>Топ-игра:</strong>
        {{ $product->is_top_game ? 'Да' : 'Нет' }}
    </p>

    <p>
        <strong>Обложка:</strong>
    </p>

    <img
        src="{{ asset($product->image_url ?? 'images/games/default-game.webp') }}"
        alt="{{ $product->title }}"
        width="300"
    >

    <br><br>

    <a href="{{ route('products.edit', $product) }}">
        Редактировать
    </a>

    <br><br>

    <a href="{{ route('products.index') }}">
        Назад к списку игр
    </a>

</body>
</html>