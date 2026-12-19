<?php

namespace App\Models;

use App\Observers\AuditObserver;
use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property-read bool|null $is_favorite
 * @property-read float $final_price
 */
#[ObservedBy(AuditObserver::class)]
#[Fillable(['author_id', 'publisher_id', 'title', 'description', 'year', 'price', 'discount', 'cover_type', 'language', 'age_rating'])]
class Book extends Model implements HasMedia
{
    /** @use HasFactory<BookFactory> */
    use HasFactory;

    use InteractsWithMedia;

    // Автор книги
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    // Издательство книги
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class)->withDefault([
            'id' => null,
            'name' => __('messages.without_publisher'),
        ]);
    }

    // Жанры книги
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    // Книга в избранном у пользователей
    public function favoritedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites');
    }

    // Отзывы на книгу
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Поле для картинок представления книги
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('covers')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'discount' => 'integer',
            'price' => 'decimal:2',
        ];
    }

    // Аксессор для цены после учёта скидки
    /**
     * @return Attribute<float, never>
     */
    protected function finalPrice(): Attribute
    {
        return Attribute::make(
            get: function (): float {
                if ($this->discount <= 0) {
                    return (float) $this->price;
                }
                $discounted = (float) $this->price * (1 - $this->discount / 100);

                return round($discounted, 2);
            }
        );
    }
}
