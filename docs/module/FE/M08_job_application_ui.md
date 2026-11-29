# M08 | Frontend - Job Application UI

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 3 (Minggu 8-9)  
**Acuan BE:** M08 Job Application  
**BRD P0:** BR-LAM-01, BR-LAM-02, BR-LAM-03, BR-LAM-04, BR-SKM-02, NFR-SEC-01, NFR-SEC-02, NFR-USA-01  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Menyediakan form pengiriman lamaran yang aman, satu kali per Pelamar per lowongan, dengan CV salinan khusus lamaran dan riwayat status hanya miliknya.

## 2. Cakupan fitur Frontend

- Form lamaran dari detail lowongan terbuka: CV wajib PDF/DOCX <= 5 MB; surat pengantar dan tautan portofolio opsional.
- Jika sudah ada CV profil, gunakan sebagai pilihan awal/form prefill tetapi BE menyimpan salinan CV lamaran tersendiri.
- Tombol kirim menampilkan loading dan anti-double-submit; duplikasi tetap dijaga unique constraint BE.
- Riwayat lamaran berisi pekerjaan, tanggal kirim, status dan skor tersimpan; detail hanya untuk pemilik.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| `/lowongan/{id}/lamar` | Pelamar | Form submit dengan CV wajib dan preview berkas. |
| `/pelamar/lamaran` | Pelamar | Riwayat lamaran beserta filter/status sederhana. |
| `/pelamar/lamaran/{id}` | Pelamar pemilik | Detail, skor snapshot, CV download privat, status saat ini. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `app/Livewire/Applicant/ApplicationForm.php` (`WithFileUploads`)
- `app/Livewire/Applicant/ApplicationHistory.php`
- `app/Livewire/Applicant/ApplicationDetail.php`
- `resources/views/livewire/applicant/application-*.blade.php`
- `resources/views/components/ui/cv-source-picker.blade.php`

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Saat halaman dibuka, BE verifikasi user Pelamar dan lowongan terbuka; tampilkan ringkasan pekerjaan dan status CV profil.
2. Buat pilihan “Gunakan CV profil” atau “Unggah CV baru”; keduanya wajib menghasilkan snapshot file khusus lamaran pada submit.
3. Validasi ekstensi/MIME PDF atau DOCX dan ukuran maksimal 5 MB, dengan pesan Bahasa Indonesia per field.
4. Jadikan submit sebagai satu operasi atomik BE: buat lamaran, salin CV, simpan skor snapshot M09 dan event notifikasi M12.
5. Setelah sukses, tampilkan satu halaman/alert konfirmasi dan tautan ke riwayat. Nonaktifkan submit selama request berjalan.
6. Jika BE mengembalikan duplicate application atau deadline sudah lewat, tampilkan pesan jelas; jangan otomatis mencoba ulang.
7. Pada riwayat, tampilkan hanya data dari user login; unduh CV lewat route terotorisasi, bukan URL langsung disk.

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Kirim lamaran | `POST /api/applicant/applications` | BE menerima CV baru atau referensi CV profil dan membuat salinan privat; sepakati field multipart. |
| Riwayat | `GET /api/applicant/applications` | Data milik Pelamar, skor snapshot dan status terbaru. |
| Detail | `GET /api/applicant/applications/{id}` | BE menolak cross-user. |
| Download CV | Endpoint milik BE M08 dengan Policy | Tidak boleh pakai `Storage::url` untuk file privat. |
| Skor | `MatchingService` BE M09 saat submit | FE hanya menampilkan nilai snapshot yang disimpan. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- CV lamaran wajib format PDF/DOCX dan maksimum 5 MB.
- Satu Pelamar satu lamaran per lowongan (termasuk double-click/race).
- Draft, Withdrawn, dan Expired tidak dapat menerima lamaran baru.
- Perubahan CV profil setelah submit tidak mengubah CV lamaran lama.
- Admin/Super Admin, pelamar lain, recruiter lain, Guest tidak membaca detail atau CV.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Kirim CV PDF 4 MB | Berhasil, riwayat bertambah satu. |
| Upload TXT / DOCX 6 MB | Ditolak dengan alasan format/ukuran. |
| Pilih CV profil lalu submit | CV disalin sebagai berkas lamaran tersendiri. |
| Klik submit dua kali | Tetap hanya satu lamaran. |
| Lowongan ditarik/kedaluwarsa saat form dibuka | Submit ditolak, tampilkan error status. |
| Ganti CV profil setelah submit | Unduhan CV lamaran lama tidak berubah. |
| Pelamar lain mengakses detail dan CV | 403/404 tanpa kebocoran file. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Form CV wajib dan pilihan sumber jelas
- [ ] Submit idempotent dari sisi pengalaman pengguna, unique di BE
- [ ] Riwayat dan detail khusus pemilik
- [ ] CV terpisah dan privat
- [ ] Error server dan edge cases teruji

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

M03 profil/CV, M07 katalog, BE M08, dan M09 skor; notifikasi M12 dipicu dari service BE saat submit.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M08 Job Application dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
