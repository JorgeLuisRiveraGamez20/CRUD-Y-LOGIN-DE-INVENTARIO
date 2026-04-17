<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegistrarRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => 'required|max:15|min:4',
            'email' => 'required|max:100|min:10|email|unique:usuarios,email',
            'password' => 'required|max:255|min:8'
        ];
    }

    public function messages(): array {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre es demasiado largo.',
            'nombre.min' => 'El nombre de demasiado corto.',

            'email.required' => 'El correo electrónico es obligatorio.',
            'email.max' => 'El correo electrónico es demasiado largo.',
            'email.min' => 'El correo electrónico de demasiado corto.',
            'email.email' => 'El correo electrónico no es valido.',
            'email.unique' => 'El correo electrónico ya existe, inetente con otro.',

            'password.required' => 'La congtraseña es obligatoria.',
            'password.max' => 'El congtraseña es demasiada larga.',
            'password.min' => 'El congtraseña es demasiada corta.'
        ];
    }
}
