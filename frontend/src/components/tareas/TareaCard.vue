<template>
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow duration-200">
    <div class="flex items-start justify-between">
      <div class="flex-1">
        <h3 class="text-lg font-semibold text-gray-900">{{ tarea.titulo }}</h3>
        <p class="mt-1 text-sm text-gray-600 line-clamp-2">{{ tarea.descripcion }}</p>
      </div>
      <StatusBadge :estado="tarea.estado" />
    </div>

    <div class="mt-3 flex items-center gap-2 text-sm text-gray-500">
      <span
        class="px-2 py-0.5 rounded text-xs font-medium"
        :class="{
          'bg-red-100 text-red-700': tarea.prioridad.prioridad === 'ALTA',
          'bg-yellow-100 text-yellow-700': tarea.prioridad.prioridad === 'MEDIA',
          'bg-green-100 text-green-700': tarea.prioridad.prioridad === 'BAJA',
        }"
      >
        {{ tarea.prioridad.prioridad }}
      </span>

      <span
        v-for="etiqueta in tarea.etiquetas"
        :key="etiqueta.id"
        class="px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600"
      >
        {{ etiqueta.etiqueta }}
      </span>

      <span v-if="tarea.fecha_vencimiento" class="ml-auto">
        {{ tarea.fecha_vencimiento }}
      </span>
    </div>

    <div class="mt-3 flex items-center gap-2 border-t pt-3">
      <select
        :value="tarea.estado"
        @change="$emit('changeStatus', $event.target.value)"
        class="text-sm border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
      >
        <option value="pendiente">Pendiente</option>
        <option value="en_progreso">En Progreso</option>
        <option value="completada">Completada</option>
      </select>

      <div class="ml-auto flex gap-2">
        <button
          @click="$emit('edit', tarea)"
          class="text-sm text-primary-600 hover:text-primary-800"
        >
          Editar
        </button>
        <button
          @click="$emit('delete', tarea.id)"
          class="text-sm text-red-600 hover:text-red-800"
        >
          Eliminar
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import StatusBadge from './StatusBadge.vue';

defineProps({
  tarea: {
    type: Object,
    required: true,
  },
});

defineEmits(['edit', 'delete', 'changeStatus']);
</script>
