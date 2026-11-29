# M07 | Frontend - Job Catalog UI

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 2 (Minggu 6)  
**Acuan BE:** M07 Job Catalog  
**BRD P0:** BR-JOB-01, BR-JOB-02, BR-JOB-03, BR-REC-04, BR-LAM-04  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Memberikan katalog dan detail lowongan terbuka bagi Guest dan pengguna login, lengkap dengan keyword serta kombinasi filter yang dapat dibagikan.

## 2. Cakupan fitur Frontend

- Kartu lowongan berisi judul, perusahaan, lokasi, jenis, level pengalaman, tenggat, dan tautan detail.
- Pencarian teks, kategori, lokasi, jenis pekerjaan, dan level pengalaman; filter aktif digabung dengan logika AND.
- Halaman detail publik menampilkan syarat pekerjaan, tanggung jawab, gaji, dan skill wajib.
- Tombol Lamar: untuk Guest mengarah ke login dengan intended URL aman; Pelamar ke M08; Recruiter/Admin tidak dapat melamar.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| `/lowongan` | Guest / semua | Search, filter, list, pagination, empty state. |
| `/lowongan/{id}` | Guest / semua | Detail pekerjaan hanya jika terbuka. |
| Tombol Lamar | Guest / Pelamar | Arahkan ke login atau form lamaran. |
| `/` | Guest | Akses cepat menuju katalog. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `app/Livewire/Public/JobCatalog.php`
- `app/Livewire/Public/JobDetail.php`
- `resources/views/livewire/public/job-catalog.blade.php`
- `resources/views/livewire/public/job-detail.blade.php`
- `resources/views/components/ui/job-card.blade.php`
- `resources/views/components/ui/filter-select.blade.php`

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Tampilkan hanya hasil dari query BE yang telah memfilter `PUBLISHED`, belum ditarik, dan tenggat belum lewat di zona Asia/Jakarta.
2. Gunakan query string untuk keyword/filter agar halaman bisa disalin dan tombol Back tetap bekerja; reset pagination saat filter berubah.
3. Buat widget filter responsif: kategori, lokasi, jenis kerja, level pengalaman. Saat lebih dari satu filter aktif, tampilkan indikator filter terpilih dan Reset.
4. Tampilkan skeleton saat loading; tampilkan empty state saat hasil kosong dan pesan gagal saat service tidak merespons.
5. Pada detail, gunakan skill wajib dari master; untuk Guest jangan memaksakan perhitungan Match Score personal.
6. Tombol Lamar hanya tersedia jika lowongan terbuka dan role Pelamar; server tetap mengecek ulang di M08.
7. Uji tenggat tepat hari ini dan pergantian hari WIB menggunakan jam server, bukan browser.

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Katalog | `GET /api/pekerjaan` dengan query kata kunci, category, location, employment_type, experience_level | Parameter persis disepakati dengan BE; jangan menebak nama query tanpa sinkronisasi. |
| Detail | `GET /api/pekerjaan/{id}` | Hanya record yang dapat dibaca guest sesuai aturan katalog. |
| Dropdown | `GET /api/categories` | Kategori aktif; lokasi/jenis/level disesuaikan kontrak BE. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- Waktu buka lowongan: status published, bukan withdrawn, sampai 23.59.59 WIB pada deadline.
- Draft/Withdrawn/kedaluwarsa tidak terlihat di daftar atau detail publik.
- Filter menggunakan irisan kondisi, tidak menimpa pencarian keyword.
- Guest dapat menjelajah tetapi tidak dapat melakukan lamaran tanpa login.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Guest membuka katalog | Daftar lowongan terbuka terlihat. |
| Ada Draft, Withdrawn, Expired | Ketiganya tidak muncul. |
| Filter kategori + lokasi + jenis | Hanya hasil memenuhi seluruh filter. |
| Keyword tanpa hasil | Empty state dan opsi reset muncul. |
| Buka detail lowongan tertutup lewat URL | Tidak membuka detail privat. |
| Klik Lamar sebagai Guest | Dialihkan ke login, bukan mengirim lamaran. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Katalog dan detail responsif
- [ ] Filter kombinasi dan pagination berfungsi
- [ ] Kondisi terbuka berdasarkan WIB benar
- [ ] Guest bisa melihat, tidak bisa melamar tanpa login
- [ ] Uji nonpublik lulus

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

BE M07 membutuhkan lowongan terbit dari M06; UI M07 dipakai untuk masuk ke M08.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M07 Job Catalog dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
