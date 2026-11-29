# Modul 05: Recruiter Management

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Direncanakan  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Mengelola profil recruiter, perusahaan yang diwakili, dan proses verifikasi sehingga lowongan publik hanya diterbitkan oleh recruiter yang sah.

## 2. Cakupan fitur

- Pembuatan profil Recruiter otomatis setelah register; status awal `PENDING`.
- Melihat dan memperbarui profil perusahaan sendiri: nama, deskripsi, situs, lokasi.
- Pemeriksaan dan keputusan verifikasi oleh Admin/Super Admin.
- Membatasi publikasi lowongan jika recruiter belum berstatus `VERIFIED`.

## 3. Struktur data dan relasi

- `recruiter_profiles`: `user_id` unik, `verification_status`, `decided_by`, `decided_at`.
- `company_profiles`: `recruiter_id` unik, `company_name`, `description`, `website`, `location`.
- `pekerjaan`: `recruiter_id` untuk kepemilikan lowongan dan pemeriksaan otorisasi.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| GET | /api/recruiter/profile | Recruiter; lihat status verifikasi |
| PUT | /api/recruiter/company | Recruiter; ubah profil perusahaan |
| GET | /api/recruiter/company | Recruiter; detail perusahaan |
| PATCH | /api/admin/recruiters/{id}/verification | Admin; putuskan verifikasi (rencana) |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- Status verifikasi hanya `PENDING`, `VERIFIED`, atau `REJECTED`; tidak boleh diperbarui sendiri oleh Recruiter.
- Admin yang memberi keputusan dicatat pada `decided_by` dan waktu pada `decided_at`.
- Satu recruiter memiliki satu profil perusahaan sesuai unique constraint. Apabila kebutuhan multi-perusahaan muncul, diperlukan desain ulang relasi.
- Perubahan profil perusahaan tidak otomatis mengubah status menjadi VERIFIED; tetapkan kebijakan reverifikasi untuk data sensitif.
- Hanya profil Recruiter miliknya sendiri yang boleh dibaca/diubah dari endpoint recruiter; role Applicant ditolak.
- Admin/Super Admin tidak dibuat lewat endpoint register publik.

## 6. Langkah implementasi

1. Buat endpoint profil Recruiter yang diambil berdasarkan token dan hubungan model, bukan ID request.
2. Implementasikan create-or-update company profile yang tetap menghormati `recruiter_id` unik.
3. Buat halaman antrean verifikasi di Filament dan Policy untuk pengambil keputusan.
4. Implementasikan transaksi untuk perubahan status beserta metadata keputusannya.
5. Hubungkan guard verifikasi ini ke aksi `publish` pada Modul 6.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Register Recruiter | Profil dengan status PENDING otomatis dibuat. |
| Recruiter mengubah status sendiri | Input diabaikan atau ditolak 403/422. |
| Admin menyetujui | Status VERIFIED, decided_by dan decided_at terisi. |
| Recruiter akses perusahaan lain | 403 atau 404 tanpa data bocor. |
| Belum terverifikasi mencoba publish | Ditolak sesuai aturan bisnis. |

## 8. Definition of Done

- [ ] Profil perusahaan dapat dibaca dan diedit pemilik.
- [ ] Proses keputusan verifikasi terotorisasi dan diaudit.
- [ ] Recruiter belum VERIFIED tidak dapat mempublikasikan pekerjaan.
- [ ] Tes kepemilikan sumber daya lulus.

## 9. Integrasi dan catatan pengerjaan

Struktur saat ini belum memiliki dokumen verifikasi perusahaan khusus. Bila diperlukan unggahan legalitas, desain tabel file dan kebijakan retensinya terlebih dahulu.

**Ketergantungan:** Membutuhkan fondasi database dan autentikasi; selaraskan implementasi dengan modul terkait.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
