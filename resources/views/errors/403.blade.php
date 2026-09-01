@extends('layouts.main')

@section('content')
    <div>
        <h1>Нет прав доступа!</h1>

        <p>У вас недостаточно прав для просмотра этой страницы.</p>

        <a href="{{ route('games.index') }}">
            Вернуться к играм
        </a>
    </div>
@endsection