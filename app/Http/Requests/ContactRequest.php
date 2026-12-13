<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'string', 'email:rfc', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'privacy' => ['accepted'],
            // Trampas anti-spam (se evalúan en el controlador)
            'website'   => ['nullable', 'string'],
            'loaded_at' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required'    => 'Indica tu nombre.',
            'name.max'         => 'El nombre es demasiado largo.',
            'email.required'   => 'Indica un email para poder responderte.',
            'email.email'      => 'El email no es válido.',
            'email.max'        => 'El email es demasiado largo.',
            'message.required' => 'Escribe tu mensaje.',
            'message.min'      => 'El mensaje es demasiado corto.',
            'message.max'      => 'El mensaje es demasiado largo (máximo 5000 caracteres).',
            'privacy.accepted' => 'Debes aceptar la política de privacidad.',
        ];
    }
}
