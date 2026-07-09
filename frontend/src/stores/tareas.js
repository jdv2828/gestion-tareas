import { defineStore } from 'pinia';
import { tareasAPI } from '@/api/tareas';

export const useTareasStore = defineStore('tareas', {
  state: () => ({
    tareas: [],
    meta: {
      current_page: 1,
      last_page: 1,
      total: 0,
      per_page: 10,
    },
    loading: false,
    error: null,
    filters: {
      estado: null,
      fecha_desde: null,
      fecha_hasta: null,
    },
  }),

  getters: {
    filteredTareas: (state) => state.tareas,
    pendingCount: (state) =>
      state.tareas.filter((t) => t.estado === 'pendiente').length,
    inProgressCount: (state) =>
      state.tareas.filter((t) => t.estado === 'en_progreso').length,
    completedCount: (state) =>
      state.tareas.filter((t) => t.estado === 'completada').length,
  },

  actions: {
    async fetchTareas() {
      this.loading = true;
      this.error = null;

      try {
        const params = Object.fromEntries(
          Object.entries(this.filters).filter(([_, v]) => v !== null)
        );

        const response = await tareasAPI.getAll(params);
        this.tareas = response.data.data;
        this.meta = {
          current_page: response.data.meta?.current_page || 1,
          last_page: response.data.meta?.last_page || 1,
          total: response.data.meta?.total || 0,
          per_page: response.data.meta?.per_page || 10,
        };
      } catch (err) {
        this.error = err.response?.data?.message || 'Error al cargar tareas';
        console.error('Error fetching tareas:', err);
      } finally {
        this.loading = false;
      }
    },

    async createTarea(data, etiquetas) {
      this.loading = true;
      this.error = null;

      try {
        const response = await tareasAPI.create({ ...data, etiquetas });
        this.tareas.unshift(response.data);
        this.meta.total++;
        return response.data;
      } catch (err) {
        this.error = err.response?.data?.message || 'Error al crear tarea';
        throw err;
      } finally {
        this.loading = false;
      }
    },

    async updateTarea(id, data, etiquetas) {
      this.loading = true;
      this.error = null;

      try {
        const payload = etiquetas !== undefined ? { ...data, etiquetas } : data;
        const response = await tareasAPI.update(id, payload);
        const index = this.tareas.findIndex((t) => t.id === id);
        if (index !== -1) {
          this.tareas[index] = response.data;
        }
        return response.data;
      } catch (err) {
        this.error = err.response?.data?.message || 'Error al actualizar tarea';
        throw err;
      } finally {
        this.loading = false;
      }
    },

    async deleteTarea(id) {
      this.loading = true;
      this.error = null;

      try {
        await tareasAPI.delete(id);
        this.tareas = this.tareas.filter((t) => t.id !== id);
        this.meta.total--;
      } catch (err) {
        this.error = err.response?.data?.message || 'Error al eliminar tarea';
        throw err;
      } finally {
        this.loading = false;
      }
    },

    async changeStatus(id, estado) {
      this.loading = true;
      this.error = null;

      try {
        const response = await tareasAPI.changeStatus(id, estado);
        const index = this.tareas.findIndex((t) => t.id === id);
        if (index !== -1) {
          this.tareas[index] = response.data;
        }
        return response.data;
      } catch (err) {
        this.error = err.response?.data?.message || 'Error al cambiar estado';
        throw err;
      } finally {
        this.loading = false;
      }
    },

    setFilters(filters) {
      this.filters = { ...this.filters, ...filters };
    },

    clearFilters() {
      this.filters = { estado: null, fecha_desde: null, fecha_hasta: null };
    },
  },
});
