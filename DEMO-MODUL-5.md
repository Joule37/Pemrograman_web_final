# FlipPlay – Implementasi Demo Modul 5

Implementasi melanjutkan project Modul 4 dengan JWT, middleware role, Creator Studio, dan upload thumbnail.

## 1. Instalasi

Jalankan dari folder project:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret
```

Atur database pada `.env`, lalu jalankan:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan route:list --path=api
php artisan serve
```

Jika project sudah dimigrasikan pada Modul 4, gunakan `migrate --seed`, bukan `migrate:fresh`, agar data lama tidak dihapus. `JWT_SECRET` bersifat rahasia dan jangan dibagikan.

## 2. Akun demo

| Role | Email | Password |
|---|---|---|
| Creator | `creator@flipplay.test` | `creator123` |
| User contoh | `vibeexplorer@flipplay.test` | `password123` |

Register selalu membuat role `user`. Role tidak dapat dipilih melalui request register.

## 3. Endpoint

### Public
- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/media`
- `GET /api/media/{id}`

### Protected – semua pengguna yang login
- `GET /api/auth/me`
- `POST /api/auth/logout`
- `GET /api/users/me/collection`
- `POST /api/my-collection/{media}`
- `DELETE /api/my-collection/{media}`

### Creator Studio – hanya role creator
- `POST /api/creator/media`
- `PUT/PATCH /api/creator/media/{id}`
- `DELETE /api/creator/media/{id}`

## 4. Pengujian Postman

Atur environment `base_url` = `http://127.0.0.1:8000` dan `token` = kosong dahulu.

Register: `POST {{base_url}}/api/auth/register`, Body → raw → JSON:

```json
{
  "name": "Demo User",
  "email": "demo.user@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

Ekspektasi `201 Created`, role adalah `user`. Uji dengan menambahkan `"role":"creator"`; akun tetap tidak boleh menjadi creator.

Login: `POST {{base_url}}/api/auth/login` dengan body:

```json
{
  "email": "creator@flipplay.test",
  "password": "creator123"
}
```

Ekspektasi `200 OK`. Salin nilai `token` dari respons. Pada request protected, pilih Authorization → Bearer Token → masukkan token tersebut.

Me: `GET {{base_url}}/api/auth/me` dengan token → `200 OK`; tanpa token → `401 Unauthorized`.

Creator Studio: login sebagai creator, lalu `POST {{base_url}}/api/creator/media`. Untuk upload, Body → form-data:
- `title` (Text): `Demo Creator Media`
- `type` (Text): `anime`
- `synopsis` (Text): `Konten uji Creator Studio.`
- `genres[0]` (Text): `Action`
- `aura` (Text): `energy`
- `thumbnail` (File): pilih gambar JPG/PNG/WebP maksimal 2 MB.

Ekspektasi `201 Created`, respons berisi `image_url` publik. Buka URL tersebut di browser untuk menguji akses file.

Read: `GET /api/media` atau `GET /api/media/{id}`.
Update: `PATCH /api/creator/media/{id}`. Jika mengganti thumbnail dengan form-data, gunakan method `POST` dan tambahkan field `_method` bernilai `PATCH` agar file multipart terbaca oleh PHP.
Delete: `DELETE /api/creator/media/{id}` (ekspektasi `204 No Content`).

RBAC: login sebagai user (`vibeexplorer@flipplay.test` / `password123`), kemudian coba POST/PATCH/DELETE Creator Studio. Ekspektasi `403 Forbidden`.

Logout: `POST {{base_url}}/api/auth/logout` dengan token aktif → `200 OK`. Ulangi `GET {{base_url}}/api/auth/me` dengan token yang sama → `401 Unauthorized`.

Validasi file: coba upload file bukan gambar atau ukuran lebih dari 2 MB. Ekspektasi `422 Unprocessable Entity`.

## 5. Catatan implementasi
- Guard `api` menggunakan driver `jwt`.
- Password di-hash otomatis oleh cast `hashed` pada model User.
- Middleware `role` didaftarkan di `bootstrap/app.php`.
- Thumbnail disimpan pada `storage/app/public/thumbnails`.
- `php artisan storage:link` membuat tautan publik `public/storage`.
- `image_url` pada tabel media menyimpan URL publik.
- GET media bersifat public; operasi perubahan media hanya tersedia pada prefix `/api/creator`.
