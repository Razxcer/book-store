<?php

namespace App\Http\Resources\Api;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Author
 */
class AuthorResource extends JsonResource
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
            'full_name' => $this->full_name,
            'first_name' => $this->first_name,
            'second_name' => $this->second_name,
            'third_name' => $this->third_name,
            'birth_date' => $this->birth_date,
            'bio' => $this->bio,
            'books_count' => $this->whenCounted('books'),
            'last_book_year' => $this->whenAggregated('books', 'year', 'max'),
            'avatar_url' => $this->getFirstMediaUrl('avatar') ?: null,
            'books' => BookResource::collection($this->whenLoaded('books')),
        ];
    }
}
