<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать игру</title>
</head>
<body>

<h1>Редактировать игру</h1>

@if ($errors->any())
    <div>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.update', $product) }}" method="POST">

    @csrf
    @method('PUT')

    <p>
        <label>
            Название игры:
            <input
                type="text"
                name="title"
                value="{{ old('title', $product->title) }}"
            >
        </label>
    </p>

    <p>
        <label>
            Краткое описание:
            <input
                type="text"
                name="short_description"
                value="{{ old('short_description', $product->short_description) }}"
            >
        </label>
    </p>

    <p>
        <label>
            Полное описание:
            <textarea name="full_description" rows="7" cols="60">{{ old('full_description', $product->full_description) }}</textarea>
        </label>
    </p>

    <p>
        <label>
            Цена:
            <input
                type="number"
                name="price"
                step="0.01"
                min="0"
                value="{{ old('price', $product->price) }}"
            >
        </label>
    </p>

    <p>
        <label>
            Возраст:
            <input
                type="number"
                name="age_limit"
                min="3"
                max="18"
                value="{{ old('age_limit', $product->age_limit) }}"
            >
        </label>
    </p>

    <p>
        <label>
            Категория:

            <select name="category_id">
                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(old('category_id', $product->category_id) == $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>
    </p>

    <p>
        <label>
            Логотип:
            <input
                type="text"
                name="image_url"
                value="{{ old('image_url', $product->image_url) }}"
            >
        </label>
    </p>

    <p>
        <label>
            Скриншот 1:
            <input
                type="text"
                name="screenshot1"
                value="{{ old('screenshot1', $product->screenshot1) }}"
            >
        </label>
    </p>

    <p>
        <label>
            Скриншот 2:
            <input
                type="text"
                name="screenshot2"
                value="{{ old('screenshot2', $product->screenshot2) }}"
            >
        </label>
    </p>

    <p>
        <label>
            Скриншот 3:
            <input
                type="text"
                name="screenshot3"
                value="{{ old('screenshot3', $product->screenshot3) }}"
            >
        </label>
    </p>

    <p>
        <label>
            <input
                type="checkbox"
                name="is_on_sale"
                value="1"
                @checked(old('is_on_sale', $product->is_on_sale))
            >
            Игра со скидкой
        </label>
    </p>

    <p>
        <label>
            <input
                type="checkbox"
                name="is_top_game"
                value="1"
                @checked(old('is_top_game', $product->is_top_game))
            >
            Топ-игра
        </label>
    </p>

    <p>
        <label>
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', $product->is_active))
            >
            Активна
        </label>
    </p>

    <button type="submit">
        Сохранить изменения
    </button>

</form>

<p>
    <a href="{{ route('products.index') }}">
        Назад к списку игр
    </a>
</p>

</body>
</html>
