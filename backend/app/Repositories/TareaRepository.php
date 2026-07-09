<?php

namespace App\Repositories;

use App\Models\Tarea;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TareaRepository
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Tarea::with(['prioridad', 'etiquetas']);

        $query->when(
            isset($filters['estado']),
            fn($q) => $q->where('estado', $filters['estado'])
        );

        $query->when(
            isset($filters['fecha_desde']),
            fn($q) => $q->whereDate('fecha_vencimiento', '>=', $filters['fecha_desde'])
        );

        $query->when(
            isset($filters['fecha_hasta']),
            fn($q) => $q->whereDate('fecha_vencimiento', '<=', $filters['fecha_hasta'])
        );

        $query->orderBy('created_at', 'desc');

        return $query->paginate($filters['per_page'] ?? 10);
    }

    public function findById(int $id): ?Tarea
    {
        return Tarea::with(['prioridad', 'etiquetas'])->find($id);
    }

    public function create(array $data): Tarea
    {
        return Tarea::create($data);
    }

    public function update(Tarea $tarea, array $data): Tarea
    {
        $tarea->update($data);
        return $tarea->fresh()->load(['prioridad', 'etiquetas']);
    }

    public function delete(Tarea $tarea): void
    {
        $tarea->delete(); // Soft delete
    }

    public function syncEtiquetas(Tarea $tarea, array $etiquetaIds): void
    {
        $tarea->etiquetas()->sync($etiquetaIds);
    }
}