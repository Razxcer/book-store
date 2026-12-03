<?php

namespace App\Models;

use Database\Factories\GenreFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

#[Fillable(['name', 'slug'])]
class Genre extends Model
{
    /** @use HasFactory<GenreFactory> */
    use HasFactory;

    // Книги под этими жанрами
    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class);
    }

    protected static function booted(): void
    {
        static::saving(function (Genre $genre): void {
            if ($genre->isDirty('name') && empty($genre->slug)) {
                $genre->slug = Str::slug($genre->name);
            }
        });
    }
}
