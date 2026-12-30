# FlipPlay — The Vibe Grid (Demo Modul 6)

Aplikasi katalog hiburan **FlipPlay** yang mengintegrasikan **frontend JavaScript murni (HTML, CSS, Vanilla JS)** dengan **REST API Laravel 12** berautentikasi **JWT**, **RBAC (user & creator)**, **Creator Studio**, **upload file thumbnail (`FormData`)**, serta **CORS**.

---

## Teknologi yang Digunakan

- **Backend**: PHP 8.2+, Laravel 12, `php-open-source-saver/jwt-auth`
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript murni (Fetch API terpusat via `apiFetch`)
- **Dokumentasi & Pengujian**: Markdown (`README.md`, `API.md`) & Postman Collection

---

## Struktur Folder Utama

```text
Demo_modul_6/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # AuthController, MediaController, UserController
│   │   ├── Middleware/           # EnsureUserHasRole (alias: role)
│   │   ├── Requests/             # FormRequest validasi (Register, Login, Store/Update Media)
│   │   └── Resources/            # MediaResource, UserResource
│   └── Models/                   # User, Media
├── config/
│   ├── auth.php                  # Guard api -> driver jwt
│   ├── cors.php                  # Konfigurasi CORS (env CORS_ALLOWED_ORIGINS)
│   └── filesystems.php           # Disk public untuk thumbnail
├── database/
│   ├── migrations/
│   └── seeders/DatabaseSeeder.php
├── js/
│   ├── config.js                 # Base URL API terpusat (API_BASE_URL)
│   ├── api.js                    # Wrapper apiFetch, JWT session, 401 handler, escapeHTML
│   └── ui.js                     # Navbar berbasis role, toast, loading button, field error
├── postman/
│   ├── FlipPlay-Modul5.postman_collection.json
│   └── FlipPlay-Modul6.postman_collection.json
├── routes/
│   └── api.php                   # Semua endpoint REST API
├── index.html                    # Halaman utama katalog FlipPlay (GET /api/media)
├── login.html                    # Halaman login + banner status sesi/role
├── register.html                 # Halaman registrasi akun user baru
├── creator.html                  # Creator Studio (route guard, CRUD & upload FormData)
├── style.css                     # Styling tema FlipPlay
├── API.md                        # Dokumentasi lengkap endpoint API
└── .env.example                  # Template environment variable
```

---

## Akun Demo (Seeder)

| Role | Email | Password |
| --- | --- | --- |
| **User** | `vibeexplorer@flipplay.test` | `password123` |
| **Creator** | `creator@flipplay.test` | `creator123` |

> Semua registrasi baru melalui `POST /api/auth/register` selalu mendapatkan role `user`.

---

## Cara Instalasi & Menjalankan Backend (Laravel)

Jalankan dari root folder project (`Demo_modul_6`):

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan jwt:secret
```

Sesuaikan konfigurasi database di file `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, serta `APP_URL=http://127.0.0.1:8000`), lalu jalankan:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Backend akan berjalan di **`http://127.0.0.1:8000`**.

---

## Cara Menjalankan Frontend

Frontend menggunakan HTML/CSS/JS murni tanpa bundler. Jalankan dari folder yang sama (`Demo_modul_6`) menggunakan salah satu cara berikut:

### Opsi 1: PHP Built-in Server (direkomendasikan)
```bash
php -S 127.0.0.1:5500 -t .
```
Lalu buka di browser: **`http://127.0.0.1:5500/index.html`**

### Opsi 2: VS Code Live Server
Klik kanan `index.html` → **Open with Live Server** (default `http://127.0.0.1:5500/index.html`).

---

## Konfigurasi Base URL API & CORS

- **Base URL Frontend**: Didefinisikan terpusat di [js/config.js](js/config.js):
  ```js
  const API_BASE_URL = 'http://127.0.0.1:8000/api';
  ```
  Untuk production, ubah nilai ini (atau override lewat `window.FLIPPLAY_ENV.API_BASE_URL`).
- **CORS Backend**: Dikonfigurasi di [config/cors.php](config/cors.php) dan dapat disesuaikan melalui variabel `CORS_ALLOWED_ORIGINS` di `.env` (dipisahkan koma). Setelah mengubah `.env` atau `config/cors.php`, jalankan `php artisan config:clear`.

---

## Alur Pengujian Demo Modul 6

1. **Register & Login sebagai `user`**:
   - Buka `register.html`, buat akun baru (validasi 422 tampil per field jika kosong/tidak valid).
   - Login di `login.html` → token JWT & role disimpan di `localStorage`.
   - Halaman utama (`index.html`) memuat katalog dari `GET /api/media` beserta fitur pencarian, filter aura, pagination, dan koleksi pribadi.
2. **Menu & Route Guard Role `user`**:
   - Menu **Creator Studio** tidak ditampilkan di navbar untuk tamu maupun role `user`.
   - Buka `creator.html` langsung lewat URL saat login sebagai `user` → otomatis diarahkan ke `login.html?reason=forbidden`.
3. **Login sebagai `creator`**:
   - Logout, lalu login dengan `creator@flipplay.test` / `creator123`.
   - Menu **Creator Studio** muncul di navbar.
4. **Tambah, Validasi 422, Upload `FormData`, Edit & Hapus**:
   - Buka `creator.html`.
   - Submit form kosong → error validasi `422` tampil per field.
   - Isi form dan pilih gambar thumbnail (JPG/PNG/WebP maks 2 MB) → dikirim lewat `FormData` (`POST /api/creator/media`).
   - File tampil melalui URL API (`image_url`) di tabel Creator Studio dan di halaman utama (`index.html`).
   - Klik **Edit** → ubah data (dan opsional ganti file thumbnail, dikirim dengan `POST` + `_method=PATCH`).
   - Klik **Hapus** → konfirmasi di modal → `DELETE /api/creator/media/{id}`.
5. **Token Kedaluwarsa / Dihapus**:
   - Buka DevTools → Application → Local Storage → hapus atau ubah key `token`.
   - Lakukan aksi protected (misal klik **Koleksi Saya** / tombol `♡` di katalog, atau refresh `creator.html`) → pengguna diarahkan ke `login.html?reason=expired` dengan pesan sesi berakhir.
6. **Logout**:
   - Login kembali, lalu klik **Logout** → `POST /api/auth/logout` dipanggil dan `localStorage` dibersihkan (`try...finally`).

---

## Dokumentasi API & Postman Collection

- Dokumentasi lengkap endpoint: [API.md](API.md)
- Postman Collection Modul 6: [postman/FlipPlay-Modul6.postman_collection.json](postman/FlipPlay-Modul6.postman_collection.json)

## Deploy Readiness Checklist (Ringkasan)

- Set `APP_ENV=production` dan `APP_DEBUG=false` di server production.
- Generate ulang `APP_KEY` dan `JWT_SECRET` khusus production.
- Pastikan `.env` tidak ikut ter-commit (sudah terdaftar di `.gitignore`).
- Jalankan `php artisan migrate --force` dan `php artisan storage:link` di server production.
- Perbarui `CORS_ALLOWED_ORIGINS` di backend dan `API_BASE_URL` di frontend ke domain production.
