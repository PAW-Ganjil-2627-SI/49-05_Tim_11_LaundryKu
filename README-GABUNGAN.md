# LaundryKu - Project Gabungan

Project ini menggabungkan project final (frontend/dashboard, inventaris, pengaduan, cuaca, autentikasi) dengan modul data pelanggan dan informasi wilayah layanan.

## Menjalankan project
1. Ekstrak ZIP.
2. Buka folder `laundryku-laravel` di VS Code.
3. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database.
4. Jalankan `composer install`.
5. Jalankan `php artisan key:generate`.
6. Jalankan `php artisan migrate`.
7. Jalankan `php artisan db:seed`.
8. Jalankan `php artisan serve`.

## Menu tambahan
- Data Pelanggan: `/pelanggan` (login sebagai admin).
- Wilayah Layanan: `/wilayah-layanan` (halaman publik; mengambil data kota/kabupaten Jawa Barat dari API).

## Catatan
Database SQLite lama tidak disertakan karena tidak memiliki tabel modul aplikasi. Jalankan migrasi agar tabel dibuat dari awal.
Akun awal dibuat oleh seeder; lihat `database/seeders/DatabaseSeeder.php`.
