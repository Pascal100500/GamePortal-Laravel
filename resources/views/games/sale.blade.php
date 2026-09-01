@extends('layouts.main')

@section('title', 'Распродажа')

@section('content')

    <h2 class="catalog-title">Распродажа</h2>

    <div class="games-grid">

        @forelse($products as $product)

            <div class="game-card">

                <img
                    class="game-image"
                    src="{{ asset($product->image_url ?? 'images/games/default-game.webp') }}"
                    alt="{{ $product->title }}"
                >

                <div class="game-card-body">

                    <h3>{{ $product->title }}</h3>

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

                    <a
                        class="game-button"
                        href="{{ route('games.show', $product) }}"
                    >
                        Подробнее
                    </a>

                </div>

            </div>

        @empty

            <p>Игр на распродаже пока нет.</p>

        @endforelse

    </div>

@endsection