<?php

namespace App\Http\Resources\Api;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Book
 */
class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'year' => $this->year,
            'price' => $this->final_price,
            'old_price' => (float) $this->price,
            'discount' => $this->discount,
            'covers' => $this->getMedia('covers')->map(fn($media) => [
                'id' => $media->id,
                'url' => $media->getUrl(),
            ]),
            'author' => AuthorResource::make($this->whenLoaded('author')),
            'genres' => GenreResource::collection($this->whenLoaded('genres')),
            'is_favorite' => $this->whenHas('is_favorite', fn($value) => (bool) $value),
            'reviews_count' => $this->whenCounted('reviews'),
            'reviews_avg_rating' => $this->whenAggregated('reviews', 'rating', 'avg', fn($value) => round((float) $value, 1)),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
