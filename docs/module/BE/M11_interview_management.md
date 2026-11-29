# Modul 11: Interview Management

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Direncanakan  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Menyediakan alur undangan wawancara untuk lamaran, pengaturan jadwal, dan konfirmasi atau penolakan kandidat.

## 2. Cakupan fitur

- Recruiter mengirim undangan wawancara terkait lamaran pada lowongan miliknya.
- Applicant melihat undangan dan merespons hadir/tolak.
- Menyimpan waktu wawancara, catatan, status undangan, dan waktu respons.
- Memicu notifikasi ketika undangan dibuat maupun direspons.

## 3. Struktur data dan relasi

- `interview_invitations`: `application_id`, `scheduled_at`, `note`, `status` SENT/CONFIRMED/DECLINED, `responded_at`.
- `applications` dan `pekerjaan`: untuk memastikan relasi pemilik, recruiter, dan kandidat.
- `notifications`: pembawa pesan undangan melalui Modul 12.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| POST | /api/recruiter/applications/{id}/interviews | Kirim undangan |
| GET | /api/applicant/interviews | Lihat undangan milik sendiri |
| PATCH | /api/applicant/interviews/{id}/response | Konfirmasi atau tolak |
| GET | /api/recruiter/interviews | Lihat undangan lowongan sendiri |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- Hanya recruiter pemilik lowongan yang boleh membuat undangan; hanya Applicant terkait yang boleh merespons.
- `scheduled_at` wajib tanggal/waktu masa depan dalam standar timezone yang disepakati. Simpan dalam UTC, tampilkan dalam timezone pengguna (misalnya Asia/Jakarta).
- Status awal `SENT`; respons sekali menjadi `CONFIRMED` atau `DECLINED` dan mengisi `responded_at`.
- Dilarang memberi respons untuk undangan milik orang lain atau mengubah undangan yang sudah ditutup tanpa alur reschedule.
- Skema sekarang belum memiliki kolom `meeting_url`, `location`, atau `interview_type`; bila field itu diperlukan, buat migration tambahan, jangan menganggap tersedia.
- Belum ada unique constraint per application sehingga undangan berulang mungkin terjadi; tetapkan kebijakan reschedule vs multiple-round interview.

## 6. Langkah implementasi

1. Implementasikan service pembuatan undangan yang memeriksa kepemilikan aplikasi dan jadwal.
2. Implementasikan endpoint daftar undangan sesuai role dan relasi.
3. Buat transisi respons dengan pengecekan status terkini dan transaksi.
4. Integrasikan pemberitahuan ke Modul 12; pertimbangkan queue untuk distribusi notifikasi eksternal.
5. Tulis uji timezone, undangan ganda, dan penolakan akses lintas user.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Recruiter mengundang kandidat sendiri | 201; status SENT. |
| Jadwal masa lalu | 422. |
| Applicant konfirmasi undangan sendiri | 200; CONFIRMED + responded_at terisi. |
| Applicant lain merespons | 403 atau 404. |
| Respons kedua pada undangan final | 409 atau 422 sesuai aturan. |
| Recruiter lain membaca undangan | 403 atau 404. |

## 8. Definition of Done

- [ ] Pembuatan undangan dan respons teruji.
- [ ] Waktu dan timezone ditangani konsisten.
- [ ] Perizinan recruiter/applicant diterapkan.
- [ ] Notifikasi undangan masuk satu kali per peristiwa.

## 9. Integrasi dan catatan pengerjaan

Field catatan `note` bisa digunakan untuk arahan wawancara sementara, tetapi data meeting link/lokasi yang terstruktur memerlukan pembaruan skema bila menjadi kebutuhan produk.

**Ketergantungan:** Membutuhkan fondasi database dan autentikasi; selaraskan implementasi dengan modul terkait.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
