@extends('layouts.app')

@section('title', 'Абонементы')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Абонементы</h1>
            <p>Выберите формат, который подходит под ваш график. Заморозка до 30 дней — во всех тарифах.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="prices">
                @foreach ($plans as $plan)
                    <x-plan-card :plan="$plan" />
                @endforeach
            </div>
            <p class="section__subtitle mt-32">Оформите абонемент на сайте и оплатите его на ресепшене при первом визите — наличными или картой.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cta">
                <h2>Не уверены, какой тариф выбрать?</h2>
                <p>Приходите на бесплатную пробную тренировку — подскажем на месте.</p>
                <a href="{{ route('contacts') }}" class="btn btn--primary">Записаться</a>
            </div>
        </div>
    </section>
@endsection
