@extends('layouts.app')

@section('title', 'Добавить фото')

@section('content')
    <section class="section">
        <div class="container">
            <div class="form-card form-card--narrow">
                <h2>Добавить фото</h2>
                <p class="form-card__hint">JPG, PNG или WEBP до 4 МБ.</p>

                <form method="POST" action="{{ route('gallery.store') }}" enctype="multipart/form-data" novalidate>
                    @csrf

                    <x-field name="category" label="Категория">
                        <select id="category" name="category" @class(['field__input', 'field__input--error' => $errors->has('category')])>
                            <option value="">— выберите —</option>
                            @foreach ($categories as $key => $name)
                                <option value="{{ $key }}" @selected(old('category') === $key)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </x-field>

                    <x-field name="title" label="Название">
                        <input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="120"
                               @class(['field__input', 'field__input--error' => $errors->has('title')])>
                    </x-field>

                    <x-field name="description" label="Описание (необязательно)">
                        <textarea id="description" name="description" maxlength="1000"
                                  @class(['field__input', 'field__input--error' => $errors->has('description')])>{{ old('description') }}</textarea>
                    </x-field>

                    <x-field name="image" label="Изображение">
                        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                               @class(['field__input', 'field__input--error' => $errors->has('image')])>
                    </x-field>

                    <button type="submit" class="btn btn--primary btn--block">Загрузить</button>
                </form>
            </div>
        </div>
    </section>
@endsection
