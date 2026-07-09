import api from './axios';

export const catalogosAPI = {
  getPrioridades() {
    return api.get('/prioridades');
  },

  getEtiquetas() {
    return api.get('/etiquetas');
  },
};