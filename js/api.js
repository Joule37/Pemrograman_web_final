/**
 * Layer API terpusat FlipPlay.
 * Mengelola penyimpanan sesi JWT, wrapper apiFetch, penanganan 401 global,
 * error validasi 422, dan utilitas sanitasi XSS (escapeHTML).
 */
(function () {
  const { API_BASE_URL, STORAGE_KEYS } = window.FlipPlayConfig;

  class ApiError extends Error {
    constructor(message, { status = 0, errors = null, data = null } = {}) {
      super(message);
      this.name = 'ApiError';
      this.status = status;
      this.errors = errors;
      this.data = data;
    }
  }

  function getToken() {
    return localStorage.getItem(STORAGE_KEYS.token);
  }

  function getUserRole() {
    return localStorage.getItem(STORAGE_KEYS.userRole);
  }

  function getUser() {
    const raw = localStorage.getItem(STORAGE_KEYS.user);
    if (!raw) return null;
    try {
      return JSON.parse(raw);
    } catch {
      return null;
    }
  }

  function saveSession({ token, user }) {
    if (token) {
      localStorage.setItem(STORAGE_KEYS.token, token);
    }
    if (user) {
      localStorage.setItem(STORAGE_KEYS.user, JSON.stringify(user));
      localStorage.setItem(STORAGE_KEYS.userRole, user.role || 'user');
    }
  }

  function clearSession() {
    localStorage.removeItem(STORAGE_KEYS.token);
    localStorage.removeItem(STORAGE_KEYS.userRole);
    localStorage.removeItem(STORAGE_KEYS.user);
  }

  function isAuthenticated() {
    return Boolean(getToken());
  }

  function isCreator() {
    return isAuthenticated() && getUserRole() === 'creator';
  }

  function isOnAuthPage() {
    const page = (window.location.pathname.split('/').pop() || '').toLowerCase();
    return page === 'login.html' || page === 'register.html';
  }

  function handleExpiredSession(reason = 'expired') {
    clearSession();
    if (!isOnAuthPage()) {
      const target = `login.html?reason=${encodeURIComponent(reason)}`;
      window.location.href = target;
    }
  }

  /**
   * Wrapper fetch terpusat untuk seluruh request ke backend Laravel API.
   * - Otomatis melampirkan Authorization: Bearer <token> bila tersedia.
   * - Tidak menyetel Content-Type secara manual untuk body FormData.
   * - Mendeteksi 401 untuk mengarahkan kembali ke login dengan pesan sesi berakhir.
   */
  async function apiFetch(endpoint, options = {}) {
    const {
      skipAuth = false,
      skipAuthRedirect = false,
      headers: customHeaders = {},
      body,
      ...restOptions
    } = options;

    const url = /^https?:\/\//i.test(endpoint)
      ? endpoint
      : `${API_BASE_URL}${endpoint.startsWith('/') ? endpoint : `/${endpoint}`}`;

    const headers = {
      Accept: 'application/json',
      ...customHeaders,
    };

    const isFormData = typeof FormData !== 'undefined' && body instanceof FormData;
    if (isFormData) {
      // Pastikan Content-Type tidak diset manual agar boundary multipart diisi browser.
      delete headers['Content-Type'];
      delete headers['content-type'];
    } else if (body !== undefined && !headers['Content-Type'] && !headers['content-type']) {
      headers['Content-Type'] = 'application/json';
    }

    const token = getToken();
    if (token && !skipAuth) {
      headers.Authorization = `Bearer ${token}`;
    }

    let response;
    try {
      response = await fetch(url, {
        ...restOptions,
        headers,
        body,
      });
    } catch (networkError) {
      throw new ApiError(
        'Tidak dapat terhubung ke server API. Pastikan backend Laravel berjalan dan konfigurasi CORS sudah benar.',
        { status: 0, data: networkError }
      );
    }

    if (response.status === 204) {
      return null;
    }

    let data = null;
    const contentType = response.headers.get('content-type') || '';
    if (contentType.includes('application/json')) {
      try {
        data = await response.json();
      } catch {
        data = null;
      }
    } else {
      const text = await response.text().catch(() => '');
      data = text ? { message: text } : null;
    }

    if (response.status === 401 && !skipAuthRedirect) {
      handleExpiredSession('expired');
      throw new ApiError(
        (data && data.message) || 'Sesi Anda telah berakhir. Silakan login kembali.',
        { status: 401, data }
      );
    }

    if (!response.ok) {
      const defaultMessages = {
        401: 'Anda belum login atau sesi tidak valid.',
        403: 'Akses ditolak. Anda tidak memiliki izin untuk aksi ini.',
        404: 'Data tidak ditemukan.',
        409: 'Data sudah ada sebelumnya.',
        422: 'Periksa kembali data yang Anda masukkan.',
        500: 'Terjadi kesalahan pada server.',
      };

      throw new ApiError(
        (data && data.message) || defaultMessages[response.status] || `Permintaan gagal (HTTP ${response.status}).`,
        {
          status: response.status,
          errors: (data && data.errors) || null,
          data,
        }
      );
    }

    return data;
  }

  /**
   * Logout: panggil endpoint logout di server lalu selalu bersihkan localStorage
   * (try...finally agar token tetap terhapus meskipun server gagal/401).
   */
  async function logoutUser() {
    try {
      if (getToken()) {
        await apiFetch('/auth/logout', {
          method: 'POST',
          skipAuthRedirect: true,
        });
      }
    } catch {
      // Abaikan kegagalan server saat logout (mis. token sudah kedaluwarsa).
    } finally {
      clearSession();
    }
  }

  function escapeHTML(value = '') {
    return String(value ?? '').replace(/[&<>"']/g, (char) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;',
    }[char]));
  }

  function safeUrl(url) {
    if (!url || typeof url !== 'string') return '';
    try {
      const parsed = new URL(url, window.location.origin);
      if (parsed.protocol === 'http:' || parsed.protocol === 'https:') {
        return parsed.href;
      }
      return '';
    } catch {
      return '';
    }
  }

  window.FlipPlayAPI = Object.freeze({
    ApiError,
    apiFetch,
    getToken,
    getUserRole,
    getUser,
    saveSession,
    clearSession,
    isAuthenticated,
    isCreator,
    handleExpiredSession,
    logoutUser,
    escapeHTML,
    safeUrl,
  });
})();
