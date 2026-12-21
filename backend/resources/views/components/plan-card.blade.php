@props(['plan', 'action' => true])

<div @class(['price', 'price--featured' => $plan->is_featured])>
    <h3>{{ $plan->name }}</h3>
    <div class="price__value">{{ $plan->price }} BYN <small>/ {{ $plan->duration_days }} дней</small></div>
    <ul>
        @foreach ($plan->features as $feature)
            <li>{{ $feature }}</li>
        @endforeach
    </ul>
    @if ($action)
        <a href="{{ route('memberships.create', $plan) }}"
           @class(['btn', 'btn--block', 'btn--primary' => $plan->is_featured, 'btn--outline' => ! $plan->is_featured])>Купить</a>
    @endif
</div>
