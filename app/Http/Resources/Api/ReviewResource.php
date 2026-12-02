<?php

namespace App\Http\Resources\Api;

use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Review
 */
class ReviewResource extends JsonResource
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
            'comment' => $this->comment,
            'advantages' => $this->advantages,
            'disadvantages' => $this->disadvantages,
            'rating' => $this->rating,
            'helpfulness' => $this->helpfulness,
            'is_anonymous' => $this->is_anonymous,
            'book' => BookResource::make($this->whenLoaded('book')),
            'reviewer' => $this->resolveReviewer(),
        ];
    }

    private function resolveReviewer(): UserResource
    {
        if ($this->is_anonymous) {
            $anonymousUser = new User([
                'first_name' => 'Анонимный',
                'last_name' => 'пользователь',
            ]);

            $anonymousUser->id = null;

            return UserResource::make($anonymousUser);
        }

        return UserResource::make($this->whenLoaded('user'));
    }
}
