<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
            'name' => 'required|string|max:100|regex:/^[a-zA-Z\s\u0600-\u06FF]+$/',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20|regex:/^[0-9+\-\s()]+$/',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:1000|min:10',
            'g-recaptcha-response' => 'nullable|string', // For future reCAPTCHA implementation
        ];
    }

    /**
     * Get custom error messages
     */
    public function messages(): array
    {
        return [
            'name.required' => __('Name is required.'),
            'name.regex' => __('Name can only contain letters and spaces.'),
            'name.max' => __('Name cannot exceed 100 characters.'),
            'email.required' => __('Email is required.'),
            'email.email' => __('Please enter a valid email address.'),
            'phone.regex' => __('Please enter a valid phone number.'),
            'subject.required' => __('Subject is required.'),
            'subject.max' => __('Subject cannot exceed 200 characters.'),
            'message.required' => __('Message is required.'),
            'message.min' => __('Message must be at least 10 characters.'),
            'message.max' => __('Message cannot exceed 1000 characters.'),
        ];
    }

    /**
     * Prepare the data for validation
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim(strip_tags($this->name ?? '')),
            'subject' => trim(strip_tags($this->subject ?? '')),
            'message' => trim(strip_tags($this->message ?? '', '<p><br><strong><em>')),
            'phone' => trim($this->phone ?? ''),
        ]);
    }
}
