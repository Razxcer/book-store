<?php

namespace App\DTOs\Api\Reviews;

use App\Http\Requests\Api\Review\VoteReviewsRequest;
use App\Models\User;

final readonly class ReviewVoteDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public User $user,
        public string $vote,
    ) {
    }

    public static function fromRequest(VoteReviewsRequest $request, User $user): self
    {
        $validated = $request->validated();

        return new self(
            user: $user,
            vote: $validated['vote'],
        );
    }
}
