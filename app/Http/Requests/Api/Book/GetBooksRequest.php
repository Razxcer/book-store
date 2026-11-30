<?php

namespace App\Http\Requests\Api\Book;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetBooksRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sort' => ['sometimes', 'nullable', 'string',
                Rule::in(['created_at', '-created_at', 'price', '-price', 'year', '-year'])],
            'author_id' => ['sometimes', 'nullable', 'integer', 'exists:authors,id'],
            'genre_id' => ['sometimes', 'nullable', 'integer', 'exists:genres,id'],
            'year_from' => ['sometimes', 'nullable', 'integer', 'min:1000', 'max:10000'],
            'year_to' => ['sometimes', 'nullable', 'integer', 'min:1000', 'max:10000',
                Rule::when(fn($input) => !is_null($input->year_from), ['gte:year_from'])],
            'price_from' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'price_to' => ['sometimes', 'nullable', 'numeric', 'min:0',
                Rule::when(fn($input) => !is_null($input->price_from), ['gte:price_from'])],
        ];
    }
}
