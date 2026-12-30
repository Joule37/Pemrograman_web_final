/**
 * Utilitas UI bersama: navigasi berbasis role, toast notifikasi,
 * state tombol loading (mencegah double-submit), dan error validasi per field.
 */
(function () {
  const { getUser, getUserRole, isAuthenticated, isCreator, logoutUser, escapeHTML } = window.FlipPlayAPI;

  let toastContainer = null;

  function ensureToastContainer() {
    if (toastContainer && document.body.contains(toastContainer)) {
      return toastContainer;
    }
    toastContainer = document.createElement('div');
    toastContainer.className = 'toast-container';
    toastContainer.setAttribute('aria-live', 'polite');
    toastContainer.setAttribute('aria-atomic', 'true');
    document.body.appendChild(toastContainer);
    return toastContainer;
  }

  function showToast(message, type = 'info', duration = 4200) {
    const container = ensureToastContainer();
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    const icon = type === 'success' ? '✓' : type === 'error' ? '!' : type === 'warning' ? '⚠' : '✦';
    toast.innerHTML = `<span class="toast-icon" aria-hidden="true">${icon}</span><span class="toast-text">${escapeHTML(message)}</span><button type="button" class="toast-close" aria-label="Tutup notifikasi">×</button>`;

    const remove = () => {
      toast.classList.add('toast-leave');
      window.setTimeout(() => toast.remove(), 220);
    };

    toast.querySelector('.toast-close').addEventListener('click', remove);
    container.appendChild(toast);

    if (duration > 0) {
      window.setTimeout(remove, duration);
    }
  }

  function setButtonLoading(button, isLoading, loadingText = 'Memproses...') {
    if (!button) return;
    if (isLoading) {
      if (!button.dataset.originalHtml) {
        button.dataset.originalHtml = button.innerHTML;
      }
      button.disabled = true;
      button.setAttribute('aria-busy', 'true');
      button.innerHTML = `<span class="btn-spinner" aria-hidden="true"></span><span>${escapeHTML(loadingText)}</span>`;
    } else {
      button.disabled = false;
      button.removeAttribute('aria-busy');
      if (button.dataset.originalHtml) {
        button.innerHTML = button.dataset.originalHtml;
      }
    }
  }

  function clearFormErrors(form) {
    if (!form) return;
    form.querySelectorAll('.field-error').forEach((el) => {
      el.textContent = '';
      el.hidden = true;
    });
    form.querySelectorAll('.is-invalid').forEach((el) => {
      el.classList.remove('is-invalid');
      el.removeAttribute('aria-invalid');
    });
  }

  function applyFieldErrors(form, errors) {
    if (!form || !errors || typeof errors !== 'object') return false;
    let applied = false;

    Object.entries(errors).forEach(([rawKey, messages]) => {
      const msg = Array.isArray(messages) ? messages[0] : String(messages || '');
      if (!msg) return;

      // Tangani key array Laravel seperti "genres.0" -> field "genres"
      const baseKey = rawKey.split('.')[0];
      const errorEl =
        form.querySelector(`[data-error-for="${CSS.escape(rawKey)}"]`) ||
        form.querySelector(`[data-error-for="${CSS.escape(baseKey)}"]`);
      const inputEl =
        form.querySelector(`[name="${CSS.escape(rawKey)}"]`) ||
        form.querySelector(`[name="${CSS.escape(baseKey)}"]`);

      if (inputEl) {
        inputEl.classList.add('is-invalid');
        inputEl.setAttribute('aria-invalid', 'true');
      }
      if (errorEl) {
        errorEl.textContent = msg;
        errorEl.hidden = false;
        applied = true;
      }
    });

    return applied;
  }

  /**
   * Menyinkronkan elemen navbar berdasarkan status login dan role pengguna.
   * - Menu Creator Studio HANYA ditampilkan jika role === 'creator'.
   * - Menyediakan tombol Logout yang memanggil API logout dan menghapus token.
   */
  function syncNavbar(activePage = 'index') {
    const creatorLinks = document.querySelectorAll('[data-creator-only]');
    creatorLinks.forEach((el) => {
      el.hidden = !isCreator();
    });

    const authContainer = document.getElementById('nav-auth-area');
    if (!authContainer) return;

    if (isAuthenticated()) {
      const user = getUser();
      const role = getUserRole() || 'user';
      const displayName = user && user.name ? user.name : 'Account';
      const roleClass = role === 'creator' ? 'role-badge-creator' : 'role-badge-user';

      authContainer.innerHTML = `
        <div class="nav-user-chip">
          <span class="online-dot"></span>
          <span class="nav-user-name" title="${escapeHTML(user?.email || displayName)}">${escapeHTML(displayName)}</span>
          <span class="role-badge ${roleClass}">${escapeHTML(role)}</span>
        </div>
        <button type="button" id="logout-button" class="nav-btn nav-btn-ghost">Logout</button>
      `;

      const logoutBtn = document.getElementById('logout-button');
      if (logoutBtn) {
        logoutBtn.addEventListener('click', async () => {
          setButtonLoading(logoutBtn, true, 'Keluar...');
          await logoutUser();
          showToast('Anda telah keluar dari FlipPlay.', 'success', 2500);
          window.setTimeout(() => {
            window.location.href = 'login.html?reason=loggedout';
          }, 350);
        });
      }
    } else {
      const loginActive = activePage === 'login' ? ' nav-btn-active' : '';
      const registerActive = activePage === 'register' ? ' nav-btn-active' : '';
      authContainer.innerHTML = `
        <a href="login.html" class="nav-btn nav-btn-ghost${loginActive}">Login</a>
        <a href="register.html" class="nav-btn nav-btn-primary${registerActive}">Register</a>
      `;
    }
  }

  function showBanner(el, message, type = 'info') {
    if (!el) return;
    if (!message) {
      el.hidden = true;
      el.textContent = '';
      return;
    }
    el.className = `alert-banner alert-${type}`;
    el.textContent = message;
    el.hidden = false;
  }

  window.FlipPlayUI = Object.freeze({
    showToast,
    setButtonLoading,
    clearFormErrors,
    applyFieldErrors,
    syncNavbar,
    showBanner,
  });
})();
