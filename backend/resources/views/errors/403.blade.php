@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')
    <section class="section">
        <div class="container empty">
            <h1 class="section__title">403</h1>
            <p class="section__subtitle">{{ $exception->getMessage() ?: 'Доступ к этой странице есть только у администратора.' }}</p>
            <a href="{{ route('home') }}" class="btn btn--primary">На главную</a>
        </div>
    </section>
@endsection
