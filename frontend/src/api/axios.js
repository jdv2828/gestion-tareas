import axios from 'axios';

const api = axios.create({
  baseURL: '/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  timeout: 10000,
  withCredentials: true,
});

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response) {
      const { status, data } = error.response;

      if (status === 422) {
        console.warn('Validation errors:', data.errors);
      } else if (status === 404) {
        console.error('Resource not found:', data.message);
      } else if (status >= 500) {
        console.error('Server error:', data.message);
      }
    } else if (error.request) {
      console.error('Network error: No response from server');
    }

    return Promise.reject(error);
  }
);

export default api;
