<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The officer is always the authenticated user. Web forms and API clients
     * cannot attribute a loan to another staff account.
     */
    protected function prepareForValidation(): void
    {
        if (auth()->check()) {
            $this->merge(['user_id' => auth()->id()]);
        }
    }

    public function rules(): array
    {
        $bookIds = array_map('intval', array_filter((array) $this->input('book_ids', []), 'is_numeric'));
        $stocks = Book::whereIn('id', $bookIds)->pluck('stock', 'id');

        return [
            'member_id' => [
                'required',
                'integer',
                Rule::exists('members', 'id')->where('status', 'active'),
            ],
            'user_id' => 'required|integer|exists:users,id',
            'loan_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:loan_date',
            'book_ids' => 'required|array|min:1|distinct',
            'book_ids.*' => [
                'integer',
                'exists:books,id',
                function ($attribute, $value, $fail) use ($stocks) {
                    if ($stocks->get((int) $value, 0) < 1) {
                        $fail('The selected book is out of stock.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'member_id.required' => 'The member is required.',
            'member_id.exists' => 'The selected member is inactive or does not exist.',
            'user_id.required' => 'The officer (user_id) is required.',
            'loan_date.required' => 'The loan date is required.',
            'return_date.required' => 'The return date is required.',
            'return_date.after_or_equal' => 'The return date cannot be earlier than the loan date.',
            'book_ids.required' => 'Select at least one book.',
            'book_ids.distinct' => 'The same book cannot be selected twice.',
        ];
    }
}
