<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTareaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Sin autenticación por ahora
    }

    public function rules(): array
    {
        return [
            'titulo'           => 'required|string|max:255',
            'descripcion'      => 'nullable|string',
            'estado'           => 'required|in:pendiente,en_progreso,completada',
            'fecha_vencimiento'=> 'nullable|date',
            'prioridad_id'     => 'required|integer|exists:prioridades,id',
            'etiquetas'        => 'nullable|array',
            'etiquetas.*'      => 'integer|exists:etiquetas,id',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required'       => 'El título es obligatorio.',
            'titulo.max'            => 'El título no puede superar 255 caracteres.',
            'estado.in'             => 'El estado debe ser: pendiente, en_progreso o completada.',
            'prioridad_id.required' => 'Debe seleccionar una prioridad.',
            'prioridad_id.exists'   => 'La prioridad seleccionada no existe.',
            'etiquetas.*.exists'    => 'Una de las etiquetas seleccionadas no existe.',
        ];
    }
}