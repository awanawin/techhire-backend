# Panduan Urutan Testing & Materi Presentasi TechHire

Dokumen ini berisi urutan pengujian fitur end-to-end serta poin utama yang direkomendasikan untuk dipresentasikan pada aplikasi **TechHire**.

---

## A. Tahapan Testing Fitur

### 0. Automated Test (Baseline)

Jalankan seluruh unit test dan feature test terlebih dahulu dari direktori `src/`:

```bash
php artisan test
```

Cakupan test otomatis:
- `src/tests/Feature/RecruitmentWorkflowTest.php` — alur portal web, CV snapshot, skill matching, screening, dan otorisasi.
- `src/tests/Unit/MatchingTest.php` — kalkulasi skor kecocokan keahlian (`SkillMatchingService`).
- `src/tests/Unit/RouteOutputTest.php` — verifikasi output route.

---

### 1. Setup Admin & Master Data

Prasyarat sebelum alur rekrutmen berjalan adalah ketersediaan kategori dan keahlian aktif.

1. Login menggunakan akun dengan kolom `role` bernilai `ADMIN` atau `SUPER_ADMIN` di `/masuk`.
2. Buka `/admin/kategori` dan `/admin/keahlian`.
3. Tambahkan beberapa data kategori (contoh: `Backend`, `Frontend`) dan keahlian (contoh: `PHP`, `Laravel`, `PostgreSQL`) dengan status aktif (`is_active = true`).
4. Uji penghapusan data master yang **belum** digunakan oleh lowongan atau pelamar (harus berhasil dihapus).
5. Catat untuk pengujian lanjutan: data master yang **sudah** digunakan harus ditolak saat dihapus dan hanya boleh dinonaktifkan.

---

### 2. Registrasi & Verifikasi Recruiter

Recruiter hanya dapat mempublikasikan lowongan setelah berstatus `VERIFIED`.

1. Buka `/register`, daftarkan akun baru sebagai `RECRUITER`.
2. **Negative Test (Belum Terverifikasi):**
   - Masuk ke `/recruiter/lowongan/buat`, buat lowongan berstatus `DRAFT`.
   - Coba klik `publish` pada lowongan tersebut.
   - **Hasil yang diharapkan:** sistem menolak publikasi karena `verification_status` belum `VERIFIED`.
3. Login sebagai `ADMIN` atau `SUPER_ADMIN`, buka `/admin/recruiter`.
4. Lakukan `approve` pada akun recruiter tersebut (opsional: uji `reject` pada akun recruiter lain untuk memverifikasi status penolakan).

---

### 3. Manajemen Perusahaan & Lowongan (Recruiter)

1. Login kembali sebagai recruiter yang sudah `VERIFIED`.
2. Buka `/recruiter/perusahaan`, lengkapi profil perusahaan, lalu simpan.
3. Buka `/recruiter/lowongan`, edit lowongan `DRAFT` yang sebelumnya dibuat:
   - Pilih kategori aktif, keahlian wajib (`requiredSkills`), tipe kerja, level pengalaman, rentang gaji, lokasi, dan `deadline` di masa depan.
4. Klik `publish` pada lowongan tersebut.
5. **Negative Test (Edit Pasca Publish):**
   - Coba akses `/recruiter/lowongan/{id}/edit` untuk lowongan yang sudah `PUBLISHED`.
   - **Hasil yang diharapkan:** akses ditolak (`403`), karena hanya lowongan `DRAFT` yang boleh diedit.

---

### 4. Katalog Publik, Pencarian & Filter

1. Buka `/` atau `/lowongan` tanpa login (guest).
2. Pastikan lowongan yang baru di-publish tampil pada katalog.
3. Uji kombinasi query katalog:
   - `search`: kata kunci judul, deskripsi, atau lokasi.
   - Filter: `category_id`, `location`, `job_type`, `experience_level`.
   - Urutan (`sort`): `latest`, `deadline_soon`, `salary_high`, `salary_low`.
4. Buka `/lowongan/{id}` dan pastikan detail lowongan, perusahaan, kategori, dan keahlian wajib tampil.

---

### 5. Profil Pelamar, Skill Matching & Pengiriman Lamaran

1. Buka `/register`, daftarkan akun baru sebagai `APPLICANT`.
2. Lengkapi profil di `/pelamar/profil` dan simpan.
3. Upload CV berformat `pdf` atau `docx` (maksimal 5 MB) di `/pelamar/cv`, lalu uji unduh lewat `/pelamar/cv/download`.
4. Tambahkan beberapa skill di `/pelamar/keahlian` (sebagian cocok dengan syarat lowongan, sebagian tidak).
5. Buka `/lowongan/{id}` dalam keadaan login sebagai pelamar:
   - Periksa hasil `SkillMatchingService`: `match_score`, `matched_skills`, dan `missing_skills` harus sesuai dengan skill yang dimiliki pelamar.
6. Buka `/pelamar/lowongan/{id}/lamar`, kirim lamaran menggunakan `cv_source = profile`, isi `cover_letter` dan `portfolio_url`.
7. **Verifikasi CV Snapshot & Duplikasi:**
   - Hapus CV profil di `/pelamar/cv`, lalu buka detail lamaran di `/pelamar/lamaran/{id}` dan unduh berkas lamaran (`/berkas-lamaran/{id}`). Berkas snapshot lamaran harus tetap tersimpan dan dapat diunduh.
   - Coba kirim lamaran kedua ke lowongan yang sama. Sistem harus menolak duplikasi lamaran.

---

### 6. Screening Pelamar, Status Lamaran & Wawancara

1. Login sebagai `RECRUITER`, buka `/recruiter/lowongan/{jobId}/pelamar`.
2. Pastikan daftar pelamar otomatis diurutkan berdasarkan `match_score` tertinggi, lalu waktu pengiriman (`submitted_at`).
3. Uji filter status lamaran (`PENDING`, `REVIEWED`, `SHORTLISTED`, `ACCEPTED`, `REJECTED`).
4. Buka detail pelamar di `/recruiter/pelamar/{id}` dan unduh berkas CV lewat `/berkas-lamaran/{id}`.
5. Uji transisi status bertahap:
   - `PENDING` -> `REVIEWED` -> `SHORTLISTED` -> `ACCEPTED` (atau `REJECTED` pada tiap tahap).
   - **Negative Test:** coba ubah status melompati alur (misal `PENDING` langsung ke `ACCEPTED`). Sistem harus menolak (`422`).
6. Kirim undangan wawancara dengan mengisi `location` dan/atau `meeting_url` serta `scheduled_at` setelah waktu saat ini (`after:now`).
7. Login sebagai `APPLICANT`:
   - Cek `/notifikasi` (harus ada notifikasi perubahan status dan undangan wawancara) dan tandai telah dibaca.
   - Buka `/pelamar/wawancara`, kirim respons `CONFIRMED` atau `DECLINED`.
   - Pastikan undangan yang sudah direspons tidak dapat diubah lagi.
8. Login kembali sebagai `RECRUITER`, cek `/notifikasi` dan `/recruiter/wawancara` untuk memastikan respons pelamar masuk.

---

### 7. Moderasi, Manajemen Admin & Keamanan Akses

1. **Moderasi Lowongan:**
   - Login sebagai `ADMIN` atau `SUPER_ADMIN`, buka `/admin/lowongan`.
   - Lakukan `withdraw` permanen pada satu lowongan beserta alasannya.
   - Pastikan lowongan tersebut hilang dari katalog publik `/lowongan`.
2. **Manajemen Akun Admin (Khusus `SUPER_ADMIN`):**
   - Buka `/admin/admins`, buat akun `ADMIN` baru, ubah role, lalu hapus akun uji tersebut.
   - **Negative Test:** pastikan `SUPER_ADMIN` tidak dapat menghapus akunnya sendiri atau menurunkan/menghapus `SUPER_ADMIN` terakhir.
3. **Proteksi Lintas Role & Berkas Privat:**
   - Login sebagai `APPLICANT`, coba akses `/recruiter` atau `/admin/recruiter` (harus `403`).
   - Coba akses `/berkas-lamaran/{id}` milik pelamar lain (harus `403`/`404`).

---

## B. Poin Utama untuk Presentasi

1. **Alur Rekrutmen End-to-End 3 Role**
   Tunjukkan satu skenario utuh dari awal hingga akhir: Admin memverifikasi recruiter dan mengelola master data -> Recruiter mempublikasikan lowongan -> Pelamar melamar -> Recruiter melakukan screening dan mengirim undangan wawancara -> Pelamar mengonfirmasi jadwal.

2. **Skill Matching & Auto-Ranking Pelamar**
   Soroti `SkillMatchingService` (`src/app/Services/SkillMatchingService.php`):
   - Pelamar langsung mengetahui persentase kecocokan (`match_score`), skill yang cocok, dan skill yang kurang sebelum melamar.
   - Recruiter langsung menerima daftar pelamar terurut dari `match_score` tertinggi sehingga proses screening lebih cepat.

3. **Privasi Berkas & CV Snapshot**
   Jelaskan bahwa CV pelamar dan berkas lamaran disimpan di disk privat (`local`), bukan folder publik, dan hanya dapat diakses oleh pemilik lamaran atau recruiter pemilik lowongan. Setiap lamaran menyimpan salinan snapshot berkas sehingga penghapusan CV di profil tidak merusak data lamaran yang sudah masuk.

4. **Integritas Data & State Machine Ketat**
   Tekankan guardrail bisnis pada backend:
   - Recruiter wajib `VERIFIED` sebelum dapat mempublikasikan lowongan.
   - Transisi status lamaran terkunci sesuai alur (`PENDING` -> `REVIEWED` -> `SHORTLISTED` -> `ACCEPTED`/`REJECTED`).
   - Data master yang sudah dipakai tidak bisa dihapus sembarangan, dan `SUPER_ADMIN` terakhir terlindungi.
   - Aksi penting tercatat melalui activity log (`spatie/laravel-activitylog`).

5. **Arsitektur Hybrid Web + API + Automated Tests**
   Tunjukkan bahwa form web pada `src/routes/web.php` menggunakan kembali controller dan aturan validasi API di `src/routes/api.php` agar tidak ada duplikasi logika bisnis, serta sudah dilengkapi automated test (`php artisan test`) untuk menjaga keandalan alur utama.
