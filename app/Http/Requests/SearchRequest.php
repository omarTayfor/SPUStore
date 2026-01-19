<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'q' => 'nullable|string|max:255|regex:/^[a-zA-Z0-9\s\-_]+$/',
            'brand_id' => 'nullable|integer|exists:brands,id',
            'model_id' => 'nullable|integer|exists:car_models,id',
            'category_id' => 'nullable|integer|exists:categories,id',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 2),
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0|gte:min_price',
            'sort_by' => 'nullable|string|in:newest,oldest,price_asc,price_desc,name_asc,name_desc,popularity,relevance',
            'in_stock' => 'nullable|boolean',
        ];
    }

    /**
     * Get custom error messages
     */
    public function messages(): array
    {
        return [
            'q.regex' => __('Search term contains invalid characters.'),
            'q.max' => __('Search term is too long.'),
            'brand_id.exists' => __('Selected brand does not exist.'),
            'model_id.exists' => __('Selected model does not exist.'),
            'category_id.exists' => __('Selected category does not exist.'),
            'year.integer' => __('Year must be a valid number.'),
            'year.min' => __('Year must be after 1900.'),
            'year.max' => __('Year cannot be more than 2 years in the future.'),
            'min_price.numeric' => __('Minimum price must be a valid number.'),
            'max_price.numeric' => __('Maximum price must be a valid number.'),
            'max_price.gte' => __('Maximum price must be greater than or equal to minimum price.'),
            'sort_by.in' => __('Invalid sort option selected.'),
        ];
    }

    /**
     * Prepare the data for validation
     */
    protected function prepareForValidation(): void
    {
        // Sanitize search query
        if ($this->has('q')) {
            $this->merge([
                'q' => trim(strip_tags($this->q))
            ]);
        }
    }
}
