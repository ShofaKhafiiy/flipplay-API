# FlipPlay API (flipPlay-api)

## Deskripsi Singkat
FlipPlay API adalah backend untuk aplikasi FlipPlay, katalog hiburan digital (Anime, Drama, Manga, Light Novel). Backend ini dibangun dengan **Laravel + JWT (`tymon/jwt-auth`) + MariaDB** dan menyediakan autentikasi, manajemen media Creator Studio (CRUD + upload cover), katalog publik, serta koleksi pribadi pengguna.

## Langkah Instalasi, Konfigurasi, dan Cara Menjalankan

### Prasyarat
- PHP 8.2+ dan Composer
- MariaDB/MySQL
- Node.js + npm (untuk menjalankan frontend)
- Git

### 1. Instalasi
```bash
cd flipPlay-api
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

### 2. Konfigurasi `.env`
Sesuaikan nilai berikut:
```env
APP_URL=http://127.0.0.1:8000
FRONTEND_URL=http://localhost:5173

DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fliplay_api
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
```

Buat database `fliplay_api` di MariaDB/phpMyAdmin.

### 3. Migrasi, Seed, dan Storage
```bash
php artisan migrate --seed
php artisan storage:link
```

### 4. Jalankan Backend
```bash
php artisan serve --host=127.0.0.1 --port=8000
```
API tersedia di `http://127.0.0.1:8000/api`.

### 5. Jalankan Frontend (opsional, untuk uji end-to-end)
```bash
cd ../demoModul1
npm install
cp .env.example .env
# VITE_API_BASE_URL=http://127.0.0.1:8000/api
npm run dev
```

### Akun Demo (local/testing)
| Role | Email | Password |
| --- | --- | --- |
| `user` | `shofa@gmail.com` | `password123` |
| `creator` | `creator@flipplay.test` | `password123` |
| `admin` | `admin@flipplay.test` | `password123` |

> Akun demo di-seed hanya saat `APP_ENV=local` atau `testing`.

## Daftar Fitur dan Cara Penggunaan

### 1. Autentikasi JWT
- **Fitur:** Register, login (mengeluarkan JWT), profil user aktif, logout (token blacklist).
- **Endpoint:** `POST /api/auth/register`, `POST /api/auth/login`, `GET /api/auth/me`, `POST /api/auth/logout`.
- **Cara pakai:** login untuk mendapat token, lalu kirim header `Authorization: Bearer <token>` pada endpoint protected. Logout akan meng-invalidasi token.

### 2. Katalog Media Publik
- **Fitur:** List dan detail media dapat diakses publik.
- **Endpoint:** `GET /api/media` (opsional `?title=`), `GET /api/media/{media}`.
- **Cara pakai:** panggil endpoint tanpa token untuk menampilkan katalog di frontend/klien API.

### 3. Creator Studio (CRUD Media + Upload Cover)
- **Fitur:** Creator/admin dapat menambah, mengubah, dan menghapus media. Upload cover disimpan di disk `public` (`storage/app/public/covers`) dan diakses via `storage/` setelah `storage:link`.
- **Endpoint:** `POST /api/creator-studio/media`, `POST /api/creator-studio/media/{media}`, `DELETE /api/creator-studio/media/{media}`.
- **Cara pakai:** login sebagai `creator/admin`. Kirim request `multipart/form-data` dengan field media dan `cover_image` (jpg/png/webp). Untuk update file, gunakan `POST` dengan field `_method=PUT` (bukan PUT mentah) agar PHP memproses file upload.

### 4. Koleksi Pribadi User
- **Fitur:** User/pemilik (atau admin) dapat melihat, menambah, dan menghapus media dari koleksi pribadi. Duplikat ditolak dengan HTTP 409.
- **Endpoint:** `GET /api/users/{user}/collection`, `POST /api/users/{user}/collection`, `DELETE /api/users/{user}/collection/{media}`.
- **Cara pakai:** kirim JWT pemilik. Tambah koleksi dengan body JSON `{"media_id": <id>}`.

### 5. Kontrol Akses (Role/Ownership)
- **Fitur:** Middleware JWT (`auth:api`) + role guard (`role:creator,admin`) + validasi kepemilikan koleksi.
- **Cara pakai:** endpoint creator/admin menolak role `user` (403). Endpoint koleksi menolak user lain (403) dan request tanpa token (401).

### 6. Format Respons & Validasi
- **Fitur:** Respons JSON konsisten (`message`, `data`/resource), validasi Form Request (422 dengan error per field), dan resource API (`MediaResource`, `UserResource`).
- **Cara pakai:** tangani kode status 200/201/401/403/404/409/422 di klien.

## Ringkasan Endpoint
| Method | Endpoint | Auth | Akses | Keterangan |
| --- | --- | --- | --- | --- |
| POST | `/api/auth/register` | Publik | Guest | Daftar akun (`user`) |
| POST | `/api/auth/login` | Publik | Guest | Login, JWT |
| GET | `/api/auth/me` | JWT | Login | Profil aktif |
| POST | `/api/auth/logout` | JWT | Login | Logout/blacklist |
| GET | `/api/media` | Publik | Semua | List media (`?title=`) |
| GET | `/api/media/{media}` | Publik | Semua | Detail media |
| POST | `/api/creator-studio/media` | JWT | creator/admin | Tambah media + cover |
| POST | `/api/creator-studio/media/{media}` | JWT | creator/admin | Update (`_method=PUT`) |
| DELETE | `/api/creator-studio/media/{media}` | JWT | creator/admin | Hapus media |
| GET | `/api/users` | JWT | creator/admin | List user |
| POST | `/api/users` | JWT | creator/admin | Tambah user |
| GET | `/api/users/{user}/collection` | JWT | pemilik/admin | List koleksi |
| POST | `/api/users/{user}/collection` | JWT | pemilik/admin | Tambah koleksi |
| DELETE | `/api/users/{user}/collection/{media}` | JWT | pemilik/admin | Hapus koleksi |

## Pengujian API
- **Postman:** import `FlipPlay_API.postman_collection.json` (root workspace). Set `base_url=http://127.0.0.1:8000/api`, jalankan **Auth > Login** untuk auto-simpan token.
- **Bruno:** gunakan folder `bruno/FlipPlay-API/`.
- **Kasus negatif:** 401 tanpa token, 403 role user ke creator endpoint, 422 validasi.

## Troubleshooting
- **Cover 404:** jalankan `php artisan storage:link` dan pastikan `APP_URL` benar.
- **CORS:** pastikan `FRONTEND_URL` sesuai origin frontend, lalu `php artisan config:clear`.
- **Upload update gagal:** gunakan `POST` + `_method=PUT` dengan `FormData`.
- **DB tidak sesuai phpMyAdmin:** cek `DB_CONNECTION/DB_DATABASE` di `.env` lalu `php artisan config:clear`.
