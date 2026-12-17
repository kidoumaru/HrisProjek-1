# PROJECT_SPEC.md — HRISKU

## 1. Informasi Proyek

Nama aplikasi: HRISKU

Kepanjangan: Human Resource Information System

Tujuan:
Membangun aplikasi web untuk membantu pengelolaan data karyawan, absensi, dan pengajuan cuti perusahaan.

## 2. Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 13 |
| Frontend | Vue.js 3 |
| Integrasi | Inertia.js |
| Database | PostgreSQL 17 |
| CSS | Tailwind CSS 4 |
| Web Server | Nginx |
| Container | Docker Compose |
| Version Control | Git |

Aplikasi menggunakan satu proyek Laravel dengan Inertia.js dan Vue.js. Tidak membutuhkan REST API terpisah.

## 3. Role Pengguna

### Admin HR (`admin_hr`)
Memiliki kewenangan:
- Melihat dashboard Admin HR.
- Mengelola data karyawan.
- Menambahkan karyawan.
- Mengubah data karyawan.
- Mengaktifkan atau menonaktifkan karyawan.
- Melihat data absensi seluruh karyawan.
- Melihat pengajuan cuti.
- Menyetujui atau menolak pengajuan cuti.
- Melihat laporan HR.

Admin HR memiliki halaman khusus untuk pengelolaan HR dan tidak perlu mengakses dashboard Employee.

### Employee (`employee`)
Memiliki kewenangan:
- Melihat dashboard Employee.
- Melihat profil sendiri.
- Melakukan check-in.
- Melakukan check-out.
- Melihat riwayat absensi sendiri.
- Mengajukan cuti.
- Melihat status dan riwayat pengajuan cuti sendiri.

Employee tidak boleh melihat atau mengakses data karyawan lain.

## 4. Modul Aplikasi

### A. Autentikasi
- Login menggunakan email dan password.
- Logout.
- Pengalihan dashboard berdasarkan role.
- Pembatasan halaman berdasarkan role.
- Pengguna yang belum login tidak boleh mengakses halaman internal.

### B. Manajemen Karyawan
Data karyawan:
- Nomor induk karyawan.
- Nama lengkap.
- Email.
- Nomor telepon.
- Jenis kelamin.
- Alamat.
- Jabatan.
- Departemen.
- Tanggal masuk kerja.
- Status karyawan: aktif atau nonaktif.

Ketentuan:
- Nomor induk karyawan harus unik.
- Email harus unik.
- Karyawan nonaktif tidak boleh melakukan absensi.
- Karyawan yang keluar tidak dihapus permanen, tetapi dinonaktifkan.

### C. Manajemen Departemen
Data departemen:
- Nama departemen.
- Deskripsi.

Ketentuan:
- Nama departemen harus unik.
- Departemen dapat memiliki banyak karyawan.
- Jika departemen dihapus, relasi departemen pada karyawan menjadi null.

### D. Absensi

Metode:
- Check-in manual.
- Check-out manual.
- Tidak menggunakan GPS.
- Tidak menggunakan selfie.

Aturan:
- Hari kerja Senin sampai Jumat.
- Jam masuk: 08.00.
- Jam pulang: 17.00.
- Tidak ada toleransi keterlambatan.
- Check-in pada atau sebelum 08.00: `hadir`.
- Check-in setelah 08.00: `terlambat`.
- Waktu check-in dan check-out dicatat otomatis oleh sistem.
- Satu karyawan hanya dapat memiliki satu catatan absensi per tanggal.
- Check-out hanya dapat dilakukan setelah check-in.
- Karyawan nonaktif tidak dapat melakukan absensi.
- Sabtu dan Minggu bukan hari kerja.

Employee hanya dapat melihat absensi miliknya sendiri. Admin HR dapat melihat absensi seluruh karyawan.

### E. Pengajuan Cuti

Jenis cuti:
- `tahunan`
- `sakit`
- `pribadi`

Data pengajuan:
- Jenis cuti.
- Tanggal mulai.
- Tanggal selesai.
- Alasan.
- Status.
- Pihak yang menyetujui.
- Alasan penolakan jika ditolak.

Status:
- `pending`
- `approved`
- `rejected`

Ketentuan:
- Employee dapat mengajukan cuti.
- Pengajuan dapat dibuat kapan saja, termasuk untuk tanggal hari ini.
- Admin HR wajib memproses pengajuan.
- Pengajuan baru berstatus `pending`.
- Admin HR dapat menyetujui atau menolak pengajuan.
- `approved_by` bernilai null sebelum pengajuan diproses.
- Alasan penolakan bersifat opsional pada database, tetapi sebaiknya diminta ketika pengajuan ditolak.
- Employee hanya dapat melihat pengajuan miliknya sendiri.
- Admin HR dapat melihat seluruh pengajuan.

Belum ditentukan:
- Kuota cuti tahunan.
- Perubahan otomatis status absensi ketika cuti disetujui.
- Aturan pengajuan cuti yang tanggalnya bertabrakan dengan pengajuan lain.

Jangan membuat kebijakan tambahan untuk hal-hal tersebut tanpa persetujuan.

### F. Dashboard

Dashboard Admin HR:
- Ringkasan data karyawan.
- Ringkasan absensi.
- Ringkasan pengajuan cuti.
- Akses ke halaman manajemen HR.

Dashboard Employee:
- Informasi profil.
- Informasi absensi hari ini.
- Akses check-in dan check-out.
- Riwayat absensi.
- Pengajuan cuti.
- Riwayat dan status cuti.

## 5. Struktur Database

Target ERD terdiri dari lima tabel utama.

### Tabel `users`
- id
- name
- email
- password
- role: `admin_hr` atau `employee`
- email_verified_at
- remember_token
- timestamps

### Tabel `departments`
- id
- name
- description
- timestamps

### Tabel `employees`
- id
- user_id
- employee_number
- phone
- gender
- address
- department_id
- position
- hire_date
- employment_status
- timestamps

### Tabel `attendances`
- id
- employee_id
- attendance_date
- check_in
- check_out
- status
- timestamps

### Tabel `leave_requests`
- id
- employee_id
- leave_type
- start_date
- end_date
- reason
- status
- approved_by
- rejection_reason
- timestamps

## 6. Relasi Database

- `users` memiliki satu `employee`.
- `departments` memiliki banyak `employees`.
- `employees` memiliki banyak `attendances`.
- `employees` memiliki banyak `leave_requests`.
- `users` dapat menyetujui banyak `leave_requests` melalui kolom `approved_by`.

## 7. Batasan dan Ketentuan Teknis

- Gunakan foreign key.
- Gunakan unique constraint untuk email, employee_number, dan kombinasi employee_id + attendance_date.
- Gunakan validasi backend.
- Gunakan middleware role.
- Gunakan transaksi database jika proses membutuhkan beberapa perubahan data sekaligus.
- Jangan menghapus data penting secara permanen.
- Pastikan seluruh query data employee dibatasi berdasarkan employee yang sedang login.

## 8. Bahasa dan Tampilan

- Bahasa antarmuka: Indonesia.
- Desain web responsif.
- Navigasi dibedakan berdasarkan role.
- Tampilan sederhana, konsisten, dan mudah digunakan.
- Gunakan Tailwind CSS 4.

## 9. Kriteria Keberhasilan

Aplikasi dianggap memenuhi kebutuhan utama apabila:
1. Admin HR dan Employee dapat login.
2. Dashboard masing-masing role tampil sesuai hak akses.
3. Employee tidak dapat mengakses halaman Admin HR.
4. Admin HR dapat mengelola data karyawan.
5. Employee dapat melakukan absensi sesuai aturan.
6. Employee dapat mengajukan cuti.
7. Admin HR dapat menyetujui atau menolak cuti.
8. Data setiap employee terlindungi dari akses pengguna lain.
9. Data tersimpan dengan benar di PostgreSQL.