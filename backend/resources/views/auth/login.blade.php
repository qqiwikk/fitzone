@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <section class="section">
        <div class="container">
            <div class="form-card form-card--narrow">
                <h2>Вход</h2>
                <p class="form-card__hint">Войдите, чтобы открыть личный кабинет.</p>

                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    <x-field name="email" label="E-mail">
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus
                               @class(['field__input', 'field__input--error' => $errors->has('email')])>
                    </x-field>

                    <x-field name="password" label="Пароль">
                        <input id="password" name="password" type="password" autocomplete="current-password"
                               @class(['field__input', 'field__input--error' => $errors->has('password')])>
                    </x-field>

                    <label class="checkbox">
                        <input type="checkbox" name="remember" value="1">
                        <span>Запомнить меня</span>
                    </label>

                    <button type="submit" class="btn btn--primary btn--block">Войти</button>
                </form>

                <p class="form-card__footer">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
            </div>
        </div>
    </section>
@endsection
