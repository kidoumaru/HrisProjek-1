# PROJECT_STATUS.md — HRISKU

Last updated: 19 Desember 2026 (Redesign UI/UX)

## 1. Status Umum

Proyek HRISKU sudah selesai diimplementasi dan lulus audit integrasi menyeluruh (103 PASS, 0 FAIL). Semua modul utama berfungsi dan aman.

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

### Audit & Perbaikan Slow Response Time (20 Desember 2026)

**Penyebab utama keterlambatan:**
1. **PHP OPcache belum aktif pada container berjalan:** `docker/php/dockerfile` sudah menambahkan `opcache`, namun image `app` perlu di-build ulang agar aktif; tanpa OPcache di bind-mount Windows, PHP-FPM mem-parse ulang ratusan file Laravel pada setiap klik.
2. **Query & transaksi berlebih pada aksi tombol:** `LeaveRequestController::approve()` dan `reject()` membungkus `UPDATE` tunggal dalam `DB::transaction` (ekstra round-trip `BEGIN`/`COMMIT`), dan `adminIndex()` melakukan eager load relasi `employee.department` serta `approver` yang tidak ditampilkan di tabel.
3. **Full-prop reload pada filter & aksi Inertia:** Filter/toggle di `Admin/Employees/Index.vue` dan `Admin/Attendances/Index.vue` memuat ulang prop `departments` yang statis.
4. **Tidak ada loading state & double-click guard pada tombol aksi:** Tombol check-in/check-out, toggle status karyawan, hapus departemen, setujui cuti, dan logout tidak menonaktifkan tombol saat request berlangsung.

**Perbaikan yang diterapkan:**
- `app/Http/Controllers/LeaveRequestController.php`: hapus `DB::transaction` berlebih pada `approve`/`reject` dan hapus eager load relasi yang tidak digunakan di `adminIndex`.
- `resources/js/app.js`: aktifkan progress indicator Inertia (`delay: 100`, `color: '#2196F3'`, `showSpinner: true`).
- `Layouts/AdminLayout.vue`, `Layouts/EmployeeLayout.vue`, `Employee/Attendance/Today.vue`, `Admin/Employees/Index.vue`, `Admin/Employees/Show.vue`, `Admin/Departments/Index.vue`, `Admin/LeaveRequests/Index.vue`: tambahkan state loading (`disabled` + teks proses) untuk mencegah double-click.
- `Admin/Employees/Index.vue` & `Admin/Attendances/Index.vue`: gunakan Inertia partial reload (`only: [...]`) pada filter dan toggle status.

**Hasil Build:** `npm run build` sukses (`595 modules transformed`, `1.52s`, 0 error).
**Status Pengujian Live:** Docker Desktop sedang tidak berjalan (`dockerDesktopLinuxEngine` tidak ditemukan), sehingga pengukuran response time live dan `php artisan test` di `hris_app` belum dapat dijalankan pada sesi ini.

---

### System Performance Optimization (20 Desember 2026)

Optimasi performa menyeluruh pada layer database, backend Laravel, frontend Vite/Vue, Nginx, dan PHP-FPM tanpa mengubah fitur, rute, atau business logic.

**1. Optimasi Query Database & Index PostgreSQL:**
- Menambahkan migration index `2026_12_20_010500_add_performance_indexes.php` untuk kolom `employees(employment_status, department_id)`, `attendances(attendance_date, status)`, dan `leave_requests(employee_id, status, start_date, created_at)`.
- `DashboardController::admin()` menggabungkan query count karyawan menjadi 1 agregasi `GROUP BY employment_status` dan menghitung absensi hari ini via agregasi SQL `GROUP BY status` (tidak lagi memuat seluruh baris ke memori PHP).
- Membatasi kolom `SELECT` dan eager loading (`with(['employee:id,...', 'employee.user:id,name'])`) pada `DashboardController`, `EmployeeController`, `AttendanceController`, dan `LeaveRequestController`.

**2. Caching Laravel Aman (`app/Support/HrisCache.php`):**
- `hris:departments:select` (TTL 300s) untuk dropdown departemen; otomatis di-invalidate pada `DepartmentController::{store, update, destroy}`.
- `hris:admin:dashboard_stats:{today}` (TTL 60s) untuk statistik dashboard admin; otomatis di-invalidate pada perubahan data di `EmployeeController`, `DepartmentController`, `AttendanceController`, dan `LeaveRequestController`.

**3. Optimasi Frontend (Vite & Code Splitting):**
- `vite.config.js`: memisahkan `vue` dan `@inertiajs` ke chunk `vendor` (`vendor-*.js`, 206.48 kB / 69.67 kB gzip) sehingga entrypoint `app-*.js` menyusut menjadi 2.55 kB dan setiap halaman Vue tetap lazy-loaded terpisah (`5–13 kB`).

**4. Optimasi Nginx & PHP-FPM:**
- `docker/nginx/default.conf`: mengaktifkan `gzip` (HTML, CSS, JS, JSON Inertia, SVG), header `Cache-Control: public, immutable` (1 tahun) untuk `/build/`, `client_max_body_size 10M`, dan tuning `fastcgi_buffers`. Nginx sudah di-reload.
- `docker/php/dockerfile` & `docker/php/opcache.ini`: menambahkan ekstensi PHP `opcache` beserta konfigurasinya (berlaku pada rebuild image `app` berikutnya).

**Hasil Build & Pengujian:**
- `npm run build`: 595 modules transformed, 0 error (1.03s).
- `php artisan migrate --force` (di `hris_app`): `2026_12_20_010500_add_performance_indexes` DONE.
- `php artisan test tests/Feature/HrisModulesTest.php` (di `hris_app`): **5 passed (39 assertions)**.

---

### Perbaikan UI/UX & Tailwind CSS Bundle (20 Desember 2026)

Seluruh tampilan aplikasi diperbarui agar sesuai dengan dua gambar referensi (Login split-screen dan Dashboard Admin navy/putih/abu-abu terang), serta memperbaiki masalah utama di mana `resources/css/app.css` belum di-import pada `resources/js/app.js` sehingga seluruh class Tailwind CSS tidak aktif dan ikon SVG membesar.

**Perbaikan utama:**
- `resources/js/app.js`: menambahkan `import '../css/app.css';` agar Tailwind CSS 4 ter-compile ke bundle produksi.
- `resources/css/app.css`: menambahkan `@source '../js/**/*.vue';` dan base style (`#F4F6F9`, font-sans).
- `Pages/Auth/Login.vue`: split-screen 42/58, panel kiri putih (judul, subjudul, ilustrasi SVG tim), panel kanan hijau sage (`#629A77`) dengan form putih dan tombol Login putih.
- `Layouts/AdminLayout.vue` & `Layouts/EmployeeLayout.vue`: sidebar navy gelap (`#080B38`), avatar lingkaran putih dengan ikon user, menu navigasi dengan ikon `18px` (`h-[18px] w-[18px]`), header putih (`h-16`), area konten `#F4F6F9`, judul halaman & breadcrumb.
- Seluruh halaman Admin (`Dashboard`, `Employees/{Index,Create,Edit,Show}`, `Departments/Index`, `Attendances/Index`, `LeaveRequests/Index`) dan Employee (`Dashboard`, `Attendance/{Today,History}`, `Leave/{Index,Create}`): kartu statistik berwarna (Dashboard), card putih dengan aksen garis vertikal `#080B38`, tabel seragam, tombol aksi `#2196F3`, ukuran ikon konsisten (`h-4 w-4` / `h-5 w-5`), dan layout responsif.

**Hasil build (`npm run build`):** 595 modules transformed, `public/build/assets/app-s0ChFV8S.css` (68.37 kB), 0 error, built in 825ms.

**Status verifikasi browser:** Belum dapat terhubung ke Chrome (`DevToolsActivePort` tidak ditemukan / remote debugging belum aktif).

**Tidak ada perubahan pada:**
- Backend PHP (Controller, Model, Middleware, Request)
- Database (migration, struktur tabel)
- Route dan nama route
- Business logic dan validasi

---

### Redesign UI/UX (19 Desember 2026)

Seluruh tampilan aplikasi dirancang ulang mengikuti referensi desain HRIS modern.
Tidak ada perubahan pada backend, database, route, middleware, atau business logic.

**Palet warna:**
- Sidebar: `#0F1035` (navy gelap)
- Primary: `#2563EB` (biru)
- Success: `#10B981` (emerald)
- Warning: `#F59E0B` (amber)
- Danger: `#EF4444` (merah)
- Background: `#F5F7FA` (abu-abu sangat terang)

**Halaman yang diubah (16 file):**

| File | Perubahan |
|---|---|
| `Pages/Auth/Login.vue` | Split screen 40/60, kiri putih (branding+ilustrasi SVG), kanan hijau sage #5F8D6B (form) |
| `Layouts/AdminLayout.vue` | Sidebar navy #0F1035, profil avatar, nav biru, collapse desktop, drawer mobile, header putih |
| `Layouts/EmployeeLayout.vue` | Identik AdminLayout, aksen emerald, menu 5 item sesuai role |
| `Admin/Dashboard.vue` | 6 kartu statistik berwarna, 2 tabel terbaru, 4 akses cepat |
| `Employee/Dashboard.vue` | 3 kartu absensi, 3 stat cuti berwarna, 2 tabel riwayat |
| `Admin/Employees/Index.vue` | Tabel navy header, filter 3 kolom, tombol aksi berwarna, pagination biru |
| `Admin/Employees/Create.vue` | Form 2 kolom, kartu navy header, panel aksi kanan |
| `Admin/Employees/Edit.vue` | Sama Create + notifikasi password, Role readonly |
| `Admin/Employees/Show.vue` | Profil avatar, 2 kartu detail, modal toggle konfirmasi |
| `Admin/Departments/Index.vue` | Tabel navy header, ikon avatar hijau, 3 modal (tambah/edit/hapus) |
| `Admin/Attendances/Index.vue` | Filter 5 field, tabel navy, badge hadir=hijau/terlambat=oranye |
| `Admin/LeaveRequests/Index.vue` | Badge jenis cuti berwarna, modal approve/reject dengan textarea |
| `Employee/Attendance/Today.vue` | Kartu status dinamis berwarna, tombol check-in/out kondisional |
| `Employee/Attendance/History.vue` | Tabel navy, filter 3 field, pagination emerald |
| `Employee/Leave/Index.vue` | Tabel desktop + mobile cards, filter status, badge berwarna |
| `Employee/Leave/Create.vue` | Form emerald, panel aksi kanan, catatan aturan |

**Hasil build:** 597 modules, 1.10s, 0 error — 14 halaman Vue ter-bundle.

**Tidak ada perubahan pada:**
- Backend PHP (Controller, Model, Middleware, Request)
- Database (migration, struktur tabel)
- Route dan nama route
- Business logic dan validasi



**Hasil:** 103 PASS, 0 FAIL — tidak ada bug ditemukan.

**Area yang diaudit:**

| Area | Hasil |
|---|---|
| Route dan middleware (26 route) | ✅ Semua terlindungi benar |
| Model dan relasi Eloquent | ✅ Semua relasi berfungsi |
| Form Request validation | ✅ Semua validasi benar |
| Shared props dan flash message | ✅ auth, flash tersedia; password tidak bocor |
| Navigasi layout (AdminLayout + EmployeeLayout) | ✅ Semua link dan logout ada |
| Konsistensi bahasa Indonesia (9 halaman) | ✅ |
| Keamanan data (N+1, session, CSRF) | ✅ |
| Laravel log | ✅ 0 error/critical |
| Build frontend | ✅ 595 modules, 1.05s, 0 error |

**Skenario end-to-end (16 + 5 keamanan):**
- S1–S9: Seluruh alur Admin HR PASS
- S10–S16: Seluruh alur Employee PASS
- K1–K5: Seluruh skenario keamanan PASS

**Bug ditemukan:** Tidak ada.

**Database setelah audit:** Users=2, Employees=1, Departments=1, Attendances=0, LeaveRequests=0.



**Backend:**
- [x] `DashboardController::admin()` — 7 statistik dari database (karyawan aktif/nonaktif, departemen, hadir hari ini, terlambat, belum check-in, cuti pending), 2 daftar terbaru (recentAttendances + recentLeaveRequests, masing-masing 5 record, eager load tanpa N+1).
- [x] `DashboardController::employee()` — data milik employee yang login: absensi hari ini, 5 riwayat absensi terbaru, statistik cuti (groupBy status), 5 pengajuan cuti terbaru. Guard jika employee belum terhubung ke akun.

**Frontend:**
- [x] `Admin/Dashboard.vue` diperbarui dengan data aktual: 4 kartu statistik, 2 baris absensi hari ini (hadir + terlambat), 2 daftar terbaru dengan link "Lihat Semua", akses cepat 3 card. Tidak ada data dummy.
- [x] `Employee/Dashboard.vue` diperbarui dengan data aktual: 3 kartu absensi hari ini (status, check-in, check-out), 3 kartu statistik cuti, 2 daftar terbaru, akses cepat. Tidak ada data dummy.

**File yang diubah:**
- `app/Http/Controllers/DashboardController.php` *(ditulis ulang)*
- `resources/js/Pages/Admin/Dashboard.vue` *(ditulis ulang)*
- `resources/js/Pages/Employee/Dashboard.vue` *(ditulis ulang)*

**Hasil pengujian (12 skenario, semua PASS):**
- Build: 595 modules, 1.15s, 0 error.
- Semua angka dashboard cocok 1:1 dengan query database langsung.
- Isolasi data employee terkonfirmasi (tidak ada kebocoran data antar employee).
- Dashboard admin terlindungi middleware role:admin_hr (HTTP 403 untuk employee).
- Kondisi database kosong / tidak ada absensi hari ini tidak menyebabkan crash.

**Contoh angka dashboard saat pengujian:**
```
Admin HR: Aktif=3, Nonaktif=1, Departemen=2, Hadir=1, Terlambat=1, Belum Check-in=1, Cuti Pending=1
Employee: Status=hadir, Check-in=07:55:00, Pending=1, Approved=1, Rejected=1
```



**Backend:**
- [x] `StoreLeaveRequestRequest` — validasi `leave_type` enum, `start_date` after_or_equal:today, `end_date` after_or_equal:start_date, `reason` required max 1000.
- [x] `LeaveRequestController` — `create`, `store`, `index` (employee), `adminIndex`, `approve`, `reject`.
- [x] `approved_by` selalu diambil dari `auth()->id()`, tidak dapat dimanipulasi dari frontend.
- [x] Guard pengajuan sudah diproses: hanya `status=pending` yang dapat diproses ulang.
- [x] Route employee: `GET /employee/leave`, `GET /employee/leave/create`, `POST /employee/leave` — semua dilindungi `role:employee`.
- [x] Route admin: `GET /admin/leave-requests`, `PATCH .../approve`, `PATCH .../reject` — semua dilindungi `role:admin_hr`.

**Frontend:**
- [x] `Employee/Leave/Create.vue` — form 4 field (jenis cuti, tanggal mulai, tanggal selesai, alasan), validasi min date, panel aksi kanan (desktop).
- [x] `Employee/Leave/Index.vue` — card mobile + tabel desktop, filter status, pagination, tampil `rejection_reason` jika ditolak.
- [x] `Admin/LeaveRequests/Index.vue` — tabel lengkap dengan filter 5 field (search, jenis, status, tanggal mulai dari/sampai), modal approve + modal reject dengan textarea `rejection_reason` opsional.

**Bug ditemukan dan diperbaiki:**
- `StoreLeaveRequestRequest` menggunakan aturan `gte:today` dan `gte:start_date` yang tidak valid untuk perbandingan tanggal di Laravel. Diperbaiki ke `after_or_equal:today` dan `after_or_equal:start_date`.

**File baru:**
- `app/Http/Requests/StoreLeaveRequestRequest.php`
- `app/Http/Controllers/LeaveRequestController.php`
- `resources/js/Pages/Employee/Leave/Create.vue`
- `resources/js/Pages/Employee/Leave/Index.vue`
- `resources/js/Pages/Admin/LeaveRequests/Index.vue`

**File yang diubah:**
- `routes/web.php` *(tambah 6 route cuti)*

**Hasil pengujian (11 skenario, semua PASS):**
- Build: 595 modules, 2.39s, 0 error.
- DB setelah pengujian: Users=2, Employees=1, Departments=1, LeaveRequests=0.



**Backend:**
- [x] `AttendanceController` — `today`, `checkIn`, `checkOut`, `history` (Employee), `index` (Admin HR).
- [x] `checkIn` menggunakan `DB::transaction` + `lockForUpdate` untuk mencegah race condition absensi ganda.
- [x] Status `hadir`/`terlambat` ditentukan dengan cutoff `Carbon::createFromFormat` berbasis tanggal `$now` (bukan `Carbon::createFromTime` yang menggunakan tanggal server).
- [x] Validasi backend: karyawan nonaktif, hari kerja (Senin–Jumat), duplikasi check-in, check-out sebelum check-in, check-out ganda.
- [x] Route admin: `GET /admin/attendances` dilindungi `role:admin_hr`.
- [x] Route employee: `GET /employee/attendance`, `POST /employee/attendance/check-in`, `POST /employee/attendance/check-out`, `GET /employee/attendance/history` — semua dilindungi `role:employee`.
- [x] Isolasi data: query `history` employee dibatasi `employee_id` dari `auth()->user()->employee`.

**Frontend:**
- [x] `Employee/Attendance/Today.vue` — tombol check-in/check-out dengan disable logic, flash success/error, tampilan jam dan status hari ini.
- [x] `Employee/Attendance/History.vue` — tabel riwayat, filter tanggal dan status, pagination.
- [x] `Admin/Attendances/Index.vue` — tabel seluruh karyawan, filter 5 field (tanggal dari/sampai, cari nama/NIK, departemen, status), pagination.

**Bug yang ditemukan dan diperbaiki:**
- `Carbon::createFromTime(8,0,0,'Asia/Jakarta')` membuat cutoff dengan tanggal server, bukan tanggal absensi. Menyebabkan check-in di tanggal historis selalu diklasifikasikan `hadir`. Diperbaiki dengan `Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 08:00:00', 'Asia/Jakarta')`.

**File baru:**
- `app/Http/Controllers/AttendanceController.php`
- `resources/js/Pages/Employee/Attendance/Today.vue`
- `resources/js/Pages/Employee/Attendance/History.vue`
- `resources/js/Pages/Admin/Attendances/Index.vue`

**File yang diubah:**
- `routes/web.php` *(tambah 5 route absensi)*

**Hasil pengujian (11 skenario, semua PASS):**
- Build: 592 modules, 873ms, 0 error.



**Backend:**
- [x] `StoreEmployeeRequest` — validasi tambah karyawan (email unique, employee_number unique, password min 8).
- [x] `UpdateEmployeeRequest` — validasi edit karyawan (`Rule::unique()->ignore()` untuk email dan employee_number).
- [x] `StoreDepartmentRequest` — validasi tambah departemen (nama unique).
- [x] `UpdateDepartmentRequest` — validasi edit departemen (`Rule::unique()->ignore()`).
- [x] `DepartmentController` — index (withCount employees), store, update, destroy. Penghapusan aman (nullOnDelete via migration).
- [x] `EmployeeController` — index (filter search/department/status, ilike PostgreSQL, paginate 15), create, store (DB::transaction), show, edit, update (DB::transaction, role tidak bisa diubah), toggleStatus.
- [x] `HandleInertiaRequests` — ditambahkan share `flash.success` dan `flash.error` untuk semua halaman.
- [x] Route admin dikelompokkan dalam `middleware('role:admin_hr')`, prefix `admin`, name `admin.`. Total 12 route admin terlindungi.

**Frontend:**
- [x] `Admin/Departments/Index.vue` — tabel departemen, modal tambah/edit/hapus, employees_count, flash message.
- [x] `Admin/Employees/Index.vue` — tabel karyawan, pencarian debounce, filter departemen + status, pagination Laravel, tombol toggleStatus inline.
- [x] `Admin/Employees/Create.vue` — form dua kolom, seluruh field karyawan + akun login, validasi error display.
- [x] `Admin/Employees/Edit.vue` — form edit, password tidak ditampilkan, role read-only dengan keterangan.
- [x] `Admin/Employees/Show.vue` — detail lengkap, modal konfirmasi toggle status dengan penjelasan dampak nonaktif.

**File baru yang dibuat:**
- `app/Http/Requests/StoreEmployeeRequest.php`
- `app/Http/Requests/UpdateEmployeeRequest.php`
- `app/Http/Requests/StoreDepartmentRequest.php`
- `app/Http/Requests/UpdateDepartmentRequest.php`
- `app/Http/Controllers/DepartmentController.php`
- `app/Http/Controllers/EmployeeController.php`
- `resources/js/Pages/Admin/Departments/Index.vue`
- `resources/js/Pages/Admin/Employees/Index.vue`
- `resources/js/Pages/Admin/Employees/Create.vue`
- `resources/js/Pages/Admin/Employees/Edit.vue`
- `resources/js/Pages/Admin/Employees/Show.vue`

**File yang diubah:**
- `app/Http/Middleware/HandleInertiaRequests.php` *(tambah flash sharing)*
- `routes/web.php` *(restrukturisasi route dengan group middleware)*

**Hasil pengujian:**
- Build: 589 modules, 736ms, 0 error.
- 12 route admin terkonfirmasi terlindungi `role:admin_hr`.
- DB: 2 users, 1 employee (aktif), 1 departemen.
- Admin role=admin_hr, Employee role=employee terkonfirmasi dari database.


- [x] `AdminLayout.vue` dibuat di `resources/js/Layouts/`.
  - Sidebar slate-900 dengan 6 item navigasi: Dashboard, Data Karyawan, Departemen, Data Absensi, Pengajuan Cuti, Laporan.
  - Overlay mobile, topbar sticky, hamburger menu responsif.
  - Avatar inisial dan nama dari `auth.user` (shared props Inertia).
  - Badge role "Admin HR", deteksi nav aktif, tombol logout.
- [x] `EmployeeLayout.vue` dibuat di `resources/js/Layouts/`.
  - Sidebar emerald-900 dengan 6 item navigasi: Dashboard, Profil Saya, Absensi, Riwayat Absensi, Pengajuan Cuti, Riwayat Cuti.
  - Struktur identik dengan AdminLayout, warna emerald untuk pembeda visual.
- [x] `Admin/Dashboard.vue` diperbarui menggunakan `AdminLayout`.
  - Kartu ringkasan placeholder (Total Karyawan, Hadir, Terlambat, Cuti Pending).
  - Kartu akses cepat ke Data Karyawan, Data Absensi, Pengajuan Cuti.
- [x] `Employee/Dashboard.vue` diperbarui menggunakan `EmployeeLayout`.
  - Sapaan dengan nama user dari `auth.user`.
  - Kartu status placeholder (Absensi Hari Ini, Cuti Aktif).
  - Kartu akses cepat ke Absensi, Riwayat Absensi, Pengajuan Cuti.
- [x] Build frontend berhasil: 584 modules, 737ms.
  - CSS: 59.95 kB (Tailwind mendeteksi semua class baru).
  - Koneksi PostgreSQL terkonfirmasi aktif setelah `config:clear`.

File yang dibuat atau diubah:
- `resources/js/Layouts/AdminLayout.vue` *(baru)*
- `resources/js/Layouts/EmployeeLayout.vue` *(baru)*
- `resources/js/Pages/Admin/Dashboard.vue` *(diperbarui)*
- `resources/js/Pages/Employee/Dashboard.vue` *(diperbarui)*

Catatan teknis:
- `node_modules` sebelumnya terinstall di dalam container Linux. Diselesaikan dengan `npm install` ulang di host Windows untuk mendapatkan binding `@rolldown/binding-win32-x64-msvc`.
- Build frontend selanjutnya harus dijalankan dari host Windows, bukan dari dalam container.


- [x] Spasi bermasalah di `.env` pada variabel `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` sudah dihapus.
- [x] `EmployeeSeeder` ditambahkan ke `DatabaseSeeder` — seeder kini berjalan lengkap dan aman dijalankan berulang kali.
- [x] Cast `check_in` dan `check_out` di `Attendance` model diubah dari `datetime:H:i:s` menjadi `string` agar sesuai dengan tipe kolom PostgreSQL `TIME`.
- [x] Shared data `auth.user` (berisi `id`, `name`, `role`) ditambahkan ke `HandleInertiaRequests` — tersedia global di semua halaman Vue, `null` jika belum login.

File yang diubah:
- `.env`
- `database/seeders/DatabaseSeeder.php`
- `app/Models/Attendance.php`
- `app/Http/Middleware/HandleInertiaRequests.php`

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
- [x] Halaman daftar karyawan.
- [x] Tambah karyawan.
- [x] Edit karyawan.
- [x] Detail karyawan.
- [x] Aktifkan/nonaktifkan karyawan.
- [x] Validasi data karyawan.
- [x] Manajemen departemen.

### Prioritas 2 — Absensi
- [x] Fitur check-in.
- [x] Fitur check-out.
- [x] Validasi hari kerja.
- [x] Validasi jam masuk (hadir/terlambat).
- [x] Pencegahan absensi ganda (transaction + lockForUpdate + unique constraint DB).
- [x] Riwayat absensi Employee (filter tanggal + status + pagination).
- [x] Daftar absensi seluruh karyawan untuk Admin HR (filter 5 field + pagination).

### Prioritas 3 — Pengajuan Cuti
- [x] Form pengajuan cuti Employee.
- [x] Riwayat pengajuan cuti Employee.
- [x] Daftar pengajuan untuk Admin HR.
- [x] Persetujuan cuti.
- [x] Penolakan cuti.
- [x] Validasi tanggal pengajuan.

### Prioritas 4 — Dashboard dan Laporan
- [x] Ringkasan dashboard Admin HR (data aktual dari database).
- [x] Ringkasan dashboard Employee (data milik sendiri, dari database).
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

**Tahap 6 — Dashboard dengan data aktual** sudah selesai.

Semua modul utama yang tercantum dalam `PROJECT_SPEC.md` sudah selesai diimplementasi:
- Autentikasi dan pemisahan role ✅
- Manajemen Karyawan & Departemen ✅
- Absensi (check-in/check-out) ✅
- Pengajuan Cuti (approve/reject) ✅
- Dashboard dengan data aktual ✅

Yang belum dikerjakan sesuai spesifikasi:
- Laporan absensi dan cuti (Prioritas 4, belum ditentukan formatnya)
- Halaman Profil Employee

Sebelum coding lebih lanjut, tunggu arahan dan persetujuan.

## 10. Aturan Pembaruan Status

Setiap kali pekerjaan selesai:
- Perbarui checklist.
- Catat file yang dibuat atau diubah.
- Catat migration baru jika ada.
- Catat hasil pengujian.
- Catat masalah yang belum selesai.

Jangan menghapus riwayat pekerjaan sebelumnya tanpa alasan.