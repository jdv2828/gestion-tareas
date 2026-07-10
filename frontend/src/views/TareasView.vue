<template>
  <div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
      <div class="flex items-center gap-4">
        <h1 class="text-2xl font-bold text-gray-900">Gestión de Tareas</h1>
        <span v-if="authStore.user" class="text-sm text-gray-500">{{ authStore.user.email }}</span>
      </div>
      <div class="flex items-center gap-2">
        <button
          @click="handleLogout"
          class="px-3 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200"
        >
          Cerrar sesión
        </button>
        <button
          @click="openCreateModal"
          class="px-4 py-2 text-sm font-medium text-white bg-primary-600 rounded-md hover:bg-primary-700"
        >
          + Nueva Tarea
        </button>
      </div>
    </div>

    <FiltersBar @apply="handleApplyFilters" @reset="handleResetFilters" />

    <TareaList
      :tareas="tareas"
      :loading="loading"
      @edit="openEditModal"
      @delete="handleDelete"
      @changeStatus="handleChangeStatus"
    />

    <div
      v-if="showModal"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
    >
      <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-lg mx-4">
        <h2 class="text-lg font-semibold mb-4">
          {{ editingTarea ? 'Editar Tarea' : 'Nueva Tarea' }}
        </h2>
        <TareaForm
          :tarea="editingTarea"
          :prioridades="prioridades"
          :etiquetas="etiquetas"
          :loading="loading"
          @submit="handleFormSubmit"
          @cancel="closeModal"
        />
      </div>
    </div>

    <div
      v-if="showDeleteConfirm"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
    >
      <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-sm mx-4">
        <h2 class="text-lg font-semibold mb-2">Eliminar Tarea</h2>
        <p class="text-gray-600 mb-4">¿Estás seguro de eliminar esta tarea?</p>
        <div class="flex justify-end gap-2">
          <button
            @click="showDeleteConfirm = false"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200"
          >
            Cancelar
          </button>
          <button
            @click="confirmDelete"
            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700"
          >
            Eliminar
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import FiltersBar from '@/components/tareas/FiltersBar.vue';
import TareaList from '@/components/tareas/TareaList.vue';
import TareaForm from '@/components/tareas/TareaForm.vue';
import { useTareas } from '@/composables/useTareas';
import { catalogosAPI } from '@/api/catalogos';
import { useAuthStore } from '@/stores/auth';

const {
  tareas,
  loading,
  fetchTareas,
  createTarea,
  updateTarea,
  deleteTarea,
  changeStatus,
  setFilters,
  clearFilters,
} = useTareas();

const showModal = ref(false);
const showDeleteConfirm = ref(false);
const editingTarea = ref(null);
const deleteTargetId = ref(null);

const authStore = useAuthStore();
const prioridades = ref([]);
const etiquetas = ref([]);

onMounted(async () => {
  await fetchTareas();

  try {
    const [priResp, etiResp] = await Promise.all([
      catalogosAPI.getPrioridades(),
      catalogosAPI.getEtiquetas(),
    ]);
    prioridades.value = priResp.data;
    etiquetas.value = etiResp.data;
  } catch (err) {
    console.error('Error loading catalogs:', err);
  }
});

function openCreateModal() {
  editingTarea.value = null;
  showModal.value = true;
}

function openEditModal(tarea) {
  editingTarea.value = tarea;
  showModal.value = true;
}

function closeModal() {
  showModal.value = false;
  editingTarea.value = null;
}

async function handleFormSubmit({ data, etiquetas: tags }) {
  try {
    if (editingTarea.value) {
      await updateTarea(editingTarea.value.id, data, tags);
    } else {
      await createTarea(data, tags);
    }
    closeModal();
  } catch (err) {
    console.error('Form error:', err);
  }
}

function handleDelete(id) {
  deleteTargetId.value = id;
  showDeleteConfirm.value = true;
}

async function confirmDelete() {
  if (deleteTargetId.value) {
    await deleteTarea(deleteTargetId.value);
    showDeleteConfirm.value = false;
    deleteTargetId.value = null;
  }
}

function handleChangeStatus(id, estado) {
  changeStatus(id, estado);
}

async function handleLogout() {
  await authStore.logout();
  window.location.href = '/login';
}

function handleApplyFilters(filters) {
  setFilters(filters);
  fetchTareas();
}

function handleResetFilters() {
  clearFilters();
  fetchTareas();
}
</script>
