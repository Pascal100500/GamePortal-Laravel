<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Игры</title>
</head>
<body>

    <h1>Список игр</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('products.create') }}">
        Добавить игру
    </a>

    <a href="{{ route('home') }}">
        На главную
    </a>

    <hr>

    @if($products->isEmpty())
        <p>Игр пока нет.</p>
    @else
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Цена</th>
                    <th>Возраст</th>
                    <th>Активна</th>
                    <th>Скидка</th>
                    <th>Топ</th>
                    <th>Действия</th>
                </tr>
            </thead>

            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>

                        <td>{{ $product->title }}</td>

                        <td>
                            {{ $product->category?->name ?? 'Без категории' }}
                        </td>

                        <td>
                            {{ $product->price }} руб.
                        </td>

                        <td>
                            {{ $product->age_limit }}+
                        </td>

                        <td>
                            {{ $product->is_active ? 'Да' : 'Нет' }}
                        </td>

                        <td>
                            {{ $product->is_on_sale ? 'Да' : 'Нет' }}
                        </td>

                        <td>
                            {{ $product->is_top_game ? 'Да' : 'Нет' }}
                        </td>

                        <td>
                            <a href="{{ route('products.show', $product) }}">
                                Подробнее
                            </a>

                            <a href="{{ route('products.edit', $product) }}">
                                Редактировать
                            </a>

                            <form
                                action="{{ route('products.destroy', $product) }}"
                                method="POST"
                                style="display:inline;"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Удалить
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>