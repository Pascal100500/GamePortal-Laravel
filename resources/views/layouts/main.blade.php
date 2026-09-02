<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'GameStore')</title>
    @vite(['resources/css/app.css'])
</head>

<body>

<header>
    <h1>🎮 GameStore</h1>

    <div class="user-panel">

        @auth
            <span>{{ auth()->user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit">
                    Выйти
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}">Вход</a>
            <a href="{{ route('register') }}">Регистрация</a>
        @endguest

    </div>
</header>

<nav>
    @auth
        @if(auth()->user()->role === 'admin')

            <a href="{{ route('categories.index') }}">
                 Управление категориями
            </a>
            
            <a href="{{ route('products.index') }}">
                Управление играми
             </a>

             <a href="{{ route('products.create') }}">
                 Добавить игру
             </a>
        @endif
    @endauth

    <a href="/">Главная</a>
    <a href="{{ route('games.index') }}">Игры</a>
    <a href="{{ route('about') }}">О разработчике</a>
</nav>

<div class="page">

    <aside>
        <a href="{{ route('games.index') }}">
            Купить игру
        </a>

        <a href="{{ route('games.sale') }}">
            Распродажа
        </a>

        <a href="{{ route('games.top') }}">
            Топ игр
        </a>
    </aside>

    <main>
        @yield('content')
    </main>

</div>

<footer>
    © 2026 GameStore
</footer>

</body>
</html>