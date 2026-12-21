<header class="header">
    <div class="container header__inner">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('images/logo.svg') }}" alt="Логотип">
            <span>FitZone</span>
        </a>

        <nav class="nav" id="nav">
            @foreach ([
                'home' => 'Главная',
                'about' => 'О клубе',
                'prices' => 'Абонементы',
                'schedule' => 'Расписание',
                'gallery.index' => 'Галерея',
                'contacts' => 'Контакты',
            ] as $name => $label)
                <a href="{{ route($name) }}" @class(['active' => request()->routeIs(Str::before($name, '.').'*')])>{{ $label }}</a>
            @endforeach
        </nav>

        <div class="header__actions">
            <form method="POST" action="{{ route('theme') }}">
                @csrf
                <button type="submit" class="theme-toggle" aria-label="Переключить тему" title="Переключить тему">
                    <span class="theme-toggle__icon theme-toggle__icon--light">☀️</span>
                    <span class="theme-toggle__icon theme-toggle__icon--dark">🌙</span>
                </button>
            </form>

            @auth
                <a href="{{ route('dashboard') }}" class="btn btn--outline btn--sm" title="{{ auth()->user()->name }}">Кабинет</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn--primary btn--sm">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn--outline btn--sm">Войти</a>
                <a href="{{ route('register') }}" class="btn btn--primary btn--sm">Регистрация</a>
            @endauth

            <button type="button" class="burger" id="burger" aria-label="Меню">☰</button>
        </div>
    </div>
</header>
