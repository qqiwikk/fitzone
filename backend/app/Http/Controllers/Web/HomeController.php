<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'photos' => Photo::latest()->take(3)->get(),
            'stats' => [
                '2 000 м²' => 'площадь клуба',
                '25' => 'тренеров',
                '40+' => 'занятий в неделю',
                '3 500' => 'участников клуба',
            ],
            'directions' => [
                ['icon' => '🏋️', 'title' => 'Тренажёрный зал', 'text' => 'Свободные веса, силовые тренажёры и функциональная зона.'],
                ['icon' => '🧘', 'title' => 'Групповые программы', 'text' => 'Йога, пилатес, сайкл, HIIT и танцевальные классы.'],
                ['icon' => '🥊', 'title' => 'Единоборства', 'text' => 'Бокс и кикбоксинг для новичков и спортсменов.'],
                ['icon' => '🏊', 'title' => 'Бассейн', 'text' => '25 метров, 6 дорожек, аквааэробика и обучение плаванию.'],
                ['icon' => '🧑‍🏫', 'title' => 'Персональные тренировки', 'text' => 'Программа под вашу цель и контроль техники.'],
                ['icon' => '🥗', 'title' => 'Нутрициология', 'text' => 'Консультации по питанию и составление рациона.'],
            ],
        ]);
    }
}
