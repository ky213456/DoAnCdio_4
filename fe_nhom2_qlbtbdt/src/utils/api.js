import axios from 'axios';

export const API_BASE_URL = 'http://127.0.0.1:8000/api';

axios.interceptors.request.use((config) => {
  if (!config.url?.startsWith(`${API_BASE_URL}/admin/`) || config.headers.has('Authorization')) {
    return config;
  }

  const token = localStorage.getItem('admin_token') || localStorage.getItem('customer_token');
  if (token) {
    config.headers.set('Authorization', `Bearer ${token}`);
  }
  return config;
});

export function apiUrl(path) {
  const base = API_BASE_URL.replace(/\/+$/, '');
  const p = String(path || '').replace(/^\/+/, '');
  return `${base}/${p}`;
}

export default apiUrl;

