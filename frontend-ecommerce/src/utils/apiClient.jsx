import axios from "axios";

const rawApiUrl = (import.meta.env.VITE_API_BASE_URL || "").trim();
const resolvedBaseUrl = rawApiUrl
  ? (rawApiUrl.startsWith("http") || rawApiUrl.startsWith("/") ? rawApiUrl : `https://${rawApiUrl}`)
  : (import.meta.env.PROD ? "/api" : "http://127.0.0.1:8000/api");

const apiClient = axios.create({
  baseURL: resolvedBaseUrl,
  headers: {
    Accept: "application/json",
  },
});

// Ambil token setiap kali request dikirim
apiClient.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem("token");

    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }

    return config;
  },
  (error) => Promise.reject(error)
);

export default apiClient;