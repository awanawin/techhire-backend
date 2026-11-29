# Modul 03: Applicant Management

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Dalam pengerjaan  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Menyiapkan profil pelamar, portofolio, pengelolaan skill, dan CV privat melalui REST API yang hanya bisa diakses pemilik akun.

## 2. Cakupan fitur

- Melihat dan mengubah `full_name`, `phone`, `bio`, dan `location` milik Applicant.
- Menyimpan URL portfolio yang divalidasi dan dapat diperbarui.
- Mengunggah, melihat informasi, mengunduh, mengganti, serta menghapus CV dari disk privat.
- Melihat, menambahkan, dan menghapus skill dari master `skills` yang aktif.

## 3. Struktur data dan relasi

- `applicant_profiles`: `user_id`, `full_name`, `phone`, `bio`, `location`, `cv_file_path`, `portfolio_url`.
- `applicant_skills`: `applicant_id`, `skill_id`, unique untuk mencegah duplikasi.
- `skills`: master skill dengan `is_active`, dikelola Modul 4.
- `users`: `role = APPLICANT`; identitas selalu diambil dari token, bukan `user_id` input.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| GET | /api/applicant/profile | Profil milik token saat ini |
| PUT | /api/applicant/profile | Perbarui data profil |
| GET | /api/applicant/cv | Metadata ketersediaan CV |
| POST | /api/applicant/cv | Upload/ganti CV multipart |
| GET | /api/applicant/cv/download | Download CV privat |
| DELETE | /api/applicant/cv | Hapus CV |
| GET | /api/applicant/portfolio | Lihat URL portfolio |
| PUT | /api/applicant/portfolio | Update URL portfolio |
| GET | /api/applicant/skills | Daftar skill user |
| POST | /api/applicant/skills | Tambah skill aktif |
| DELETE | /api/applicant/skills/{id} | Hapus relasi skill |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- Semua endpoint wajib `auth:sanctum` + `role:APPLICANT`. Akses profil menggunakan `$request->user()->applicantProfile()`.
- Validasi nama maksimal 255 karakter, telepon 30, bio 5000, lokasi 255; hanya field profil di-whitelist.
- Upload CV dibatasi PDF/DOC/DOCX dengan batas 5 MB, pemeriksaan MIME yang sesuai, dan nama file server-generated.
- Gunakan disk privat Laravel seperti `Storage::disk("local")`; jangan simpan CV pada `public/storage` atau memberikan direct URL ke path.
- Saat mengganti CV, simpan file baru dan perbarui database lebih dulu; setelah berhasil barulah hapus file lama. Jika update database gagal, hapus file baru untuk menghindari file yatim.
- Skill hanya boleh diambil dari master yang aktif dan tidak boleh terduplikasi pada satu pelamar. Portfolio wajib URL valid.
- File CV pada profil tidak sama dengan file lampiran lamaran (`application_files`); jangan menyamakan kepemilikannya.

## 6. Langkah implementasi

1. Buat controller `ApplicantProfileController`, `ApplicantCvController`, `ApplicantPortfolioController`, dan `ApplicantSkillController` (bukan model baru).
2. Daftarkan seluruh route di `routes/api.php` dan hapus route testing role yang sementara.
3. Gunakan relasi model `ApplicantProfile` dengan `skills` untuk menambah atau melepas skill.
4. Implementasikan download streaming melalui controller dengan kontrol kepemilikan.
5. Tulis test penggantian file serta kegagalan upload; pastikan database dan storage tetap konsisten.
6. Uji endpoint via HTTPS lokal. Gunakan role Recruiter untuk membuktikan 403.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| GET dan PUT profil | 200; hanya profil pemilik token berubah. |
| Upload CV valid | 201; file tersimpan pada storage privat. |
| Upload melebihi 5 MB / tipe salah | 422; tidak membuat file maupun mengubah path. |
| Download tanpa token | 401; konten file tidak bocor. |
| Tambah skill aktif dua kali | Tidak membuat dua baris pivot. |
| Recruiter akses endpoint Applicant | 403; data tidak terbaca. |
| Hapus CV lalu download | Hapus berhasil; permintaan download berikutnya 404. |

## 8. Definition of Done

- [ ] Semua route Applicant terdaftar dan diuji.
- [ ] Penyimpanan CV privat, pergantian file, dan penghapusan konsisten.
- [ ] Skill dapat ditambah/hapus tanpa duplikasi.
- [ ] Pengujian 401/403 dan validasi upload lulus.

## 9. Integrasi dan catatan pengerjaan

Model dan migration ApplicantProfile, ApplicantSkill, dan Skill sudah tersedia. Dari percakapan, controller Applicant sedang dibuat; keberhasilan endpoint Tahap 3 belum ditunjukkan. `ApplicationFile` adalah lampiran lamaran pada Modul 8, bukan file CV profil.

**Ketergantungan:** Membutuhkan fondasi database dan autentikasi; selaraskan implementasi dengan modul terkait.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
