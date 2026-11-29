# Modul 06: Job Management

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Direncanakan  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Membuat dan mengelola lowongan `pekerjaan` dari draft hingga publish atau withdrawal, termasuk kategori dan skill yang dibutuhkan.

## 2. Cakupan fitur

- CRUD draft lowongan oleh recruiter pemilik.
- Mengisi judul, deskripsi, persyaratan, tanggung jawab, rentang gaji, lokasi, tipe kerja, level pengalaman, dan deadline.
- Menambahkan skill wajib melalui `job_required_skills`.
- Publish hanya setelah data lengkap dan recruiter terverifikasi; dukung withdrawal recruiter atau admin.

## 3. Struktur data dan relasi

- `pekerjaan`: `recruiter_id`, `status` (DRAFT/PUBLISHED/WITHDRAWN), `withdrawn_by`, `title`, `category_id`, dan informasi pekerjaan.
- `job_required_skills`: `job_id` menuju `pekerjaan`, `skill_id` menuju `skills`.
- `categories` dan `skills`: hanya entri aktif bisa dipilih pada data baru.
- `recruiter_profiles.verification_status`: prasyarat publish.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| GET | /api/recruiter/pekerjaan | Daftar lowongan milik recruiter |
| POST | /api/recruiter/pekerjaan | Buat draft |
| PUT | /api/recruiter/pekerjaan/{id} | Ubah draft |
| POST | /api/recruiter/pekerjaan/{id}/publish | Publish setelah validasi |
| POST | /api/recruiter/pekerjaan/{id}/withdraw | Tarik publikasi |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- Recruiter hanya dapat mengubah lowongan sendiri. Gunakan query scoped ke `recruiter_id`, bukan sekadar mencocokkan role.
- Untuk publish, judul, kategori, deskripsi, deadline, serta skill wajib harus memenuhi kebijakan kelengkapan yang disepakati.
- Rentang gaji harus masuk akal (`salary_min` tidak melebihi `salary_max` jika keduanya ada); deadline publish harus belum terlewati.
- Transisi status sah: DRAFT menuju PUBLISHED; PUBLISHED menuju WITHDRAWN. Re-publish memerlukan kebijakan eksplisit.
- Saat withdrawn, catat `withdrawn_by` sebagai RECRUITER atau ADMIN. Data lamaran historis tidak ikut terhapus.
- Jangan gunakan `jobs` milik queue Laravel sebagai nama tabel lowongan.

## 6. Langkah implementasi

1. Buat `PekerjaanController` untuk operasi recruiter dan Policy kepemilikan.
2. Simpan draft dengan validasi berbeda dari validasi publish: draft bisa belum lengkap.
3. Gunakan relasi `requiredSkills()->sync()` di dalam transaksi dan validasi skill aktif.
4. Implementasikan service publish yang memeriksa status verifikasi dan kelengkapan.
5. Kaitkan withdrawal dengan aturan katalog Modul 7, aplikasi Modul 8, dan audit admin Modul 13.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Buat draft belum lengkap | Berhasil sebagai DRAFT. |
| Publish oleh Recruiter PENDING | 403 atau 422 sesuai kebijakan; tetap DRAFT. |
| Publish deadline lampau | 422. |
| Gaji minimum melebihi maksimum | 422. |
| Recruiter A mengubah lowongan B | 403 atau 404. |
| Withdraw lowongan | Status WITHDRAWN, pencetus tercatat. |

## 8. Definition of Done

- [ ] Pembuatan, edit, publish, withdraw berjalan dengan Policy.
- [ ] Skill wajib tersimpan pada pivot yang benar.
- [ ] Validasi gaji, deadline, kategori, dan status teruji.
- [ ] Lowongan nonpublik tidak muncul di katalog.

## 9. Integrasi dan catatan pengerjaan

Nama file migration hasil scaffold adalah `create_pekerjaans_table.php`, tetapi tabel bisnis tetap `pekerjaan`. Status dibuat sebagai string enum pada migration yang sudah ada.

**Ketergantungan:** Membutuhkan fondasi database dan autentikasi; selaraskan implementasi dengan modul terkait.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
