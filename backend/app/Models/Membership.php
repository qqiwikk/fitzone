<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'plan_id', 'price', 'starts_on', 'ends_on', 'status', 'paid_at'])]
class Membership extends Model
{
    use HasFactory;

    public const PENDING = 'pending';

    public const ACTIVE = 'active';

    public const CANCELLED = 'cancelled';

    public const STATUSES = [
        self::PENDING => 'Ждёт оплаты',
        self::ACTIVE => 'Оплачен',
        self::CANCELLED => 'Отменён',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    #[Scope]
    protected function notFinished(Builder $query): void
    {
        $query->whereIn('status', [self::PENDING, self::ACTIVE])
            ->whereDate('ends_on', '>=', today());
    }

    protected function statusName(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->status === self::ACTIVE && $this->ends_on->isPast() && ! $this->ends_on->isToday()) {
                return 'Закончился';
            }

            if ($this->status === self::ACTIVE && $this->starts_on->isFuture()) {
                return 'Оплачен, начнётся '.$this->starts_on->translatedFormat('j F');
            }

            if ($this->status === self::ACTIVE) {
                return 'Действует';
            }

            return self::STATUSES[$this->status] ?? $this->status;
        });
    }

    protected function daysLeft(): Attribute
    {
        return Attribute::get(fn (): int => max(0, (int) today()->diffInDays($this->ends_on, false) + 1));
    }

    protected function daysLeftWord(): Attribute
    {
        return Attribute::get(function (): string {
            $n = $this->days_left % 100;

            return match (true) {
                $n >= 11 && $n <= 14 => 'дней',
                $n % 10 === 1 => 'день',
                $n % 10 >= 2 && $n % 10 <= 4 => 'дня',
                default => 'дней',
            };
        });
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }
}
