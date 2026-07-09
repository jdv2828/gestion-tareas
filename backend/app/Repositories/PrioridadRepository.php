<?php

namespace App\Repositories;

use App\Models\Prioridad;
use Illuminate\Database\Eloquent\Collection;

class PrioridadRepository
{
    public function getAll(): Collection
    {
        return Prioridad::all();
    }

    public function findById(int $id): ?Prioridad
    {
        return Prioridad::find($id);
    }
}