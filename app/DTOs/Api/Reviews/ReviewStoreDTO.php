<?php

namespace App\DTOs\Api\Reviews;

use App\Http\Requests\Api\Review\StoreReviewRequest;
use App\Models\User;

final readonly class ReviewStoreDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public User $user,
        public int $rating,
        public string $comment,
        public ?string $advantages = null,
        public ?string $disadvantages = null,
        public bool $isAnonymous = false,
    ) {
    }

    public static function fromRequest(StoreReviewRequest $request, User $user): self
    {
        $validated = $request->validated();

        return new self(
            user: $user,
            rating: (int) $validated['rating'],
            comment: $validated['comment'],
            advantages: $validated['advantages'] ?? null,
            disadvantages: $validated['disadvantages'] ?? null,
            isAnonymous: (bool) ($validated['is_anomymous'] ?? false),
        );
    }
}
