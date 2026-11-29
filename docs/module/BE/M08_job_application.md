# Modul 08: Job Application

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Direncanakan  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Memfasilitasi Applicant melamar lowongan yang masih dibuka, mengunggah dokumen lamaran privat, dan memantau status lamaran.

## 2. Cakupan fitur

- Pengiriman lamaran pada lowongan yang published dan belum lewat deadline.
- Menyimpan cover letter, portfolio URL opsional, waktu submit, serta status awal PENDING.
- Lampiran lamaran yang terhubung ke `application_files`, terpisah dari CV profil.
- Riwayat lamaran milik Applicant dan detail lamaran dengan kontrol akses pemilik.

## 3. Struktur data dan relasi

- `applications`: `job_id`, `applicant_id`, `status`, `match_score`, JSON `matched_skills`/`missing_skills`, `submitted_at`.
- `application_files`: `application_id`, `stored_path`, `original_name`, `mime`, `size_bytes`.
- Constraint unik `(job_id, applicant_id)` melarang duplikasi lamaran pada lowongan yang sama.
- `pekerjaan` dan `applicant_profiles`: menentukan validitas lowongan serta pemilik lamaran.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| POST | /api/applicant/applications | Kirim lamaran |
| GET | /api/applicant/applications | Riwayat milik Applicant |
| GET | /api/applicant/applications/{id} | Detail lamaran sendiri |
| POST | /api/applicant/applications/{id}/files | Upload lampiran privat (rencana) |
| GET | /api/applicant/applications/{id}/files/{fileId} | Download lampiran bila berhak |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- Pengirim harus ber-role APPLICANT; `applicant_id` diambil dari token, bukan dari body request.
- Lowongan harus PUBLISHED dan belum melewati deadline; status withdrawn menutup pendaftaran.
- Database unique constraint menangkal double-submit bahkan jika request masuk bersamaan.
- Simpan lampiran di storage privat dengan validasi ukuran/MIME, nama acak, dan endpoint download berizin.
- Data matching awal dihitung Modul 9 pada waktu submit dan disimpan sebagai snapshot; jangan percaya skor dari request pengguna.
- Status lamaran dimulai PENDING; schema saat ini tidak memiliki status WITHDRAWN/CANCELLED, jadi fitur batal melamar memerlukan keputusan desain dan mungkin migrasi.

## 6. Langkah implementasi

1. Buat service submission yang memvalidasi lowongan, profil, dan keunikan lamaran.
2. Hitung snapshot matching (Modul 9) dan tulis aplikasi dalam transaksi.
3. Implementasikan upload file privat setelah validasi; bersihkan file baru jika penyimpanan record gagal.
4. Buat endpoint list/detail yang hanya mengambil aplikasi pemilik token.
5. Tambahkan pengujian race condition duplikasi serta akses file oleh user lain.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Lamaran pada PUBLISHED aktif | 201; status PENDING dan submitted_at tersimpan. |
| Melamar dua kali | 409 atau 422, tidak ada duplikasi. |
| Melamar draft/expired | Ditolak. |
| Applicant lain membaca detail/file | 403 atau 404. |
| Upload file berbahaya/terlalu besar | 422; tidak tersimpan. |
| Skor dikirim dari client | Diabaikan; dihitung server. |

## 8. Definition of Done

- [ ] Proses melamar valid dan atomic.
- [ ] Lampiran privat serta aturan download berfungsi.
- [ ] Riwayat lamaran hanya menampilkan pemilik.
- [ ] Constraint anti-duplikasi teruji.

## 9. Integrasi dan catatan pengerjaan

`ApplicationFile` bukan `ApplicantCvController`: lampiran per lamaran dan CV profil adalah dua entitas dengan daur hidup berbeda.

**Ketergantungan:** Membutuhkan fondasi database dan autentikasi; selaraskan implementasi dengan modul terkait.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
