<?php

namespace App\Services;

use App\DTOs\Api\Reviews\ReviewStoreDTO;
use App\DTOs\Api\Reviews\ReviewVoteDTO;
use App\Models\Book;
use App\Models\Review;

class ReviewService
{
    public function storeReview(ReviewStoreDTO $dto, Book $book): Review
    {
        $review = $book->reviews()->create([
            'user_id' => $dto->user->id,
            'rating' => $dto->rating,
            'comment' => $dto->comment,
            'advantages' => $dto->advantages,
            'disadvantages' => $dto->disadvantages,
            'is_anonymous' => $dto->isAnonymous,
        ]);

        return $review->load('user')->setAttribute('helpfulness', 0);

    }

    public function vote(ReviewVoteDTO $dto, Review $review): void
    {
        $user = $dto->user;
        $isUseful = $dto->vote === 'up';

        $userVote = $review->voters()
            ->wherePivot('user_id', $user->id)
            ->first();

        if ($userVote !== null && (bool) $userVote->pivot->getAttribute('is_useful') === $isUseful) {
            $review->voters()->detach($user->id);
        } else {
            $review->voters()->syncWithoutDetaching([$user->id => ['is_useful' => $isUseful]]);
        }

    }
}
