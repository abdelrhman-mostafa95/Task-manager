<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'nullable|string|min:1|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,in_progress,done',
        ];
    }

    public function messages(): array
    {
        return [
            'title.min' => 'title must be at least 1 characters',
            'title.max' => 'title must be at most 255 characters',
            'status.in' => 'status must be one of: pending, in_progress, done',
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
