<?php

namespace Tests\Feature;

use App\Models\Etiqueta;
use App\Models\Prioridad;
use App\Models\Tarea;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TareaApiTest extends TestCase
{
    use RefreshDatabase;

    protected int $bajaId;
    protected int $mediaId;
    protected int $altaId;
    protected int $devId;
    protected int $qaId;
    protected int $rrhhId;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        $this->actingAs($user);

        $this->bajaId = Prioridad::create(['prioridad' => 'BAJA'])->id;
        $this->mediaId = Prioridad::create(['prioridad' => 'MEDIA'])->id;
        $this->altaId = Prioridad::create(['prioridad' => 'ALTA'])->id;

        $this->devId = Etiqueta::create(['etiqueta' => 'DEV'])->id;
        $this->qaId = Etiqueta::create(['etiqueta' => 'QA'])->id;
        $this->rrhhId = Etiqueta::create(['etiqueta' => 'RRHH'])->id;
    }

    public function test_can_list_tasks(): void
    {
        Tarea::create([
            'titulo' => 'Tarea lista',
            'estado' => 'pendiente',
            'prioridad_id' => $this->bajaId,
        ]);

        $response = $this->getJson('/api/tareas');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'titulo',
                        'descripcion',
                        'estado',
                        'fecha_vencimiento',
                        'prioridad',
                        'etiquetas',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_can_create_task(): void
    {
        $payload = [
            'titulo' => 'Nueva tarea',
            'descripcion' => 'Descripción de prueba',
            'estado' => 'pendiente',
            'fecha_vencimiento' => '2026-07-20',
            'prioridad_id' => $this->mediaId,
            'etiquetas' => [$this->devId, $this->rrhhId],
        ];

        $response = $this->postJson('/api/tareas', $payload);

        $response->assertCreated()
            ->assertJsonStructure([
                'id',
                'titulo',
                'descripcion',
                'estado',
                'fecha_vencimiento',
                'prioridad',
                'etiquetas',
                'created_at',
                'updated_at',
            ])
            ->assertJsonPath('titulo', 'Nueva tarea')
            ->assertJsonPath('estado', 'pendiente');

        $this->assertDatabaseHas('tareas', [
            'titulo' => 'Nueva tarea',
            'estado' => 'pendiente',
            'prioridad_id' => $this->mediaId,
        ]);

        $this->assertDatabaseHas('etiqueta_tarea', [
            'etiqueta_id' => $this->devId,
        ]);

        $this->assertDatabaseHas('etiqueta_tarea', [
            'etiqueta_id' => $this->rrhhId,
        ]);
    }

    public function test_create_task_returns_422_when_validation_fails(): void
    {
        $response = $this->postJson('/api/tareas', [
            'titulo' => '',
            'estado' => 'pendiente',
            'prioridad_id' => $this->bajaId,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['titulo']);
    }

    public function test_can_show_task(): void
    {
        $tarea = Tarea::create([
            'titulo' => 'Tarea visible',
            'estado' => 'en_progreso',
            'fecha_vencimiento' => '2026-07-15',
            'prioridad_id' => $this->altaId,
        ]);
        $tarea->etiquetas()->sync([$this->devId, $this->qaId]);

        $response = $this->getJson("/api/tareas/{$tarea->id}");

        $response->assertOk()
            ->assertJsonPath('id', $tarea->id)
            ->assertJsonPath('titulo', 'Tarea visible')
            ->assertJsonPath('prioridad.prioridad', 'ALTA')
            ->assertJsonCount(2, 'etiquetas');
    }

    public function test_show_task_returns_404_when_not_found(): void
    {
        $response = $this->getJson('/api/tareas/999');

        $response->assertNotFound()
            ->assertJsonPath('message', 'Tarea no encontrada.');
    }

    public function test_can_update_task(): void
    {
        $tarea = Tarea::create([
            'titulo' => 'Tarea original',
            'estado' => 'pendiente',
            'prioridad_id' => $this->bajaId,
        ]);

        $response = $this->patchJson("/api/tareas/{$tarea->id}", [
            'titulo' => 'Tarea actualizada',
        ]);

        $response->assertOk()
            ->assertJsonPath('titulo', 'Tarea actualizada');

        $this->assertDatabaseHas('tareas', [
            'id' => $tarea->id,
            'titulo' => 'Tarea actualizada',
        ]);
    }

    public function test_can_change_status(): void
    {
        $tarea = Tarea::create([
            'titulo' => 'Tarea estado',
            'estado' => 'pendiente',
            'prioridad_id' => $this->bajaId,
        ]);

        $response = $this->patchJson("/api/tareas/{$tarea->id}/estado", [
            'estado' => 'completada',
        ]);

        $response->assertOk()
            ->assertJsonPath('estado', 'completada');

        $this->assertDatabaseHas('tareas', [
            'id' => $tarea->id,
            'estado' => 'completada',
        ]);
    }

    public function test_change_status_returns_422_for_invalid_status(): void
    {
        $tarea = Tarea::create([
            'titulo' => 'Tarea estado',
            'estado' => 'pendiente',
            'prioridad_id' => $this->bajaId,
        ]);

        $response = $this->patchJson("/api/tareas/{$tarea->id}/estado", [
            'estado' => 'invalido',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['estado']);
    }

    public function test_can_delete_task(): void
    {
        $tarea = Tarea::create([
            'titulo' => 'Tarea a eliminar',
            'estado' => 'pendiente',
            'prioridad_id' => $this->bajaId,
        ]);

        $response = $this->deleteJson("/api/tareas/{$tarea->id}");

        $response->assertNoContent();

        $this->assertDatabaseMissing('tareas', [
            'id' => $tarea->id,
            'deleted_at' => null,
        ]);
    }

    public function test_soft_delete_keeps_record_in_db(): void
    {
        $tarea = Tarea::create([
            'titulo' => 'Tarea borrada',
            'estado' => 'pendiente',
            'prioridad_id' => $this->bajaId,
        ]);

        $this->deleteJson("/api/tareas/{$tarea->id}");

        $this->assertNotNull(Tarea::withTrashed()->find($tarea->id)->deleted_at);
    }

    public function test_can_filter_tasks_by_estado(): void
    {
        Tarea::create([
            'titulo' => 'Tarea pendiente',
            'estado' => 'pendiente',
            'prioridad_id' => $this->bajaId,
        ]);

        Tarea::create([
            'titulo' => 'Tarea completada',
            'estado' => 'completada',
            'prioridad_id' => $this->bajaId,
        ]);

        $response = $this->getJson('/api/tareas?estado=pendiente');

        $response->assertOk();

        foreach ($response->json('data') as $task) {
            $this->assertEquals('pendiente', $task['estado']);
        }
    }

    public function test_can_filter_tasks_by_fecha_range(): void
    {
        Tarea::create([
            'titulo' => 'Dentro del rango',
            'estado' => 'pendiente',
            'fecha_vencimiento' => '2026-07-15',
            'prioridad_id' => $this->bajaId,
        ]);

        Tarea::create([
            'titulo' => 'Fuera del rango',
            'estado' => 'pendiente',
            'fecha_vencimiento' => '2026-08-15',
            'prioridad_id' => $this->bajaId,
        ]);

        $response = $this->getJson('/api/tareas?fecha_desde=2026-07-01&fecha_hasta=2026-07-31');

        $response->assertOk()
            ->assertJsonPath('data.0.titulo', 'Dentro del rango')
            ->assertJsonCount(1, 'data');
    }
}
