@if (session('status'))
    <div class="container">
        <div class="alert alert--success" role="alert">
            <span>{{ session('status') }}</span>
            <button type="button" class="alert__close" aria-label="Закрыть">×</button>
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="container">
        <div class="alert alert--error" role="alert">
            <span>Проверьте правильность заполнения формы.</span>
            <button type="button" class="alert__close" aria-label="Закрыть">×</button>
        </div>
    </div>
@endif
