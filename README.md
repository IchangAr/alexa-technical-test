# Alexa Medika — IT Technical Test

Aplikasi web manajemen operasional dan kontrol akses berbasis **Laravel 13** dan **PostgreSQL 17** untuk pengerjaan *Technical Test* posisi **Junior Fullstack Developer**.

- **Kandidat:** Baso Ummul Ikhsan
- **Posisi:** Junior Fullstack Developer

---

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Database:** PostgreSQL 17 (Row-Level Security & `FORCE ROW LEVEL SECURITY`)
- **Frontend:** Laravel Blade Components, Tailwind CSS, Chart.js
- **Security:** Argon2id Password Hashing, Server-Side Middleware Authorization

---

## Fitur & Implementasi Keamanan

1. **Authentication & Argon2id Password Hashing**
   - Halaman login terproteksi sesi Laravel dengan penyimpanan password ter-hash menggunakan algoritma **Argon2id** (`HASH_DRIVER=argon2id`).
2. **Page 1 — Dashboard (Charts & Data Table)**
   - Menampilkan ringkasan pendapatan, grafik perbandingan per poli/departemen (*Jakarta* vs *Surabaya*), grafik distribusi cabang, dan tabel transaksi medis sesuai hak akses pengguna.
3. **Page 2 — Component Library**
   - Dokumentasi komponen Blade *reusable* (`<x-button>`, `<x-badge>`, `<x-card>`, `<x-input>`, `<x-alert>`, `<x-table>`) yang digunakan secara konsisten di seluruh halaman aplikasi.
4. **Page 3 — User Management**
   - Fitur CRUD (*Create, Read, Update, Delete*) akun pengguna beserta pengaturan hak akses halaman dan cakupan kantor (`all`, `Jakarta`, `Surabaya`).
5. **Server-Side Access Control**
   - Pembatasan hak akses tidak hanya menyembunyikan menu pada antarmuka, tetapi ditegakkan di sisi server melalui middleware `CheckAccess` (`403 Forbidden`) serta penyaringan data di `DashboardController`.
6. **PostgreSQL Row-Level Security (RLS)**
   - Tabel `dashboard_records` mengaktifkan `ENABLE ROW LEVEL SECURITY` dan `FORCE ROW LEVEL SECURITY`.
   - Middleware `SetPostgresRlsContext` menyuntikkan nilai `office_access` pengguna ke variabel sesi PostgreSQL (`app.current_office`) pada setiap HTTP request, sehingga query ke `dashboard_records` otomatis tersaring di level database sesuai kantor masing-masing pengguna.

---

## Cara Instalasi & Menjalankan Aplikasi

### Prasyarat
- **PHP 8.3+** & **Composer**
- **PostgreSQL 17** (disarankan agar sesuai dengan format file dump `alexa_medika_test.sql`)

### 1. Clone Repository & Install Dependency
```bash
git clone https://github.com/IchangAr/alexa-technical-test.git
cd alexa-technical-test
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Konfigurasi Database PostgreSQL & File `.env`
Buat database dan user aplikasi non-superuser di PostgreSQL (agar *Row-Level Security* ditegakkan penuh):
```bash
psql postgres -c "CREATE DATABASE alexa_medika_test;"
psql postgres -c "CREATE USER alexa_app WITH PASSWORD 'password123';"
psql postgres -c "GRANT ALL PRIVILEGES ON DATABASE alexa_medika_test TO alexa_app;"
psql alexa_medika_test -c "GRANT ALL ON SCHEMA public TO alexa_app;"
```
*(Catatan untuk pengguna **Windows**: tambahkan `-U postgres` setelah perintah `psql`, contohnya `psql -U postgres -c "CREATE DATABASE alexa_medika_test;"`.)*

Buka file `.env` di editor teks (VS Code / Notepad), lalu sesuaikan pengaturan koneksi database dan *hash driver* menjadi:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=alexa_medika_test
DB_USERNAME=alexa_app
DB_PASSWORD=password123

HASH_DRIVER=argon2id
```

*(Opsional — jalan pintas khusus terminal macOS / Linux / Git Bash untuk memperbarui `.env` secara otomatis):*
```bash
grep -vE '^(# )?(DB_|HASH_DRIVER)' .env > .env.tmp && mv .env.tmp .env

cat << 'EOF' >> .env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=alexa_medika_test
DB_USERNAME=alexa_app
DB_PASSWORD=password123
HASH_DRIVER=argon2id
EOF
```

### 3. Import Database (`.sql` Dump)
Restore struktur tabel, policy PostgreSQL RLS, 4 user, dan *dummy data* dari file dump yang tersedia di repository:
```bash
psql -U alexa_app -h 127.0.0.1 -d alexa_medika_test -f alexa_medika_test.sql
```

### 4. Bersihkan Cache & Jalankan Server Lokal
```bash
php artisan config:clear
php artisan serve
```
Buka browser dan akses `http://127.0.0.1:8000`.

---

## Akun Testing (Test Logins)

Semua akun *testing* menggunakan password yang sama: **`password123`**

| User | Email | Password | Dashboard Charts | Dashboard Table | Component Library | User Management | Data From (RLS) |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| **User 1 Superadmin** | `superadmin@alexamedika.com` | `password123` | Yes | Yes | Yes | Yes | All offices (`Jakarta` & `Surabaya`) |
| **User 2** | `user2@alexamedika.com` | `password123` | Yes | No | No | No | Jakarta only |
| **User 3** | `user3@alexamedika.com` | `password123` | No | Yes | No | No | Surabaya only |
| **User 4** | `user4@alexamedika.com` | `password123` | Yes | Yes | Yes | No | All offices (`Jakarta` & `Surabaya`) |
