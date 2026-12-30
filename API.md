# Dokumentasi Endpoint API — FlipPlay

Base URL lokal: `http://127.0.0.1:8000`  
Header standar yang disarankan untuk semua request: `Accept: application/json`

## Daftar Endpoint

| Method | Endpoint | Auth | Role | Deskripsi |
| --- | --- | --- | --- | --- |
| `POST` | `/api/auth/register` | Tidak | Public | Mendaftarkan akun baru (role selalu `user`, mengabaikan field `role` dari client). |
| `POST` | `/api/auth/login` | Tidak | Public | Login dengan email & password, mengembalikan token JWT dan data pengguna. |
| `GET` | `/api/auth/me` | Ya (`Bearer`) | `user`, `creator` | Mengambil profil pengguna yang sedang login. |
| `POST` | `/api/auth/logout` | Ya (`Bearer`) | `user`, `creator` | Mengakhiri sesi login dan menginvalidasi token JWT aktif. |
| `GET` | `/api/media` | Tidak | Public | Menampilkan daftar katalog media FlipPlay (mendukung pagination `page`, query `search`, `type`, `aura`, `genre`). |
| `GET` | `/api/media/{id}` | Tidak | Public | Menampilkan detail satu media berdasarkan ID. |
| `GET` | `/api/users/me/collection` | Ya (`Bearer`) | `user`, `creator` | Menampilkan koleksi media pribadi milik pengguna aktif. |
| `POST` | `/api/my-collection/{media}` | Ya (`Bearer`) | `user`, `creator` | Menambahkan media ke koleksi pribadi pengguna aktif (`409` jika sudah ada). |
| `DELETE` | `/api/my-collection/{media}` | Ya (`Bearer`) | `user`, `creator` | Menghapus media dari koleksi pribadi pengguna aktif (`404` jika tidak ada). |
| `POST` | `/api/creator/media` | Ya (`Bearer`) | `creator` | Menambahkan konten media baru (mendukung upload `thumbnail` melalui `FormData`). |
| `PUT/PATCH` | `/api/creator/media/{id}` | Ya (`Bearer`) | `creator` | Mengubah konten media (untuk upload file dengan `FormData`, kirim sebagai `POST` dengan field `_method=PATCH`). |
| `DELETE` | `/api/creator/media/{id}` | Ya (`Bearer`) | `creator` | Menghapus konten media beserta file thumbnail di storage (`204 No Content`). |

## Catatan Format Request & Response

### 1. Autentikasi (`POST /api/auth/login`)
Endpoint auth mengembalikan properti langsung (tidak dibungkus `{ "data": ... }`):

```json
{
  "message": "Login berhasil.",
  "user": {
    "id": 2,
    "name": "FlipPlay Creator",
    "email": "creator@flipplay.test",
    "role": "creator"
  },
  "token": "<jwt-token>",
  "token_type": "Bearer",
  "expires_in": 3600
}
```

### 2. Katalog Media (`GET /api/media`)
Dibungkus API Resource Laravel lengkap dengan metadata pagination (`data`, `links`, `meta`).

Field utama per item:
- `id`, `title`, `type`, `synopsis`, `genres` (array string)
- `episodes`, `score`, `aura`
- `image_url` (URL publik file hasil upload atau URL eksternal)
- `external_url`

### 3. Upload File (`POST /api/creator/media` & Update)
Gunakan `multipart/form-data` (`FormData` di JavaScript) tanpa menyetel header `Content-Type` secara manual.

| Field | Tipe | Aturan Validasi |
| --- | --- | --- |
| `title` | Text | Wajib saat create, unik di tabel `media`, maks 255 karakter. |
| `type` | Text | Wajib saat create. Salah satu: `anime`, `movie`, `series`, `game`, `music`, `other`. |
| `synopsis` | Text | Wajib saat create, maks 5000 karakter. |
| `genres[0]`, `genres[1]`, ... | Text (array) | Opsional, tiap elemen string maks 60 karakter. |
| `episodes` | Integer | Opsional, minimal 0. |
| `score` | Numeric | Opsional, rentang `0`–`10`. |
| `aura` | Text | Opsional. Salah satu: `all`, `energy`, `melancholy`, `binge`. |
| `thumbnail` | File | Opsional, gambar (`jpg`, `jpeg`, `png`, `webp`), maks 2 MB (`2048` KB). |
| `image_url` | URL | Opsional, URL valid maks 2048 karakter. |
| `external_url` | URL | Opsional, URL valid maks 2048 karakter. |

> **Method spoofing untuk update dengan file**: PHP tidak mem-parsing `multipart/form-data` pada method `PATCH`/`PUT`. Kirim request sebagai `POST /api/creator/media/{id}` dengan tambahan field `_method=PATCH`.

### 4. Status Code Error Umum

| Status | Arti |
| --- | --- |
| `401 Unauthorized` | Token tidak ada, tidak valid, atau sudah kedaluwarsa. |
| `403 Forbidden` | Pengguna terautentikasi tetapi tidak memiliki role yang diperlukan (`creator`). |
| `404 Not Found` | Resource tidak ditemukan. |
| `409 Conflict` | Media sudah ada di koleksi pribadi. |
| `422 Unprocessable Entity` | Validasi gagal; response menyertakan objek `errors` per field. |
