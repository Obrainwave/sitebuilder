<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrationStep1Request extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Public form submission
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'ssn_last_4' => ['required', 'string', 'size:4', 'regex:/^[0-9]{4}$/'],
            'debit_card_last_4' => ['required', 'string', 'size:4', 'regex:/^[0-9]{4}$/'],
            'dob' => ['required', 'string', 'regex:/^(0[1-9]|1[0-2])\/(0[1-9]|[12][0-9]|3[01])\/\d{4}$/'],
            'password' => ['required', 'string', 'min:8'],
            'card_front_image' => ['required', 'image', 'mimes:jpeg,jpg,png,gif', 'max:10240'], // 10MB max
            'card_back_image' => ['required', 'image', 'mimes:jpeg,jpg,png,gif', 'max:10240'], // 10MB max
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Full name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Phone number is required.',
            'ssn_last_4.required' => 'SSN last 4 digits is required.',
            'ssn_last_4.size' => 'SSN last 4 digits must be exactly 4 digits.',
            'ssn_last_4.regex' => 'SSN last 4 digits must be numbers only.',
            'debit_card_last_4.required' => 'Debit card last 4 digits is required.',
            'debit_card_last_4.size' => 'Debit card last 4 digits must be exactly 4 digits.',
            'debit_card_last_4.regex' => 'Debit card last 4 digits must be numbers only.',
            'dob.required' => 'Date of birth is required.',
            'dob.regex' => 'Date of birth must be in MM/DD/YYYY format.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'card_front_image.required' => 'Front of Virtual Card image is required.',
            'card_front_image.image' => 'Front of Virtual Card must be an image file.',
            'card_front_image.mimes' => 'Front of Virtual Card must be a JPEG, JPG, PNG, or GIF image.',
            'card_front_image.max' => 'Front of Virtual Card image must not exceed 10MB.',
            'card_back_image.required' => 'Back of Virtual Card image is required.',
            'card_back_image.image' => 'Back of Virtual Card must be an image file.',
            'card_back_image.mimes' => 'Back of Virtual Card must be a JPEG, JPG, PNG, or GIF image.',
            'card_back_image.max' => 'Back of Virtual Card image must not exceed 10MB.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        $errors = $validator->errors();
        $firstError = $errors->first();
        
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            response()->json([
                'success' => false,
                'error' => $firstError,
                'errors' => $errors->all(),
            ], 422)
        );
    }
}
