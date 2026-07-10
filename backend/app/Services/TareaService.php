<?php

namespace App\Services;

use App\Models\Tarea;
use App\Repositories\TareaRepository;
use App\Repositories\PrioridadRepository;
use App\Repositories\EtiquetaRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class TareaService
{
    public function __construct(
        private TareaRepository $tareaRepository,
        private PrioridadRepository $prioridadRepository,
        private EtiquetaRepository $etiquetaRepository,
    ) {}

    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return $this->tareaRepository->getAll($filters);
    }

    public function findById(int $id): ?Tarea
    {
        return $this->tareaRepository->findById($id);
    }

    public function create(array $data, array $etiquetaIds = []): Tarea
    {
        // Validar que existe la prioridad 
        $prioridad = $this->prioridadRepository->findById($data['prioridad_id']);
        if (!$prioridad) {
            throw ValidationException::withMessages([
                'prioridad_id' => 'La prioridad seleccionada no existe.'
            ]);
        }

        // Validar que existen las etiquetas 
        $etiquetasExistentes = $this->etiquetaRepository->getAll()
            ->pluck('id')
            ->toArray();

        $etiquetasInvalidas = array_diff($etiquetaIds, $etiquetasExistentes);
        if (!empty($etiquetasInvalidas)) {
            throw ValidationException::withMessages([
                'etiquetas' => 'Una o más etiquetas no existen: ' . implode(', ', $etiquetasInvalidas)
            ]);
        }

        $tarea = $this->tareaRepository->create($data);

        if (!empty($etiquetaIds)) {
            $this->tareaRepository->syncEtiquetas($tarea, $etiquetaIds);
        }

        return $this->tareaRepository->findById($tarea->id);
    }

    public function update(int $id, array $data, ?array $etiquetaIds = null): Tarea
    {
        $tarea = $this->tareaRepository->findById($id);
        if (!$tarea) {
            throw ValidationException::withMessages([
                'id' => 'La tarea no existe.'
            ]);
        }

        $updatedTarea = $this->tareaRepository->update($tarea, $data);

        if ($etiquetaIds !== null) {
            $etiquetasExistentes = $this->etiquetaRepository->getAll()
                ->pluck('id')
                ->toArray();

            $etiquetasInvalidas = array_diff($etiquetaIds, $etiquetasExistentes);
            if (!empty($etiquetasInvalidas)) {
                throw ValidationException::withMessages([
                    'etiquetas' => 'Una o más etiquetas no existen: ' . implode(', ', $etiquetasInvalidas)
                ]);
            }

            $this->tareaRepository->syncEtiquetas($updatedTarea, $etiquetaIds);
            $updatedTarea->load('etiquetas');
        }

        return $updatedTarea;
    }

    public function delete(int $id): void
    {
        $tarea = $this->tareaRepository->findById($id);
        if (!$tarea) {
            throw ValidationException::withMessages([
                'id' => 'La tarea no existe.'
            ]);
        }

        $this->tareaRepository->delete($tarea);
    }

    public function changeStatus(int $id, string $nuevoEstado): Tarea
    {
        $tarea = $this->tareaRepository->findById($id);
        if (!$tarea) {
            throw ValidationException::withMessages([
                'id' => 'La tarea no existe.'
            ]);
        }

        $estadosValidos = ['pendiente', 'en_progreso', 'completada'];
        if (!in_array($nuevoEstado, $estadosValidos)) {
            throw ValidationException::withMessages([
                'estado' => "El estado '{$nuevoEstado}' no es válido. Estados permitidos: " . implode(', ', $estadosValidos)
            ]);
        }

        return $this->tareaRepository->update($tarea, ['estado' => $nuevoEstado]);
    }
}