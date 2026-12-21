@extends('layouts.admin')

@section('title', 'Админ-панель: фото')

@section('panel')
    <div class="admin-head">
        <h2>Фото галереи</h2>
        <a href="{{ route('gallery.create') }}" class="btn btn--primary btn--sm">+ Добавить фото</a>
    </div>

    @if ($photos->isEmpty())
        <p class="empty">В галерее пока нет фото.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Фото</th><th>Название</th><th>Категория</th><th>Автор</th><th>Дата</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($photos as $photo)
                        <tr>
                            <td><img src="{{ $photo->url }}" alt="{{ $photo->title }}" width="80" style="border-radius: 8px;"></td>
                            <td><a href="{{ route('gallery.show', $photo) }}">{{ $photo->title }}</a></td>
                            <td>{{ $photo->category_name }}</td>
                            <td>{{ $photo->user?->name ?? 'FitZone' }}</td>
                            <td>{{ $photo->created_at->format('d.m.Y') }}</td>
                            <td class="admin-actions">
                                <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}"
                                      onsubmit="return confirm(@js('Удалить фото «'.$photo->title.'»?'))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--sm btn--danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{ $photos->links() }}
@endsection
