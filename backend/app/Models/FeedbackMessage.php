<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'name', 'email', 'phone', 'subject', 'message', 'is_processed'])]
class FeedbackMessage extends Model
{
    use HasFactory;

    public const SUBJECTS = [
        'Пробная тренировка в тренажёрном зале',
        'Пробное групповое занятие',
        'Персональный тренер',
        'Покупка абонемента',
        'Вопрос или предложение',
    ];

    protected function casts(): array
    {
        return [
            'is_processed' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
