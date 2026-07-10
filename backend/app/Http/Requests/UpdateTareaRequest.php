<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTareaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'titulo'           => 'sometimes|string|max:255',
            'descripcion'      => 'nullable|string',
            'estado'           => 'sometimes|in:pendiente,en_progreso,completada',
            'fecha_vencimiento'=> 'nullable|date',
            'prioridad_id'     => 'sometimes|integer|exists:prioridades,id',
            'etiquetas'        => 'nullable|array',
            'etiquetas.*'      => 'integer|exists:etiquetas,id',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.max'            => 'El título no puede superar 255 caracteres.',
            'estado.in'             => 'El estado debe ser: pendiente, en_progreso o completada.',
            'prioridad_id.exists'   => 'La prioridad seleccionada no existe.',
            'etiquetas.*.exists'    => 'Una de las etiquetas seleccionadas no existe.',
        ];
    }
}