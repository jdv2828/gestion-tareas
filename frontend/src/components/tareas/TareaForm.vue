<template>
  <form @submit.prevent="handleSubmit" class="space-y-4">
    <div>
      <label for="titulo" class="block text-sm font-medium text-gray-700">Título</label>
      <input
        id="titulo"
        v-model="form.titulo"
        type="text"
        required
        maxlength="255"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
        :class="{ 'border-red-500': errors.titulo }"
      />
      <p v-if="errors.titulo" class="mt-1 text-sm text-red-600">{{ errors.titulo }}</p>
    </div>

    <div>
      <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción</label>
      <textarea
        id="descripcion"
        v-model="form.descripcion"
        rows="3"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
      ></textarea>
    </div>

    <div class="grid grid-cols-2 gap-4">
      <div>
        <label for="prioridad" class="block text-sm font-medium text-gray-700">Prioridad</label>
        <select
          id="prioridad"
          v-model="form.prioridad_id"
          required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
        >
          <option value="" disabled>Seleccionar...</option>
          <option v-for="p in prioridades" :key="p.id" :value="p.id">{{ p.prioridad }}</option>
        </select>
      </div>

      <div>
        <label for="fecha_vencimiento" class="block text-sm font-medium text-gray-700">Fecha de Vencimiento</label>
        <input
          id="fecha_vencimiento"
          v-model="form.fecha_vencimiento"
          type="date"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
        />
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Etiquetas</label>
      <div class="flex gap-2 flex-wrap">
        <label
          v-for="etiqueta in etiquetas"
          :key="etiqueta.id"
          class="inline-flex items-center px-3 py-2 rounded-md border cursor-pointer transition-colors"
          :class="selectedEtiquetas.includes(etiqueta.id)
            ? 'bg-primary-50 border-primary-500 text-primary-700'
            : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50'"
        >
          <input
            type="checkbox"
            :value="etiqueta.id"
            v-model="selectedEtiquetas"
            class="sr-only"
          />
          {{ etiqueta.etiqueta }}
        </label>
      </div>
    </div>

    <div class="flex justify-end gap-2 pt-4 border-t">
      <button
        type="button"
        @click="$emit('cancel')"
        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
      >
        Cancelar
      </button>
      <button
        type="submit"
        :disabled="loading"
        class="px-4 py-2 text-sm font-medium text-white bg-primary-600 border border-transparent rounded-md hover:bg-primary-700 disabled:opacity-50"
      >
        {{ isEditing ? 'Actualizar' : 'Crear' }}
      </button>
    </div>
  </form>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

const props = defineProps({
  tarea: {
    type: Object,
    default: null,
  },
  prioridades: {
    type: Array,
    required: true,
  },
  etiquetas: {
    type: Array,
    required: true,
  },
  loading: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['submit', 'cancel']);

const isEditing = computed(() => props.tarea !== null);

const form = ref({
  titulo: '',
  descripcion: '',
  prioridad_id: '',
  fecha_vencimiento: '',
  estado: 'pendiente',
});

const selectedEtiquetas = ref([]);
const errors = ref({});

onMounted(() => {
  if (props.tarea) {
    form.value = {
      titulo: props.tarea.titulo,
      descripcion: props.tarea.descripcion || '',
      prioridad_id: props.tarea.prioridad.id,
      fecha_vencimiento: props.tarea.fecha_vencimiento || '',
      estado: props.tarea.estado,
    };
    selectedEtiquetas.value = props.tarea.etiquetas.map((e) => e.id);
  }
});

function handleSubmit() {
  errors.value = {};

  if (!form.value.titulo.trim()) {
    errors.value.titulo = 'El título es obligatorio.';
    return;
  }

  emit('submit', {
    data: { ...form.value },
    etiquetas: selectedEtiquetas.value,
  });
}
</script>
