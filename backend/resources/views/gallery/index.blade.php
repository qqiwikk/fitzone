@extends('layouts.app')

@section('title', 'Галерея')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/lightbox.css') }}">
@endpush

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Галерея</h1>
            <p>Залы, тренировки и события клуба. Нажмите на фото, чтобы увеличить.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="gallery-toolbar">
                <nav class="filters" aria-label="Категории">
                    <a href="{{ route('gallery.index') }}" @class(['active' => ! $category])>Все</a>
                    @foreach ($categories as $key => $name)
                        <a href="{{ route('gallery.index', ['category' => $key]) }}" @class(['active' => $category === $key])>{{ $name }}</a>
                    @endforeach
                </nav>

                @can('create', App\Models\Photo::class)
                    <a href="{{ route('gallery.create') }}" class="btn btn--primary btn--sm">+ Добавить фото</a>
                @endcan
            </div>

            @if ($photos->isEmpty())
                <p class="empty">В этой категории пока нет фотографий.</p>
            @else
                <div class="gallery">
                    @foreach ($photos as $photo)
                        <x-photo-card :photo="$photo" lightbox />
                    @endforeach
                </div>

                <p class="section__subtitle mt-32">
                    Показано {{ $photos->firstItem() }}–{{ $photos->lastItem() }} из {{ $photos->total() }}
                </p>
            @endif

            {{ $photos->links() }}
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/lightbox.js') }}"></script>
@endpush
