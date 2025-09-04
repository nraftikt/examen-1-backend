<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RequestEstudiante extends FormRequest
{
    public function authorize()
    {
        return true; // Cambiar a true para permitir la validación
    }

    public function rules()
    {
        return [
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'ci' => 'required|integer|digits:10|unique:estudiantes,ci',
            'edad' => 'required|integer|min:1|max:120',
            'fecha_nacimiento' => 'required|date',
            'email' => 'required|email|unique:estudiantes,email',
            'estado' => 'boolean'
        ];
    }

    public function messages()
    {
        return [
            'nombre.required' => 'El nombre es obligatorio',
            'apellido.required' => 'El apellido es obligatorio',
            'ci.required' => 'El CI es obligatorio',
            'ci.integer' => 'El CI debe ser numérico',
            'ci.digits' => 'El CI debe tener exactamente 10 dígitos',
            'ci.unique' => 'El CI ya existe en el sistema',
            'edad.required' => 'La edad es obligatoria',
            'edad.min' => 'La edad mínima es 1 año',
            'edad.max' => 'La edad máxima es 120 años',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria',
            'email.required' => 'El email es obligatorio',
            'email.unique' => 'El email ya existe en el sistema'
        ];
    }
}