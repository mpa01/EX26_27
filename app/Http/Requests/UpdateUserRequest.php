<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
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
     * Camps segons l'EXEMPLE JSON update de l'enunciat: name, lastname, dni, phone.
     * 'sometimes' => només es valida si el camp s'envia (update parcial).
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->route('user');   // model ja resolt pel binding (ID o email)

        return [
            'name'     => ['sometimes', 'required', 'string', 'max:100'],
            'lastname' => ['sometimes', 'required', 'string', 'max:100'],
            'dni'      => ['sometimes', 'required', 'string', 'max:20'],
            'phone'    => ['sometimes', 'nullable', 'string', 'max:20'],
            'email'    => ['sometimes', 'required', 'string', 'lowercase', 'email', 'max:255',
                           Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['sometimes', 'required', 'confirmed', Password::defaults()],
            'role_id'  => ['sometimes', 'required', 'integer', 'exists:roles,id'],
        ];
    }

    /**
     * Dades validades amb els noms de columna de la taula users
     * (name → first_name, lastname → last_name).
     *
     * @return array<string, mixed>
     */
    public function userData(): array
    {
        $map = ['name' => 'first_name', 'lastname' => 'last_name'];

        return collect($this->validated())
            ->mapWithKeys(fn ($value, $key) => [$map[$key] ?? $key => $value])
            ->all();
    }
}
