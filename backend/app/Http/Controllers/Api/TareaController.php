<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTareaRequest;
use App\Http\Requests\UpdateTareaRequest;
use App\Http\Resources\TareaResource;
use App\Services\TareaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TareaController extends Controller
{
    public function __construct(
        private TareaService $tareaService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['estado', 'fecha_desde', 'fecha_hasta', 'per_page']);

        return response()->json(
            TareaResource::collection($this->tareaService->getAll($filters))->response()->getData()
        );
    }

    public function store(StoreTareaRequest $request): JsonResponse
    {
        try {
            $tarea = $this->tareaService->create(
                $request->validated(),
                $request->input('etiquetas', [])
            );

            return response()->json(
                new TareaResource($tarea),
                JsonResponse::HTTP_CREATED  // 201
            );
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Error de validación.',
                'errors'  => $e->errors(),
            ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);  // 422
        }
    }

    public function show(int $id): JsonResponse
    {
        $tarea = $this->tareaService->findById($id);

        if (!$tarea) {
            return response()->json([
                'message' => 'Tarea no encontrada.'
            ], JsonResponse::HTTP_NOT_FOUND);  // 404
        }

        return response()->json(
            new TareaResource($tarea)
        );
    }

    public function update(UpdateTareaRequest $request, int $id): JsonResponse
    {
        try {
            $tarea = $this->tareaService->update(
                $id,
                $request->validated(),
                $request->input('etiquetas', null)
            );

            return response()->json(
                new TareaResource($tarea)
            );
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Error de validación.',
                'errors'  => $e->errors(),
            ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->tareaService->delete($id);

            return response()->json(
                null,
                JsonResponse::HTTP_NO_CONTENT  // 204
            );
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Tarea no encontrada.'
            ], JsonResponse::HTTP_NOT_FOUND);
        }
    }

    public function changeStatus(Request $request, int $id): JsonResponse
    {
        $request->validate(['estado' => 'required|in:pendiente,en_progreso,completada']);

        try {
            $tarea = $this->tareaService->changeStatus($id, $request->input('estado'));

            return response()->json(
                new TareaResource($tarea)
            );
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Error de validación.',
                'errors'  => $e->errors(),
            ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
        }
    }
}