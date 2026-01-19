<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartAddRequest extends FormRequest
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
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:10',
        ];
    }

    /**
     * Get custom error messages
     */
    public function messages(): array
    {
        return [
            'product_id.required' => __('Product is required.'),
            'product_id.exists' => __('Selected product does not exist.'),
            'quantity.required' => __('Quantity is required.'),
            'quantity.integer' => __('Quantity must be a number.'),
            'quantity.min' => __('Quantity must be at least 1.'),
            'quantity.max' => __('Maximum quantity allowed is 10.'),
        ];
    }

    /**
     * Prepare the data for validation
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'quantity' => (int) $this->quantity ?? 1,
        ]);
    }
}
