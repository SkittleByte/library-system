<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBorrowerRequest extends FormRequest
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
            'borrower_number' => 'required|string|max:255|unique:borrowers,borrower_number',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:borrowers,email',
            'contact_number' => 'required|numeric|digits:11',
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'borrower_number.unique' => 'This borrower number already exists.',
            'email.unique' => 'This email is already registered.',
            'contact_number.digits' => 'Contact number must be exactly 11 digits.',
            'contact_number.numeric' => 'Contact number must contain only numbers.',
        ];
    }
}
