# AGENTS.md — HRISKU

## 1. Peran AI Agent
Kamu bertugas melanjutkan pengembangan aplikasi HRISKU. Jangan menganggap proyek ini dimulai dari nol. Periksa kode, konfigurasi, database, dan dokumentasi yang sudah ada sebelum melakukan perubahan.

## 2. Teknologi
- Backend: Laravel 13
- Frontend: Vue.js 3
- Integrasi frontend-backend: Inertia.js
- Database: PostgreSQL 17
- CSS: Tailwind CSS 4
- Web server: Nginx melalui Docker Compose
- Version control: Git
- Sistem operasi pengembangan: Windows

Tidak perlu membuat REST API terpisah. Aplikasi menggunakan Laravel + Inertia.js + Vue.js dalam satu proyek.

## 3. Aturan Pengembangan
1. Baca `PROJECT_SPEC.md` dan `PROJECT_STATUS.md` sebelum mengubah kode.
2. Periksa struktur proyek dan implementasi yang sudah tersedia.
3. Jangan menghapus atau menimpa kode yang sudah berfungsi tanpa alasan teknis yang jelas.
4. Jangan membuat ulang konfigurasi Docker, database, autentikasi, atau migration yang sudah tersedia.
5. Jangan menjalankan `migrate:fresh`, `db:wipe`, atau perintah lain yang menghapus data.
6. Jangan mengubah konfigurasi database tanpa alasan dan persetujuan yang jelas.
7. Jangan mengubah port Docker yang sudah digunakan.
8. Jangan menambahkan fitur atau aturan bisnis yang belum ditentukan dalam spesifikasi.
9. Gunakan validasi backend untuk semua input penting.
10. Terapkan otorisasi berdasarkan role pada backend, bukan hanya menyembunyikan tombol di frontend.
11. Gunakan Eloquent relationship untuk relasi antar tabel.
12. Hindari duplikasi kode dan gunakan struktur Laravel yang sesuai.
13. Pastikan tampilan responsif dan menggunakan bahasa Indonesia.
14. Jangan menyimpan password dalam bentuk teks biasa.
15. Jangan menghapus data karyawan secara permanen. Gunakan status aktif/nonaktif.

## 4. Aturan Bisnis
- Role hanya `admin_hr` dan `employee`.
- Admin HR mengelola data karyawan dan proses HR.
- Employee hanya dapat mengakses data miliknya sendiri.
- Employee tidak boleh mengakses halaman Admin HR.
- Admin HR tidak perlu menggunakan dashboard Employee.
- Jam kerja Senin–Jumat.
- Jam masuk 08.00 dan jam pulang 17.00.
- Tidak ada toleransi keterlambatan.
- Check-in setelah pukul 08.00 berstatus `terlambat`.
- Check-in pada atau sebelum pukul 08.00 berstatus `hadir`.
- Satu karyawan hanya boleh memiliki satu catatan absensi per tanggal.
- Karyawan nonaktif tidak boleh membuat absensi.
- Tidak ada GPS atau selfie untuk absensi.
- Pengajuan cuti harus disetujui Admin HR.
- Jenis cuti: tahunan, sakit, pribadi.
- Status pengajuan: pending, approved, rejected.
- Tidak ada kuota cuti tahunan yang ditetapkan dalam spesifikasi saat ini.

Jangan membuat asumsi tentang kebijakan yang belum ditentukan. Jika ada keputusan bisnis yang belum jelas, tanyakan terlebih dahulu.

## 5. Keamanan
- Gunakan middleware autentikasi dan role.
- Pastikan employee hanya dapat melihat dan mengubah data miliknya sesuai kewenangan.
- Jangan mempercayai employee_id yang dikirim dari frontend tanpa pemeriksaan hak akses.
- Lindungi route dan proses persetujuan cuti.
- Gunakan CSRF protection bawaan Laravel.
- Jangan memasukkan file `.env`, password, atau secret ke Git.

## 6. Cara Bekerja
Sebelum mengerjakan fitur:
1. Periksa implementasi yang sudah ada.
2. Jelaskan file yang akan diubah.
3. Jelaskan rencana perubahan secara singkat.
4. Kerjakan secara bertahap.
5. Jalankan pemeriksaan yang relevan.
6. Laporkan file yang diubah, hasil pengujian, dan masalah yang masih ada.

Jangan mengubah banyak bagian proyek sekaligus tanpa kebutuhan.

## 7. Dokumentasi
Setelah perubahan penting:
- Perbarui `PROJECT_STATUS.md`.
- Catat fitur yang selesai.
- Catat masalah yang belum selesai.
- Catat perubahan struktur database jika ada.
- Jangan mengklaim fitur selesai jika belum diuji.

Tujuan utama: melanjutkan HRISKU secara aman tanpa merusak pekerjaan yang sudah ada.