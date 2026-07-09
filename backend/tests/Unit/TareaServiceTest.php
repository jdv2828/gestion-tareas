<?php

namespace Tests\Unit;

use App\Models\Etiqueta;
use App\Models\Prioridad;
use App\Models\Tarea;
use App\Repositories\EtiquetaRepository;
use App\Repositories\PrioridadRepository;
use App\Repositories\TareaRepository;
use App\Services\TareaService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class TareaServiceTest extends TestCase
{
    private TareaService $service;
    private $tareaRepository;
    private $prioridadRepository;
    private $etiquetaRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tareaRepository = $this->mock(TareaRepository::class);
        $this->prioridadRepository = $this->mock(PrioridadRepository::class);
        $this->etiquetaRepository = $this->mock(EtiquetaRepository::class);

        $this->service = $this->app->make(TareaService::class);
    }

    private function makeEtiqueta(int $id, string $nombre): Etiqueta
    {
        $etiqueta = Etiqueta::make(['etiqueta' => $nombre]);
        $etiqueta->id = $id;

        return $etiqueta;
    }

    public function test_create_validates_prioridad_exists(): void
    {
        $this->prioridadRepository
            ->shouldReceive('findById')
            ->once()
            ->with(999)
            ->andReturn(null);

        $this->tareaRepository->shouldNotReceive('create');

        $this->expectException(ValidationException::class);

        $this->service->create([
            'titulo' => 'Tarea',
            'estado' => 'pendiente',
            'prioridad_id' => 999,
        ]);
    }

    public function test_create_validates_etiquetas_exist(): void
    {
        $this->prioridadRepository
            ->shouldReceive('findById')
            ->once()
            ->with(1)
            ->andReturn(Prioridad::make(['prioridad' => 'ALTA']));

        $this->etiquetaRepository
            ->shouldReceive('getAll')
            ->once()
            ->andReturn(new Collection([
                $this->makeEtiqueta(1, 'DEV'),
                $this->makeEtiqueta(2, 'QA'),
            ]));

        $this->tareaRepository->shouldNotReceive('create');

        $this->expectException(ValidationException::class);

        $this->service->create([
            'titulo' => 'Tarea',
            'estado' => 'pendiente',
            'prioridad_id' => 1,
        ], [99]);
    }

    public function test_create_creates_task_and_syncs_etiquetas(): void
    {
        $tarea = Tarea::make([
            'titulo' => 'Tarea',
            'estado' => 'pendiente',
            'prioridad_id' => 1,
        ]);
        $tarea->id = 1;
        $tarea->exists = true;

        $this->prioridadRepository
            ->shouldReceive('findById')
            ->once()
            ->with(1)
            ->andReturn(Prioridad::make(['prioridad' => 'ALTA']));

        $this->etiquetaRepository
            ->shouldReceive('getAll')
            ->once()
            ->andReturn(new Collection([
                $this->makeEtiqueta(1, 'DEV'),
                $this->makeEtiqueta(2, 'QA'),
                $this->makeEtiqueta(3, 'RRHH'),
            ]));

        $this->tareaRepository
            ->shouldReceive('create')
            ->once()
            ->andReturn($tarea);

        $this->tareaRepository
            ->shouldReceive('syncEtiquetas')
            ->once()
            ->with($tarea, [1, 2]);

        $this->tareaRepository
            ->shouldReceive('findById')
            ->once()
            ->with(1)
            ->andReturn($tarea);

        $result = $this->service->create([
            'titulo' => 'Tarea',
            'estado' => 'pendiente',
            'prioridad_id' => 1,
        ], [1, 2]);

        $this->assertSame($tarea, $result);
    }
}
