# Modul 07: Job Catalog

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Direncanakan  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Menyediakan daftar lowongan publik dengan pencarian dan filter yang akurat tanpa membocorkan draft atau lowongan yang ditarik.

## 2. Cakupan fitur

- Daftar lowongan aktif dengan pagination dan urutan terbaru.
- Detail lowongan lengkap, perusahaan, kategori, dan skill wajib.
- Filter berdasarkan keyword, kategori, lokasi, tipe pekerjaan, dan level pengalaman.
- Menampilkan batas akhir pendaftaran dan ketersediaan lowongan untuk proses melamar.

## 3. Struktur data dan relasi

- `pekerjaan`: hanya record status `PUBLISHED` dan deadline belum berakhir yang dianggap aktif.
- `categories`, `company_profiles`, `recruiter_profiles`: informasi kategori dan perusahaan.
- `job_required_skills` dan `skills`: daftar kebutuhan skill yang dapat dipakai untuk filter.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| GET | /api/pekerjaan | Katalog publik dengan query filter |
| GET | /api/pekerjaan/{id} | Detail lowongan publik |
| GET | /api/categories | Pilihan filter kategori aktif |
| GET | /api/skills | Pilihan filter skill aktif |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- Tidak mengembalikan DRAFT/WITHDRAWN pada endpoint publik. Pekerjaan dengan deadline lampau tidak dapat dilamar.
- Keyword dicocokkan ke field relevan (`title`, mungkin `description`), dengan batas panjang untuk mencegah query berlebihan.
- Pagination memiliki maksimum `per_page` agar satu request tidak menarik seluruh data.
- Detail pekerjaan hanya mengembalikan field perusahaan yang boleh dipublikasikan, bukan email pribadi recruiter atau data verifikasi admin.
- Filter berdasarkan skill harus bergabung ke pivot `job_required_skills` secara eksplisit dan hindari N+1 menggunakan eager loading.
- Standarkan pilihan `job_type`/`experience_level` di lapisan validasi karena skema saat ini berupa string bebas.

## 6. Langkah implementasi

1. Buat query scope `publishedAndOpen()` pada model/repository lowongan.
2. Bangun endpoint index yang mendukung parameter `q`, `category_id`, `location`, `job_type`, `experience_level`, dan `page`.
3. Gunakan paginator standar Laravel dan eager load relasi untuk list serta detail.
4. Buat resource transformer agar payload publik stabil dan informasi sensitif tidak keluar.
5. Uji perubahan status publish/withdraw dari Modul 6 terhadap hasil katalog.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Draft dan withdrawn | Tidak muncul dalam daftar atau detail publik. |
| PUBLISHED deadline aktif | Tampil di katalog. |
| Filter kategori/skill | Hanya lowongan relevan. |
| Pagination besar | Dibatasi nilai maksimum. |
| Detail pekerjaan | Tidak ada field sensitif recruiter/admin. |

## 8. Definition of Done

- [ ] Endpoint daftar dan detail siap dikonsumsi FE.
- [ ] Filter/search/pagination diuji.
- [ ] Query katalog aman dan efisien.
- [ ] Kebijakan visibilitas sesuai status dan deadline.

## 9. Integrasi dan catatan pengerjaan

Pencarian lanjutan atau rekomendasi personal dapat ditambahkan nanti; jangan dicampurkan dengan formula matching Modul 9 tanpa kebutuhan yang jelas.

**Ketergantungan:** Membutuhkan fondasi database dan autentikasi; selaraskan implementasi dengan modul terkait.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
