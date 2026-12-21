@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Личный кабинет</h1>
            <p>Ваш абонемент, заявки и фотографии.</p>
        </div>
    </section>

    <section class="section">
        <div class="container dashboard">
            <aside class="form-card profile">
                <div class="profile__avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                <h2>{{ $user->name }}</h2>
                <p>{{ $user->email }}</p>
                <p>С нами с {{ $user->created_at->translatedFormat('j F Y') }}</p>
                @if ($user->is_admin)
                    <p><span class="badge">Администратор</span></p>
                @endif

                <div class="mt-32">
                    <a href="{{ route('contacts') }}" class="btn btn--primary btn--block">Новая заявка</a>
                </div>
                @if ($user->is_admin)
                    <div class="mt-32">
                        <a href="{{ route('admin.index') }}" class="btn btn--primary btn--block">Админ-панель</a>
                    </div>
                    <div class="mt-32">
                        <a href="{{ route('gallery.create') }}" class="btn btn--outline btn--block">Добавить фото</a>
                    </div>
                @endif
            </aside>

            <div>
                <div class="form-card">
                    <div class="admin-head">
                        <h2>Мой абонемент</h2>
                        <a href="{{ route('prices') }}" class="btn btn--outline btn--sm">{{ $current ? 'Продлить' : 'Выбрать тариф' }}</a>
                    </div>

                    @error('membership')
                        <div class="alert alert--error" role="alert"><span>{{ $message }}</span></div>
                    @enderror

                    @if ($current)
                        <div class="membership">
                            <div>
                                <div class="membership__name">{{ $current->plan->name }}</div>
                                <span class="badge badge--muted">{{ $current->status_name }}</span>
                            </div>
                            <div class="membership__days">
                                <b>{{ $current->days_left }}</b>
                                <span>{{ $current->days_left_word }} осталось</span>
                            </div>
                        </div>
                        <p class="admin-muted">
                            {{ $current->starts_on->format('d.m.Y') }} — {{ $current->ends_on->format('d.m.Y') }} · оплачено {{ $current->price }} BYN
                        </p>
                    @endif

                    @if ($pending)
                        <div class="membership mt-12">
                            <div>
                                <div class="membership__name">{{ $pending->plan->name }}</div>
                                <span class="badge">Ждёт оплаты</span>
                                <p class="admin-muted">
                                    С {{ $pending->starts_on->format('d.m.Y') }} по {{ $pending->ends_on->format('d.m.Y') }}.
                                    Оплатите {{ $pending->price }} BYN на ресепшене — администратор активирует абонемент.
                                </p>
                            </div>
                            <form method="POST" action="{{ route('memberships.destroy', $pending) }}"
                                  onsubmit="return confirm('Отменить абонемент?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn--sm btn--danger">Отменить</button>
                            </form>
                        </div>
                    @endif

                    @if (! $current && ! $pending)
                        <p class="empty">У вас пока нет абонемента.</p>
                    @endif

                    @if ($history->isNotEmpty())
                        <h3 class="mt-32">История покупок</h3>
                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr><th>Оформлен</th><th>Тариф</th><th>Период</th><th>Цена</th><th>Статус</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($history as $membership)
                                        <tr>
                                            <td>{{ $membership->created_at->format('d.m.Y') }}</td>
                                            <td>{{ $membership->plan->name }}</td>
                                            <td>{{ $membership->starts_on->format('d.m') }}–{{ $membership->ends_on->format('d.m.Y') }}</td>
                                            <td>{{ $membership->price }} BYN</td>
                                            <td>{{ $membership->status_name }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div class="form-card mt-32">
                    <h2>Мои заявки</h2>
                    @if ($messages->isEmpty())
                        <p class="empty">Заявок пока нет.</p>
                    @else
                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr><th>Дата</th><th>Тема</th><th>Сообщение</th><th>Статус</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($messages as $message)
                                        <tr>
                                            <td>{{ $message->created_at->format('d.m.Y') }}</td>
                                            <td>{{ $message->subject }}</td>
                                            <td>{{ Str::limit($message->message, 60) }}</td>
                                            <td>
                                                <span @class(['badge', 'badge--muted' => $message->is_processed])>
                                                    {{ $message->is_processed ? 'Обработана' : 'Новая' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                    {{ $messages->links() }}
                </div>

                @if ($photos->isNotEmpty())
                    <div class="form-card mt-32">
                        <h2>Мои фото</h2>
                        <div class="gallery">
                            @foreach ($photos as $photo)
                                <x-photo-card :photo="$photo" />
                            @endforeach
                        </div>
                        {{ $photos->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
