<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'name is required',
            'name.min' => 'name must be at least 2 characters',
            'name.max' => 'name must be at most 100 characters',
            'email.required' => 'email is required',
            'email.email' => 'Please provide a valid email',
            'password.required' => 'password is required',
            'password.min' => 'password must be at least 6 characters',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = collect($validator->errors()->toArray())->map(function ($messages, $field) {
            return [
                'field' => $field,
                'message' => $messages[0],
            ];
        })->values()->toArray();

        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $errors,
        ], 400));
    }
}
