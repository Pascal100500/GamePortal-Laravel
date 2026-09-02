@extends('layouts.main')

@section('content')

    <h1>{{ $product->title }}</h1>

    <img
        src="{{ asset($product->image_url ?? 'images/games/default-game.webp') }}"
        alt="{{ $product->title }}"
        style="max-width: 300px;"
    >

    <p>
        <strong>Категория:</strong>
        {{ $product->category?->name ?? 'Без категории' }}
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
        <strong>Описание:</strong>
        {{ $product->full_description }}
    </p>

    @if($product->screenshot1 || $product->screenshot2 || $product->screenshot3)

    <h3>Скриншоты</h3>

    <div class="screenshots">

        @if($product->screenshot1)
            <img
                src="{{ asset($product->screenshot1) }}"
                alt="Скриншот {{ $product->title }}"
            >
        @endif

        @if($product->screenshot2)
            <img
                src="{{ asset($product->screenshot2) }}"
                alt="Скриншот {{ $product->title }}"
            >
        @endif

        @if($product->screenshot3)
            <img
                src="{{ asset($product->screenshot3) }}"
                alt="Скриншот {{ $product->title }}"
            >
        @endif

    </div>

@endif

    @auth
    <form action="{{ route('games.buy', $product) }}" method="POST">
        @csrf

        <button type="submit">
            Купить
        </button>
    </form>
    @else
    <p>
        Для покупки необходимо
        <a href="{{ route('login') }}">войти</a>
        в аккаунт.
    </p>
    @endauth

    @if(session('success'))
    <p>{{ session('success') }}</p>
    @endif

    @if(session('error'))
    <p>{{ session('error') }}</p>
    @endif

    @auth
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('products.edit', $product) }}">
                 Редактировать
             </a>
        @endif
    @endauth

    <a href="{{ route('games.index') }}">
        Назад к играм
    </a>

@endsection