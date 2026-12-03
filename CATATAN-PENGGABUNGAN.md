# Catatan Penggabungan Modul

Web ini menggabungkan dua modul ke dalam satu aplikasi Laravel:

| Modul | Pemilik | URL |
|---|---|---|
| Buku Menu | M. Rafi Shofiyullah (102022500374) | `/menu` |
| Master Meja & Area | Muhammad Farrel Irhab Kesuma (102022500361) | `/meja` |

Halaman `/` (Beranda) menjadi pintu masuk ke kedua modul. Navigasi di bagian atas tampil di semua halaman.

## Cara menjalankan

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
# atur DB_* di .env (SQLite atau MySQL), lalu:
php artisan migrate:fresh --seed
php artisan serve
```

## Akun login

| Login (email / username) | Password | Role |
|---|---|---|
| admin@meja.test | admin123 | admin |
| staff@meja.test | staff123 | staff |
| admin | admin123 | admin |
| petugas | petugas123 | staff |

Admin dan staff bisa melihat, menambah, dan mengubah data di kedua modul. Hanya admin yang bisa menghapus.

## Konflik yang diselesaikan

- **Migration kolom `role` ganda**: kedua modul sama-sama menambah kolom `role` ke tabel `users`, sehingga yang kedua akan error *duplicate column*. Hanya satu yang dipakai (`2026_10_25_000000_add_role_to_users_table.php`).
- **`routes/web.php`**: route menu dan meja digabung, semuanya memakai nama route (`menu.index`, `meja.index`, dll.).
- **`AuthController` + halaman login**: digabung menjadi satu login. Kolom login menerima email maupun username lama dari modul Buku Menu.
- **`RoleMiddleware`**: kalau akses ditolak, pengguna kembali ke daftar modul yang sedang dibuka, disertai pesan.
- **`User` model**: memakai versi yang punya `role` di `$fillable` dan method `isAdmin()`.
- **Seeder**: `UserSeeder` berisi akun dari kedua modul. `DatabaseSeeder` memanggil `UserSeeder`, `MenuSeeder`, dan `MejaSeeder`, dan aman dijalankan berulang.
- **Tampilan**: view Buku Menu dipindah ke layout bersama (`layouts/app.blade.php`) supaya gayanya seragam. Footer tetap menampilkan identitas pemilik modul masing-masing. Dialog konfirmasi hapus dipakai bersama (`partials/dialog-hapus.blade.php`).

## Pengujian

```bash
php artisan test
```

`tests/Feature/IntegrasiModulTest.php` menguji login keempat akun, navigasi antar-modul di semua halaman, CRUD menu dan meja, pembatasan hapus untuk staff, dan seeder yang dijalankan ulang.
