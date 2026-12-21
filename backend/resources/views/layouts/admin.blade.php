@extends('layouts.app')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Админ-панель</h1>
            <p>Заявки, абонементы и фотографии клуба.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="stats admin-stats">
                @foreach ($stats as $label => $value)
                    <div class="stat"><div class="stat__value">{{ $value }}</div><div class="stat__label">{{ $label }}</div></div>
                @endforeach
            </div>

            <nav class="filters mt-32" aria-label="Разделы админ-панели">
                <a href="{{ route('admin.index') }}" @class(['active' => request()->routeIs('admin.index')])>Заявки</a>
                <a href="{{ route('admin.memberships') }}" @class(['active' => request()->routeIs('admin.memberships')])>Абонементы</a>
                <a href="{{ route('admin.photos') }}" @class(['active' => request()->routeIs('admin.photos')])>Фото галереи</a>
            </nav>

            <div class="form-card mt-32">
                @yield('panel')
            </div>
        </div>
    </section>
@endsection
