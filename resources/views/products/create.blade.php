<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить игру</title>
</head>
<body>

    <h1>Добавить игру</h1>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div>
            <label for="title">Название игры:</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
            >

            @error('title')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="short_description">Краткое описание:</label>
            <input
                type="text"
                id="short_description"
                name="short_description"
                value="{{ old('short_description') }}"
            >

            @error('short_description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="full_description">Полное описание:</label>
            <textarea
                id="full_description"
                name="full_description"
                rows="6"
                cols="50"
            >{{ old('full_description') }}</textarea>

            @error('full_description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="price">Цена:</label>
            <input
                type="number"
                id="price"
                name="price"
                step="0.01"
                min="0"
                value="{{ old('price') }}"
            >

            @error('price')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="age_limit">Возраст:</label>
            <input
                type="number"
                id="age_limit"
                name="age_limit"
                min="3"
                max="18"
                value="{{ old('age_limit') }}"
            >

            @error('age_limit')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="category_id">Категория:</label>

            <select id="category_id" name="category_id">
                <option value="">Выберите категорию</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="image_url">Логотип:</label>
            <input
                type="text"
                id="image_url"
                name="image_url"
                value="{{ old('image_url') }}"
            >

            @error('image_url')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="screenshot1">Скриншот 1:</label>
            <input
                type="text"
                id="screenshot1"
                name="screenshot1"
                value="{{ old('screenshot1') }}"
            >
        </div>

        <br>

        <div>
            <label for="screenshot2">Скриншот 2:</label>
            <input
                type="text"
                id="screenshot2"
                name="screenshot2"
                value="{{ old('screenshot2') }}"
            >
        </div>

        <br>

        <div>
            <label for="screenshot3">Скриншот 3:</label>
            <input
                type="text"
                id="screenshot3"
                name="screenshot3"
                value="{{ old('screenshot3') }}"
            >
        </div>

        <br>

        <div>
            <input type="hidden" name="is_on_sale" value="0">
            <label>
                <input
                    type="checkbox"
                    name="is_on_sale"
                    value="1"
                    {{ old('is_on_sale') ? 'checked' : '' }}
                >
                Игра со скидкой
            </label>
        </div>

        <div>
            <input type="hidden" name="is_top_game" value="0">
            <label>
                <input
                    type="checkbox"
                    name="is_top_game"
                    value="1"
                    {{ old('is_top_game') ? 'checked' : '' }}
                >
                Топ-игра
            </label>
        </div>

        <div>
            <input type="hidden" name="is_active" value="0">
            <label>
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    {{ old('is_active', 1) ? 'checked' : '' }}
                >
                Активна
            </label>
        </div>

        <br>

        <button type="submit">
            Сохранить игру
        </button>
    </form>

    <br>

    <a href="{{ route('products.index') }}">
        Назад к списку игр
    </a>

    <a href="{{ route('home') }}">
        На главную
    </a>

</body>
</html>