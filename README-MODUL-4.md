# FlipPlay — Laravel 12 REST API (Demo Modul 4)

Project ini melanjutkan konsep FlipPlay Modul 3 ke Laravel 12 REST API. Tampilan frontend asli (HTML/CSS) tetap disimpan; kode OOP Modul 3 juga dipertahankan sebagai referensi pada `modul3-demo.php` dan folder `src/`.

## Kebutuhan
- PHP 8.2+
- Composer 2
- MySQL aktif (Laragon/XAMPP)
- Postman

## Instalasi di Windows (Laragon)
1. Extract folder project ini.
2. Buat database MySQL bernama `flipplay` melalui HeidiSQL/phpMyAdmin.
3. Buka terminal pada folder `FlipPlay-Laravel-Modul4`.
4. Jalankan:

```bash
composer install
copy .env.example .env
php artisan key:generate
```

5. Pastikan konfigurasi database di `.env` benar (`DB_DATABASE=flipplay`, `DB_USERNAME=root`, password sesuai MySQL).
6. Jalankan:

```bash
php artisan config:clear
php artisan migrate --seed
php artisan serve
```

API tersedia di `http://127.0.0.1:8000/api`.

> Jika ingin mengulang dari database kosong, gunakan `php artisan migrate:fresh --seed` (semua data tabel akan dihapus).

## Struktur Demo Modul 4
- `app/Models/Media.php` — model media dan relasi `belongsToMany` ke User.
- `app/Models/User.php` — model pengguna dan relasi koleksi.
- `database/migrations/` — tabel users, media, dan pivot collection_media.
- `app/Http/Controllers/MediaController.php` — CRUD lengkap.
- `app/Http/Controllers/UserController.php` — daftar/detail pengguna dan custom action koleksi.
- `app/Http/Requests/` — validasi POST/PATCH, judul wajib & unik.
- `app/Http/Resources/` — format JSON konsisten dengan `whenLoaded`.
- `routes/api.php` — semua endpoint API.

## Endpoint dan pengujian Postman
Gunakan header `Accept: application/json` untuk semua request.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/media` | Daftar media (pagination) |
| GET | `/api/media?search=frieren` | Cari judul |
| GET | `/api/media?type=anime&aura=energy` | Filter tipe/aura |
| GET | `/api/media?genre=Fantasy` | Filter genre |
| POST | `/api/media` | Tambah media |
| GET | `/api/media/1` | Detail media + pengguna yang menyimpan |
| PUT/PATCH | `/api/media/1` | Ubah media |
| DELETE | `/api/media/1` | Hapus media (204) |
| GET | `/api/users` | Daftar pengguna + koleksi |
| GET | `/api/users/1` | Detail pengguna + koleksi |
| POST | `/api/users/1/collection/2` | Tambah media ke koleksi (201) |
| DELETE | `/api/users/1/collection/2` | Hapus media dari koleksi |

Contoh body `POST /api/media`:

```json
{
  "title": "One Piece",
  "type": "anime",
  "synopsis": "Petualangan mencari harta karun legendaris.",
  "genres": ["Adventure", "Action"],
  "episodes": 1100,
  "score": 9.0,
  "aura": "energy",
  "image_url": "https://example.com/one-piece.jpg",
  "external_url": "https://myanimelist.net/anime/21"
}
```

Contoh body `PATCH /api/media/1`:

```json
{ "score": 9.4, "aura": "binge" }
```

## Skenario failure path
- `POST /api/media` tanpa `title` atau `synopsis` → HTTP 422.
- `POST /api/media` dengan judul yang sudah ada → HTTP 422.
- `PATCH /api/media/{id}` dengan skor di luar 0–10 → HTTP 422.
- `POST /api/users/{user}/collection/{media}` dua kali untuk pasangan sama → HTTP 409.
- `DELETE` media yang tidak ada di koleksi pengguna → HTTP 404.

## Cek route
```bash
php artisan route:list --path=api
```

## Catatan frontend
`index.html` dan `style.css` dari Modul 3 dipertahankan tanpa perubahan desain. Frontend awal masih mengambil discovery feed dari Jikan API, sedangkan REST API Laravel ini dapat diuji terpisah melalui Postman. Sinkronisasi UI frontend dengan database Laravel merupakan pengembangan lanjutan.
