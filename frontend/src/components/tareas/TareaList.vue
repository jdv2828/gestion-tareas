<template>
  <div>
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-primary-500 border-t-transparent"></div>
      <p class="mt-2 text-gray-500">Cargando tareas...</p>
    </div>

    <div v-else-if="tareas.length === 0" class="text-center py-12">
      <p class="text-gray-500 text-lg">No hay tareas disponibles.</p>
      <p class="text-gray-400 text-sm mt-1">Creá una nueva tarea para empezar.</p>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <TareaCard
        v-for="tarea in tareas"
        :key="tarea.id"
        :tarea="tarea"
        @edit="$emit('edit', $event)"
        @delete="$emit('delete', $event)"
        @changeStatus="$emit('changeStatus', tarea.id, $event)"
      />
    </div>
  </div>
</template>

<script setup>
import TareaCard from './TareaCard.vue';

defineProps({
  tareas: {
    type: Array,
    required: true,
  },
  loading: {
    type: Boolean,
    default: false,
  },
});

defineEmits(['edit', 'delete', 'changeStatus']);
</script>
