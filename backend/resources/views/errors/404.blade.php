@extends('layouts.app')

@section('title', 'Страница не найдена')

@section('content')
    <section class="section">
        <div class="container empty">
            <h1 class="section__title">404</h1>
            <p class="section__subtitle">Такой страницы нет. Возможно, она переехала или вы ошиблись в адресе.</p>
            <a href="{{ route('home') }}" class="btn btn--primary">На главную</a>
        </div>
    </section>
@endsection
