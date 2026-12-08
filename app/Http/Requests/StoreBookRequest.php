<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookRequest extends FormRequest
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
            'title' => 'required|string|max:200',
            'writer' => 'required|string|max:100',
            'publisher' => 'required|string|max:100',
            'publication_year' => 'required|integer|min:1900|max:'.date('Y'),
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($this->route('book') ?? $this->route('id'))],
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|integer|exists:categories,id',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The book title is required.',
            'title.max' => 'The book title may not be greater than 200 characters.',
            'writer.required' => 'The writer name is required.',
            'publisher.required' => 'The publisher name is required.',
            'publication_year.required' => 'The publication year is required.',
            'publication_year.integer' => 'The publication year must be a number.',
            'publication_year.min' => 'The publication year is invalid.',
            'publication_year.max' => 'The publication year cannot be in the future.',
            'isbn.max' => 'The ISBN may not be greater than 20 characters.',
            'stock.required' => 'The stock is required.',
            'stock.integer' => 'The stock must be a number.',
            'stock.min' => 'The stock cannot be less than 0.',
            'category_id.required' => 'The category must be selected.',
            'isbn.unique' => 'The ISBN has already been taken.',
            'category_id.exists' => 'The selected category is invalid.',
            'cover.image' => 'The cover must be an image.',
            'cover.mimes' => 'The cover must be a JPG, PNG, or WebP file.',
            'cover.max' => 'The cover may not be greater than 2 MB.',
        ];
    }
}
