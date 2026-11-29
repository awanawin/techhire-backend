# M09 | Frontend - Skill Matching UI

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 3 (Minggu 8-9)  
**Acuan BE:** M09 Skill Matching  
**BRD P0:** BR-SKM-01, BR-SKM-02, BR-SKM-03, RULE-05, RULE-06, RULE-07  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Menampilkan kecocokan skill secara transparan tanpa menghitung ulang hasil resmi di browser, dan membedakan skor pratinjau dari snapshot pada lamaran.

## 2. Cakupan fitur Frontend

- Badge Skill Match Score 0-100%, daftar Matched Skills dan Missing Skills pada detail lowongan untuk Pelamar login.
- Teks penjelasan bahwa skor adalah informasi pendukung, bukan keputusan seleksi otomatis.
- Pada riwayat/detail lamaran menampilkan skor snapshot yang tidak berubah ketika skill profil berubah.
- Daftar kandidat Recruiter menggunakan skor tersimpan menurun dan `submitted_at` lebih awal sebagai tie-break.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| Panel kecocokan di `/lowongan/{id}` | Pelamar | Persentase dan dua daftar skill. |
| Detail lamaran Pelamar | Pelamar pemilik | Skor pada saat melamar, bukan skor live profil. |
| Ranking di daftar kandidat Recruiter | Recruiter pemilik lowongan | Sort skor snapshot dan waktu kirim. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `app/Livewire/Applicant/SkillMatchPanel.php`
- `resources/views/livewire/applicant/skill-match-panel.blade.php`
- `resources/views/components/ui/skill-chip.blade.php`
- `resources/views/components/ui/score-meter.blade.php`
- `tests/Feature/` - hasil panel sesuai service BE

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Minta BE M09 mengirim `score`, `matched_skills`, `missing_skills` untuk detail lowongan milik Pelamar; jangan menulis rumus kedua dalam JavaScript.
2. UI menampilkan integer persen dan daftar skill unik. Jika Pelamar tidak punya skill, tampilkan 0% dan seluruh skill wajib sebagai Missing.
3. Jika skill master memiliki ID berbeda tetapi nama mirip, jangan menggabungkan otomatis: BRD mensyaratkan kecocokan ID master secara tepat.
4. Tampilkan teks “Skor dihitung dari skill profil saat ini” di pratinjau; pada lamaran tampilkan label “Skor saat melamar”.
5. Di tampilan Recruiter, gunakan nilai urutan dari BE. Jika skor sama, kandidat yang mengirim lebih awal tampil di atas.
6. Gunakan Lampiran A BRD sebagai dasar 12 kasus BE; verifikasi FE menampilkan persentase hasilnya dengan benar (misalnya 1/8 menjadi 13%).

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Preview skor | Service `MatchingService::calculate` di BE M09; rute web/detail disepakati | Objek `{score, matched_skills, missing_skills}` sebagai data presentasi; bukan kontrak API final. |
| Snapshot lamaran | `GET /api/applicant/applications/{id}` | Tampilkan `match_score` tersimpan, tidak dihitung ulang. |
| Ranking | `GET /api/recruiter/pekerjaan/{id}/applications` | BE urutkan `match_score DESC, submitted_at ASC`. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- Rumus resmi: (jumlah skill wajib unik yang cocok / jumlah skill wajib unik) × 100; round half up ke integer.
- Contoh pembulatan: 1/8 ×100 = 12,5% -> 13%; 5/8 ×100 = 62,5% -> 63%.
- Case A-08 dan A-11 duplikat diuji pada fungsi perhitungan BE; UI tetap tidak membiarkan pemilihan duplikat.
- No-skill tetap bisa melamar (skor 0), bukan pesan “tidak memenuhi syarat”.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Tanpa skill profil | 0% dan missing lengkap terlihat. |
| Semua required skill ada | 100% dan missing kosong. |
| Satu dari delapan cocok | 13% setelah pembulatan BE. |
| Lima dari delapan cocok | 63% setelah pembulatan BE. |
| Skill profil diubah setelah melamar | Skor riwayat tetap seperti sebelumnya. |
| Skor kandidat sama | Tampilan kandidat terurut berdasarkan pengiriman terdahulu. |
| Alias nama skill berbeda | Tidak dianggap cocok otomatis. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Skor/Matched/Missing muncul dengan data BE
- [ ] Label pratinjau vs snapshot tidak membingungkan
- [ ] Hasil 12 kasus BRD dapat diverifikasi
- [ ] Urutan kandidat benar dan tidak diurut ulang JS

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

BE M09 dan master skill M04; M03 menyuplai skill Pelamar, M08 menyimpan snapshot, M10 menampilkan ranking.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M09 Skill Matching dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
