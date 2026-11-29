# M02 | Frontend - Authentication & Authorization UI

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 1 (Minggu 1-3)  
**Acuan BE:** M02 Authentication & Authorization  
**BRD P0:** BR-AUTH-01, BR-AUTH-02, BR-AUTH-03, BR-REC-01, NFR-USA-01  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Menyediakan registrasi dan login publik yang sederhana, dengan pemilihan hanya dua tipe akun pendaftaran, navigasi pasca-login yang benar, dan penolakan akses antarperan.

## 2. Cakupan fitur Frontend

- Form daftar untuk Pelamar atau Recruiter; tidak membuka pendaftaran Admin/Super Admin.
- Form login email dan password, pesan kredensial salah, logout melalui request POST terproteksi CSRF.
- Pengalihan setelah login: Pelamar ke profil/lamaran, Recruiter ke area recruiter; Admin ke panel khusus.
- Indikator Recruiter baru: `PENDING` dan belum boleh melakukan publikasi.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| `/register` | Guest | Nama, email, password, konfirmasi, pilihan jenis akun. |
| `/login` | Guest | Email, password, tombol login, pesan gagal. |
| `/dashboard` | Akun terautentikasi | Redirect sesuai hak akses. |
| Navigasi keluar | Akun terautentikasi | Logout POST, bukan GET. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `app/Livewire/Auth/RegisterForm.php` dan `LoginForm.php` - perilaku form
- `resources/views/livewire/auth/register-form.blade.php` dan `login-form.blade.php`
- `resources/views/components/ui/validation-error.blade.php`
- `routes/web.php` - guest/auth middleware, nama route
- `tests/Feature/` - pengujian form dan akses web

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Periksa apakah autentikasi web session guard sudah tersedia. Jika belum, BE membuat controller/action auth; FE membangun form Livewire yang memanggil action itu.
2. Buat dropdown pilihan akun hanya `APPLICANT`/`RECRUITER`; jangan kirim nilai role administratif dari form.
3. Validasi input di FE untuk pengalaman pengguna, sekaligus tampilkan validasi server: email unik, password minimal delapan karakter.
4. Tampilkan loading/disable saat submit, lanjutkan respons error tanpa kehilangan input aman (password tidak ditampilkan).
5. Setelah register Recruiter berhasil, tampilkan informasi status `PENDING` dan petunjuk menunggu verifikasi; jangan tampilkan tombol publish aktif.
6. Implementasikan redirect berbasis peran dari server dan logout POST dengan CSRF; uji membuka URL role lain secara langsung.

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Registrasi web | Action/register controller atau Livewire -> BE M02; padanan REST `/api/auth/register` | UI kirim nama/email/password/role publik; server membatasi role. |
| Login web | Session `Auth::attempt` atau auth action; padanan REST `/api/auth/login` | Session cookie untuk halaman Blade/Livewire; API token Sanctum khusus klien API bila ada. |
| Identitas | `Auth::user()` / service auth; padanan API `GET /api/user` | Jangan menaruh token API di `localStorage` untuk web monolit. |
| Logout | POST route session logout; padanan API `/api/auth/logout` | Invalidasi session dan regenerasi CSRF di server. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- Email duplikat, password di bawah delapan karakter, dan konfirmasi yang tidak sama menampilkan pesan spesifik.
- Role admin tidak dapat dipilih, baik lewat tampilan maupun manipulasi request.
- Akun Recruiter baru selalu `PENDING`, meski input role diubah dari devtools.
- Tombol yang disembunyikan tidak menggantikan middleware dan Policy BE.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Register Pelamar baru valid | Akun tercipta dan diarahkan ke area Pelamar. |
| Register Recruiter baru valid | Status awal Pending terlihat. |
| Register email sama | Ada error email sudah terdaftar. |
| Password tujuh karakter | Ada pesan minimal delapan karakter. |
| Login kredensial salah | Muncul error tanpa membocorkan keberadaan email. |
| Manipulasi role ADMIN pada request | Backend menolak, halaman tidak memberi akses. |
| Login lalu buka URL role lain | Menampilkan halaman 403 atau redirect aman sesuai kebijakan. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Form login dan register terhubung BE
- [ ] Hanya dua pilihan role registrasi
- [ ] Redirect dan logout diuji
- [ ] Error server terbaca di UI
- [ ] Uji akses silang role lulus

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

BE M02 menyediakan tindakan auth; M01 menyediakan layout, menu, dan komponen form.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M02 Authentication & Authorization dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
