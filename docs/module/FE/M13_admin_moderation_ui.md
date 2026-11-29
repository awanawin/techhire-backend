# M13 | Frontend - Admin & Moderation UI

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 2 (verifikasi minimum) dan Sprint 4 (final) (Minggu 4, 11-12)  
**Acuan BE:** M13 Admin & Moderation  
**BRD P0:** BR-ADM-01, BR-ADM-02, BR-ADM-03, BR-ADM-04, BR-ADM-05, NFR-SEC-01, NFR-SEC-02  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Menggunakan panel Filament bawaan boilerplate untuk verifikasi Recruiter, master skill/kategori, moderasi lowongan, dan administrasi akun Admin sesuai BRD v2.3, tanpa membuka detail lamaran atau CV.

## 2. Cakupan fitur Frontend

- Filament `/admin` hanya untuk akun ADMIN/SUPER_ADMIN dan permission sesuai kebijakan.
- Resource permohonan verifikasi: lihat Pending lalu putuskan Verified/Rejected.
- Resource kategori/skill dari M04: tambah, ubah, nonaktif; hapus hanya jika belum digunakan.
- Moderasi lowongan publikasi dengan aksi tarik permanen dan alasan sesuai keputusan tim; pemilik menerima notifikasi.
- Super Admin saja dapat membuat/menghapus akun Admin dan mengubah peran Admin ↔ Super Admin menurut BRD v2.3.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| `/admin` | Admin / Super Admin | Panel Filament terproteksi. |
| `/admin/recruiters` | Admin / Super Admin | Tabel Pending, detail, Verified/Rejected. |
| `/admin/categories`, `/admin/skills` | Admin / Super Admin | CRUD master terbatas pemakaian. |
| `/admin/pekerjaan` | Admin / Super Admin | Moderasi lowongan; TIDAK menampilkan daftar detail lamaran. |
| `/admin/admin-users` | Super Admin | Buat/hapus akun Admin, ubah role Admin/Super Admin saja. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `app/Filament/Admin/Resources/RecruiterResource.php`
- `app/Filament/Admin/Resources/CategoryResource.php`
- `app/Filament/Admin/Resources/SkillResource.php`
- `app/Filament/Admin/Resources/JobModerationResource.php`
- `app/Filament/Admin/Resources/AdminUserResource.php` (hak Super Admin khusus)
- `app/Providers/Filament/AdminPanelProvider.php` dan `app/Models/User.php` - akses panel ditangani BE

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Audit `User::canAccessPanel()` dan permission Filament Shield dari boilerplate; saat ini template mengembalikan `true` dan harus diperbaiki BE sebelum resource dipakai.
2. Buat dashboard admin ringan dengan shortcut ke verifikasi Recruiter, master data, dan moderasi. Jangan menambahkan widget kandidat atau CV.
3. Selesaikan verifikasi minimal pada Minggu 4 agar Recruiter Verified dapat menguji publikasi M06.
4. Bangun aksi tarik lowongan dengan konfirmasi “permanen, tidak bisa terbit ulang”, tanpa menghapus lamaran lama.
5. Batasi resource Admin user: hak buat/hapus Admin dan perubahan peran Admin <-> Super Admin hanya Super Admin; Pelamar/Recruiter tidak dapat diubah role.
6. Terapkan `visible()`/`hidden()` di komponen Filament untuk UX tetapi selalu beri Policy/gate di server; jalankan uji direct URL.
7. Jangan sediakan menu/aksi membuka detail aplikasi, CV lamaran, atau berkas kandidat kepada Admin/Super Admin; keduanya dilarang oleh BRD.
8. Gunakan activity log BE untuk keputusan verifikasi/penarikan tanpa menampilkan password/token.

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Panel | Filament `/admin` | Autentikasi dan izin role hanya Admin/Super Admin menurut BRD baseline. |
| Verifikasi | Filament action / `PATCH /api/admin/recruiters/{id}/verification` | Hanya Pending dapat diputus; Rejected final. |
| Moderasi | Filament action / `POST /api/admin/pekerjaan/{id}/withdraw` | Tarik permanen, kirim notifikasi kepada Recruiter. |
| Master | Resource Category/Skill M04 | Delete yang dipakai harus ditolak di BE. |
| Kelola Admin | Action internal BE sesuai BR-ADM-04/05 | Hanya Super Admin; jangan tampilkan pemilihan role Pelamar/Recruiter. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- Admin/Super Admin tidak dapat membuka detail lamaran dan CV (NFR-SEC-01/02), meskipun melalui URL langsung.
- Pembatasan akses panel, resource, dan action dilakukan server-side, bukan hanya menyembunyikan tombol.
- Role Pelamar/Recruiter tetap dari registrasi, tidak dapat diubah menjadi Admin melalui UI.
- Konflik dokumen: diskusi terbaru menyebut rencana menghapus Super Admin; BRD v2.3 dan ZIP BE masih mensyaratkan peran itu. Dokumen ini memakai baseline BRD, dan harus ditinjau bersama bila BRD direvisi.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Recruiter membuka `/admin` | Ditolak. |
| Admin verifikasi recruiter Pending | Berhasil, tercatat keputusan. |
| Admin menarik lowongan terbit | Lowongan hilang dari katalog dan tidak dapat dipublikasikan ulang. |
| Admin membuka CV/lamaran via direct URL | Ditolak; tidak ada link di Filament. |
| Admin mencoba buat Admin baru | Ditolak. |
| Super Admin membuat Admin baru | Diizinkan sesuai BRD v2.3. |
| Super Admin mencoba mengubah peran Pelamar | Ditolak. |
| Hapus skill yang sudah dipakai | Ditolak, opsi nonaktif tersedia. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Panel admin berizin per resource
- [ ] Verifikasi dan moderasi berjalan
- [ ] Tidak ada akses CV/lamaran untuk Admin
- [ ] Resource master aman
- [ ] Hak Super Admin sesuai baseline BRD
- [ ] Aktor versi final dikonfirmasi pada dokumen requirement

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

BE M13, Filament v3 + Shield/Spatie dari starter; M04, M05, M06, M12. Verifikasi dasar perlu sebelum Sprint 2 selesai.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M13 Admin & Moderation dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
