<template>
  <span
    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
    :class="{
      'bg-yellow-100 text-yellow-800': estado === 'pendiente',
      'bg-blue-100 text-blue-800': estado === 'en_progreso',
      'bg-green-100 text-green-800': estado === 'completada',
    }"
  >
    {{ label }}
  </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  estado: {
    type: String,
    required: true,
    validator: (value) => ['pendiente', 'en_progreso', 'completada'].includes(value),
  },
});

const labels = {
  pendiente: 'Pendiente',
  en_progreso: 'En Progreso',
  completada: 'Completada',
};

const label = computed(() => labels[props.estado]);
</script>
