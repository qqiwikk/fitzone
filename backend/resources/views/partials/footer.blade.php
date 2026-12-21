<footer class="footer">
    <div class="container footer__inner">
        <span>&copy; {{ now()->year }} FitZone. Все права защищены.</span>
        <nav class="footer__nav">
            <a href="{{ route('about') }}">О клубе</a>
            <a href="{{ route('prices') }}">Абонементы</a>
            <a href="{{ route('schedule') }}">Расписание</a>
            <a href="{{ route('gallery.index') }}">Галерея</a>
            <a href="{{ route('contacts') }}">Контакты</a>
        </nav>
        <span>Laravel {{ app()->version() }} · Blade</span>
    </div>
</footer>
