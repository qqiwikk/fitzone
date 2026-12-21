@extends('layouts.app')

@section('title', $photo->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/lightbox.css') }}">
@endpush

@section('content')
    <section class="section">
        <div class="container">
            <div class="photo">
                <img src="{{ $photo->url }}" alt="{{ $photo->title }}" data-lightbox data-caption="{{ $photo->title }}">
                <div class="photo__info">
                    <a href="{{ route('gallery.index', ['category' => $photo->category]) }}" class="badge">{{ $photo->category_name }}</a>
                    <h1 class="mt-32">{{ $photo->title }}</h1>
                    @if ($photo->description)
                        <p>{{ $photo->description }}</p>
                    @endif
                    <p class="gallery__meta">
                        Добавил {{ $photo->user?->name ?? 'FitZone' }} · {{ $photo->created_at->translatedFormat('j F Y') }}
                    </p>
                    <div class="hero__buttons">
                        <a href="{{ route('gallery.index') }}" class="btn btn--outline">&larr; В галерею</a>
                        @can('delete', $photo)
                            <form method="POST" action="{{ route('gallery.destroy', $photo) }}"
                                  onsubmit="return confirm('Удалить фото?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn--danger">Удалить</button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/lightbox.js') }}"></script>
@endpush
