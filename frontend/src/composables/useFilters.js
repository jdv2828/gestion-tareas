import { ref, computed } from 'vue';
import { useTareas } from './useTareas';

let debounceTimer = null;

export function useFilters() {
  const { setFilters, clearFilters, fetchTareas } = useTareas();

  const localFilters = ref({
    estado: null,
    fecha_desde: null,
    fecha_hasta: null,
  });

  function applyFilters() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
      setFilters(localFilters.value);
      fetchTareas();
    }, 300);
  }

  function resetFilters() {
    clearTimeout(debounceTimer);
    localFilters.value = { estado: null, fecha_desde: null, fecha_hasta: null };
    clearFilters();
    fetchTareas();
  }

  const isFiltering = computed(() =>
    Object.values(localFilters.value).some((v) => v !== null)
  );

  return {
    localFilters,
    applyFilters,
    resetFilters,
    isFiltering,
  };
}
