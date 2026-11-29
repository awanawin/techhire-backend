# Modul 01: Database & Migration

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Selesai pada pengujian migrasi  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Menyusun fondasi database TechHire: akun, profil, kategori dan skill, lowongan, lamaran, dokumen, wawancara, notifikasi, dan tabel pendukung framework.

## 2. Cakupan fitur

- Pastikan `users` memiliki `role` enum APPLICANT, RECRUITER, ADMIN, SUPER_ADMIN dan kolom autentikasi bawaan Laravel.
- Sediakan tabel domain: `applicant_profiles`, `recruiter_profiles`, `company_profiles`, `categories`, `skills`, `applicant_skills`, `pekerjaan`, `job_required_skills`, `applications`, `application_files`, `interview_invitations`, dan `notifications`.
- Pertahankan `jobs` bawaan Laravel untuk queue; tabel lowongan kerja bisnis tetap bernama `pekerjaan`.
- Pertahankan migrasi plugin Spatie Permission, activity log, serta `personal_access_tokens` dari Sanctum.

## 3. Struktur data dan relasi

- `users` 1:1 `applicant_profiles` atau `recruiter_profiles`, bergantung jenis akun.
- `recruiter_profiles` 1:1 `company_profiles` dan 1:N `pekerjaan`.
- `applicant_profiles` N:M `skills` lewat `applicant_skills`.
- `pekerjaan` N:M `skills` lewat `job_required_skills` dan 1:N `applications`.
- `applications` 1:N `application_files` serta 1:N `interview_invitations`.
- `notifications` memiliki `user_id` ke `users` sebagai notifikasi internal aplikasi.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| CLI | dca migrate:status | Status seluruh migrasi |
| CLI | dca migrate | Menjalankan migrasi tertunda |
| CLI | dca route:list --path=api | Memastikan routing API setelah migrasi Sanctum |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- Urutan dependensi wajib: `users` lalu kategori/skill/profil, tabel pivot, `pekerjaan`, `applications`, kemudian tabel turunannya. File sebenarnya bernama `create_pekerjaans_table.php`, tetapi `Schema::create()` harus membuat tabel `pekerjaan`.
- Kolom `job_id` pada aplikasi dan skill wajib mengarah ke `pekerjaan.id`, bukan ke tabel queue `jobs`.
- Unique constraint: satu profil per user, kombinasi skill pelamar, kombinasi skill lowongan, dan kombinasi `(job_id, applicant_id)` pada lamaran.
- Foreign key gunakan `cascade`, `restrict`, atau `set null` sesuai dampak bisnis; jangan menyamakan semuanya menjadi cascade.
- `migrate:fresh` menghapus semua tabel dan data; hanya digunakan pada database pengembangan yang aman untuk di-reset.

## 6. Langkah implementasi

1. Periksa file migration di `src/database/migrations`, urutkan timestamp agar tabel yang dirujuk muncul lebih awal.
2. Periksa nama tabel eksplisit pada model `Pekerjaan`: `protected $table = "pekerjaan";`.
3. Jalankan `dca migrate:status` dan pastikan seluruh migrasi berstatus `Ran`.
4. Cek constraint melalui MariaDB `SHOW CREATE TABLE`, terutama `applications` dan `job_required_skills`.
5. Simpan perubahan dalam Git dan gunakan migration baru untuk perubahan skema setelah database mulai berisi data.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Pemeriksaan migrasi | Seluruh migrasi utama dan Sanctum berstatus Ran. |
| Referensi foreign key | `job_id` pada tabel bisnis mengarah ke `pekerjaan`. |
| Duplikasi relasi skill | Penyisipan kombinasi pivot yang sama ditolak database. |
| Data existing | Perintah `migrate` biasa tidak menghapus data. |

## 8. Definition of Done

- [ ] Seluruh tabel domain tersedia dan migrasi sukses.
- [ ] Index, foreign key, dan unique constraint terpasang.
- [ ] Tidak ada benturan tabel `jobs` queue vs `pekerjaan`.
- [ ] Instruksi recovery migrasi terdokumentasi tanpa mengandalkan `migrate:fresh` di produksi.

## 9. Integrasi dan catatan pengerjaan

Menurut keluaran `migrate:status` dalam percakapan, seluruh migration TechHire dan `personal_access_tokens` sudah `Ran`. Dokumen ini tidak menyatakan bahwa semua skenario integrasi database telah diaudit langsung.

**Ketergantungan:** Fondasi awal untuk semua modul berikutnya.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
