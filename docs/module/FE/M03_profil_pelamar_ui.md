# M03 | Frontend - Applicant Management UI

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 3 (Minggu 7-8)  
**Acuan BE:** M03 Applicant Management  
**BRD P0:** BR-APP-01, BR-APP-02, BR-LAM-01, NFR-SEC-02, NFR-USA-01  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Membantu Pelamar memperbarui biodata, skill, portofolio opsional, dan CV profil privat yang dapat dijadikan isian awal ketika melamar.

## 2. Cakupan fitur Frontend

- Form biodata Pelamar (nama lengkap, telepon, bio, lokasi) dan tautan portofolio opsional.
- Pemilihan skill hanya dari daftar master aktif; tampilkan chip skill dan pencarian tanpa duplikat.
- Upload/ganti CV profil berformat PDF/DOCX dengan batas maksimal 5 MB sesuai aturan berkas lamaran; detail format profil diseragamkan dengan BE.
- Unduh CV profil melalui route privat BE, bukan URL `storage/` langsung.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| `/pelamar/profil` | Pelamar | Ringkasan dan edit biodata/portofolio. |
| `/pelamar/profil/skill` | Pelamar | Cari, tambah, hapus skill dari master. |
| Bagian CV profil | Pelamar | Pilih CV, indikator upload, metadata, tombol unduh/ganti. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `app/Livewire/Applicant/ProfileForm.php`
- `app/Livewire/Applicant/SkillSelector.php`
- `app/Livewire/Applicant/CvUploader.php` (gunakan `WithFileUploads`)
- `resources/views/livewire/applicant/` - tiga view formulir
- `resources/views/components/ui/file-input.blade.php`

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Buat route `auth + role:APPLICANT`; ambil profil user saat ini saja dari BE M03.
2. Form biodata berisi nilai awal dari server; status kosong untuk akun baru, feedback sukses saat tersimpan.
3. Bangun selector skill menggunakan daftar `skills` aktif dari M04; dedupe by ID bukan string, hapus dengan konfirmasi ringan.
4. Implementasi CV memakai Livewire `WithFileUploads`; tampilkan nama file, ukuran, dan error format/ukuran. Jangan menyimpan path privat di DOM sebagai alamat publik.
5. Gunakan endpoint unduh terotorisasi milik BE ketika user memilih download; setelah ganti file, tampilkan metadata terbaru.
6. Beri tautan ke M07 (lihat lowongan) dan M08 (lamar) tanpa menganggap CV profil sebagai CV lamaran yang sama.

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Profil | `GET/PUT /api/applicant/profile` (padanan service web) | Gunakan identitas user di server, bukan `user_id` dari form. |
| CV profil | `POST /api/applicant/cv`, `GET /api/applicant/cv/download` | Upload multipart; berkas privat dan otorisasi download wajib. |
| Skill user | `GET/POST /api/applicant/skills`, `DELETE /api/applicant/skills/{id}` | Pilihan dari `/api/skills` master aktif; kirim ID skill. |
| Portofolio | `PUT /api/applicant/portfolio` | URL opsional; tampilkan validasi bila format salah. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- Tidak menawarkan input skill bebas jika master tidak memuat skill tersebut.
- CV ditolak jika bukan PDF/DOCX atau lebih dari 5 MB; teks error menjelaskan alasan.
- File profil hanya milik akun aktif; URL download tidak berisi path disk atau credential.
- Perubahan CV profil tidak boleh mengganti CV snapshot pada lamaran terdahulu.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Pelamar pertama membuka profil | Form tersedia dengan kondisi kosong yang jelas. |
| Pilih skill aktif dua kali | Chip tidak menjadi duplikat. |
| Pilih skill nonaktif | Tidak muncul sebagai opsi baru. |
| Upload PDF 4 MB | Berhasil, metadata CV diperbarui. |
| Upload file EXE / PDF 6 MB | Ditolak dengan pesan spesifik. |
| Akun lain coba unduh CV | Ditolak oleh server. |
| Ganti CV setelah pernah melamar | CV lamaran lama tetap tidak berubah. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Biodata dan portofolio tersimpan
- [ ] Selector skill aktif tanpa duplikat
- [ ] CV privat dan validasi berjalan
- [ ] State upload dan pesan error jelas
- [ ] Akses silang teruji

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

Perlu BE M03 dan master skill M04; aplikasi M08 membutuhkan profil dan CV awal dari sini.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M03 Applicant Management dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
