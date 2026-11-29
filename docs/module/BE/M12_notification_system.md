# Modul 12: Notification System

**Proyek:** TechHire  
**Jenis:** Dokumen spesifikasi & panduan implementasi  
**Status:** Direncanakan  
**Versi:** 1.0 | 22 November 2026  
**Stack acuan:** Laravel 12, PHP, MariaDB, Sanctum, Filament, Spatie Permission, Docker

> **Keterangan:** Bagian API dan alur berstatus rancangan bila belum dibuktikan oleh pengujian dalam percakapan. Dokumen ini adalah panduan implementasi, bukan bukti bahwa semua fitur sudah selesai.

## 1. Tujuan modul

Mencatat notifikasi yang relevan bagi user, terutama perubahan seleksi dan undangan wawancara, dengan referensi ke objek sumber.

## 2. Cakupan fitur

- Pembuatan notifikasi saat event aplikasi: hasil seleksi, undangan interview, dan respons wawancara.
- Daftar notifikasi untuk akun yang sedang login.
- Navigasi dari notifikasi ke objek terkait menggunakan `ref_type` dan `ref_id` yang tervalidasi.
- Membatasi pengiriman dan pembacaan hanya ke penerima yang tepat.

## 3. Struktur data dan relasi

- `notifications` custom TechHire: `user_id`, `type`, `message`, `ref_type`, `ref_id`, timestamps.
- `users` 1:N notifikasi internal.
- `applications` dan `interview_invitations` sebagai sumber peristiwa.

## 4. Antarmuka atau endpoint

| Metode | Lokasi | Kegunaan |
| --- | --- | --- |
| GET | /api/notifications | Notifikasi milik token |
| GET | /api/notifications/{id} | Detail notifikasi milik token |
| POST | /api/internal/events/... | Bukan endpoint publik; event internal aplikasi |

**Catatan:** Nama endpoint yang belum diimplementasikan bersifat usulan kontrak API. Seluruh route privat harus menggunakan autentikasi dan otorisasi yang sesuai.

## 5. Aturan bisnis dan validasi

- Query selalu menggunakan `user_id` dari token, bukan parameter penerima dari client.
- Jangan mengirim pesan berisi token akses, password, CV, atau data pribadi tidak perlu.
- Saat membuat notifikasi dari proses transaksi, gunakan event after-commit atau strategi idempotent agar tidak mengirim untuk transaksi yang rollback.
- `ref_type`/`ref_id` adalah metadata navigasi; target harus dicek izin aksesnya lagi saat dibuka.
- Tabel custom ini bukan tabel `notifications` default Laravel yang biasanya memakai `notifiable_type`, `notifiable_id`, `data`, `read_at`. Jangan memakai channel database bawaan tanpa menyesuaikan skema.
- Skema saat ini tidak punya `read_at`. Fitur tandai dibaca/unread perlu migration baru; dokumen ini hanya memasukkan daftar/detail sebagai MVP awal.

## 6. Langkah implementasi

1. Buat `NotificationService` agar peristiwa domain dapat memanggil format pesan yang konsisten.
2. Integrasikan event perubahan application status dari Modul 10 dan interview dari Modul 11.
3. Buat API index/detail dengan filter pemilik dan pagination.
4. Beri jenis notifikasi enum aplikasi (konstanta kode), meskipun `type` tersimpan sebagai string.
5. Tambahkan pengujian idempotensi pengiriman serta target referensi yang telah dihapus.

## 7. Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Perubahan status aplikasi | Notifikasi dibuat untuk pelamar yang benar. |
| Undangan interview | Notifikasi dibuat untuk penerima yang benar. |
| User lain membaca notifikasi | 403 atau 404. |
| Event transaksi rollback | Tidak muncul notifikasi palsu. |
| Referensi sudah tidak ada | API tetap aman tanpa error 500. |
| Daftar banyak item | Pagination dan urutan terbaru berfungsi. |

## 8. Definition of Done

- [ ] Notifikasi penting dari modul terkait tercatat.
- [ ] List/detail privat dan teruji.
- [ ] Payload tidak membocorkan dokumen sensitif.
- [ ] Keputusan fitur read/unread dinyatakan jelas.

## 9. Integrasi dan catatan pengerjaan

Karena model bernama `App\Models\Notification` juga ada, gunakan import yang eksplisit agar tidak tertukar dengan `Illuminate\Notifications\Notification`. Jika ingin read/unread, tambahkan `read_at` melalui migration baru.

**Ketergantungan:** Membutuhkan fondasi database dan autentikasi; selaraskan implementasi dengan modul terkait.

---

*Dokumentasi internal proyek TechHire. Review kontrak API dan kebijakan izin sebelum digunakan di lingkungan produksi.*
