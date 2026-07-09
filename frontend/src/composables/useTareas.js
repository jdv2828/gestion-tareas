import { computed } from 'vue';
import { useTareasStore } from '@/stores/tareas';
import { storeToRefs } from 'pinia';

export function useTareas() {
  const store = useTareasStore();

  const { tareas, meta, loading, error, filters } = storeToRefs(store);

  const hasTareas = computed(() => tareas.value.length > 0);
  const isEmpty = computed(() => !loading.value && !hasTareas.value);

  return {
    tareas,
    meta,
    loading,
    error,
    filters,
    hasTareas,
    isEmpty,
    fetchTareas: store.fetchTareas,
    createTarea: store.createTarea,
    updateTarea: store.updateTarea,
    deleteTarea: store.deleteTarea,
    changeStatus: store.changeStatus,
    setFilters: store.setFilters,
    clearFilters: store.clearFilters,
  };
}
