# Modul 10: Screening & Selection

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Direncanakan  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Membantu recruiter meninjau pelamar pada lowongan miliknya, mengurutkan berdasarkan hasil matching, dan mengubah status seleksi secara terkontrol.

## 2. Cakupan fitur

- Daftar aplikasi per lowongan recruiter dengan filter status dan pagination.
- Ranking berdasarkan `match_score` serta ringkasan matched/missing skill.
- Melihat data kandidat dan lampiran yang memang menjadi hak recruiter pemilik lowongan.
- Perubahan status lamaran: PENDING, REVIEWED, SHORTLISTED, ACCEPTED, REJECTED.

## 3. Struktur data dan relasi

- `applications`: status, skor, snapshot, dan waktu submit.
- `pekerjaan`: `recruiter_id` untuk mengunci akses ke satu organisasi/perwakilan.
- `applicant_profiles`/`application_files`: informasi kandidat dan dokumen lamaran.
- `interview_invitations`: untuk alur kandidat yang masuk shortlist ke Modul 11.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| GET | /api/recruiter/pekerjaan/{id}/applications | Daftar lamaran lowongan sendiri |
| GET | /api/recruiter/applications/{id} | Detail kandidat dan snapshot |
| PATCH | /api/recruiter/applications/{id}/status | Perbarui status seleksi |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- Recruiter wajib memiliki lowongan terkait; filter kepemilikan harus berada di query/policy untuk setiap request.
- Urutan default: `match_score` menurun, `submitted_at` menaik, `id` menaik; hasil stabil ketika skor sama.
- Perubahan status harus mengikuti state machine yang disetujui; contoh PENDING → REVIEWED → SHORTLISTED → ACCEPTED/REJECTED. Kebijakan lompatan status perlu ditetapkan eksplisit.
- `match_score` hanya bahan pertimbangan, bukan pemicu otomatis status ACCEPTED/REJECTED.
- Kandidat tidak boleh mengganti status lamaran sendiri; validasi field yang boleh diubah hanya `status`.
- Ketika status berubah, catat aktor dan audit log; kirim notifikasi melalui Modul 12 bila siap.

## 6. Langkah implementasi

1. Buat endpoint daftar dengan relationship eager loading dan scope pemilik lowongan.
2. Buat Policy dan service transisi status terpusat.
3. Sort data secara terindeks dan tampilkan penjelasan skor dari snapshot Modul 9.
4. Integrasikan notifikasi status dan undangan wawancara sesuai proses rekrutmen.
5. Uji transaksi bersamaan serta akses silang recruiter.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Recruiter pemilik membuka daftar | 200 dengan ranking stabil. |
| Recruiter lain membuka daftar | 403 atau 404. |
| Input status tidak dikenali | 422. |
| Applicant mengubah status | 403. |
| Skor rendah | Tidak ditolak otomatis. |
| Dua status update bersamaan | Hasil akhir konsisten dan tercatat. |

## 8. Definition of Done

- [ ] Daftar, detail, status, dan ranking teruji.
- [ ] Akses lintas recruiter diblokir.
- [ ] Workflow status dan audit terkunci.
- [ ] Integrasi notifikasi dapat diuji tanpa duplikasi.

## 9. Integrasi dan catatan pengerjaan

Acceptance criteria perlu disepakati apakah ACCEPTED berarti diterima bekerja atau hanya lulus seleksi; enum database saat ini tidak membedakan keduanya.

**Ketergantungan:** Membutuhkan fondasi database dan autentikasi; selaraskan implementasi dengan modul terkait.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
