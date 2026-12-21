@extends('layouts.app')

@section('title', 'Покупка абонемента «'.$plan->name.'»')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Покупка абонемента</h1>
            <p>Проверьте тариф, выберите дату начала и подтвердите заказ.</p>
        </div>
    </section>

    <section class="section">
        <div class="container contacts-grid">
            <x-plan-card :plan="$plan" :action="false" />

            <div class="form-card">
                <h2>Оформление</h2>

                @if ($pending)
                    <p class="form-card__hint">
                        У вас уже есть абонемент «{{ $pending->plan->name }}», который ждёт оплаты
                        ({{ $pending->price }} BYN). Оплатите его на ресепшене или отмените в личном кабинете,
                        чтобы оформить новый.
                    </p>
                    <a href="{{ route('dashboard') }}" class="btn btn--primary btn--block">В личный кабинет</a>
                @else
                    <p class="form-card__hint">
                        Абонемент действует {{ $plan->duration_days }} дней с выбранной даты.
                        Оплата — на ресепшене при первом визите, наличными или картой.
                        После оплаты администратор активирует абонемент.
                    </p>

                    <form method="POST" action="{{ route('memberships.store', $plan) }}" novalidate>
                        @csrf

                        <x-field name="starts_on" label="Дата начала">
                            <input id="starts_on" name="starts_on" type="date"
                                   value="{{ old('starts_on', $earliest->toDateString()) }}"
                                   min="{{ $earliest->toDateString() }}" max="{{ $latest->toDateString() }}"
                                   @class(['field__input', 'field__input--error' => $errors->has('starts_on')])>
                        </x-field>

                        <table class="table">
                            <tbody>
                                <tr><td>Тариф</td><td><b>{{ $plan->name }}</b></td></tr>
                                <tr><td>Срок</td><td>{{ $plan->duration_days }} дней</td></tr>
                                <tr><td>К оплате</td><td><b>{{ $plan->price }} BYN</b></td></tr>
                            </tbody>
                        </table>

                        <label class="checkbox mt-32">
                            <input type="checkbox" name="rules" value="1" @checked(old('rules'))>
                            <span>Согласен с правилами посещения клуба</span>
                        </label>
                        @error('rules')
                            <span class="field__error">{{ $message }}</span>
                        @enderror

                        <button type="submit" class="btn btn--primary btn--block">Оформить за {{ $plan->price }} BYN</button>
                    </form>
                @endif
            </div>
        </div>
    </section>
@endsection
