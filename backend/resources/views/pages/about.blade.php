@extends('layouts.app')

@section('title', 'О клубе')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>О клубе</h1>
            <p>FitZone — место, где тренируются с удовольствием. С 2016 года помогаем людям становиться сильнее.</p>
        </div>
    </section>

    <section class="section">
        <div class="container text-block">
            <h2>Кто мы</h2>
            <p>
                FitZone — фитнес-клуб полного цикла: тренажёрный зал, бассейн, зал единоборств
                и студии групповых программ под одной крышей. Мы работаем и с новичками,
                и с теми, кто готовится к соревнованиям.
            </p>

            <h2>Наши принципы</h2>
            <ul>
                <li>Безопасность прежде всего: каждый новичок проходит вводный инструктаж.</li>
                <li>Сертифицированные тренеры с опытом от 3 лет.</li>
                <li>Чистота и современное оборудование, которое обновляется каждый год.</li>
                <li>Честные цены без скрытых платежей.</li>
            </ul>

            <h2>История</h2>
            <ul class="timeline">
                <li><b>2016</b>Открыли первый зал площадью 300 м².</li>
                <li><b>2019</b>Переехали в новое здание, открыли бассейн.</li>
                <li><b>2022</b>Запустили групповые программы и зал единоборств.</li>
                <li><b>2025</b>Стали лучшим фитнес-клубом города по версии читателей городского портала.</li>
            </ul>
        </div>
    </section>

    <section class="section section--white">
        <div class="container">
            <h2 class="section__title">Наши тренеры</h2>
            <p class="section__subtitle">Помогут поставить технику и не потерять мотивацию.</p>
            <div class="team">
                <div class="member"><img src="{{ asset('images/trainer-1.svg') }}" alt="Андрей Ковалёв"><h4>Андрей Ковалёв</h4><span>Силовой тренинг, пауэрлифтинг</span></div>
                <div class="member"><img src="{{ asset('images/trainer-2.svg') }}" alt="Ольга Миронова"><h4>Ольга Миронова</h4><span>Йога и пилатес</span></div>
                <div class="member"><img src="{{ asset('images/trainer-3.svg') }}" alt="Дмитрий Орлов"><h4>Дмитрий Орлов</h4><span>Бокс и кикбоксинг</span></div>
                <div class="member"><img src="{{ asset('images/trainer-4.svg') }}" alt="Екатерина Лис"><h4>Екатерина Лис</h4><span>Функциональный тренинг, HIIT</span></div>
            </div>
        </div>
    </section>
@endsection
