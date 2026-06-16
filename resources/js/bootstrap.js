import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Cargar token Sanctum si existe
const authToken = localStorage.getItem('auth_token');
if (authToken) {
  window.axios.defaults.headers.common['Authorization'] = `Bearer ${authToken}`;
}
