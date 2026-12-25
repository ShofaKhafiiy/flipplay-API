# FlipPlay API (`flipPlay-api`)

Backend REST API untuk aplikasi **FlipPlay**. Dibangun dengan **Laravel 13 + JWT (`tymon/jwt-auth`) + MariaDB/MySQL** untuk autentikasi, katalog media publik, Creator Studio (CRUD + upload cover), dan koleksi pribadi user.

## Repositori Terkait
- **Backend (repo ini):** https://github.com/ShofaKhafiiy/flipplay-API
- **Frontend (React + Vite):** https://github.com/ShofaKhafiiy/FlipPlayFrontend

## Deskripsi Singkat
API ini menjadi sumber data utama frontend FlipPlay (`demoModul1`). Endpoint publik melayani katalog media, endpoint terproteksi JWT melayani profil/koleksi, dan endpoint creator/admin melayani manajemen konten media termasuk upload cover image ke storage publik.

## Tech Stack
- PHP ^8.3
- Laravel ^13
- `tymon/jwt-auth` ^2.3
- MariaDB/MySQL (default konfigurasi proyek: `mariadb`)
- PHPUnit

## Struktur Penting
```text
flipPlay-api/
├── app/Http/Controllers/Api/      # Auth, Media, User, UserCollection
├── app/Http/Middleware/           # EnsureRole
├── app/Http/Requests/             # Validasi auth/media/collection
├── app/Http/Resources/            # MediaResource, UserResource
├── app/Models/                    # User, Media (relasi koleksi)
├── database/migrations/           # users, media, media_user pivot, cache/jobs
├── database/seeders/              # akun demo local/testing
├── routes/api.php                 # definisi endpoint API
├── FlipPlay_API.postman_collection.json
└── tests/Feature/                 # smoke test auth register
```

## Prasyarat
- PHP 8.3+ dan Composer
- MariaDB/MySQL aktif
- Ekstensi PHP umum Laravel (mbstring, openssl, pdo_mysql, fileinfo, dll.)
- Git

## Instalasi & Konfigurasi

### 1) Install dependency
```bash
cd flipPlay-api
composer install
```

### 2) Siapkan environment
```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

### 3) Konfigurasi `.env`
Contoh lokal (MariaDB):
```env
APP_NAME=FlipPlay
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
FRONTEND_URL=http://localhost:5173

DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fliplay_api
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public

JWT_BLACKLIST_ENABLED=true
JWT_TTL=60
JWT_REFRESH_TTL=20160
```

Buat database:
```sql
CREATE DATABASE fliplay_api;
```

### 4) Migrasi, seed, dan storage link
```bash
php artisan migrate --seed
php artisan storage:link
```

- Seeder membuat akun demo **hanya** saat `APP_ENV=local` atau `testing`.
- `storage:link` wajib agar `cover_url` bisa diakses publik.

### 5) Jalankan server
```bash
php artisan serve --host=127.0.0.1 --port=8000
```
Base URL API: `http://127.0.0.1:8000/api`

### Setup cepat (alternatif)
```bash
composer run setup
```
> Script `setup` juga menjalankan `npm install/build`; untuk backend-only, gunakan langkah manual di atas.

## Akun Demo (local/testing)
| Role | Email | Password |
| --- | --- | --- |
| user | `shofa@gmail.com` | `password123` |
| creator | `creator@flipplay.test` | `password123` |
| admin | `admin@flipplay.test` | `password123` |

## Fitur & Cara Penggunaan

### 1. Autentikasi JWT
- **Register** (`POST /api/auth/register`): membuat akun role `user`.
  - body: `name`, `email`, `password`, `password_confirmation`
- **Login** (`POST /api/auth/login`): mengembalikan `token` (bearer JWT), `expires_in`, `user`.
  - body: `email`, `password`
- **Me** (`GET /api/auth/me`): profil user dari token.
- **Logout** (`POST /api/auth/logout`): invalidate/blacklist token.

Header untuk endpoint protected:
```http
Authorization: Bearer <token>
Accept: application/json
```

### 2. Katalog Media Publik
- **List** `GET /api/media` (opsional query `?title=...`).
- **Detail** `GET /api/media/{media}`.
- Response media berisi metadata + `cover_image`, `cover_url`, `collected_count`.

### 3. Creator Studio (creator/admin)
- Middleware: `auth:api` + `role:creator,admin`.
- **Create** `POST /api/creator-studio/media` (`multipart/form-data`).
- **Update** `POST /api/creator-studio/media/{media}` dengan field `_method=PUT` (disarankan saat upload file).
- **Delete** `DELETE /api/creator-studio/media/{media}`.
- **List users (admin/creator route group)**: `GET /api/users`, `POST /api/users`.

Field media utama:
- `title` (required, unique)
- `type` (required): `Anime | Manga | Drama | Light Novel`
- `genre` (required)
- `format`, `year`, `average_score`, `episodes`, `chapters`, `site_url`, `synopsis` (opsional)
- `cover_image` (opsional, image: jpg/jpeg/png/webp, max 2MB)

Contoh cURL create (multipart):
```bash
curl -X POST "http://127.0.0.1:8000/api/creator-studio/media" \
  -H "Authorization: Bearer <TOKEN>" \
  -H "Accept: application/json" \
  -F "title=Judul Demo" \
  -F "type=Anime" \
  -F "genre=Fantasy" \
  -F "format=TV" \
  -F "year=2026" \
  -F "cover_image=@/path/to/cover.jpg"
```

### 4. Koleksi Pribadi User
- Middleware: `auth:api`; hanya pemilik user atau admin yang boleh akses.
- **List** `GET /api/users/{user}/collection`
- **Add** `POST /api/users/{user}/collection` body JSON: `{ "media_id": 1 }`
- **Remove** `DELETE /api/users/{user}/collection/{media}`
- Duplikat add mengembalikan **409**.

### 5. Validasi, Error, dan Keamanan
- 401: token tidak ada/invalid.
- 403: role tidak sesuai / bukan pemilik koleksi.
- 404: data tidak ditemukan.
- 409: media sudah ada di koleksi.
- 422: validasi gagal (error per field).
- Route auth dibatasi throttle (`10,1` untuk login/register, `60,1` untuk API umum).

## Ringkasan Endpoint
| Method | Endpoint | Auth | Akses | Keterangan |
| --- | --- | --- | --- | --- |
| POST | `/api/auth/register` | Tidak | Guest | Daftar akun user |
| POST | `/api/auth/login` | Tidak | Guest | Login + JWT |
| GET | `/api/auth/me` | Ya | Login | Profil aktif |
| POST | `/api/auth/logout` | Ya | Login | Logout/blacklist |
| GET | `/api/media` | Tidak | Publik | List media (`?title=`) |
| GET | `/api/media/{media}` | Tidak | Publik | Detail media |
| POST | `/api/creator-studio/media` | Ya | creator/admin | Tambah media + cover |
| POST | `/api/creator-studio/media/{media}` | Ya | creator/admin | Update (`_method=PUT`) |
| DELETE | `/api/creator-studio/media/{media}` | Ya | creator/admin | Hapus media |
| GET | `/api/users` | Ya | creator/admin | List user |
| POST | `/api/users` | Ya | creator/admin | Tambah user |
| GET | `/api/users/{user}/collection` | Ya | pemilik/admin | List koleksi |
| POST | `/api/users/{user}/collection` | Ya | pemilik/admin | Tambah koleksi |
| DELETE | `/api/users/{user}/collection/{media}` | Ya | pemilik/admin | Hapus koleksi |

## Pengujian

### Postman (utama)
1. Import `FlipPlay_API.postman_collection.json`.
2. Set variable `base_url` = `http://127.0.0.1:8000/api`.
3. Jalankan **Auth > Login** (token otomatis tersimpan oleh script test collection).
4. Uji endpoint Public / Creator Studio / Collection.
5. Cek folder **Negative**: 401, 403, 422.

### Bruno (alternatif)
Gunakan collection di `../bruno/FlipPlay-API/`.

### PHPUnit
```bash
php artisan test
```

## Troubleshooting
- **`SQLSTATE` koneksi DB:** cek service MariaDB aktif, nama DB/credential `.env`, lalu `php artisan config:clear`.
- **Cover tidak muncul / 404:** jalankan `php artisan storage:link`; pastikan `APP_URL` benar.
- **CORS dari frontend:** set `FRONTEND_URL=http://localhost:5173`, lalu `php artisan config:clear`.
- **Upload update gagal:** gunakan `POST` + `_method=PUT` (FormData), bukan PUT raw untuk file.
- **401 Unauthorized:** token kosong/expired/blacklist; login ulang.
- **403 Forbidden:** role/ownership tidak memenuhi syarat.

## Catatan Repo
- File `repomix-output.*` adalah artefak lokal; **jangan dipush**.
- Root workspace ini berisi frontend + backend + koleksi API; commit/push dilakukan per repo (`demoModul1` dan `flipPlay-api`).
