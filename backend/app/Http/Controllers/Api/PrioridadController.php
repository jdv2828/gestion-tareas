<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\PrioridadRepository;
use Illuminate\Http\JsonResponse;

class PrioridadController extends Controller
{
    public function __construct(
        private PrioridadRepository $prioridadRepository
    ) {}

    public function index(): JsonResponse
    {
        return response()->json(
            $this->prioridadRepository->getAll()
        );
    }
}