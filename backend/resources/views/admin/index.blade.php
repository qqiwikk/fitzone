@extends('layouts.admin')

@section('title', 'Админ-панель: заявки')

@section('panel')
    <div class="admin-head">
        <h2>Заявки</h2>
        <nav class="filters" aria-label="Статус заявок">
            <a href="{{ route('admin.index') }}" @class(['active' => ! $status])>Все</a>
            <a href="{{ route('admin.index', ['status' => 'new']) }}" @class(['active' => $status === 'new'])>Новые</a>
            <a href="{{ route('admin.index', ['status' => 'processed']) }}" @class(['active' => $status === 'processed'])>Обработанные</a>
        </nav>
    </div>

    @if ($messages->isEmpty())
        <p class="empty">Заявок нет.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>№ и дата</th><th>Клиент</th><th>Тема и сообщение</th><th>Статус</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($messages as $message)
                        <tr>
                            <td>
                                №{{ $message->id }}
                                <div class="admin-muted">{{ $message->created_at->format('d.m.Y H:i') }}</div>
                            </td>
                            <td>
                                {{ $message->name }}
                                <div class="admin-muted">{{ $message->email }}</div>
                                @if ($message->phone)
                                    <div class="admin-muted">{{ $message->phone }}</div>
                                @endif
                                @if ($message->user)
                                    <div class="admin-muted">аккаунт: {{ $message->user->name }}</div>
                                @endif
                            </td>
                            <td>
                                <b>{{ $message->subject }}</b>
                                <div>{{ $message->message }}</div>
                            </td>
                            <td>
                                <span @class(['badge', 'badge--muted' => $message->is_processed])>
                                    {{ $message->is_processed ? 'Обработана' : 'Новая' }}
                                </span>
                            </td>
                            <td class="admin-actions">
                                <form method="POST" action="{{ route('admin.feedback.update', $message) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" @class(['btn', 'btn--sm', 'btn--primary' => ! $message->is_processed, 'btn--outline' => $message->is_processed])>
                                        {{ $message->is_processed ? 'Вернуть в новые' : 'Обработать' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.feedback.destroy', $message) }}"
                                      onsubmit="return confirm('Удалить заявку №{{ $message->id }}?')">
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

    {{ $messages->links() }}
@endsection
