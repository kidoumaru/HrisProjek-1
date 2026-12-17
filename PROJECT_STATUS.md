# PROJECT_STATUS.md — HRISKU

Last updated: 17 Desember 2026

## 1. Status Umum

Proyek HRISKU sudah memiliki fondasi backend, database, autentikasi, dan pemisahan akses berdasarkan role.

Pengembangan modul utama HR masih perlu dilanjutkan.

## 2. Lingkungan Pengembangan

Lokasi proyek:

`C:\laragon\www\HRISKU`

URL aplikasi:

`http://localhost:8081`

Teknologi:
- Laravel 13
- PHP 8.4
- Vue.js 3
- Inertia.js
- PostgreSQL 17
- Tailwind CSS 4
- Docker Compose
- Nginx

## 3. Konfigurasi Docker

Service:
- App: `hris_app`
- Nginx: `hris_nginx`
- Database: `hris_postgres`

Port:
- Web: `8081`
- PostgreSQL host: `5433`
- PostgreSQL container: `5432`

Database:
- Database: `hris_db`
- Username: `postgres`
- Password: `hris_password`

Koneksi Laravel menggunakan:
- DB_HOST=db
- DB_PORT=5432

Koneksi DBeaver menggunakan:
- Host: localhost
- Port: 5433

PENTING:
Jangan menjalankan `docker compose down -v` karena dapat menghapus volume database.

## 4. Pekerjaan yang Sudah Selesai

### Infrastruktur
- [x] Docker Desktop sudah digunakan.
- [x] Docker Compose sudah dikonfigurasi.
- [x] Laravel 13 sudah terpasang.
- [x] PostgreSQL 17 sudah berjalan.
- [x] Nginx sudah dikonfigurasi.
- [x] Aplikasi dapat diakses melalui port 8081.
- [x] Koneksi database sudah berhasil diuji.
- [x] Zona waktu aplikasi sudah diatur ke Asia/Jakarta.

### Frontend
- [x] Vue.js 3 sudah terpasang.
- [x] Inertia.js sudah terpasang.
- [x] Tailwind CSS 4 sudah terpasang.
- [x] Vite sudah dikonfigurasi.
- [x] Build frontend berhasil.

### Database
- [x] Tabel users.
- [x] Tabel departments.
- [x] Tabel employees.
- [x] Tabel attendances.
- [x] Tabel leave_requests.
- [x] Migration sudah dijalankan.
- [x] Relasi model Eloquent sudah dibuat.

### Model
- [x] User
- [x] Department
- [x] Employee
- [x] Attendance
- [x] LeaveRequest

### Seeder
- [x] AdminSeeder.
- [x] EmployeeSeeder.
- [x] DatabaseSeeder.

### Autentikasi dan Role
- [x] Halaman login.
- [x] Proses login.
- [x] Proses logout.
- [x] Role middleware.
- [x] Admin dashboard.
- [x] Employee dashboard.
- [x] Redirect berdasarkan role.
- [x] Pengujian login Admin HR berhasil.
- [x] Pengujian login Employee berhasil.
- [x] Employee ditolak ketika mencoba mengakses Admin dashboard.

## 5. Akun Pengujian

Admin HR:
- Email: `admin@hrisku.com`
- Password: `Admin12345!`

Employee:
- Email: `employee@hrisku.com`
- Password: `Employee123!`

Akun ini hanya untuk pengujian lokal. Jangan gunakan password tersebut di lingkungan produksi.

## 6. Struktur File Penting yang Sudah Dibuat

Backend:
- `app/Http/Controllers/AuthController.php`
- `app/Http/Controllers/DashboardController.php`
- `app/Http/Middleware/RoleMiddleware.php`
- `app/Models/User.php`
- `app/Models/Department.php`
- `app/Models/Employee.php`
- `app/Models/Attendance.php`
- `app/Models/LeaveRequest.php`

Frontend:
- `resources/js/app.js`
- `resources/js/Pages/Auth/Login.vue`
- `resources/js/Pages/Admin/Dashboard.vue`
- `resources/js/Pages/Employee/Dashboard.vue`
- `resources/views/app.blade.php`

Konfigurasi:
- `bootstrap/app.php`
- `routes/web.php`
- `vite.config.js`
- `docker-compose.yml`
- `docker/php/Dockerfile`
- `docker/nginx/default.conf`

Seeder:
- `database/seeders/AdminSeeder.php`
- `database/seeders/EmployeeSeeder.php`
- `database/seeders/DatabaseSeeder.php`

## 7. Pekerjaan yang Belum Selesai

### Prioritas 1 — Manajemen Karyawan
- [ ] Halaman daftar karyawan.
- [ ] Tambah karyawan.
- [ ] Edit karyawan.
- [ ] Detail karyawan.
- [ ] Aktifkan/nonaktifkan karyawan.
- [ ] Validasi data karyawan.
- [ ] Manajemen departemen.

### Prioritas 2 — Absensi
- [ ] Fitur check-in.
- [ ] Fitur check-out.
- [ ] Validasi hari kerja.
- [ ] Validasi jam masuk.
- [ ] Pencegahan absensi ganda.
- [ ] Riwayat absensi Employee.
- [ ] Daftar absensi seluruh karyawan untuk Admin HR.

### Prioritas 3 — Pengajuan Cuti
- [ ] Form pengajuan cuti Employee.
- [ ] Riwayat pengajuan cuti Employee.
- [ ] Daftar pengajuan untuk Admin HR.
- [ ] Persetujuan cuti.
- [ ] Penolakan cuti.
- [ ] Validasi tanggal pengajuan.

### Prioritas 4 — Dashboard dan Laporan
- [ ] Ringkasan dashboard Admin HR.
- [ ] Ringkasan dashboard Employee.
- [ ] Laporan absensi.
- [ ] Laporan cuti.

### Prioritas 5 — Pengujian
- [ ] Pengujian seluruh role.
- [ ] Pengujian validasi backend.
- [ ] Pengujian keamanan akses data.
- [ ] Pengujian aturan absensi.
- [ ] Pengujian alur persetujuan cuti.

## 8. Catatan Masalah

Pernah terjadi masalah ketika halaman login dibuka melalui Chrome biasa. Halaman login berhasil dibuka melalui Incognito. Penyebab akhirnya belum dipastikan.

Server Nginx tetap digunakan pada port 8081. Jangan mengganti pendekatan ini dengan `php artisan serve` tanpa alasan dan persetujuan.

## 9. Langkah Pengembangan Berikutnya

Sebelum coding:
1. Audit struktur proyek yang ada.
2. Periksa migration, model, controller, middleware, route, dan frontend.
3. Cocokkan implementasi dengan `PROJECT_SPEC.md`.
4. Jangan mengulang pekerjaan yang sudah selesai.
5. Laporkan temuan audit dan rencana pengembangan.

Setelah audit, lanjutkan dari modul Manajemen Karyawan.

## 10. Aturan Pembaruan Status

Setiap kali pekerjaan selesai:
- Perbarui checklist.
- Catat file yang dibuat atau diubah.
- Catat migration baru jika ada.
- Catat hasil pengujian.
- Catat masalah yang belum selesai.

Jangan menghapus riwayat pekerjaan sebelumnya tanpa alasan.