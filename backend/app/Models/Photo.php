<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['user_id', 'category', 'title', 'description', 'image_path'])]
class Photo extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'gym' => 'Залы',
        'workouts' => 'Тренировки',
        'events' => 'Мероприятия',
        'results' => 'Результаты',
    ];

    #[Scope]
    protected function inCategory(Builder $query, ?string $category): void
    {
        $query->when($category, fn (Builder $q) => $q->where('category', $category));
    }

    protected function categoryName(): Attribute
    {
        return Attribute::get(fn (): string => self::CATEGORIES[$this->category] ?? $this->category);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deleteWithImage(): void
    {
        if (! str_starts_with($this->image_path, 'images/')) {
            Storage::disk('public')->delete($this->image_path);
        }

        $this->delete();
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn (): string => str_starts_with($this->image_path, 'images/')
            ? asset($this->image_path)
            : Storage::disk('public')->url($this->image_path));
    }
}
