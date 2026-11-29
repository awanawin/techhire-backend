# Modul 13: Admin & Moderation

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Direncanakan  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Menyatukan pengawasan TechHire: verifikasi recruiter, moderasi pekerjaan, izin panel Filament, pengelolaan master, audit, dan persiapan rilis.

## 2. Cakupan fitur

- Panel Filament hanya untuk ADMIN/SUPER_ADMIN sesuai kebijakan produk.
- Antrean verifikasi recruiter, approval/rejection, dan audit pengambil keputusan.
- Moderasi lowongan yang melanggar ketentuan dengan status WITHDRAWN dan `withdrawn_by=ADMIN`.
- Pengelolaan master kategori/skill dan kontrol izin granular via Filament Shield / Spatie Permission.
- Monitoring error, audit aktivitas penting, dan checklist keamanan menjelang deployment.

## 3. Struktur data dan relasi

- `users.role` membedakan jenis akun utama.
- Spatie `roles`, `permissions`, dan pivot izin untuk hak akses panel granular.
- `recruiter_profiles.verification_status`, `decided_by`, `decided_at`.
- `pekerjaan.status` dan `withdrawn_by` untuk moderasi.
- Tabel activity log plugin untuk pencatatan tindakan sensitif.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| FILAMENT | /admin (bergantung konfigurasi panel) | Dashboard admin yang terotorisasi |
| PATCH | /api/admin/recruiters/{id}/verification | Opsional API verifikasi |
| POST | /api/admin/pekerjaan/{id}/withdraw | Opsional API moderasi |
| FILAMENT | Resources Categories / Skills | Kelola master data |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- `canAccessPanel()` pada User harus membatasi admin sesuai panel; jangan mengembalikan `true` tanpa pemeriksaan.
- Role `ADMIN` dan `SUPER_ADMIN` hanya diberikan lewat proses internal tepercaya, bukan registrasi publik.
- Walau dapat membuka panel, setiap action/resource harus tetap dilindungi Policy/permission Spatie/Shield agar tidak terjadi privilege escalation.
- Perubahan verifikasi dan withdrawal harus terekam dengan aktor, timestamp, dan alasan (jika alasan belum ada dalam skema, tambahkan field/log yang disepakati).
- Admin tidak boleh melihat CV atau lampiran kandidat tanpa kebutuhan tugas yang sah; terapkan least privilege.
- Seluruh endpoint tes, akun pengujian admin, dan log token harus dibersihkan sebelum rilis.
- Prosedur migrasi produksi harus non-destruktif (`migrate`, bukan `migrate:fresh`) dan rahasia dari `.env` tidak masuk Git.

## 6. Langkah implementasi

1. Audit provider Filament dan metode `canAccessPanel` pada User, lalu batasi role panel.
2. Konfigurasikan permission dan Policy di resource verifikasi, perusahaan, pekerjaan, kategori, serta skill.
3. Bangun layar antrean moderasi dan transaksi untuk status perubahan.
4. Catat perubahan penting pada activity log tanpa merekam password/token.
5. Jalankan tes role negatif (Applicant/Recruiter dilarang masuk panel) dan uji masing-masing permission admin.
6. Siapkan checklist rilis: backup, HTTPS, queue, storage privat, log, error monitoring, dan rollback.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Applicant/Recruiter ke panel | Ditolak. |
| ADMIN tanpa permission tertentu | Aksi terlarang 403 atau tombol tersembunyi + backend terlindungi. |
| SUPER_ADMIN aksi sesuai kebijakan | Diizinkan dan terekam audit. |
| Moderasi lowongan | Status WITHDRAWN dan withdrawn_by ADMIN. |
| Verifikasi recruiter | decided_by/decided_at benar. |
| Deployment migration | Tanpa `migrate:fresh`, data existing tetap ada. |

## 8. Definition of Done

- [ ] Akses panel dan seluruh resource dilindungi Policy.
- [ ] Verifikasi dan moderasi terdokumentasi lewat audit log.
- [ ] Uji penolakan akses silang dan privilege escalation lulus.
- [ ] Checklist keamanan dan rilis telah diperiksa.

## 9. Integrasi dan catatan pengerjaan

Status admin module adalah rencana. Percakapan memperlihatkan model User sebelumnya memiliki `canAccessPanel()` yang selalu `true`, sehingga pembatasan panel harus menjadi prioritas sebelum aplikasi dipublikasikan.

**Ketergantungan:** Membutuhkan fondasi database dan autentikasi; selaraskan implementasi dengan modul terkait.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
