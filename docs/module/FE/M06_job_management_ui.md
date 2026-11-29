# M06 | Frontend - Job Management UI

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 2 (Minggu 5-6)  
**Acuan BE:** M06 Job Management  
**BRD P0:** BR-REC-03, BR-REC-04, BR-REC-05, BR-REC-06, BR-REC-07, NFR-USA-01  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Membantu Recruiter menyusun Draft, memvalidasi seluruh syarat publikasi, mengubah informasi yang diizinkan, menarik lowongan, serta menghapus hanya lowongan tanpa lamaran.

## 2. Cakupan fitur Frontend

- Daftar lowongan milik Recruiter dengan status Draft/Published/Withdrawn, tombol aksi sesuai kondisi.
- Form pembuatan/edit dengan penyimpanan Draft meskipun belum lengkap; tindakan Publish memerlukan semua syarat BRD.
- Minimal satu skill wajib dari master aktif; setelah lowongan memiliki lamaran, daftar skill wajib menjadi read-only.
- Withdraw final, tidak dapat Publish ulang; Delete hanya saat belum memiliki lamaran; lamaran historis tetap diproses.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| `/recruiter/lowongan` | Recruiter | Tabel lowongan sendiri, status, tanggal tenggat dan aksi. |
| `/recruiter/lowongan/buat` | Recruiter | Form lowongan dengan Simpan Draft. |
| `/recruiter/lowongan/{id}/edit` | Recruiter pemilik | Edit + Publish sesuai verifikasi dan kelengkapan. |
| Dialog tarik/hapus | Recruiter pemilik | Konfirmasi konsekuensi penarikan permanen atau penghapusan. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `app/Livewire/Recruiter/JobList.php`
- `app/Livewire/Recruiter/JobForm.php`
- `resources/views/livewire/recruiter/job-list.blade.php`
- `resources/views/livewire/recruiter/job-form.blade.php`
- `resources/views/components/ui/job-status-badge.blade.php`
- `resources/views/components/ui/confirm-action.blade.php`

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Buat daftar lowongan scoped ke Recruiter login; jangan menampilkan tombol edit untuk lowongan pihak lain.
2. Buat dua intent yang berbeda: **Simpan Draft** memakai validasi minimal; **Publikasikan** memakai validasi lengkap yang diputuskan di server.
3. Form publish wajib: judul, kategori, deskripsi, persyaratan, tanggung jawab, gaji min/maks (`min <= maks`), lokasi, jenis pekerjaan, level pengalaman, tenggat, dan ≥1 skill wajib master.
4. Tampilkan tanggal tenggat sebagai tanggal lokal WIB; hari tenggat masih aktif sampai **23.59.59 WIB**. Jangan menutup sendiri berdasarkan zona waktu browser.
5. Jika ada lamaran pertama, kunci UI editor daftar skill wajib; informasi lain yang BE izinkan masih dapat diedit.
6. Untuk Withdraw tampilkan peringatan “tidak dapat dipublikasikan kembali”; untuk Delete tampilkan aksi hanya saat jumlah lamaran nol, BE tetap harus memverifikasi.
7. Pasca-publish/withdraw/delete, refresh daftar dan indikator status; uji integrasi dengan katalog M07 dan lamaran M08.

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Daftar lowongan | `GET /api/recruiter/pekerjaan` | Hanya lowongan pemilik, memuat jumlah lamaran/status. |
| Draft | `POST /api/recruiter/pekerjaan`, `PUT .../{id}` | BE membedakan validasi save draft dan publish. |
| Publish | `POST /api/recruiter/pekerjaan/{id}/publish` | BE validasi Verified, seluruh field, tenggat WIB, skill aktif. |
| Withdraw | `POST /api/recruiter/pekerjaan/{id}/withdraw` | Status final Withdrawn. UI tidak menyediakan re-publish. |
| Delete | Route/service penghapusan BE M06 (konfirmasi kontrak) | Tidak mengarang endpoint: sinkronkan route delete dengan BE bila implementasi tersedia. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- Draft boleh belum lengkap dan tidak pernah tampil di katalog.
- Gaji minimum > maksimum, minimal satu field wajib kosong, skill kosong, atau tenggat lewat: publish ditolak dengan error spesifik.
- Belum Verified, bukan pemilik, sudah Withdrawn, atau skill dikunci: aksi terlarang.
- Withdrawn tidak dapat dipublikasikan ulang; lowongan dengan lamaran tidak dapat dihapus.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Simpan draft setengah isi | Berhasil; daftar menunjukkan Draft. |
| Publish data lengkap oleh Verified | Published dan muncul di katalog. |
| Publish oleh Pending | Ditolak, banner verifikasi tetap terlihat. |
| Publish tanpa tanggung jawab/skill | Gagal dengan pesan field spesifik. |
| Gaji 8 juta sampai 5 juta | Gagal validasi rentang. |
| Edit skill setelah satu lamaran | Input skill dikunci dan request ditolak. |
| Tarik lowongan lalu publish lagi | Tombol tidak ada, server menolak. |
| Hapus lowongan dengan lamaran | Tombol tidak ada, server menolak. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Draft dan Publish punya validasi berbeda
- [ ] Semua syarat BR-REC-04 tampil jelas
- [ ] Skill terkunci pasca-lamaran
- [ ] Withdraw permanen dan delete terbatas
- [ ] Sinkron dengan katalog/lamaran teruji

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

BE M06, master M04, keputusan Verified M05, dan minimal admin approval. Hindari mengubah aturan dari browser saja.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M06 Job Management dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
