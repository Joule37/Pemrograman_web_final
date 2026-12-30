# FlipPlay — Demo Modul 3 (PHP OOP)

Implementasi ini menambahkan prototype backend PHP OOP ke project FlipPlay yang sebelumnya berisi tampilan HTML/CSS dan JavaScript. Tampilan frontend asli tetap dipertahankan; demo Modul 3 dijalankan terpisah melalui terminal sesuai instruksi modul.

## Persyaratan
- PHP 8.x
- Terminal / PowerShell

## Menjalankan demo
Buka terminal pada folder project, lalu jalankan:

```bash
php index.php
```

Pilih menu yang tersedia untuk menambahkan media, melihat daftar, mencari judul, melihat detail, dan mengelola koleksi pengguna.

## Struktur backend

```text
FlipPlay-The-Vibe-Grid/
├── index.php                  # Entry point simulasi CLI
├── src/
│   ├── Models/
│   │   ├── Media.php           # Parent class (abstract)
│   │   ├── Anime.php           # Child class, inheritance
│   │   └── User.php            # Pengguna dan koleksi media
│   └── Services/
│       └── MediaLibrary.php    # Pengelolaan daftar dan pencarian media
├── index.html                 # Frontend FlipPlay asli
├── style.css                  # Styling frontend asli
└── README-DEMO-MODUL-3.md
```

## Pemetaan konsep OOP ke kode
- **Class dan object:** `Media`, `Anime`, `User`, `MediaLibrary`.
- **Constructor:** `__construct()` pada setiap class.
- **Property dan method:** data media/pengguna serta method untuk mengelolanya.
- **Encapsulation/access modifier:** property menggunakan `private` atau `protected`; akses melalui method publik.
- **Inheritance:** `Anime` mewarisi `Media` dan mengimplementasikan `getType()`.
- **Polymorphism:** method `getType()` dideklarasikan pada parent dan diimplementasikan oleh child.
- **Type hinting dan return type:** diterapkan pada parameter dan nilai balik method.
- **Namespace:** `App\Models` dan `App\Services`.
- **Entry point:** `index.php` dengan autoload sederhana.

Data anime awal adalah data contoh lokal untuk simulasi backend, bukan sinkronisasi otomatis dengan Jikan API pada frontend.
