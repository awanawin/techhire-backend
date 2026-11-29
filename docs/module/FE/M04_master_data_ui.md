# M04 | Frontend - Master Data UI

**Proyek:** TechHire-2026  
**Dokumen:** Panduan implementasi Frontend  
**Sprint:** Sprint 1 dan Sprint 4 (Minggu 2 (selector), Minggu 11 (kelola admin))  
**Acuan BE:** M04 Master Data  
**BRD P0:** BR-ADM-02, BR-APP-02, BR-REC-04  
**Tanggal:** 22 November 2026  
**Status:** Spesifikasi dan rencana; belum membuktikan fitur sudah diimplementasikan.

> **Baseline aktor:** Dokumen ini mengacu pada BRD v2.3: empat role akun Pelamar (APPLICANT), Recruiter, Admin, dan Super Admin; Guest adalah pengunjung tanpa akun. Diskusi lanjutan tentang penghapusan Super Admin perlu revisi resmi BRD/BE bila jadi keputusan final.

> **Arsitektur FE:** Laravel 12 + Blade + Livewire + Tailwind CSS v3 untuk antarmuka web, Filament v3 untuk administrasi. Endpoint `/api/...` pada paket BE adalah kontrak rancangan; halaman web dapat memanggil service Laravel langsung lewat Livewire dan session auth.

## 1. Tujuan modul

Menyiapkan pilihan kategori/skill pada seluruh form dan panel pengelolaan master yang benar untuk Admin/Super Admin.

## 2. Cakupan fitur Frontend

- Kategori dan skill aktif dipakai di filter katalog, form lowongan, dan profil Pelamar.
- Panel Filament untuk melihat, membuat, mengedit, dan mengaktifkan/menonaktifkan master.
- Penghapusan hanya untuk item belum digunakan; item sudah dipakai tidak dihapus, melainkan dinonaktifkan.
- UI mempertahankan label master lama pada riwayat meskipun item dinonaktifkan.

## 3. Halaman, aktor, dan tujuan UI

| Route / lokasi rancangan | Aktor | Fungsi tampilan |
| --- | --- | --- |
| Dropdown kategori | Guest / Recruiter | Kategori aktif sesuai kebutuhan filter dan publikasi. |
| Pencarian skill | Pelamar / Recruiter | Pilihan skill aktif dengan ID unik. |
| `/admin/categories` | Admin / Super Admin | Filament CategoryResource, urut dan cari. |
| `/admin/skills` | Admin / Super Admin | Filament SkillResource dengan aksi status. |

**Catatan route:** URL web adalah rekomendasi nama route yang harus disepakati FE–BE; bukan klaim route sudah tersedia. Rute administrasi Filament bisa mempunyai slug berbeda dari tabel dan perlu dicek saat resource dibuat.

## 4. Struktur file FE yang disarankan

- `app/Filament/Admin/Resources/CategoryResource.php` - usulan resource baru
- `app/Filament/Admin/Resources/SkillResource.php` - usulan resource baru
- `resources/views/components/ui/category-select.blade.php`
- `app/Livewire/Shared/SkillPicker.php`
- `tests/Feature/` - peran panel dan penghapusan master

Pisahkan **Blade** untuk struktur presentasi, **Livewire** untuk interaksi form/daftar, dan **service/Policy Laravel (BE)** untuk aturan bisnis serta otorisasi.

## 5. Langkah implementasi FE

1. Definisikan bentuk objek yang diterima UI: `id`, `name`, `is_active`; pastikan filter hanya opsi aktif yang boleh dipilih untuk record baru.
2. Buat komponen dropdown kategori dan pencarian skill reusable untuk M03, M06, M07.
3. Di Filament, buat resource Category/Skill yang terpisah dari `UserResource` template.
4. Saat delete, tampilkan dialog; jika dipakai pada lamaran/lowongan, tampilkan alasan delete ditolak dan tawarkan tombol Nonaktifkan.
5. Saat item sudah nonaktif, cegah pemilihan untuk record baru tetapi tetap tampilkan label pada detail data historis.
6. Uji bahwa role Pelamar/Recruiter tidak dapat membuka /admin/master secara langsung.

## 6. Kontrak integrasi dengan Backend

| Kebutuhan data / aksi | Sumber atau route acuan | Catatan integrasi |
| --- | --- | --- |
| Pilihan publik | `GET /api/categories`, `GET /api/skills?search=` | Hanya master aktif di pilihan baru; cache ringan boleh jika disetujui. |
| Kelola kategori | Filament Resource; padanan API `/api/admin/categories` | BE cek referensi sebelum hapus. |
| Kelola skill | Filament Resource; padanan API `/api/admin/skills` | BE cek referensi sebelum hapus, bukan hanya disable button. |

**Aturan integrasi:** bila BE menyediakan REST API untuk Flutter, web Blade/Livewire tetap boleh memakai service internal yang sama. Jangan menduplikasi rumus skor, pembatasan hak akses, atau transisi status hanya di FE.

## 7. Validasi, keamanan, dan kondisi tepi

- Peran admin saja dapat mengakses resource.
- Skill/category yang sedang digunakan tidak dapat dihapus walau user mengirim request langsung.
- Field nama wajib dan duplikat ditangani BE; FE menampilkan pesan dari server.
- Item nonaktif hilang dari opsi pemilihan baru, tetapi historis tetap dapat dibaca.

Server tetap menjadi sumber kebenaran untuk akses, kepemilikan data, validasi berkas, batas waktu, dan perubahan status.

## 8. Skenario uji penerimaan FE

| Skenario uji | Hasil yang diharapkan |
| --- | --- |
| Pelamar memilih skill | Hanya skill aktif muncul. |
| Admin menambah master valid | Item muncul di picker setelah refresh. |
| Admin menambah nama duplikat | Error duplikasi terbaca. |
| Hapus master belum dipakai | Berhasil dengan konfirmasi. |
| Hapus master yang dipakai | Ditolak, disarankan nonaktif. |
| Recruiter mengakses Filament master | Ditolak. |

Hasil uji **belum diisi**; QA memberi status Lulus/Gagal setelah sistem berjalan.

## 9. Definition of Done

- [ ] Picker kategori/skill dapat dipakai lintas modul
- [ ] Resource admin dengan search dan state tersedia
- [ ] Aturan delete/nonaktif tercermin di UI
- [ ] Akses dan kasus negatif teruji

**Bukti minimum:** screenshot desktop + mobile untuk halaman terkait, link pull request, dan bukti uji happy path serta minimal satu negative path.

## 10. Dependensi dan handoff

M01-M02 dan BE M04. Picker harus siap sebelum Sprint 2, administrasi CRUD penuh dapat dipoles Sprint 4.

**Handoff FE–BE:** sepakati route/parameter dan bentuk error, lakukan uji integrasi bersama, catat kekurangan backend sebagai issue; jangan mengasumsikan endpoint rancangan sudah berjalan.

## 11. Referensi

- BRD TechHire-2026 v2.3, kebutuhan dan aturan yang disebut pada metadata modul.
- M04 Master Data dari ZIP `TechHire_13_Modul_PDF_dan_MD(1).zip` (nomor modul yang sepadan).
- Repository boilerplate: `https://github.com/dudungsss/boilerplate-new`.
- Dokumen rancangan ini harus disesuaikan jika keputusan final aktor atau kontrak backend berubah.
