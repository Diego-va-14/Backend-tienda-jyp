<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Validator;

/**
 * ChangePasswordRequest
 * Valida los datos para cambiar la contraseña del usuario.
 */
class ChangePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:3', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'La contraseña actual es obligatoria',
            'new_password.required' => 'La nueva contraseña es obligatoria',
            'new_password.min' => 'La nueva contraseña debe tener al menos 3 caracteres',
            'new_password.confirmed' => 'Las contraseñas no coinciden',
        ];
    }

    /**
     * Validación personalizada: verificar que la contraseña actual sea correcta.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            /** @var \App\Models\User $user */
            $user = auth()->user();
            if (!Hash::check($this->current_password, $user->password)) {
                $validator->errors()->add('current_password', 'La contraseña actual es incorrecta');
            }
        });
    }
}
