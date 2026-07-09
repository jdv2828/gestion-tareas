<?php

namespace Tests\Unit;

use App\Models\Etiqueta;
use App\Models\Prioridad;
use App\Models\Tarea;
use App\Repositories\TareaRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class TareaRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private TareaRepository $repository;
    private int $bajaId;
    private int $mediaId;
    private int $altaId;
    private int $devId;
    private int $qaId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->bajaId = Prioridad::create(['prioridad' => 'BAJA'])->id;
        $this->mediaId = Prioridad::create(['prioridad' => 'MEDIA'])->id;
        $this->altaId = Prioridad::create(['prioridad' => 'ALTA'])->id;

        $this->devId = Etiqueta::create(['etiqueta' => 'DEV'])->id;
        $this->qaId = Etiqueta::create(['etiqueta' => 'QA'])->id;

        $this->repository = new TareaRepository();
    }

    public function test_get_all_returns_paginated_results(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            Tarea::create([
                'titulo' => "Tarea {$i}",
                'estado' => 'pendiente',
                'prioridad_id' => $this->bajaId,
            ]);
        }

        $result = $this->repository->getAll();

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertCount(10, $result->items());
        $this->assertEquals(15, $result->total());
    }

    public function test_get_all_filters_by_estado(): void
    {
        Tarea::create([
            'titulo' => 'Pendiente',
            'estado' => 'pendiente',
            'prioridad_id' => $this->bajaId,
        ]);

        Tarea::create([
            'titulo' => 'Completada',
            'estado' => 'completada',
            'prioridad_id' => $this->bajaId,
        ]);

        $result = $this->repository->getAll(['estado' => 'pendiente']);

        $this->assertCount(1, $result->items());
        $this->assertEquals('pendiente', $result->items()[0]->estado);
    }

    public function test_get_all_filters_by_fecha_desde(): void
    {
        Tarea::create([
            'titulo' => 'Antes',
            'estado' => 'pendiente',
            'fecha_vencimiento' => '2026-07-01',
            'prioridad_id' => $this->bajaId,
        ]);

        Tarea::create([
            'titulo' => 'Despues',
            'estado' => 'pendiente',
            'fecha_vencimiento' => '2026-07-20',
            'prioridad_id' => $this->bajaId,
        ]);

        $result = $this->repository->getAll(['fecha_desde' => '2026-07-10']);

        $this->assertCount(1, $result->items());
        $this->assertEquals('Despues', $result->items()[0]->titulo);
    }

    public function test_get_all_filters_by_fecha_hasta(): void
    {
        Tarea::create([
            'titulo' => 'Antes',
            'estado' => 'pendiente',
            'fecha_vencimiento' => '2026-07-01',
            'prioridad_id' => $this->bajaId,
        ]);

        Tarea::create([
            'titulo' => 'Despues',
            'estado' => 'pendiente',
            'fecha_vencimiento' => '2026-07-20',
            'prioridad_id' => $this->bajaId,
        ]);

        $result = $this->repository->getAll(['fecha_hasta' => '2026-07-10']);

        $this->assertCount(1, $result->items());
        $this->assertEquals('Antes', $result->items()[0]->titulo);
    }

    public function test_find_by_id_returns_task_with_relations(): void
    {
        $tarea = Tarea::create([
            'titulo' => 'Con relaciones',
            'estado' => 'pendiente',
            'prioridad_id' => $this->mediaId,
        ]);
        $tarea->etiquetas()->sync([$this->devId, $this->qaId]);

        $result = $this->repository->findById($tarea->id);

        $this->assertNotNull($result);
        $this->assertTrue($result->relationLoaded('prioridad'));
        $this->assertTrue($result->relationLoaded('etiquetas'));
        $this->assertEquals('MEDIA', $result->prioridad->prioridad);
        $this->assertCount(2, $result->etiquetas);
    }

    public function test_soft_delete_sets_deleted_at(): void
    {
        $tarea = Tarea::create([
            'titulo' => 'A borrar',
            'estado' => 'pendiente',
            'prioridad_id' => $this->bajaId,
        ]);

        $this->repository->delete($tarea);

        $this->assertNotNull(Tarea::withTrashed()->find($tarea->id)->deleted_at);
    }
}
