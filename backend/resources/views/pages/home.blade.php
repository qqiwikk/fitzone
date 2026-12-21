@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <section class="hero">
        <div class="container hero__inner">
            <div class="hero__text">
                <span class="hero__label">Фитнес-клуб в центре Минска</span>
                <h1>Тренируйся <span>с удовольствием</span> — результат не заставит ждать</h1>
                <p>
                    Тренажёрный зал, бассейн, единоборства и более 40 групповых занятий в неделю.
                    Первая тренировка — бесплатно.
                </p>
                <div class="hero__buttons">
                    <a href="{{ route('contacts', ['subject' => 'Пробная тренировка в тренажёрном зале']) }}" class="btn btn--primary">Записаться на пробную</a>
                    <a href="{{ route('prices') }}" class="btn btn--outline">Абонементы</a>
                </div>
            </div>
            <div class="hero__image">
                <img src="{{ asset('images/hero.svg') }}" alt="Спортсмен со штангой">
            </div>
        </div>
    </section>

    <section class="section section--white">
        <div class="container stats">
            @foreach ($stats as $value => $label)
                <div class="stat"><div class="stat__value">{{ $value }}</div><div class="stat__label">{{ $label }}</div></div>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section__title">Направления</h2>
            <p class="section__subtitle">
                Подберём нагрузку под любую цель: похудеть, набрать форму или подготовиться к соревнованиям.
            </p>
            <div class="cards">
                @foreach ($directions as $direction)
                    <div class="card">
                        <div class="card__icon">{{ $direction['icon'] }}</div>
                        <h3>{{ $direction['title'] }}</h3>
                        <p>{{ $direction['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($photos->isNotEmpty())
        <section class="section section--white">
            <div class="container">
                <h2 class="section__title">Жизнь клуба</h2>
                <p class="section__subtitle">Свежие фотографии из галереи.</p>
                <div class="gallery">
                    @foreach ($photos as $photo)
                        <x-photo-card :photo="$photo" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="container">
            <div class="cta">
                <h2>Первая тренировка — бесплатно</h2>
                <p>Оставьте заявку, и администратор подберёт удобное время.</p>
                <a href="{{ route('contacts') }}" class="btn btn--primary">Оставить заявку</a>
            </div>
        </div>
    </section>
@endsection
