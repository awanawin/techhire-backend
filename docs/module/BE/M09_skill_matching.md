# Modul 09: Skill Matching

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Direncanakan  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Menghitung kesesuaian skill Applicant terhadap kebutuhan skill lowongan dengan formula transparan dan menyimpan hasil saat lamaran dikirim.

## 2. Cakupan fitur

- Membandingkan ID skill Applicant dan kebutuhan skill `pekerjaan`.
- Menghasilkan skor integer 0–100, daftar skill yang cocok dan yang kurang.
- Menyimpan hasil sebagai snapshot pada record aplikasi untuk proses screening.
- Menyediakan informasi dasar untuk ranking; keputusan akhir tetap oleh recruiter.

## 3. Struktur data dan relasi

- `applicant_skills` memberi himpunan skill pelamar.
- `job_required_skills` memberi himpunan skill wajib lowongan.
- `applications.match_score`, `matched_skills`, `missing_skills` menyimpan snapshot saat submit.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| INTERNAL | MatchingService::calculate(applicant, pekerjaan) | Hitung snapshot secara server-side |
| POST | /api/applicant/applications | Menjalankan kalkulasi saat submit |
| GET | /api/recruiter/pekerjaan/{id}/applications | Menampilkan skor untuk screening |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- Formula MVP: `match_score = round((jumlah skill cocok / jumlah skill wajib) * 100)` bila daftar wajib tidak kosong.
- Contoh: kebutuhan `[Laravel, SQL, Git, Docker]` dan pelamar memiliki `[Laravel, Git, Python]`; cocok 2 dari 4, skor 50.
- Untuk lowongan tanpa skill wajib, jangan menampilkan 0 sebagai kegagalan kompetensi. Tetapkan keadaan "belum dinilai" dalam response; jika ingin menyimpan `null`, migration `match_score` saat ini perlu diubah.
- Hilangkan duplikasi ID sebelum menghitung; gunakan ID skill, bukan kemiripan nama teks.
- Simpan `matched_skills` dan `missing_skills` dalam format stabil (misalnya array ID skill) serta jelaskan formatnya pada response.
- Snapshot tidak otomatis berubah jika profil skill pelamar atau kebutuhan lowongan berubah setelah submit.
- Skor hanya indikator awal dan tidak boleh menyebabkan auto-reject atau klaim kualitas kandidat secara absolut.

## 6. Langkah implementasi

1. Buat kelas layanan `SkillMatchingService` yang bebas dari controller agar mudah diuji unit.
2. Ambil ID skill dengan query selektif dan gunakan operasi set intersection/difference.
3. Return DTO/array berisi score, matched_skill_ids, missing_skill_ids, dan status penilaian.
4. Panggil layanan dari submission Modul 8 dan simpan snapshot di aplikasi.
5. Gunakan data snapshot sebagai sumber urutan recruiter pada Modul 10, dengan metadata waktu submit sebagai tie-break.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Semua skill cocok | Skor 100 dan missing kosong. |
| Sebagian skill cocok | Hasil 0–100 sesuai formula dan rounding. |
| Tak ada skill cocok | Skor 0, missing seluruh kebutuhan. |
| Tak ada skill wajib | Ditandai belum dinilai, bukan kandidat gagal. |
| Skill berubah setelah melamar | Snapshot aplikasi lama tetap. |
| Input skor manipulatif | Tidak dapat mengubah hasil server. |

## 8. Definition of Done

- [ ] Formula dan contoh kasus didokumentasikan.
- [ ] Unit test edge-case termasuk pembagi nol lulus.
- [ ] Integrasi snapshot dengan submission bekerja.
- [ ] UI tidak menyajikan skor sebagai keputusan otomatis.

## 9. Integrasi dan catatan pengerjaan

Skema sekarang menyediakan hanya ID skill tanpa tingkat penguasaan; karena itu formula MVP berbasis cakupan kebutuhan, bukan proficiency, pengalaman, atau analisis CV otomatis.

**Ketergantungan:** Membutuhkan fondasi database dan autentikasi; selaraskan implementasi dengan modul terkait.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
