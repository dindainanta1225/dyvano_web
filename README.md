# DYNOVA — Game Release Center

DYNOVA adalah website katalog dan showcase untuk game yang dikembangkan oleh tim DYNOVA. Pengunjung dapat melihat katalog, mencari dan memfilter game, membuka detail serta tautan itch.io jika tersedia. Admin mengelola game dan kategori melalui dashboard.

> Data Neon Echo dan Skybound Vanguard pada seeder/database adalah contoh demo untuk pengujian, bukan klaim game asli tim.

## Teknologi

- Laravel 13
- PHP 8.3+
- MySQL/MariaDB (XAMPP)
- Blade, CSS, JavaScript
- Vite dan Tailwind CSS 4

## Fitur

### Pengunjung dan pengguna

- Home dengan game terbaru dan pilihan dari database.
- Catalog dengan pencarian judul, filter kategori/status, pagination, dan empty state.
- Detail game, gallery screenshot, status, tanggal rilis, dan tautan itch.io.
- Halaman About dan Contact.
- Register, login, logout, dan profile.

### Admin

- Dashboard dengan statistik database.
- CRUD game, cover, dan screenshot.
- Pencarian/filter game serta pagination.
- CRUD kategori; kategori yang masih dipakai game tidak dapat dihapus.
- Laporan game per kategori dan status.
- Semua route admin dilindungi middleware role `admin`.

## Persyaratan

- PHP 8.3 atau lebih baru dengan ekstensi PDO MySQL dan Fileinfo.
- Composer.
- Node.js dan npm.
- MySQL/MariaDB aktif (contohnya XAMPP).

## Instalasi dan menjalankan

1. Jalankan MySQL melalui XAMPP, lalu buat database kosong bernama `dynova` bila belum ada.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=dynova
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Pasang dependency dan siapkan aplikasi:

   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm install
   npm run build
   ```

   Jalankan `migrate --seed` pada database yang sesuai. Perintah ini bukan `migrate:fresh`; jangan gunakan opsi/perintah yang menghapus atau mengosongkan database.

4. Jalankan server:

   ```powershell
   php artisan serve
   ```

   Buka URL yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`.

Untuk pengembangan frontend dengan hot reload, gunakan `npm run dev` di terminal kedua.

## Akun demo

| Role | Email | Password |
|---|---|---|
| Admin | `admin@dynova.test` | `admin123` |
| User | `user@dynova.test` | `user123` |

Akun ini hanya untuk demo lokal. Jangan gunakan password tersebut pada deployment publik.

## Struktur penting

- `app/Http/Controllers/` — controller publik, autentikasi, dan admin.
- `app/Http/Middleware/RoleMiddleware.php` — pemeriksaan role admin.
- `app/Models/` — User, Category, Game, dan GameImage serta relasinya.
- `database/migrations/` — skema dan foreign key.
- `database/seeders/DatabaseSeeder.php` — akun dan data demo.
- `database/dump.sql` — schema dan snapshot data demo; import hanya ke database kosong terpisah.
- `resources/views/` — layout, partial, halaman publik, auth, dan admin.
- `resources/css/app.css` — styling website.
- `routes/web.php` — named routes publik dan admin.

## Dump database

`database/dump.sql` berisi schema seluruh tabel aplikasi, foreign key, catatan migration, akun demo, kategori, game, dan screenshot. Data sementara dari session, cache, dan antrean tidak disertakan. Nilai password pada dump adalah hash Laravel, bukan password plaintext. Untuk menyiapkan database dari dump, buat database kosong terlebih dahulu dan import ke database kosong tersebut. **Jangan import dump ke database aktif/berisi data**, karena itu dapat menimpa data yang ada.

Untuk instalasi biasa, migration dan seeder adalah cara yang disarankan:

```powershell
php artisan migrate --seed
```

## Pengujian

Pengujian menggunakan database SQLite in-memory terpisah sesuai `phpunit.xml`, bukan database MySQL proyek:

```powershell
php artisan test --compact
vendor/bin/pint --format agent
npm run build
```

Jangan commit `.env`; file tersebut telah dikecualikan oleh `.gitignore`. Simpan kredensial deployment pada environment/secret manager, bukan source control.
