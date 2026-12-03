<?php

namespace App\Models;

use Database\Factories\AuthorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property-read string|null $full_name
 */
#[Fillable(['first_name', 'second_name', 'third_name', 'birth_date', 'bio'])]
class Author extends Model implements HasMedia
{
    /** @use HasFactory<AuthorFactory> */
    use HasFactory;

    use InteractsWithMedia;

    // Книги этого автора
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    // Поле для аватара
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatar')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    // Аксессор для полного имени
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn(): string => implode(' ', array_filter([
                $this->second_name,
                $this->first_name,
                $this->third_name,
            ])),
        );
    }
}
