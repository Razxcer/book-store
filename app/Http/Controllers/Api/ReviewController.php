<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Api\Reviews\ReviewStoreDTO;
use App\DTOs\Api\Reviews\ReviewVoteDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Review\GetReviewsRequest;
use App\Http\Requests\Api\Review\StoreReviewRequest;
use App\Http\Requests\Api\Review\VoteReviewsRequest;
use App\Http\Resources\Api\ReviewResource;
use App\Models\Book;
use App\Models\Review;
use App\Repositories\ReviewRepository;
use App\Services\ReviewService;
use Dedoc\Scramble\Attributes\BodyParameter;
use Dedoc\Scramble\Attributes\PathParameter;

class ReviewController extends Controller
{
    public function __construct(
        private readonly ReviewRepository $reviewRepository,
        private readonly ReviewService $reviewService
    ) {
    }

    /**
     * Получить отзывы на книгу
     *
     * Выводит отзывы на конкретную книгу <br/>
     * Сортировка по: дате создания (created_at), рейтингу (rating)
     *
     * @unauthenticated
     */
    #[PathParameter('book', example: 1)]
    public function index(GetReviewsRequest $request, Book $book)
    {
        $filter = $request->validated();

        $reviews = $this->reviewRepository->getAll($book, $filter);

        return ReviewResource::collection($reviews);
    }

    /**
     * Добавить отзыв на книгу
     *
     * Добавялет отзыв на книгу
     */
    #[PathParameter('book', example: 1)]
    #[BodyParameter('rating', type: 'int', example: 4)]
    #[BodyParameter('comment', example: 'Очень полезная книга некромантии!')]
    #[BodyParameter('advantages', example: 'После прочтения дед воскрес!')]
    #[BodyParameter('disadvantages', example: 'Ленина поднять не удалось :(')]
    #[BodyParameter('is_anonymous', type: 'bool', example: false)]
    public function store(StoreReviewRequest $request, Book $book)
    {
        $user = $request->user();

        $dto = ReviewStoreDTO::fromRequest($request, $user);

        $review = $this->reviewService->storeReview($dto, $book);

        return ReviewResource::make($review);
    }

    /**
     * Пометка отзыва полезным/безполезным <br/>
     *
     * Пометить отзыв пользователем, как полезный или безполезный <br/>
     *
     * Принимает обьект vote с значениями up или down
     */
    #[PathParameter('review', example: 2)]
    #[BodyParameter('vote', example: 'up')]
    public function vote(VoteReviewsRequest $request, Review $review)
    {
        $user = $request->user();

        $dto = ReviewVoteDTO::fromRequest($request, $user);

        $this->reviewService->vote($dto, $review);

        return response([
            'message' => __('messages.vote_review'),
        ]);
    }
}
