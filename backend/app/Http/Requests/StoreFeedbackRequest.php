<?php

namespace App\Http\Requests;

use App\Models\FeedbackMessage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'phone' => $this->filled('phone') ? trim((string) $this->input('phone')) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:80', 'regex:/^[\pL\s\-]+$/u'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'regex:/^\+?[0-9\s\-()]{7,20}$/'],
            'subject' => ['required', Rule::in(FeedbackMessage::SUBJECTS)],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'agreement' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Имя может содержать только буквы, пробелы и дефис.',
            'phone.regex' => 'Введите телефон в формате +375 29 123-45-67.',
            'agreement.accepted' => 'Необходимо согласие на обработку персональных данных.',
        ];
    }
}
