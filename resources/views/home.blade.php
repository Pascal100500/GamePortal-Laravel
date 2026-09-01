@extends('layouts.main')

@section('title', 'Главная')

@section('content')

    <div class="welcome-block">

        <h2>Добро пожаловать в GameStore 🎮</h2>

        <p>
            GameStore — это учебный интернет-магазин компьютерных игр.
            Здесь можно познакомиться с каталогом игр, посмотреть информацию
            о них и приобрести понравившиеся игры.
        </p>

        <hr>

        <p class="video-title">
            Нажмите «Воспроизведение», чтобы запустить видео (пока что проблемы с перемоткой)
        </p>

        <div class="video-container">

            <video controls>
                <source
                    src="{{ asset('videos/gamestore.mp4') }}"
                    type="video/mp4"
                >

                Ваш браузер не поддерживает воспроизведение видео.
            </video>

        </div>

    </div>

@endsection