<template>
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
    <div class="flex items-end gap-4 flex-wrap">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
        <select
          v-model="localFilters.estado"
          class="rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
        >
          <option :value="null">Todos</option>
          <option value="pendiente">Pendiente</option>
          <option value="en_progreso">En Progreso</option>
          <option value="completada">Completada</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha Desde</label>
        <input
          v-model="localFilters.fecha_desde"
          type="date"
          class="rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
        />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha Hasta</label>
        <input
          v-model="localFilters.fecha_hasta"
          type="date"
          class="rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
        />
      </div>

      <button
        @click="emit('apply', localFilters)"
        class="px-4 py-2 text-sm font-medium text-white bg-primary-600 rounded-md hover:bg-primary-700"
      >
        Filtrar
      </button>

      <button
        @click="reset"
        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200"
      >
        Limpiar
      </button>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue';

const emit = defineEmits(['apply', 'reset']);

const localFilters = reactive({
  estado: null,
  fecha_desde: null,
  fecha_hasta: null,
});

function reset() {
  localFilters.estado = null;
  localFilters.fecha_desde = null;
  localFilters.fecha_hasta = null;
  emit('reset');
}
</script>
