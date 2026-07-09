import api from './axios';

export const tareasAPI = {
  getAll(params = {}) {
    return api.get('/tareas', { params });
  },

  getById(id) {
    return api.get(`/tareas/${id}`);
  },

  create(data) {
    return api.post('/tareas', data);
  },

  update(id, data) {
    return api.patch(`/tareas/${id}`, data);
  },

  delete(id) {
    return api.delete(`/tareas/${id}`);
  },

  changeStatus(id, estado) {
    return api.patch(`/tareas/${id}/estado`, { estado });
  },
};