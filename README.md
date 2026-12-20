# Portofolio Proyek — UAS Praktikum Pemrograman Web Lanjut

Aplikasi web **Portofolio Proyek** berbasis Laravel (Laravel Framework `13.31.0`, PHP `^8.3` / container PHP `8.5`) yang menampilkan daftar proyek, detail proyek beserta galeri foto, halaman profil/pendidikan, formulir kontak dengan antrean job (*queue*), panel admin terproteksi autentikasi & otorisasi berbasis *role*, serta REST API *read-only*.

> **Catatan Versi Framework:** Repository ini berjalan pada **Laravel Framework `13.31.0`** (`laravel/framework: ^13.17` di `composer.json`), berbeda dari referensi Laravel 12.x pada panduan umum.

## Identitas Mahasiswa

- **Nama:** Hafidh Dzaki Fardiansyah
- **NIM:** `25/568374/SV/27446`
- **Program Studi:** D4 Teknologi Rekayasa Perangkat Lunak (TRPL), Sekolah Vokasi UGM
- **Kelas Praktkum:** B1
- **Branch Repository:** `pertemuan4`

## Deskripsi Domain & Field Khusus

Domain aplikasi ini adalah **Portofolio Proyek** untuk mendokumentasikan karya pengembangan perangkat lunak, mobile, dan desain UI/UX.

Berdasarkan skema tabel `projects` di `database/migrations/`, field khusus domain meliputi:

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `title` | `varchar` | Judul proyek |
| `slug` | `varchar` (unique, nullable) | Identifikator ramah URL untuk route `/projects/{project:slug}` |
| `short_description` | `varchar` (nullable) | Ringkasan singkat proyek untuk kartu/preview |
| `tools` | `varchar` | Daftar ringkas tools yang digunakan (teks bebas) |
| `description` | `text` | Deskripsi lengkap proyek |
| `status` | `enum('draft','published')` | Status publikasi (publik hanya melihat `published`) |
| `project_date` | `date` (nullable) | Tanggal pengerjaan/rilis proyek (digunakan pada sorting) |
| `is_featured` | `boolean` (default `false`) | Penanda proyek unggulan di beranda (di-*cache* pada `portfolio.featured`) |
| `project_url` | `varchar` (nullable) | Tautan demo langsung proyek |
| `repository_url` | `varchar` (nullable) | Tautan repository kode sumber |
| `category_id` | `foreignId` (nullable) | Relasi `belongsTo` ke `categories` (`nullOnDelete`) |
| `thumbnail` | `varchar` (nullable) | Path gambar sampul proyek di disk `public` |
| `deleted_at` | `timestamp` (nullable) | Dukungan *soft delete* (`trash`, `restore`, `forceDelete`) |

Relasi pendukung domain: `categories` (1–N ke `projects`), `technologies` (N–N ke `projects` melalui pivot `project_technology`), `project_images` (1–N galeri foto ke `projects`), dan `contacts` (pesan pengunjung).

## Ringkasan Fitur

### Pengunjung (Publik)
- Beranda (`/`) menampilkan hingga 6 proyek unggulan (`is_featured = true` & `status = published`) dari cache `portfolio.featured`.
- Halaman statis `/about` dan `/education`.
- Daftar proyek (`/projects`) dengan **pagination** (`per_page`: `5`, `9`, `10`, `25`; default `9`), **pencarian** (`search`), **filter kategori** (`category` by slug), **filter teknologi** (`technology` by slug), dan **sorting** (`terbaru`, `terlama`, `az`, `tanggal_terbaru`, `tanggal_terlama`).
- Detail proyek (`/projects/{project:slug}`) menampilkan informasi lengkap, teknologi, tautan demo/repo, dan galeri foto.
- Formulir kontak (`/contact`) dengan validasi input, penyimpanan ke tabel `contacts`, pengiriman job asinkron `SendContactNotification`, dan rate limiting `throttle:contact`.

### Admin (Auth + Middleware `admin`)
- Autentikasi menggunakan Laravel Breeze (registrasi publik dinonaktifkan).
- Otorisasi menggunakan middleware alias `admin` (`App\Http\Middleware\EnsureAdmin`) yang mengecek `role === 'admin'`.
- Dashboard (`/dashboard`) dan tombol pembersihan cache (`POST /dashboard/cache/clear`).
- CRUD Proyek (`/projects/create`, `/projects`, `/projects/{project}/edit`, `PUT/PATCH`, `DELETE`) termasuk upload thumbnail & sinkronisasi relasi many-to-many teknologi (`attach` / `sync`).
- Soft delete, halaman sampah (`/trash`), `restore`, dan `force-delete`.
- Manajemen galeri foto proyek (unggah banyak gambar, edit caption, hapus foto).
- Kotak masuk pesan kontak (`/contacts`, `/contacts/{contact}`).

### API, Cache, Rate Limiting & Queue
- **REST API Read-Only** di `routes/api.php` (menggunakan API Resource JSON & `withCount` hanya proyek `published` untuk kategori/teknologi).
- **Rate Limiting** di `app/Providers/AppServiceProvider.php`:
  - `portfolio-api`: `60` request/menit per IP (diterapkan pada seluruh route API).
  - `contact`: `3` request/menit per IP (diterapkan pada `POST /contact`).
- **Cache** (driver database):
  - `portfolio.featured` (TTL 1800 detik) — di-invalidate otomatis dengan `Cache::forget('portfolio.featured')` pada mutasi proyek (`store`, `update`, `destroy`, `restore`, `forceDelete`).
  - `portfolio.categories` & `portfolio.technologies` (TTL 3600 detik).
- **Queue** (`QUEUE_CONNECTION=database`):
  - Job `App\Jobs\SendContactNotification` (`$tries = 2`) dijalankan secara asinkron untuk mencatat log notifikasi pesan masuk dan menulis error ke log pada method `failed()`.

## Instalasi Lokal (Laravel Sail)

Lingkungan pengembangan lokal menggunakan `compose.yaml` (Laravel Sail, PHP 8.5 + MySQL 8.4).

```bash
# 1. Install dependensi PHP
composer install

# 2. Salin konfigurasi environment
cp .env.example .env

# 3. Jalankan container Laravel Sail
./vendor/bin/sail up -d

# 4. Generate application key
./vendor/bin/sail artisan key:generate

# 5. Jalankan migrasi dan seeder (25 proyek, 3 kategori, 6 teknologi, 2 akun contoh)
./vendor/bin/sail artisan migrate:fresh --seed

# 6. Buat symlink storage publik
./vendor/bin/sail artisan storage:link

# 7. Jalankan build aset frontend (bila belum tersedia di public/build)
npm ci && npm run build

# 8. Jalankan queue worker untuk memproses job kontak (di terminal terpisah)
./vendor/bin/sail artisan queue:work

# 9. Jalankan seluruh automated test (Feature & Unit)
./vendor/bin/sail artisan test
```

## Akun Admin Contoh (Seeder)

Kredensial *dummy* yang dibuat secara *idempotent* oleh `database/seeders/DatabaseSeeder.php`:

| Role | Email | Password |
| :--- | :--- | :--- |
| `admin` | `admin@example.com` | `password` |
| `user` | `user@example.com` | `password123` |

> Untuk keamanan, selalu ganti password default jika aplikasi digunakan di luar lingkungan demo lokal.

## Daftar Endpoint API

Seluruh endpoint berada di bawah prefix `/api`, bersifat *read-only*, dan dilindungi middleware `throttle:portfolio-api` (60 req/menit/IP).

| Method | URI | Controller | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/projects` | `Api\ProjectController@index` | Daftar proyek `published` ber-pagination (9/halaman). Mendukung query `search`, `category` (slug), `technology` (slug). |
| `GET` | `/api/projects/{project:slug}` | `Api\ProjectController@show` | Detail satu proyek `published` berdasarkan `slug` (mengembalikan `404` jika `draft` atau tidak ditemukan). |
| `GET` | `/api/categories` | `Api\CategoryController@index` | Daftar kategori terurut nama beserta `projects_count` (hanya menghitung proyek `published`). |
| `GET` | `/api/technologies` | `Api\TechnologyController@index` | Daftar teknologi terurut nama beserta `projects_count` (hanya menghitung proyek `published`). |

> Catatan: Controller web `CategoryController` dan `TechnologyController` tidak dibuat; pengelolaan kategori dan teknologi hanya terekspos melalui API read-only dan seeder.

## Deployment Docker Compose Produksi

Deployment produksi lokal dijalankan menggunakan `Dockerfile` (multi-stage build: `node:22-alpine` untuk Vite build dan `php:8.5-apache` dengan `composer --no-dev`), `docker-compose.prod.yml` (`app`, `queue`, dan `db` MariaDB 11.4 dengan volume persisten `db-data` & `storage-data`), serta file environment terpisah `.env.prod` (tidak di-track Git).

Demo deployment UAS dilakukan melalui **Docker Compose lokal pada `http://localhost:8081`** karena server praktikum tidak dapat diakses.

```bash
# 1. Build image dan jalankan seluruh service (app, queue, db)
docker compose --env-file .env.prod -f docker-compose.prod.yml up -d --build

# 2. Pastikan status app, queue Up dan db Up (healthy)
docker compose --env-file .env.prod -f docker-compose.prod.yml ps

# 3. Jalankan migrasi database produksi
docker compose --env-file .env.prod -f docker-compose.prod.yml exec -u www-data app php artisan migrate --force

# 4. Cache config, event, route, dan view
docker compose --env-file .env.prod -f docker-compose.prod.yml exec -u www-data app php artisan optimize
```

Aplikasi produksi dapat diakses melalui `http://localhost:8081` dengan `APP_DEBUG=false` (halaman error tidak menampilkan *stack trace*, dan akses `/.env` mengembalikan HTTP `404`).

## Entity Relationship Diagram (ERD)

Diagram berikut mencerminkan skema aktual dari seluruh migration di `database/migrations/`.

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at "nullable"
        varchar password
        varchar role "default user"
        varchar remember_token "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    categories {
        bigint id PK
        varchar name
        varchar slug UK "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    projects {
        bigint id PK
        bigint category_id FK "nullable, nullOnDelete"
        varchar title
        varchar slug UK "nullable"
        varchar short_description "nullable"
        varchar tools
        text description
        enum status "draft, published"
        date project_date "nullable"
        boolean is_featured "default false"
        varchar project_url "nullable"
        varchar repository_url "nullable"
        varchar thumbnail "nullable"
        timestamp deleted_at "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    technologies {
        bigint id PK
        varchar name
        varchar slug UK "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    project_technology {
        bigint project_id PK,FK "cascadeOnDelete"
        bigint technology_id PK,FK "cascadeOnDelete"
    }

    project_images {
        bigint id PK
        bigint project_id FK "cascadeOnDelete"
        varchar image
        varchar caption "nullable"
        integer sort_order "default 0"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    contacts {
        bigint id PK
        varchar name "max 100"
        varchar email "max 100"
        varchar subject "max 200, nullable"
        text message
        boolean is_read "default false"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    password_reset_tokens {
        varchar email PK
        varchar token
        timestamp created_at "nullable"
    }

    sessions {
        varchar id PK
        bigint user_id "nullable, indexed"
        varchar ip_address "max 45, nullable"
        text user_agent "nullable"
        longtext payload
        integer last_activity "indexed"
    }

    cache {
        varchar key PK
        mediumtext value
        bigint expiration "indexed"
    }

    cache_locks {
        varchar key PK
        varchar owner
        bigint expiration "indexed"
    }

    jobs {
        bigint id PK
        varchar queue "indexed"
        longtext payload
        smallint attempts
        integer reserved_at "nullable"
        integer available_at
        integer created_at
    }

    job_batches {
        varchar id PK
        varchar name
        integer total_jobs
        integer pending_jobs
        integer failed_jobs
        longtext failed_job_ids
        mediumtext options "nullable"
        integer cancelled_at "nullable"
        integer created_at
        integer finished_at "nullable"
    }

    failed_jobs {
        bigint id PK
        varchar uuid UK
        varchar connection
        varchar queue
        longtext payload
        longtext exception
        timestamp failed_at
    }

    personal_access_tokens {
        bigint id PK
        varchar tokenable_type
        bigint tokenable_id
        text name
        varchar token UK "max 64"
        text abilities "nullable"
        timestamp last_used_at "nullable"
        timestamp expires_at "nullable, indexed"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    categories ||--o{ projects : "categorizes"
    projects ||--o{ project_images : "has_gallery"
    projects ||--o{ project_technology : "links"
    technologies ||--o{ project_technology : "used_in"
    users o|--o{ sessions : "authenticates"
```

## Video UAS

- Link video: https://drive.google.com/file/d/1KWKNsPeST78GmSNYVKlCns7Uq0l9VJmv/view?usp=sharing
