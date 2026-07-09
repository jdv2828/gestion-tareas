<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\EtiquetaRepository;
use Illuminate\Http\JsonResponse;

class EtiquetaController extends Controller
{
    public function __construct(
        private EtiquetaRepository $etiquetaRepository
    ) {}

    public function index(): JsonResponse
    {
        return response()->json(
            $this->etiquetaRepository->getAll()
        );
    }
}