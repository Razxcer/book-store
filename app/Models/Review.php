<?php

namespace App\Models;

use App\Observers\AuditObserver;
use Database\Factories\ReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property-read int|string|null $helpfulness
 */
#[ObservedBy(AuditObserver::class)]
#[Fillable(['rating', 'comment', 'advantages', 'disadvantages', 'is_anonymous', 'book_id', 'user_id'])]
class Review extends Model
{
    /** @use HasFactory<ReviewFactory> */
    use HasFactory;

    // Отзыв от пользователя
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault([
            'id' => null,
            'first_name' => __('messages.deleted_user'),
        ]);
    }

    // Отзыв на книгу
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    // Оценки полезности отзыва
    public function voters(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'review_votes')->withPivot('is_useful');
    }
}
