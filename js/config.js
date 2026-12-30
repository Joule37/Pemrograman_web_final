/**
 * Konfigurasi terpusat FlipPlay Frontend.
 * Saat deploy ke production, cukup ubah API_BASE_URL (atau override lewat
 * window.FLIPPLAY_ENV.API_BASE_URL) tanpa mengubah kode fetch di halaman lain.
 */
(function () {
  const envOverride =
    window.FLIPPLAY_ENV && typeof window.FLIPPLAY_ENV.API_BASE_URL === 'string'
      ? window.FLIPPLAY_ENV.API_BASE_URL
      : null;

  const API_BASE_URL = (envOverride || 'http://127.0.0.1:8000/api').replace(/\/+$/, '');

  const STORAGE_KEYS = {
    token: 'token',
    userRole: 'userRole',
    user: 'user',
  };

  window.FlipPlayConfig = Object.freeze({
    API_BASE_URL,
    STORAGE_KEYS,
    DEFAULT_PAGE_SIZE: 12,
    MAX_UPLOAD_SIZE_BYTES: 2 * 1024 * 1024, // 2 MB sesuai validasi backend
    ALLOWED_IMAGE_TYPES: ['image/jpeg', 'image/png', 'image/webp'],
  });
})();
