# M12 | Frontend - Notification System UI

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 4 (Minggu 11)  
**Acuan BE:** M12 Notification System  
**BRD P0:** BR-NOT-01, BR-NOT-02; BR-NOT-03 dan BR-NOT-04 adalah P1  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Menampilkan notifikasi dalam aplikasi per pengguna untuk kejadian P0 tanpa mewajibkan fitur tandai-dibaca atau email yang masih P1.

## 2. Cakupan fitur Frontend

- Pelamar diberitahu ketika status lamaran berubah dan saat menerima undangan wawancara baru.
- Recruiter diberitahu saat ada lamaran baru, respons undangan, dan lowongan ditarik Admin.
- List pesan per akun, urutan terbaru, jenis kejadian, waktu dan tautan tujuan aman.
- Tidak mengklaim realtime/WebSocket, push, email, atau read/unread sebagai syarat P0.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| `/notifikasi` | Pelamar / Recruiter | Daftar notifikasi sendiri + empty state. |
| Panel notifikasi di header | Pelamar / Recruiter | Akses cepat ke daftar; badge opsional jika jumlah tersedia. |
| Klik notifikasi | Penerima yang sah | Buka rute internal sesuai event dengan cek otorisasi ulang. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `app/Livewire/Shared/NotificationList.php`
- `resources/views/livewire/shared/notification-list.blade.php`
- `resources/views/components/ui/notification-item.blade.php`
- `resources/views/components/ui/notification-menu.blade.php`

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Sepakati dengan BE M12 daftar `type`, `message`, `created_at`, dan referensi target aman tanpa URL bebas.
2. Tampilkan waktu dan pesan sederhana untuk event Pelamar (status berubah/undangan) serta Recruiter (lamaran/respons/Admin withdraw).
3. Gunakan route name mapping whitelist per jenis event; sebelum membuka detail, controller/Policy tetap memeriksa pemilik.
4. Urutkan yang terbaru lebih dahulu dan sediakan pagination/“Muat lagi” sederhana; state kosong eksplisit.
5. Saat notifikasi menuju objek yang dihapus atau tidak bisa diakses lagi, tampilkan halaman pesan aman, bukan stack trace.
6. Tidak menambahkan tombol “tandai sudah dibaca” sebagai acceptance P0 (BR-NOT-03 P1) kecuali ada keputusan resmi menambah scope.
7. Uji akun A tidak dapat melihat daftar/ID notifikasi milik akun B.

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Daftar notifikasi | `GET /api/notifications` | BE scoped ke user saat ini, urutkan terbaru. |
| Detail notifikasi | `GET /api/notifications/{id}` | BE memverifikasi penerima. |
| Event pembentuk | Internal BE M08/M10/M11/M13 | FE hanya menampilkan notifikasi; jangan panggil API internal pembentuk event dari browser. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- Notifikasi pribadi tidak boleh bocor lintas user atau role.
- Keterangan event P0 sesuai BRD, bukan hanya hasil screening dan undangan saja.
- Link notifikasi tidak boleh menerima URL eksternal bebas dari payload tanpa validasi.
- Email dan penanda sudah dibaca bukan kewajiban sprint P0.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Pelamar status lamaran berubah | Notifikasi status muncul di daftar. |
| Pelamar dapat undangan baru | Notifikasi undangan muncul. |
| Recruiter dapat lamaran baru | Notifikasi lamaran muncul. |
| Pelamar merespons undangan | Recruiter melihat notifikasi respons. |
| Admin menarik lowongan | Recruiter pemilik melihat notifikasi withdrawal. |
| Akun B membuka notifikasi milik A | Akses ditolak. |
| Target tidak tersedia | UI pesan aman tanpa data sensitif. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Seluruh 5 event P0 tampil
- [ ] Notifikasi milik user sendiri saja
- [ ] Navigasi aman dan state kosong
- [ ] Tidak tergantung fitur P1 mark-read/email

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

BE M12 menghasilkan events dari M08, M10, M11, M13; header M01 memuat link notifikasi.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M12 Notification System dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
