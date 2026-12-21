@extends('layouts.admin')

@section('title', 'Админ-панель: абонементы')

@section('panel')
    <div class="admin-head">
        <h2>Абонементы</h2>
        <nav class="filters" aria-label="Статус абонементов">
            <a href="{{ route('admin.memberships') }}" @class(['active' => ! $status])>Все</a>
            @foreach (App\Models\Membership::STATUSES as $key => $name)
                <a href="{{ route('admin.memberships', ['status' => $key]) }}" @class(['active' => $status === $key])>{{ $name }}</a>
            @endforeach
        </nav>
    </div>

    @if ($memberships->isEmpty())
        <p class="empty">Абонементов нет.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>№ и дата</th><th>Клиент</th><th>Тариф</th><th>Период</th><th>Статус</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($memberships as $membership)
                        <tr>
                            <td>
                                №{{ $membership->id }}
                                <div class="admin-muted">{{ $membership->created_at->format('d.m.Y H:i') }}</div>
                            </td>
                            <td>
                                {{ $membership->user->name }}
                                <div class="admin-muted">{{ $membership->user->email }}</div>
                            </td>
                            <td>
                                <b>{{ $membership->plan->name }}</b>
                                <div class="admin-muted">{{ $membership->price }} BYN</div>
                            </td>
                            <td>{{ $membership->starts_on->format('d.m.Y') }} — {{ $membership->ends_on->format('d.m.Y') }}</td>
                            <td>
                                <span @class(['badge', 'badge--muted' => $membership->status === App\Models\Membership::ACTIVE])>{{ $membership->status_name }}</span>
                                @if ($membership->paid_at)
                                    <div class="admin-muted">оплачен {{ $membership->paid_at->format('d.m.Y') }}</div>
                                @endif
                            </td>
                            <td class="admin-actions">
                                @if ($membership->isPending())
                                    <form method="POST" action="{{ route('admin.memberships.pay', $membership) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn--sm btn--primary">Оплачен</button>
                                    </form>
                                @endif
                                @if ($membership->status !== App\Models\Membership::CANCELLED)
                                    <form method="POST" action="{{ route('admin.memberships.cancel', $membership) }}"
                                          onsubmit="return confirm('Отменить абонемент №{{ $membership->id }}?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn--sm btn--danger">Отменить</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{ $memberships->links() }}
@endsection
