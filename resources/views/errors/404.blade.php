@extends('layouts.main')

@section('title', 'Игра не найдена')

@section('content')

    <div>
        <h1>Игра не найдена!</h1>

        <p>
            Возможно, эта игра была удалена или сейчас недоступна.
        </p>

        <a href="{{ route('games.index') }}">
            Вернуться к каталогу игр
        </a>
    </div>

@endsection