# M11 | Frontend - Interview Management UI

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 4 (Minggu 10)  
**Acuan BE:** M11 Interview Management  
**BRD P0:** BR-INV-01, BR-INV-02, BR-NOT-01, BR-NOT-02, RULE-10  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Menyediakan alur undangan wawancara yang terpisah dari status lamaran, dengan jadwal valid dan respons Confirmed/Declined.

## 2. Cakupan fitur Frontend

- Form undangan milik Recruiter untuk lamaran Shortlisted, dengan waktu masa depan dan lokasi fisik atau tautan meeting wajib minimal salah satu.
- Hanya satu undangan aktif per lamaran; tidak ada aksi edit/batal pada cakupan P0.
- Pelamar melihat undangan Sent dan memilih Konfirmasi atau Tolak; status lamaran tidak ikut berubah.
- Recruiter melihat respons wawancara dan menerima notifikasi yang relevan.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| `/recruiter/lamaran/{id}/wawancara` | Recruiter pemilik | Form kirim undangan untuk Shortlisted. |
| `/recruiter/wawancara` | Recruiter pemilik | Daftar undangan dan respons. |
| `/pelamar/wawancara` | Pelamar | Daftar undangan milik sendiri. |
| `/pelamar/wawancara/{id}` | Pelamar pemilik | Detail dan tombol Confirmed/Declined jika status Sent. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `app/Livewire/Recruiter/InterviewInviteForm.php`
- `app/Livewire/Recruiter/InterviewList.php`
- `app/Livewire/Applicant/InterviewInbox.php`
- `resources/views/livewire/recruiter/interview-*.blade.php`
- `resources/views/livewire/applicant/interview-*.blade.php`

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Tombol Buat Undangan hanya tampil dari detail lamaran Shortlisted milik Recruiter.
2. Form mewajibkan `scheduled_at` di masa depan dan minimal satu dari `physical_location` atau `meeting_url`; label jenis interview (luring/daring) bila ada mengikuti data BE.
3. Validasi `datetime-local` dikirim dengan zona Asia/Jakarta yang disepakati; tanggal browser hanya bantuan, server penentu resmi.
4. Jika sudah ada undangan aktif, UI menampilkan detail undangan dan tidak mengirim yang kedua; server tetap memeriksa concurrency.
5. Di inbox Pelamar, tampilkan waktu, lokasi/tautan, status `SENT`, `CONFIRMED`, `DECLINED`, dan tombol respons hanya untuk `SENT`.
6. Setelah Confirmed/Declined, refresh status undangan tanpa mengganti status lamaran dari Shortlisted ke Accepted otomatis.
7. Tampilkan pemberitahuan sukses dan tangani error saat status berubah dari perangkat/sesi lain.

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Kirim undangan | `POST /api/recruiter/applications/{id}/interviews` | Wajib future date dan salah satu lokasi/link, hanya Shortlisted. |
| Daftar recruiter | `GET /api/recruiter/interviews` | Hanya dari lowongan pemilik. |
| Inbox pelamar | `GET /api/applicant/interviews` | Hanya undangan sendiri. |
| Respons | `PATCH /api/applicant/interviews/{id}/response` | Hanya Sent -> Confirmed/Declined; tidak mengubah status lamaran. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- Undangan tanpa lokasi dan link harus ditolak.
- Waktu masa lalu harus ditolak; cek kondisi race saat form lama terbuka.
- Satu undangan aktif per lamaran; status undangan tidak otomatis memutuskan kandidat.
- Pelamar lain tidak boleh respons undangan orang lain.
- Fitur edit/batal undangan di luar P0, jangan menambahkannya diam-diam.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Recruiter undang Pending | Aksi tidak tersedia dan request ditolak. |
| Undang Shortlisted jam masa depan + link | Undangan Sent berhasil. |
| Form tanpa lokasi maupun link | Ditolak dengan pesan spesifik. |
| Form waktu sudah lewat | Ditolak. |
| Undang kedua saat masih aktif | Ditolak. |
| Pelamar respons Confirmed | Status undangan Confirmed, lamaran tetap Shortlisted. |
| Respons ulang Confirmed ke Declined | Ditolak karena final. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Form undangan punya validasi lengkap
- [ ] Inbox Pelamar dan daftar Recruiter
- [ ] Status respons terpisah dari lamaran
- [ ] Tidak ada undangan ganda aktif
- [ ] Kasus unauthorized dan race diuji

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

BE M11, status Shortlisted dari M10, dan notifikasi M12 untuk event undangan/respons.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M11 Interview Management dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
