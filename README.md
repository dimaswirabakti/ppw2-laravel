# Portofolio dwb

Situs portofolio mahasiswa D4 Teknik Rekayasa Perangkat Lunak, Universitas Gadjah Mada. Pengunjung bisa melihat proyek, profil, dan mengirim pesan. Pengguna terdaftar mengelola proyeknya sendiri di panel. Admin menerbitkan proyek dan mengelola konten situs.

## Domain: Mini Katalog

Inti aplikasi adalah katalog proyek. Satu item katalog adalah satu `Project` dengan kategori, teknologi, skill, thumbnail, dan galeri. Pengunjung bisa mencari, menyaring berdasarkan kategori dan teknologi, mengurutkan, dan membuka detail. Field khusus domain ini adalah `project_date` (tabel `projects`, tipe `date`, boleh kosong): tanggal project dikerjakan. Field ini diisi lewat input tanggal di form project, divalidasi sebagai tanggal, tampil di daftar dan detail publik, dan ikut dikirim di API. Katalog bisa diurutkan menurut `project_date` lewat pilihan "Tanggal project" (`?sort=date`).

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

## Menjalankan dengan Docker Compose

Butuh Docker dengan Compose v2. Tiga service: `app` (web, port host `APP_PORT`, bawaan 8080), `queue` (`php artisan queue:work --tries=3`), dan `db` (MySQL 8.4 dengan volume dan healthcheck, port tidak dibuka ke host).

```bash
cp .env.example .env
```

Isi `APP_KEY` (`php artisan key:generate --show` bila PHP ada di lokal) dan `DB_USERNAME`, `DB_PASSWORD` di `.env`. `DB_USERNAME` tidak boleh `root` karena MySQL di container membuat user dari nilai ini. `DB_HOST` dan `APP_URL` ditimpa oleh `docker-compose.yml`, jadi tidak perlu diubah. Lalu:

```bash
docker compose up -d --build
docker compose exec app php artisan migrate:fresh --seed
```

Buka `http://localhost:8080`. Seed tidak jalan otomatis. Sebelum migrasi pertama selesai, container `queue` sempat restart karena tabel `jobs` belum ada, dan itu normal. Gambar upload disimpan di volume `storage` yang dipakai bersama oleh `app` dan `queue`. Image ini memasang paket dev karena seeder memakai Faker. Hentikan dengan `docker compose down`, tambahkan `-v` hanya bila data database dan upload ingin dihapus.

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
| `/admin` | Admin: kategori, skill, pengalaman, pendidikan, pesan masuk |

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
| GET | `/categories` | Daftar kategori (`name`, `slug`) |
| GET | `/technologies` | Daftar teknologi atau tag (`name`, `slug`) |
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

- Daftar skill, kategori, teknologi, pengalaman, pendidikan, dan proyek unggulan disimpan dengan `Cache::remember`. Cache dihapus otomatis saat datanya berubah. Mengubah atau menghapus kategori juga menghapus cache proyek unggulan, karena nama kategori ikut tersimpan di sana. Angka dasbor admin dihitung langsung dari database.
- Pesan dari formulir kontak memicu job `SendContactNotification` (3 percobaan, jeda 10, 60, dan 300 detik). Jalankan worker dengan `php artisan queue:work`. Alamat penerima diatur lewat `CONTACT_NOTIFY_ADDRESS`. Dengan `MAIL_MAILER=log`, email tertulis di `storage/logs/laravel.log`.

## Skema database

Dibuat dari migrasi di `database/migrations`. Tabel bawaan framework (sessions, cache, jobs, failed_jobs, personal_access_tokens) tidak digambar.

```mermaid
erDiagram
    users ||--o{ projects : "memiliki"
    categories |o--o{ projects : "mengelompokkan"
    projects ||--o{ project_images : "galeri"
    projects ||--o{ project_skill : ""
    skills ||--o{ project_skill : ""
    projects ||--o{ project_technology : ""
    technologies ||--o{ project_technology : ""

    users {
        bigint id PK
        string name
        string email UK
        string password
        string role
    }
    categories {
        bigint id PK
        string name UK
        string slug UK
    }
    technologies {
        bigint id PK
        string name UK
        string slug UK
    }
    skills {
        bigint id PK
        string name UK
    }
    projects {
        bigint id PK
        bigint user_id FK
        bigint category_id FK "boleh kosong, null saat kategori dihapus"
        string title UK
        string slug UK
        string short_description
        text description
        string status "draft atau published"
        string thumbnail
        date project_date "field domain, boleh kosong"
        boolean is_featured
        string project_url
        string repository_url
        timestamp deleted_at "soft delete"
    }
    project_images {
        bigint id PK
        bigint project_id FK
        string path
        string caption
        int sort_order
    }
    project_skill {
        bigint project_id PK, FK
        bigint skill_id PK, FK
    }
    project_technology {
        bigint project_id PK, FK
        bigint technology_id PK, FK
    }
    contacts {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
    }
    experiences {
        bigint id PK
        string company
        string position
        date start_date
        date end_date
        text description
    }
    educations {
        bigint id PK
        string institution
        string degree
        string major
        smallint start_year
        smallint end_year
    }
```

`contacts`, `experiences`, dan `educations` berdiri sendiri tanpa relasi.

## Deployment

Langkah ini tidak terikat penyedia hosting.

1. Salin `.env.example` menjadi `.env`, lalu isi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` dengan alamat publik, `APP_KEY` (`php artisan key:generate`), database, mail, dan `CONTACT_NOTIFY_ADDRESS`.
2. Pasang dependensi dan aset:
   ```bash
   composer install --no-dev -o
   npm ci && npm run build
   ```
3. Siapkan database dan cache konfigurasi:
   ```bash
   php artisan migrate --force
   php artisan storage:link
   php artisan optimize
   ```
4. Jalankan queue worker terus-menerus, lewat service `queue` di Compose atau Supervisor dengan perintah `php artisan queue:work --tries=3`. Tanpa worker, pesan kontak tetap tersimpan tetapi email tidak terkirim.
5. Pada setiap deploy ulang, jalankan `php artisan migrate --force`, `php artisan optimize`, lalu `php artisan queue:restart` supaya worker memuat kode baru.
6. Arahkan web server ke folder `public`, pastikan `storage` dan `bootstrap/cache` bisa ditulis, dan ganti password akun demo.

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
