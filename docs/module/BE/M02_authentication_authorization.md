# Modul 02: Authentication & Authorization

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Pengujian inti lulus; hardening tersisa  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Mengelola identitas, token Sanctum, register/login/logout, dan akses sesuai role tanpa mengorbankan keamanan panel Filament.

## 2. Cakupan fitur

- Registrasi publik untuk role `APPLICANT` dan `RECRUITER` saja; profil dibuat otomatis sesuai role.
- Login email dan password, penerbitan Personal Access Token, identitas user aktif, dan pencabutan token ketika logout.
- Middleware `auth:sanctum` dan alias custom `role` yang membaca kolom enum `users.role`.
- Pembatasan akses panel Filament untuk ADMIN/SUPER_ADMIN; integrasi terencana dengan Spatie Permission / Filament Shield.

## 3. Struktur data dan relasi

- `users`: `name`, `email`, `password`, `role` dan metadata akun.
- `personal_access_tokens`: token Sanctum terkait user dan status penggunaan.
- `applicant_profiles`/`recruiter_profiles`: dibuat ketika registrasi berhasil.
- Tabel Spatie roles/permissions digunakan untuk izin granular panel; berbeda dari enum `users.role`.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| POST | /api/auth/register | Publik; buat akun APPLICANT/RECRUITER |
| POST | /api/auth/login | Publik; kembalikan token |
| GET | /api/user | Sanctum; profil akun aktif |
| POST | /api/auth/logout | Sanctum; hapus token aktif |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- Email harus dinormalisasi (trim dan lowercase) serta unik; password di-hash dengan cast Laravel `hashed`.
- Input role pada register dibatasi tepat `APPLICANT` atau `RECRUITER`. Hak admin tidak boleh didaftarkan dari API publik.
- Pastikan semua endpoint privat menggunakan `auth:sanctum`; endpoint berdasarkan peran ditambah `role:APPLICANT` atau role sesuai kebutuhan.
- Kolom enum `role` dan role Spatie tidak otomatis sinkron. Tetapkan satu sumber kebenaran untuk gate bisnis dan sinkronisasi izin Filament secara eksplisit.
- `canAccessPanel()` pada model User tidak boleh terus mengembalikan `true` untuk panel admin. Terapkan pembatasan panel dan Policy/permission pada resource.
- Terapkan rate limit login/register, opsi kedaluwarsa token, dan hindari pencatatan token/password pada log.

## 6. Langkah implementasi

1. Gunakan `HasApiTokens` pada User tanpa membuang trait `HasRoles`, `Notifiable`, dan kontrak Filament yang telah ada.
2. Letakkan logika autentikasi di `Api/AuthController`, daftarkan route di `routes/api.php`.
3. Daftarkan alias middleware custom di `bootstrap/app.php` dengan nama yang tidak bentrok dengan alias Spatie yang digunakan panel.
4. Buat profil dalam transaksi database agar akun dan profil tidak terpisah bila salah satu gagal.
5. Uji login, identitas, logout, penolakan token lama, pembatasan role, dan proteksi panel Filament.
6. Hapus endpoint tes `test-role` beserta akun admin percobaan setelah uji.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Register Applicant | HTTP 201; akun dan profil applicant dibuat. |
| Register role ADMIN | HTTP 422; input ditolak. |
| Login valid dan invalid | HTTP 200/token atau HTTP 401 tanpa token. |
| Logout dan token lama | Logout 200; token yang sama kemudian 401. |
| Akses silang role | Akses sesuai peran 200, yang tidak sesuai 403. |
| Akses panel oleh Applicant | Tidak dapat masuk panel admin. |

## 8. Definition of Done

- [ ] Register, login, GET user, logout diuji dengan token berbeda.
- [ ] Role endpoint sudah diuji untuk keempat jenis akun.
- [ ] Rate limiting dan akses Filament telah dikunci.
- [ ] Endpoint dan akun testing sementara dibersihkan.

## 9. Integrasi dan catatan pengerjaan

Dalam percakapan, register dan login berhasil, logout menghasilkan 200 dan token yang dicabut menghasilkan 401. Uji middleware empat role berhasil (200 untuk role sesuai, 403 untuk akses silang). GET `/api/user` sebelum logout dan pembatasan panel Filament belum ditunjukkan lulus.

**Ketergantungan:** Membutuhkan fondasi database dan autentikasi; selaraskan implementasi dengan modul terkait.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
