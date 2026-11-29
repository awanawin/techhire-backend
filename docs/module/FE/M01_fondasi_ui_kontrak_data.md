# M01 | Frontend - Fondasi UI & Kontrak Data

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 1 (Minggu 1-2)  
**Acuan BE:** M01 Database & Migration  
**BRD P0:** BR-AUTH-03, NFR-USA-01; mendukung seluruh kebutuhan P0  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Menyiapkan kerangka antarmuka konsisten, routing web, menu menurut peran, status tampilan dan pemetaan entitas BE ke komponen UI. FE tidak membuat atau mengubah skema database.

## 2. Cakupan fitur Frontend

- Membuat layout publik, layout pengguna login, dan navigasi role-aware tanpa mengandalkan penyembunyian menu sebagai keamanan.
- Membuat komponen reusable: tombol, input, badge status, alert, empty state, loading/skeleton, pagination, dialog konfirmasi, dan flash message.
- Menetapkan kontrak penamaan data dari BE: `pekerjaan` untuk lowongan bisnis, `applications` untuk lamaran, `skills`/`categories` untuk master.
- Menyediakan empat state pada setiap halaman berbasis data: loading, sukses, kosong, dan error/forbidden.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| `/` | Guest | Landing publik, pencarian awal, tombol masuk/daftar. |
| `/lowongan` | Semua | Katalog publik, mengarah ke M07. |
| `/dashboard` | Pelamar / Recruiter | Mengalihkan ke halaman awal sesuai role; bukan dashboard recruiter analitik P1. |
| `/admin` | Admin / Super Admin | Panel Filament yang dilindungi, detail di M13. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `resources/views/layouts/guest.blade.php` - kerangka halaman publik
- `resources/views/layouts/app.blade.php` - kerangka halaman setelah login
- `resources/views/components/ui/` - komponen dasar Blade
- `resources/css/app.css` - Tailwind 3 dan desain global
- `routes/web.php` - rute UI dan middleware; pertahankan konfigurasi Livewire bawaan boilerplate
- `app/Livewire/` - komponen interaktif web sesuai modul

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Baca route/middleware yang telah ada pada proyek hasil `./start.sh techhire`; catat perubahan tanpa menghapus penanganan aset Livewire bawaan.
2. Susun token UI sederhana (warna utama, warna status, radius, jarak, ukuran form, breakpoint). Gunakan Tailwind yang sudah ada; tidak perlu menambah React/shadcn.
3. Buat dua layout Blade dan komponen status. Pastikan header responsif dan navigasi keyboard bisa dipakai.
4. Tetapkan daftar menu per jenis user: guest, pelamar, recruiter, admin/super admin. Verifikasi semua route privat juga memiliki middleware/policy BE.
5. Siapkan halaman contoh untuk mengecek pesan validasi, kosong, error 403/404/500, dan komponen loading.
6. Tulis peta data sederhana FE–BE untuk `users`, `applicant_profiles`, `recruiter_profiles`, `pekerjaan`, `applications`, `interview_invitations`.

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Sumber data | Service/Controller Laravel dan relasi Eloquent atau endpoint REST bila disepakati | Browser web Livewire tidak wajib memakai token Sanctum; hindari menduplikasi aturan di JavaScript. |
| Status UI | Loading / success / empty / validation error / forbidden | Tiap form menyediakan pesan yang dapat dimengerti (NFR-USA-01). |
| Otorisasi | `auth`, `role`, Policy, dan Filament authorization | Menu disembunyikan untuk UX; keputusan akses selalu di server. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- Semua halaman memiliki judul dan navigasi yang jelas pada desktop/mobile.
- Komponen menerima pesan error dari Laravel Validation tanpa mengubah teks alasan penolakan.
- Role `APPLICANT`, `RECRUITER`, `ADMIN`, `SUPER_ADMIN` mengacu pada rancangan BE ZIP; Guest bukan akun.
- Jangan membuat tautan publik langsung ke penyimpanan CV atau detail lamaran.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Guest membuka katalog | Bisa melihat lowongan terbuka; tidak melihat menu privat. |
| Pelamar membuka menu recruiter | Tidak mendapatkan akses halaman recruiter. |
| Data daftar kosong | Empty state informatif, bukan tabel rusak. |
| Koneksi gagal / BE error | Pesan error dan opsi ulang tanpa informasi sensitif. |
| Layar ponsel | Header, form, tombol tidak overflow. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Layout guest dan authenticated responsif
- [ ] Komponen dasar reusable disepakati FE-BE
- [ ] Peta route dan hak akses dicatat
- [ ] Tidak ada kredensial/tokens hard-coded di Blade/JS

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

Memerlukan proyek starter berhasil dijalankan. BE M01-M02 menyediakan model, migrasi, dan role; FE fokus penyajian.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M01 Database & Migration dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
