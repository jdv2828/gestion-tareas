import { describe, it, expect, vi, beforeEach } from 'vitest';
import { setActivePinia, createPinia } from 'pinia';
import { useTareasStore } from '@/stores/tareas';
import { tareasAPI } from '@/api/tareas';

vi.mock('@/api/tareas', () => ({
  tareasAPI: {
    getAll: vi.fn(),
    create: vi.fn(),
  },
}));

describe('useTareasStore', () => {
  beforeEach(() => {
    setActivePinia(createPinia());
  });

  it('fetchTareas populates state', async () => {
    const store = useTareasStore();
    const tasks = [
      { id: 1, titulo: 'Tarea 1', estado: 'pendiente' },
    ];

    tareasAPI.getAll.mockResolvedValue({
      data: {
        data: tasks,
        meta: {
          current_page: 1,
          last_page: 1,
          total: 1,
          per_page: 10,
        },
      },
    });

    await store.fetchTareas();

    expect(store.tareas).toEqual(tasks);
    expect(store.meta.total).toBe(1);
    expect(store.loading).toBe(false);
    expect(store.error).toBeNull();
  });

  it('createTarea adds task to beginning', async () => {
    const store = useTareasStore();
    store.tareas = [{ id: 1, titulo: 'Existente', estado: 'pendiente' }];
    store.meta.total = 1;

    const newTask = { id: 2, titulo: 'Nueva', estado: 'pendiente' };
    tareasAPI.create.mockResolvedValue({ data: newTask });

    await store.createTarea(
      { titulo: 'Nueva', estado: 'pendiente' },
      []
    );

    expect(store.tareas[0]).toEqual(newTask);
    expect(store.tareas).toHaveLength(2);
    expect(store.meta.total).toBe(2);
  });
});
