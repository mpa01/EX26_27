<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Camps segons l'EXEMPLE JSON store de l'enunciat.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category'    => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'exists:users,email'],
            'description' => ['required', 'string'],
            'priority'    => ['required', 'in:low,medium,high'],
        ];
    }
}
