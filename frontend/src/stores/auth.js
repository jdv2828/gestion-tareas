import { defineStore } from 'pinia';
import axios from 'axios';
import api from '@/api/axios';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    loading: true,
  }),

  getters: {
    isAuthenticated: (state) => !!state.user,
  },

  actions: {
    async login(email, password) {
      await axios.get('/sanctum/csrf-cookie');
      const response = await api.post('/login', { email, password });
      this.user = response.data.user;
    },

    async logout() {
      await api.post('/logout');
      this.user = null;
    },

    async checkAuth() {
      this.loading = true;
      try {
        const response = await api.get('/user');
        this.user = response.data;
      } catch {
        this.user = null;
      } finally {
        this.loading = false;
      }
    },
  },
});
