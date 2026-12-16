# Portfolio Laravel — Praktikum Pemrograman Web Lanjut

Aplikasi web **Portfolio & Katalog Project** berbasis Laravel yang dilengkapi halaman publik (pencarian, filter kategori/teknologi, detail & galeri project, form kontak), panel admin terproteksi autentikasi & role, REST API dengan Rate Limiting, Cache, Queue Worker, Feature Test, serta konfigurasi deployment menggunakan Docker Compose.

## Identitas
- **NIM:** `25/568302/SV/27426`
- **Mata Kuliah:** Praktikum Pemrograman Web Lanjut (SVPL214305)
- **Repository GitLab:** `https://gitlab.com/ppw21/portfolio-laravel`

---

## Fitur Utama
- **Halaman Publik:** Beranda (dengan cache), daftar project dengan pencarian, filter kategori, sorting & pagination, halaman detail project beserta galeri gambar, halaman profil/tentang, pengalaman, pendidikan, dan form kontak.
- **Panel Admin (`/post/*` & manajemen project):** Proteksi middleware `auth` & role `admin`, dashboard ringkasan, CRUD project, upload thumbnail & galeri (hapus file lama otomatis saat diganti), soft delete & trash, manajemen skill, pengalaman, pendidikan, serta kotak masuk pesan kontak.
- **REST API & Rate Limiting:** Endpoint JSON konsisten menggunakan API Resource (`60 req/menit` untuk API, `3 req/menit` untuk `POST /contact`).
- **Cache & Queue:** Caching pada data halaman publik (dengan invalidasi `Cache::forget`) dan pemrosesan notifikasi form kontak secara asinkron menggunakan database queue (`QUEUE_CONNECTION=database`).
- **Automated Testing:** 43 Feature & Unit Test lulus (`php artisan test`) menggunakan SQLite `:memory:`.

---

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        string role
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint id PK
        string name
        string slug UK
        timestamp created_at
        timestamp updated_at
    }

    projects {
        bigint id PK
        bigint category_id FK
        string title
        string slug UK
        string short_description
        text description
        string thumbnail
        string status
        date project_date
        boolean is_featured
        string project_url
        string repository_url
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }

    project_images {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    skills {
        bigint id PK
        string name
        string slug UK
        timestamp created_at
        timestamp updated_at
    }

    project_skill {
        bigint project_id FK
        bigint skill_id FK
        timestamp created_at
        timestamp updated_at
    }

    technologies {
        bigint id PK
        string name
        string slug UK
        timestamp created_at
        timestamp updated_at
    }

    project_technology {
        bigint project_id FK
        bigint technology_id FK
    }

    contacts {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
        timestamp created_at
        timestamp updated_at
    }

    experiences {
        bigint id PK
        string title
        string organization
        string period
        text description
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    educations {
        bigint id PK
        string label
        string level
        string institution
        string period
        text description
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    categories ||--o{ projects : "has many"
    projects ||--o{ project_images : "has many"
    projects ||--o{ project_skill : "belongs to many"
    skills ||--o{ project_skill : "belongs to many"
    projects ||--o{ project_technology : "belongs to many"
    technologies ||--o{ project_technology : "belongs to many"
```

---

## Cara Instalasi Lokal

1. **Clone repository:**
   ```bash
   git clone git@gitlab.com:ppw21/portfolio-laravel.git
   cd portfolio-laravel
   ```

2. **Install dependency PHP dan Node.js:**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Salin dan konfigurasi `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi database MySQL/MariaDB dan pastikan:
   ```env
   QUEUE_CONNECTION=database
   ```

4. **Jalankan migrasi, seeder, dan storage link:**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. **Jalankan aplikasi dan queue worker (di terminal terpisah):**
   ```bash
   php artisan serve
   php artisan queue:work
   ```

6. **Jalankan Feature Test:**
   ```bash
   php artisan test
   ```

---

## Akun Contoh (Hasil Seeder Lokal)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@example.com` | `password123` |
| **User** | `test@example.com` | `password123` |

> **Catatan Production:** Di server production, buat akun admin baru dengan password kuat melalui `php artisan tinker` dan jangan gunakan password contoh di atas.

---

## Daftar Endpoint API

Semua endpoint di bawah ini mengembalikan JSON dan dilindungi rate limit `throttle:portfolio-api` (**60 request/menit** per IP, respons `429 Too Many Requests` jika melebihi batas).

| Method | Endpoint | Deskripsi | Query Parameter |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/projects` | Daftar project berstatus `published` | `search`, `category` (slug) |
| `GET` | `/api/projects/{slug}` | Detail satu project berdasarkan `slug` (`404` jika tidak ditemukan) | — |
| `GET` | `/api/categories` | Daftar kategori beserta jumlah project (`projects_count`) | — |
| `GET` | `/api/technologies` | Daftar teknologi yang digunakan pada project | — |

Form kontak publik (`POST /contact`) dilindungi rate limit **3 request/menit** per IP.

---

## Catatan Deployment (Docker Compose)

Aplikasi di-deploy menggunakan **Docker Compose** (`Dockerfile`, `.dockerignore`, `docker-compose.yml`) dengan 3 service container:
- **`app`**: Apache + PHP 8.5 + Laravel (document root `public/`, aset Vite dibuild pada tahap multi-stage `node:22-alpine`).
- **`queue`**: Menjalankan worker `php artisan queue:work --sleep=3 --tries=3 --max-time=3600` dengan `restart: unless-stopped`.
- **`db`**: MariaDB 11.4 dengan volume persisten `db-data` (hanya diakses internal oleh `app` dan `queue`).

### Langkah Deploy di Server
1. Clone repository ke server dengan Deploy Key (read-only), lalu buat `.env` production:
   ```env
   APP_ENV=production
   APP_KEY=base64:ISI_DARI_KEY_GENERATE_SHOW
   APP_DEBUG=false
   APP_URL=http://IP-SERVER:PORT

   DB_CONNECTION=mariadb
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=portfolio_db
   DB_USERNAME=portfolio_user
   DB_PASSWORD=PasswordKuatDatabase
   DB_ROOT_PASSWORD=PasswordKuatRoot

   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   ```
2. Build dan jalankan semua container:
   ```bash
   docker compose up -d --build
   docker compose ps
   ```
3. Jalankan migrasi & optimasi cache di dalam container `app`:
   ```bash
   docker compose exec -u www-data app php artisan migrate --force
   docker compose exec -u www-data app php artisan optimize
   ```
4. Untuk **deploy ulang** setelah ada update kode:
   ```bash
   git pull
   docker compose up -d --build
   docker compose exec -u www-data app php artisan migrate --force
   docker compose exec -u www-data app php artisan optimize
   docker image prune -f
   ```

---

## Video UAS
- Video demo & bedah kode: `<tambahkan-link-video-di-sini>`
