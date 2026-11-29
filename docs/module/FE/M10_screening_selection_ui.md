# M10 | Frontend - Screening & Selection UI

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 3 (Minggu 9)  
**Acuan BE:** M10 Screening & Selection  
**BRD P0:** BR-SCR-01, BR-SCR-02, BR-SKM-03, BR-JOB-04, NFR-SEC-01, NFR-SEC-02  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Menyediakan tampilan kandidat khusus Recruiter pemilik lowongan, ranking berdasarkan snapshot skor, dokumen privat, serta perubahan status hanya mengikuti transisi BRD.

## 2. Cakupan fitur Frontend

- Daftar lamaran per lowongan dengan status, skor, tanggal submit, dan filter status.
- Detail Pelamar berisi matched/missing, surat pengantar/portofolio jika ada, dan akses CV terotorisasi.
- Aksi status terbatas: Pending -> Reviewed/Rejected, Reviewed -> Shortlisted/Rejected, Shortlisted -> Accepted/Rejected.
- Lowongan ditarik atau kedaluwarsa tetap memiliki halaman untuk memproses lamaran lama.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| `/recruiter/lowongan/{id}/lamaran` | Recruiter pemilik | Daftar terurut + filter status. |
| `/recruiter/lamaran/{id}` | Recruiter pemilik | Detail kandidat, berkas, status dan riwayat. |
| Modal ubah status | Recruiter pemilik | Pilihan hanya transisi yang sah + konfirmasi. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `app/Livewire/Recruiter/ApplicationQueue.php`
- `app/Livewire/Recruiter/ApplicationReview.php`
- `resources/views/livewire/recruiter/application-queue.blade.php`
- `resources/views/livewire/recruiter/application-review.blade.php`
- `resources/views/components/ui/application-status-badge.blade.php`

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Buka daftar lamaran melalui lowongan milik Recruiter login; backend M10 harus menolak jika lowongan bukan miliknya.
2. Tampilkan ranking dari BE: `match_score DESC`, jika sama `submitted_at ASC`. Hindari sorting client yang dapat mengubah tie-break.
3. Detail menampilkan skor tersimpan, matched/missing snapshot, CV privat dan lampiran hanya untuk pemilik lowongan.
4. Bangun tombol transisi berdasarkan status sekarang: Pending -> Reviewed/Rejected; Reviewed -> Shortlisted/Rejected; Shortlisted -> Accepted/Rejected.
5. Jika Accepted/Rejected, tampilkan badge final tanpa tombol ubah status. Status Confirmed/Declined wawancara bukan status lamaran.
6. Setelah update, refresh data dan notifikasi ke Pelamar dari BE M12; kesalahan status race/permintaan tidak sah ditampilkan jelas.
7. Pastikan daftar lamaran dari lowongan withdrawn/expired tetap dapat dibuka selama Recruiter pemiliknya.

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Daftar kandidat | `GET /api/recruiter/pekerjaan/{id}/applications` | BE filter ownership dan urut score+time. |
| Detail | `GET /api/recruiter/applications/{id}` | BE verifikasi recruiter pemilik lowongan; jangan kirim detail ke Admin. |
| Ubah status | `PATCH /api/recruiter/applications/{id}/status` | BE cek transition state machine, event notifikasi. |
| Unduh CV | Private download via BE M08 | Jangan membuat public URL dari path yang dikembalikan database. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- Status akhir Accepted/Rejected tidak bisa diubah lagi.
- Pelamar lain, Recruiter lain, Admin, Super Admin, dan Guest tidak dapat membaca detail/CV milik lamaran.
- Proses lamaran lama tetap berjalan meskipun lowongan tidak menerima lamaran baru.
- Skor tidak menjadi keputusan otomatis; Recruiter yang memilih status.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Dua lamaran skor sama | Pengiriman lebih awal tampil dulu. |
| Pending -> Reviewed | Diizinkan dan UI berubah. |
| Pending -> Accepted | Tidak ada aksi dan server menolak jika dipaksa. |
| Reviewed -> Shortlisted | Diizinkan, tombol undang muncul di M11. |
| Accepted -> Rejected | Tidak tersedia dan server menolak. |
| Lowongan withdrawn memiliki lamaran | Recruiter masih dapat meninjau lamaran lama. |
| Admin mencoba membuka CV kandidat | Ditolak oleh BE termasuk direct URL. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Ranking dan filter kandidat benar
- [ ] Detail privat dengan ownership
- [ ] State transitions sesuai BRD
- [ ] Terminal status terkunci
- [ ] Uji cross-tenant dan lowongan tertutup lulus

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

BE M10, M08 berkas privat, M09 snapshot; keluaran Shortlisted memicu modul wawancara M11.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M10 Screening & Selection dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
