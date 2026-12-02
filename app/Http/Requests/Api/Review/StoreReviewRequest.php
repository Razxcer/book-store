<?php

namespace App\Http\Requests\Api\Review;

use App\Models\Review;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            /** Оценка книги
             * @example 4
             * */
            'rating' => ['required', 'integer', Rule::in([1, 2, 3, 4, 5])],
            /** Текст отзыва
             * @example Книга как книга
             * */
            'comment' => ['required', 'string', 'max:2000'],
            /** Преимущества
             * @example Интересно читать
             * */
            'advantages' => ['sometimes', 'nullable', 'string', 'max:2000'],
            /** Недостатки
             * @example Мало
             * */
            'disadvantages' => ['sometimes', 'nullable', 'string', 'max:2000'],
            /** Пользователь желает быть анонимным
             * @example false
             * */
            'is_anonymous' => ['sometimes', 'boolean'],
        ];
    }

    public function after()
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $user = $this->user();
                $book = $this->route('book');

                $alreadyReviewd = Review::query()
                    ->where('book_id', $book->id)
                    ->where('user_id', $user->id)
                    ->exists();

                if ($alreadyReviewd) {
                    $validator->errors()->add(
                        'book_id',
                        'Вы уже оставляли отзыв на эту книгу.'
                    );
                }
            },
        ];
    }
}
