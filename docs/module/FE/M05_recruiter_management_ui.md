# M05 | Frontend - Recruiter Management UI

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 2 (Minggu 4)  
**Acuan BE:** M05 Recruiter Management  
**BRD P0:** BR-REC-01, BR-REC-02, BR-ADM-01  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Menyajikan profil perusahaan dan status verifikasi Recruiter serta jalur Admin untuk menyetujui/menolak akun Pending sebelum publikasi lowongan.

## 2. Cakupan fitur Frontend

- Halaman status verifikasi `PENDING`, `VERIFIED`, atau `REJECTED` dengan penjelasan dampaknya.
- Form perusahaan berisi nama perusahaan, deskripsi, website, lokasi, dan informasi yang disepakati dari BE.
- Peringatan publikasi terkunci untuk Pending/Rejected; Recruiter Rejected tidak diberi form ajukan ulang.
- Daftar pengajuan verifikasi dan tombol setujui/tolak pada panel Filament Admin sebagai kebutuhan awal Sprint 2.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| `/recruiter/perusahaan` | Recruiter | Profil dan edit perusahaan. |
| `/recruiter/verifikasi` | Recruiter | Status Pending/Verified/Rejected dan arahan. |
| `/admin/recruiters` | Admin / Super Admin | Daftar Pending dan detail yang layak diakses untuk keputusan verifikasi. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `app/Livewire/Recruiter/CompanyProfileForm.php`
- `resources/views/livewire/recruiter/company-profile-form.blade.php`
- `resources/views/livewire/recruiter/verification-status.blade.php`
- `app/Filament/Admin/Resources/RecruiterResource.php` (kolaborasi FE-BE)
- `resources/views/components/ui/verification-badge.blade.php`

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Tampilkan status recruiter dari server; gunakan enum yang sama dengan BE (`PENDING`, `VERIFIED`, `REJECTED`).
2. Bangun form profil perusahaan yang hanya mengedit record milik Recruiter login; validasi website sebagai URL bila diisi.
3. Buat komponen banner status yang juga dipakai di halaman M06. Status Pending/Rejected mematikan aksi Publish di UI.
4. Sediakan resource verifikasi admin minimum Sprint 2: tabel status, detail profil, action Verified/Rejected dengan konfirmasi.
5. Atur hanya pengajuan Pending yang memiliki aksi putuskan; status Rejected bersifat final, tanpa reapply pada rilis P0.
6. Uji refresh halaman setelah Admin memberi keputusan: Recruiter melihat status terkini, bukan nilai cache lokal.

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Lihat recruiter | `GET /api/recruiter/profile` atau service web | Respons memuat `verification_status`. |
| Profil perusahaan | `GET/PUT /api/recruiter/company` | Form hanya milik akun login, bukan id dari URL bebas. |
| Keputusan Admin | Filament action; padanan `PATCH /api/admin/recruiters/{id}/verification` | Hanya status Pending boleh berubah; BE catat aktor/waktu. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- Pending/Rejected tidak dapat publish, meski UI dimanipulasi.
- Rejected tidak punya tombol untuk mengajukan ulang.
- Setiap action keputusan Admin memakai konfirmasi dan menampilkan hasil server.
- Jangan menyamakan Company Profile dengan akun Recruiter lain.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Recruiter baru login | Melihat Pending dan Publish terkunci. |
| Admin approve Pending | Status berubah Verified, aksi publish diizinkan bila lowongan valid. |
| Admin reject Pending | Status Rejected, tidak ada reapply. |
| Recruiter edit perusahaan | Nilai tersimpan dan terlihat saat buka ulang. |
| Recruiter lain mengedit profil | Ditolak. |
| Keputusan ulang status final | Ditolak oleh BE, UI menjelaskan alasan. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Status verifikasi 3 kondisi tampil
- [ ] Form perusahaan tersimpan
- [ ] Pengelolaan keputusan awal admin tersedia
- [ ] Gating publish sinkron dengan M06
- [ ] Uji kepemilikan dan status lulus

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

BE M05, M02 auth/roles, dan M13 resource verifikasi minimum perlu tersedia sebelum publikasi M06.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M05 Recruiter Management dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
