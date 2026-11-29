# Panduan Umum Implementasi Frontend TechHire-2026

**Versi:** 1.0  
**Tanggal:** 22 November 2026  
**Stack:** Laravel 12, Blade, Livewire, Tailwind CSS 3, Filament 3, MariaDB 10.11 (BE)  
**Repository starter:** https://github.com/dudungsss/boilerplate-new  
**Sumber kebutuhan:** BRD TechHire v2.3 dan 13 modul BE dari ZIP yang diberikan pengguna.

> Seluruh dokumen ini adalah **spesifikasi pekerjaan**, bukan laporan bahwa modul sudah selesai. Penamaan URL dan file adalah usulan implementasi yang akan diselaraskan dengan kode nyata. Berkas PDF dan MD berisi informasi yang sama.

## 1. Prinsip arsitektur

1. Frontend web memakai **Blade untuk view**, **Livewire untuk form/daftar reaktif**, **Tailwind CSS 3 untuk styling**, **Filament 3 untuk administrasi**. Tidak perlu memasang Next.js atau React.
2. Pada aplikasi Laravel monolit, Livewire memanggil controller/action/service Laravel menggunakan **session auth web**. Paket BE memiliki contoh route `/api/...` untuk integrasi REST; jangan memaksa browser mengelola Personal Access Token bila tidak dibutuhkan.
3. Semua operasi sensitif (publikasi, pendaftaran lamaran, akses CV, status seleksi, administrasi) tetap diverifikasi di BE dengan Policy/middleware. Tombol hilang di FE hanyalah bantuan UX.
4. **Guest bukan akun.** BRD v2.3 menyebut empat role akun Pelamar, Recruiter, Admin, Super Admin. Dalam diskusi terbaru ada usulan penghapusan Super Admin, tetapi dokumen BRD dan paket BE yang diaudit masih memuat role itu. Untuk menjaga keterlacakan, paket ini mengikuti baseline BRD v2.3; jika perubahan disahkan, revisi M02/M13 dan BR-ADM-04/05 bersama BE.
5. Jaga data privat: detail lamaran dan CV hanya dapat diakses Pelamar pemilik atau Recruiter pemilik lowongan. **Admin dan Super Admin tidak boleh mengakses detail lamaran/CV**, termasuk tautan langsung.

## 2. Pembagian sprint 12 minggu

| Sprint | Minggu | Modul FE | Output | Dependensi kritis |
| --- | --- | --- | --- | --- |
| 1 | 1-3 | M01, M02; M04 selector | App shell, auth web, role-aware navigation, picker skill dan kategori siap. | BE M01/M02 dan master seed awal |
| 2 | 4-6 | M05, M06, M07; M13 verifikasi minimum | Profil perusahaan dan status Verified, Draft/Publish, katalog + filter. | Verifikasi admin harus ada sebelum uji publish |
| 3 | 7-9 | M03, M08, M09, M10 | Profil/CV, apply, snapshot score, ranking, screening, status lamaran. | Berkas privat + MatchingService siap |
| 4 | 10-12 | M11, M12, M13; integrasi/QA | Interview, notifikasi, moderasi admin lengkap, regresi P0 dan demo. | Perbaikan issue lintas modul dan data uji |

### Rencana kerja mingguan praktis

| Minggu | Fokus FE | Bukti selesai |
| --- | --- | --- |
| 1 | Layout publik dan auth; cek boilerplate | Screens landing/login/register dan route base |
| 2 | Role navigation, validation, selector master | Uji menu role dan picker aktif |
| 3 | Integrasi session auth, error, responsive | Test login/register/403 + handoff sprint |
| 4 | Profil perusahaan dan status; admin approve minimum | Recruiter Pending/Verified/Rejected end-to-end |
| 5 | CRUD Draft dan publish validation | Form lowongan semua field wajib + draft |
| 6 | Publish/withdraw/delete dan katalog/filter | Guest browse, recruiter publish, demo sprint |
| 7 | Profil Pelamar, skill dan CV privat | Form profil dan private download |
| 8 | Match preview, apply CV snapshot, history | Lamaran satu kali dan skor tersimpan |
| 9 | Ranking recruiter, screening state transitions | UI status sesuai tabel BRD |
| 10 | Undangan wawancara & response | Sent -> Confirmed/Declined, no auto Accepted |
| 11 | Notifikasi, master admin, moderasi | 5 event notifikasi P0 + admin resource |
| 12 | Regresi, akses silang, demo dan dokumen | Bukti pengujian, screenshot, bugfix, handoff |

## 3. Daftar 13 modul FE

| Modul | Frontend | Pasangan modul BE | Sprint |
| --- | --- | --- | --- |
| M01 | Fondasi UI & Kontrak Data | M01 Database & Migration | Sprint 1 |
| M02 | Authentication & Authorization UI | M02 Authentication & Authorization | Sprint 1 |
| M03 | Applicant Management UI | M03 Applicant Management | Sprint 3 |
| M04 | Master Data UI | M04 Master Data | Sprint 1 dan Sprint 4 |
| M05 | Recruiter Management UI | M05 Recruiter Management | Sprint 2 |
| M06 | Job Management UI | M06 Job Management | Sprint 2 |
| M07 | Job Catalog UI | M07 Job Catalog | Sprint 2 |
| M08 | Job Application UI | M08 Job Application | Sprint 3 |
| M09 | Skill Matching UI | M09 Skill Matching | Sprint 3 |
| M10 | Screening & Selection UI | M10 Screening & Selection | Sprint 3 |
| M11 | Interview Management UI | M11 Interview Management | Sprint 4 |
| M12 | Notification System UI | M12 Notification System | Sprint 4 |
| M13 | Admin & Moderation UI | M13 Admin & Moderation | Sprint 2 (verifikasi minimum) dan Sprint 4 (final) |

## 4. Komponen UI bersama

- `GuestLayout` dan `AppLayout`: header, footer, menu sesuai role; panel admin mengikuti Filament.
- `FormField`, `SelectField`, `SkillPicker`, `FileInput`, `ValidationError`: standar input + pesan error server.
- `StatusBadge`: verifikasi recruiter, lowongan, lamaran, dan undangan. Status dari BE, bukan string bebas di browser.
- `ConfirmDialog`: publikasi, tarik permanen, hapus bersyarat, penolakan verifikasi, dan perubahan status.
- `LoadingState`, `EmptyState`, `ErrorState`: semua halaman data wajib menangani kondisi ini.
- `PrivateFileLink`: hanya route terotorisasi untuk CV, tidak memakai `Storage::url()` dari path privat.

## 5. Peta halaman prioritas

| Modul | Lokasi UI yang direncanakan | Aktor | Kegunaan |
| --- | --- | --- | --- |
| M01 | `/` | Guest | Landing publik, pencarian awal, tombol masuk/daftar. |
| M01 | `/lowongan` | Semua | Katalog publik, mengarah ke M07. |
| M01 | `/dashboard` | Pelamar / Recruiter | Mengalihkan ke halaman awal sesuai role; bukan dashboard recruiter analitik P1. |
| M01 | `/admin` | Admin / Super Admin | Panel Filament yang dilindungi, detail di M13. |
| M02 | `/register` | Guest | Nama, email, password, konfirmasi, pilihan jenis akun. |
| M02 | `/login` | Guest | Email, password, tombol login, pesan gagal. |
| M02 | `/dashboard` | Akun terautentikasi | Redirect sesuai hak akses. |
| M02 | Navigasi keluar | Akun terautentikasi | Logout POST, bukan GET. |
| M03 | `/pelamar/profil` | Pelamar | Ringkasan dan edit biodata/portofolio. |
| M03 | `/pelamar/profil/skill` | Pelamar | Cari, tambah, hapus skill dari master. |
| M03 | Bagian CV profil | Pelamar | Pilih CV, indikator upload, metadata, tombol unduh/ganti. |
| M04 | Dropdown kategori | Guest / Recruiter | Kategori aktif sesuai kebutuhan filter dan publikasi. |
| M04 | Pencarian skill | Pelamar / Recruiter | Pilihan skill aktif dengan ID unik. |
| M04 | `/admin/categories` | Admin / Super Admin | Filament CategoryResource, urut dan cari. |
| M04 | `/admin/skills` | Admin / Super Admin | Filament SkillResource dengan aksi status. |
| M05 | `/recruiter/perusahaan` | Recruiter | Profil dan edit perusahaan. |
| M05 | `/recruiter/verifikasi` | Recruiter | Status Pending/Verified/Rejected dan arahan. |
| M05 | `/admin/recruiters` | Admin / Super Admin | Daftar Pending dan detail yang layak diakses untuk keputusan verifikasi. |
| M06 | `/recruiter/lowongan` | Recruiter | Tabel lowongan sendiri, status, tanggal tenggat dan aksi. |
| M06 | `/recruiter/lowongan/buat` | Recruiter | Form lowongan dengan Simpan Draft. |
| M06 | `/recruiter/lowongan/{id}/edit` | Recruiter pemilik | Edit + Publish sesuai verifikasi dan kelengkapan. |
| M06 | Dialog tarik/hapus | Recruiter pemilik | Konfirmasi konsekuensi penarikan permanen atau penghapusan. |
| M07 | `/lowongan` | Guest / semua | Search, filter, list, pagination, empty state. |
| M07 | `/lowongan/{id}` | Guest / semua | Detail pekerjaan hanya jika terbuka. |
| M07 | Tombol Lamar | Guest / Pelamar | Arahkan ke login atau form lamaran. |
| M07 | `/` | Guest | Akses cepat menuju katalog. |
| M08 | `/lowongan/{id}/lamar` | Pelamar | Form submit dengan CV wajib dan preview berkas. |
| M08 | `/pelamar/lamaran` | Pelamar | Riwayat lamaran beserta filter/status sederhana. |
| M08 | `/pelamar/lamaran/{id}` | Pelamar pemilik | Detail, skor snapshot, CV download privat, status saat ini. |
| M09 | Panel kecocokan di `/lowongan/{id}` | Pelamar | Persentase dan dua daftar skill. |
| M09 | Detail lamaran Pelamar | Pelamar pemilik | Skor pada saat melamar, bukan skor live profil. |
| M09 | Ranking di daftar kandidat Recruiter | Recruiter pemilik lowongan | Sort skor snapshot dan waktu kirim. |
| M10 | `/recruiter/lowongan/{id}/lamaran` | Recruiter pemilik | Daftar terurut + filter status. |
| M10 | `/recruiter/lamaran/{id}` | Recruiter pemilik | Detail kandidat, berkas, status dan riwayat. |
| M10 | Modal ubah status | Recruiter pemilik | Pilihan hanya transisi yang sah + konfirmasi. |
| M11 | `/recruiter/lamaran/{id}/wawancara` | Recruiter pemilik | Form kirim undangan untuk Shortlisted. |
| M11 | `/recruiter/wawancara` | Recruiter pemilik | Daftar undangan dan respons. |
| M11 | `/pelamar/wawancara` | Pelamar | Daftar undangan milik sendiri. |
| M11 | `/pelamar/wawancara/{id}` | Pelamar pemilik | Detail dan tombol Confirmed/Declined jika status Sent. |
| M12 | `/notifikasi` | Pelamar / Recruiter | Daftar notifikasi sendiri + empty state. |
| M12 | Panel notifikasi di header | Pelamar / Recruiter | Akses cepat ke daftar; badge opsional jika jumlah tersedia. |
| M12 | Klik notifikasi | Penerima yang sah | Buka rute internal sesuai event dengan cek otorisasi ulang. |
| M13 | `/admin` | Admin / Super Admin | Panel Filament terproteksi. |
| M13 | `/admin/recruiters` | Admin / Super Admin | Tabel Pending, detail, Verified/Rejected. |
| M13 | `/admin/categories`, `/admin/skills` | Admin / Super Admin | CRUD master terbatas pemakaian. |
| M13 | `/admin/pekerjaan` | Admin / Super Admin | Moderasi lowongan; TIDAK menampilkan daftar detail lamaran. |
| M13 | `/admin/admin-users` | Super Admin | Buat/hapus akun Admin, ubah role Admin/Super Admin saja. |

## 6. Aturan bisnis lintas modul yang tidak boleh terlewat

- Lowongan terbuka jika `PUBLISHED`, tidak ditarik, dan belum melewati 23.59.59 WIB di tanggal tenggat. Withdrawn tidak dapat terbit ulang; lamaran lama tetap diproses.
- Publish mewajibkan semua field yang disebut BR-REC-04, minimal satu skill master aktif, dan Recruiter Verified; Draft boleh belum lengkap.
- Skill wajib pada lowongan terkunci setelah lamaran pertama; hapus lowongan hanya jika tidak ada lamaran.
- Skill Match Score = skill wajib unik yang cocok / seluruh skill wajib unik × 100, pembulatan `.5` ke atas; hasil lamaran menjadi snapshot tetap.
- CV lamaran wajib PDF/DOCX maksimal 5 MB, dibuat salinan tersendiri, bukan hanya referensi CV profil.
- Transisi lamaran: Pending -> Reviewed/Rejected; Reviewed -> Shortlisted/Rejected; Shortlisted -> Accepted/Rejected. Accepted/Rejected final.
- Undangan hanya untuk Shortlisted, jadwal masa depan, satu undangan aktif, wajib lokasi fisik atau link, respons Sent -> Confirmed/Declined; tidak otomatis mengubah status lamaran.
- Admin/Super Admin tidak membaca detail lamaran atau CV. Notifikasi P0 mencakup perubahan status Pelamar, undangan, lamaran baru Recruiter, respons interview, dan withdraw Admin.

## 7. Workflow FE–BE dan checklist kolaborasi

1. FE dan BE menyepakati route web atau API, nama field, response/validation error, dan siapa pemilik method/service sebelum coding.
2. Mulai dari dummy state UI terisolasi tetapi integrasi akhir harus menggunakan server sebenarnya; dummy data tidak dianggap fitur selesai.
3. Setiap PR berisi screenshot desktop-mobile, perubahan route, contoh input, pengujian sukses-gagal, dan informasi dependensi BE.
4. BE menjaga migration, service, policy, penyimpanan privat; FE fokus UX, Blade/Livewire, validasi pesan, layout responsif dan state interaksi.
5. QA menguji akses langsung lewat URL, upload gagal, tenggat WIB, status final, dan pembulatan. Jangan menandai Lulus tanpa bukti.

## 8. Catatan khusus boilerplate yang perlu ditangani tim

- Repository `boilerplate-new` berisi Laravel 12, Filament 3, Tailwind 3, MariaDB 10.11. `routes/web.php` memuat custom Livewire asset routes: jangan hapus tanpa memahami pengaruhnya.
- Template `User::canAccessPanel()` mengembalikan `true`: BE harus membatasinya untuk Admin/Super Admin sebelum `/admin` dipakai.
- `project:init` template menggunakan `migrate:fresh`; jangan jalankan pada database yang memiliki data kerja. Entrypoint perlu dipastikan tidak me-reset DB saat start container.
- Entrypoint template menulis ulang `.env` dan konfigurasi standar masih memiliki rahasia bawaan; BE/perawatan environment wajib memperbaiki ini sebelum data nyata dipakai.

## 9. Referensi dan keputusan yang perlu diselaraskan

- BRD TechHire-2026 v2.3 sebagai referensi P0, aturan bisnis, test case Lampiran A, dan matriks keterlacakan.
- ZIP BE 13 modul yang diunggah sebagai pendamping implementasi. API dalam dokumen BE berstatus rancangan bila belum ada bukti implementasi.
- Repository starter: https://github.com/dudungsss/boilerplate-new.
- Bila tim memutuskan mengganti baseline menjadi **Guest, Pelamar, Recruiter, Admin** (tanpa Super Admin), revisi BRD, role di backend, dan modul M02/M13 sebelum menandai pengujian P0 selesai. Tanpa revisi tersebut, meniadakan BR-ADM-04/05 akan bertentangan dengan BRD v2.3.
