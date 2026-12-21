@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <section class="section">
        <div class="container">
            <div class="form-card form-card--narrow">
                <h2>Регистрация</h2>
                <p class="form-card__hint">Личный кабинет: история заявок и свои фото в галерее.</p>

                <form method="POST" action="{{ route('register') }}" novalidate>
                    @csrf

                    <x-field name="name" label="Имя">
                        <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="80" autocomplete="name" autofocus
                               @class(['field__input', 'field__input--error' => $errors->has('name')])>
                    </x-field>

                    <x-field name="email" label="E-mail">
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email"
                               @class(['field__input', 'field__input--error' => $errors->has('email')])>
                    </x-field>

                    <x-field name="password" label="Пароль (от 8 символов, буквы и цифры)">
                        <input id="password" name="password" type="password" autocomplete="new-password"
                               @class(['field__input', 'field__input--error' => $errors->has('password')])>
                    </x-field>

                    <x-field name="password_confirmation" label="Повторите пароль">
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="field__input">
                    </x-field>

                    <button type="submit" class="btn btn--primary btn--block">Зарегистрироваться</button>
                </form>

                <p class="form-card__footer">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
            </div>
        </div>
    </section>
@endsection
