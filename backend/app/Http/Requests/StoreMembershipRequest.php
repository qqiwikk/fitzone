<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMembershipRequest extends FormRequest
{
    public const MAX_DELAY_DAYS = 60;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $earliest = $this->user()->nextMembershipStart();

        return [
            'starts_on' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:'.$earliest->toDateString(),
                'before_or_equal:'.$earliest->addDays(self::MAX_DELAY_DAYS)->toDateString(),
            ],
            'rules' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        $earliest = $this->user()->nextMembershipStart();

        return [
            'starts_on.after_or_equal' => 'Абонемент можно начать не раньше '.$earliest->translatedFormat('j F Y').'.',
            'starts_on.before_or_equal' => 'Абонемент можно начать не позже '.$earliest->addDays(self::MAX_DELAY_DAYS)->translatedFormat('j F Y').'.',
            'rules.accepted' => 'Нужно согласиться с правилами клуба.',
        ];
    }

    public function attributes(): array
    {
        return ['starts_on' => 'Дата начала'];
    }
}
