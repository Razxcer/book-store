<?php

namespace App\Services;

use App\DTOs\Api\Reviews\ReviewStoreDTO;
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
}
