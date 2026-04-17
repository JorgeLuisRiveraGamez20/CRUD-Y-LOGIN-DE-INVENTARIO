<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class InventarioRequest extends FormRequest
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
            'nombre' => 'required|min:3|max:15',
            'descripcion' => 'required|min:10|max:50',
            'precio' => 'required|numeric',
            'stock' => 'required|integer'
        ];
    }

    public function messages() : array {
        return [
            'nombre.required' => 'El campo nombre es obligatorio.',
            'nombre.min' => 'El nombre es demasido corto.',
            'nombre.max' => 'El nombre es demasiado largo.',

            'descripcion.required' => 'El campo descripción es obligatorio.',
            'descripcion.min' => 'La descripción es demasiada corta.',
            'descripcion.max' => 'La descripción es demasiada larga.',

            'precio.required' => 'El campo precio es obligatorio.',
            'precio.numeric' => 'El precio debe contener solo numeros.',

            'stock.required' => 'El campo stock es obligatorio.',
            'stock.integer' => 'El stock debe contener solo numeros.'
        ];
    }
}
