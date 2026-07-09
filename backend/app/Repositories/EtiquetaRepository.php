<?php

namespace App\Repositories;

use App\Models\Etiqueta;
use Illuminate\Database\Eloquent\Collection;

class EtiquetaRepository
{
    public function getAll(): Collection
    {
        return Etiqueta::all();
    }

    public function findById(int $id): ?Etiqueta
    {
        return Etiqueta::find($id);
    }
}