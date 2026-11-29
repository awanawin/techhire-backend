# Modul 04: Master Data

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Direncanakan  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Menyediakan sumber referensi kategori pekerjaan dan skill yang konsisten untuk profil, lowongan, filter, dan matching.

## 2. Cakupan fitur

- Daftar kategori dan skill aktif untuk pilihan di antarmuka Applicant/Recruiter.
- CRUD master data oleh Admin/Super Admin melalui Filament atau API terlindungi.
- Pencarian, pagination, aktivasi/nonaktivasi, dan validasi nama agar tidak duplikat.
- Perlindungan referensi agar skill/kategori yang sudah dipakai tidak dihapus sembarangan.

## 3. Struktur data dan relasi

- `categories`: `id`, `name` unik, `is_active`, timestamps; diacu `pekerjaan.category_id`.
- `skills`: `id`, `name` unik, `is_active`, timestamps; diacu pivot `applicant_skills` dan `job_required_skills`.
- Relasi pivot menggunakan `restrictOnDelete` untuk menjaga integritas histori skill.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| GET | /api/categories | Publik; hanya kategori aktif |
| GET | /api/skills?search= | Publik; hanya skill aktif |
| POST | /api/admin/categories | Admin; tambah kategori (rencana) |
| PATCH | /api/admin/categories/{id} | Admin; ubah/aktifkan kategori |
| POST | /api/admin/skills | Admin; tambah skill (rencana) |
| PATCH | /api/admin/skills/{id} | Admin; ubah/aktifkan skill |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- Nama wajib di-trim, tidak boleh kosong, panjang maksimal 255, dan unik. Pertimbangkan perbandingan tanpa membedakan huruf besar/kecil.
- API publik hanya mengembalikan item aktif; hanya admin berwenang melihat yang nonaktif.
- Nonaktif tidak sama dengan menghapus: skill historis tetap berada pada pivot lama tetapi tidak dapat dipilih untuk relasi baru.
- Penghapusan master yang telah digunakan harus ditolak atau diarahkan menjadi nonaktif.
- Perubahan nama master harus terlihat konsisten pada tampilan tanpa merusak relasi berbasis ID.
- Daftarkan seeder hanya untuk data awal yang disepakati dan buat seeder idempotent, bukan duplikasi per run.

## 6. Langkah implementasi

1. Buat controller baca master publik, resource Filament untuk admin, dan Policy/permission masing-masing.
2. Terapkan validator uniqueness serta pagination dan pencarian dengan indeks database yang sudah ada.
3. Sediakan seed data awal kategori IT dan skill umum dengan `updateOrCreate` atau `firstOrCreate`.
4. Hubungkan pilihan skill Applicant (Modul 3) dan kebutuhan skill lowongan (Modul 6).
5. Uji deaktivasi skill lalu cek bahwa API publik menyembunyikannya tanpa menghapus relasi sebelumnya.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Daftar kategori/skill | Hanya nilai is_active=true ditampilkan publik. |
| Tambah nama duplikat | 422 dan tidak membuat baris kedua. |
| Nonaktifkan skill yang dipakai | Riwayat relasi tetap utuh; pilihan baru menolak. |
| Applicant mencoba CRUD master | 403. |
| Pencarian skill | Hasil relevan dan dapat dipaginasi. |

## 8. Definition of Done

- [ ] CRUD master dengan permission teruji.
- [ ] API daftar aktif siap dipakai form Applicant/Recruiter.
- [ ] Seeder awal aman dijalankan ulang.
- [ ] Tidak ada relasi yang rusak ketika master dinonaktifkan.

## 9. Integrasi dan catatan pengerjaan

Nama endpoint admin di sini adalah rancangan. Jika manajemen master hanya memakai Filament, tidak wajib menyediakan endpoint tulis API yang setara.

**Ketergantungan:** Membutuhkan fondasi database dan autentikasi; selaraskan implementasi dengan modul terkait.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
