import axios from 'axios';

const rawApiUrl = (import.meta.env.VITE_API_BASE_URL || "").trim();
const resolvedBaseUrl = rawApiUrl
  ? (rawApiUrl.startsWith("http") || rawApiUrl.startsWith("/") ? rawApiUrl : `https://${rawApiUrl}`)
  : (import.meta.env.PROD ? "/api" : "http://localhost:8000/api");

const api = axios.create({
  baseURL: resolvedBaseUrl,
  headers: { 'Content-Type': 'application/json' }
});

export const getProducts = () => api.get('/products').then(res => res.data);
export const checkout = (data) => api.post('/checkout', data);
export const submitReview = (productId, data) => api.post(`/products/${productId}/reviews`, data);