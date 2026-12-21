@extends('layouts.app')

@section('title', 'Расписание')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Расписание групповых занятий</h1>
            <p>Занятия входят в абонементы «Безлимит» и «Премиум». Приходите за 10 минут до начала.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="form-card table-wrap">
                <table class="table schedule">
                    <thead>
                        <tr><th>Время</th><th>Пн</th><th>Вт</th><th>Ср</th><th>Чт</th><th>Пт</th><th>Сб</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>07:30</td>
                            <td><span class="schedule__class">Йога</span><span class="schedule__trainer">О. Миронова</span></td>
                            <td>—</td>
                            <td><span class="schedule__class">Йога</span><span class="schedule__trainer">О. Миронова</span></td>
                            <td>—</td>
                            <td><span class="schedule__class">Йога</span><span class="schedule__trainer">О. Миронова</span></td>
                            <td>—</td>
                        </tr>
                        <tr>
                            <td>10:00</td>
                            <td>—</td>
                            <td><span class="schedule__class">Пилатес</span><span class="schedule__trainer">О. Миронова</span></td>
                            <td>—</td>
                            <td><span class="schedule__class">Пилатес</span><span class="schedule__trainer">О. Миронова</span></td>
                            <td>—</td>
                            <td><span class="schedule__class">Сайкл</span><span class="schedule__trainer">Е. Лис</span></td>
                        </tr>
                        <tr>
                            <td>12:00</td>
                            <td>—</td>
                            <td>—</td>
                            <td>—</td>
                            <td>—</td>
                            <td>—</td>
                            <td><span class="schedule__class">Аквааэробика</span><span class="schedule__trainer">Е. Лис</span></td>
                        </tr>
                        <tr>
                            <td>18:00</td>
                            <td><span class="schedule__class">HIIT</span><span class="schedule__trainer">Е. Лис</span></td>
                            <td><span class="schedule__class">Бокс</span><span class="schedule__trainer">Д. Орлов</span></td>
                            <td><span class="schedule__class">HIIT</span><span class="schedule__trainer">Е. Лис</span></td>
                            <td><span class="schedule__class">Бокс</span><span class="schedule__trainer">Д. Орлов</span></td>
                            <td><span class="schedule__class">Сайкл</span><span class="schedule__trainer">Е. Лис</span></td>
                            <td>—</td>
                        </tr>
                        <tr>
                            <td>19:30</td>
                            <td><span class="schedule__class">Силовая</span><span class="schedule__trainer">А. Ковалёв</span></td>
                            <td>—</td>
                            <td><span class="schedule__class">Силовая</span><span class="schedule__trainer">А. Ковалёв</span></td>
                            <td>—</td>
                            <td><span class="schedule__class">Кикбоксинг</span><span class="schedule__trainer">Д. Орлов</span></td>
                            <td>—</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
