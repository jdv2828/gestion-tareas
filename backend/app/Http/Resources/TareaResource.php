<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TareaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'titulo'            => $this->titulo,
            'descripcion'       => $this->descripcion,
            'estado'            => $this->estado,
            'fecha_vencimiento' => $this->fecha_vencimiento?->format('Y-m-d'),
            'prioridad'         => [
                'id'         => $this->prioridad->id,
                'prioridad'  => $this->prioridad->prioridad,
            ],
            'etiquetas'         => $this->etiquetas->map(fn($e) => [
                'id'       => $e->id,
                'etiqueta' => $e->etiqueta,
            ]),
            'created_at'        => $this->created_at?->format('Y-m-d\TH:i:s\Z'),
            'updated_at'        => $this->updated_at?->format('Y-m-d\TH:i:s\Z'),
        ];
    }
}