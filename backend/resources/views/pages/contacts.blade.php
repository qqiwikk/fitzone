@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Контакты</h1>
            <p>Запишитесь на бесплатную пробную тренировку или задайте вопрос.</p>
        </div>
    </section>

    <section class="section">
        <div class="container contacts-grid">
            <ul class="contact-list">
                <li><div class="card__icon">📍</div><div><b>Адрес</b><span>г. Минск, ул. Спортивная, 12</span></div></li>
                <li><div class="card__icon">📞</div><div><b>Телефон</b><span>+375 (29) 123-45-67</span></div></li>
                <li><div class="card__icon">✉️</div><div><b>E-mail</b><span>hello@fitzone.by</span></div></li>
                <li><div class="card__icon">🕒</div><div><b>Часы работы</b><span>Пн–Пт 6:30–23:00, Сб–Вс 8:00–22:00</span></div></li>
            </ul>

            <div class="form-card">
                <h2>Заявка</h2>
                <p class="form-card__hint">Поля со звёздочкой обязательны. Ответим в течение рабочего дня.</p>

                <form method="POST" action="{{ route('contacts.store') }}" novalidate>
                    @csrf

                    <div class="form-row">
                        <x-field name="name" label="Имя *">
                            <input id="name" name="name" type="text" value="{{ old('name', auth()->user()?->name) }}" maxlength="80" autocomplete="name"
                                   @class(['field__input', 'field__input--error' => $errors->has('name')])>
                        </x-field>

                        <x-field name="phone" label="Телефон">
                            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="+375 29 123-45-67" autocomplete="tel"
                                   @class(['field__input', 'field__input--error' => $errors->has('phone')])>
                        </x-field>
                    </div>

                    <x-field name="email" label="E-mail *">
                        <input id="email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email"
                               @class(['field__input', 'field__input--error' => $errors->has('email')])>
                    </x-field>

                    <x-field name="subject" label="Тема *">
                        <select id="subject" name="subject" @class(['field__input', 'field__input--error' => $errors->has('subject')])>
                            <option value="">— выберите —</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject }}" @selected($selected === $subject)>{{ $subject }}</option>
                            @endforeach
                        </select>
                    </x-field>

                    <x-field name="message" label="Сообщение *">
                        <textarea id="message" name="message" maxlength="2000"
                                  placeholder="Например: хочу попробовать бокс, удобно по вечерам"
                                  @class(['field__input', 'field__input--error' => $errors->has('message')])>{{ old('message') }}</textarea>
                    </x-field>

                    <label class="checkbox">
                        <input type="checkbox" name="agreement" value="1" @checked(old('agreement'))>
                        <span>Согласен на обработку персональных данных</span>
                    </label>
                    @error('agreement')
                        <span class="field__error">{{ $message }}</span>
                    @enderror

                    <button type="submit" class="btn btn--primary btn--block">Отправить заявку</button>
                </form>
            </div>
        </div>
    </section>
@endsection
