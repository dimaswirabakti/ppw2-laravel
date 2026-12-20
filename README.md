# Portofolio dwb

Situs portofolio mahasiswa D4 Teknik Rekayasa Perangkat Lunak, Universitas Gadjah Mada. Pengunjung bisa melihat proyek, profil, dan mengirim pesan. Pengguna terdaftar mengelola proyeknya sendiri di panel. Admin menerbitkan proyek dan mengelola konten situs.

## Teknologi

- PHP 8.3 atau lebih baru, Laravel 13
- MySQL 8 (pengembangan), SQLite in-memory (tes)
- Blade dengan komponen anonim, Tailwind CSS 4, Vite
- Laravel Sanctum untuk API
- Pest untuk tes, Pint untuk gaya kode

## Menjalankan di lokal

Butuh PHP 8.3+, Composer, Node 22+, dan MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database kosong, lalu sesuaikan `DB_*` di `.env`. Setelah itu:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Untuk pengembangan, `composer dev` menjalankan server, queue worker, dan Vite sekaligus.

### Akun demo

Seeder membuat dua akun dengan password `password123`:

| Peran | Email |
|---|---|
| Admin | `admin@example.com` |
| Pengguna | `user@example.com` |

Ganti atau hapus akun ini sebelum situs dipublikasikan.

## Halaman

| Alamat | Isi |
|---|---|
| `/`, `/proyek`, `/proyek/{slug}` | Beranda, daftar proyek (cari, saring, urutkan), detail |
| `/tentang`, `/kontak` | Pengalaman dan pendidikan, formulir kontak |
| `/masuk`, `/daftar`, `/keluar` | Autentikasi. Tautan daftar hanya ada di halaman masuk |
| `/panel` | Semua pengguna: dasbor, project milik sendiri (galeri, Trash), profil |
| `/admin` | Admin: skill, pengalaman, pendidikan, pesan masuk |

Proyek milik pengguna tetap berstatus draft sampai admin menerbitkannya. Hanya admin yang bisa mengubah `status` dan `is_featured` (`ProjectPolicy::publish`).

## Peran dan keamanan

- Peran: `admin` dan `user`. Akun baru dari `/daftar` selalu `user`.
- Middleware `role:admin` membatasi `/admin`. Middleware `SecurityHeaders` menambah header keamanan di semua respons web.
- Rate limit: `login` 5 per menit per email dan IP, `register` 5 per menit per IP, `contact` 3 per menit per IP, `api` 60 per menit per pengguna atau IP.
- Upload gambar: JPG, PNG, atau WebP, maksimal 2 MB. File disimpan di disk `public` dan ikut terhapus saat data dihapus permanen.

## API

Dasar: `/api/v1`. Semua respons JSON. Respons 429 memuat header `Retry-After`.

| Metode | Alamat | Keterangan |
|---|---|---|
| POST | `/tokens` | Terbitkan token (`email`, `password`, `device_name`) |
| DELETE | `/tokens` | Cabut token yang sedang dipakai |
| GET | `/projects` | Proyek terbit. Parameter: `search`, `category`, `technology`, `sort`, `per_page`, `page` |
| GET | `/projects/{slug}` | Detail proyek terbit |
| GET | `/projects/mine` | Proyek milik sendiri, semua status |
| POST | `/projects` | Buat proyek (selalu draft untuk `user`) |
| PUT, PATCH | `/projects/{slug}` | Ubah proyek milik sendiri (admin: semua) |
| DELETE | `/projects/{slug}` | Hapus ke Trash |

Contoh:

```bash
curl -X POST http://localhost:8000/api/v1/tokens \
  -H 'Accept: application/json' \
  -d email=user@example.com -d password=password123 -d device_name=curl

curl http://localhost:8000/api/v1/projects?sort=title \
  -H 'Accept: application/json'
```

Endpoint yang butuh login memakai header `Authorization: Bearer <token>`.

## Cache dan queue

- Daftar skill, kategori, teknologi, pengalaman, pendidikan, proyek unggulan, dan statistik dasbor disimpan dengan `Cache::remember`. Cache dihapus otomatis saat datanya berubah.
- Pesan dari formulir kontak memicu job `SendContactNotification` (3 percobaan, jeda 10, 60, dan 300 detik). Jalankan worker dengan `php artisan queue:work`. Alamat penerima diatur lewat `CONTACT_NOTIFY_ADDRESS`. Dengan `MAIL_MAILER=log`, email tertulis di `storage/logs/laravel.log`.

## Tes

```bash
vendor/bin/pint --test
php artisan test
```

Tes memakai SQLite in-memory, jadi database lokal tidak tersentuh. CI di GitHub Actions menjalankan Pint, build, dan tes pada setiap push dan pull request.

## Struktur

```
app/Http/Controllers/{Public,Auth,Panel,Admin,Api/V1}
app/Http/Requests      validasi
app/Policies           otorisasi
app/Models             scope search, filter, sortBy di Project
resources/views        public, auth, panel, admin, errors, components/{layouts,ui}
```
