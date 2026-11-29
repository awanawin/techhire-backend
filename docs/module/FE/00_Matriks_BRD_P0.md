# Matriks Keterlacakan P0: BRD vs 13 Modul Frontend

**Sumber:** BRD TechHire v2.3, Tabel kebutuhan fungsional dan nonfungsional P0.  
**Tanggal:** 22 November 2026  
**Status pengujian:** Belum diuji; tabel memetakan cakupan rencana, bukan bukti kelulusan.

| ID BRD | Modul FE | Bukti tampilan / kriteria utama |
| --- | --- | --- |
| BR-AUTH-01 | M02 | Form register Pelamar/Recruiter |
| BR-AUTH-02 | M02 | Form login dan logout |
| BR-AUTH-03 | M01, M02, M13 | Guard menu dan akses panel |
| BR-REC-01 | M02, M05 | Status awal Pending |
| BR-REC-02 | M05 | Profil perusahaan |
| BR-REC-03 | M06 | Draft boleh belum lengkap |
| BR-REC-04 | M04, M05, M06 | Publish valid + Verified |
| BR-REC-05 | M06 | Kunci skill setelah ada lamaran |
| BR-REC-06 | M06 | Withdraw final |
| BR-REC-07 | M06 | Delete jika belum ada lamaran |
| BR-JOB-01 | M07 | Katalog hanya terbuka WIB |
| BR-JOB-02 | M07 | Pencarian teks |
| BR-JOB-03 | M07 | Filter gabungan |
| BR-JOB-04 | M10 | Proses lamaran dari lowongan tertutup |
| BR-APP-01 | M03 | Biodata, CV, portfolio |
| BR-APP-02 | M03, M04 | Pilihan skill master aktif |
| BR-SKM-01 | M09 | Preview score/matched/missing |
| BR-SKM-02 | M08, M09 | Snapshot saat submit |
| BR-SKM-03 | M09, M10 | Ranking skor dan tanggal |
| BR-LAM-01 | M03, M08 | CV PDF/DOCX <=5MB, salinan |
| BR-LAM-02 | M08 | Satu lamaran per lowongan |
| BR-LAM-03 | M08 | Riwayat hanya milik sendiri |
| BR-LAM-04 | M07, M08 | Tolak lamaran lowongan tidak terbuka |
| BR-SCR-01 | M10 | Detail & berkas recruiter pemilik |
| BR-SCR-02 | M10 | Transisi status sah |
| BR-INV-01 | M11 | Shortlisted + jadwal + lokasi/link + satu aktif |
| BR-INV-02 | M11 | Sent -> Confirmed/Declined |
| BR-NOT-01 | M12 | Status berubah & undangan ke Pelamar |
| BR-NOT-02 | M12 | Lamaran baru/respons/withdraw ke Recruiter |
| BR-ADM-01 | M05, M13 | Verified/Rejected oleh Admin |
| BR-ADM-02 | M04, M13 | Kelola master delete/nonaktif |
| BR-ADM-03 | M06, M13 | Moderasi withdraw final |
| BR-ADM-04 | M13 | Super Admin buat/hapus Admin |
| BR-ADM-05 | M13 | Super Admin ubah Admin<->Super Admin |
| NFR-SEC-01 | M08, M10, M13 | Detail lamaran privat |
| NFR-SEC-02 | M03, M08, M10, M13 | CV privat |
| NFR-USA-01 | M01, M02, M06, M08 | Validasi jelas dan spesifik |

## Kasus uji khusus dan pengingat

- Lampiran A BRD memuat 12 kasus skor A-01 s.d. A-12. Perhitungan resmi wajib diuji BE; FE harus menampilkan hasil sesuai snapshot.
- BRD v2.3 melarang Admin/Super Admin membaca detail lamaran/CV, bahkan via direct URL.
- Fitur P1 **tidak wajib** pada paket ini: password reset, login Google, bookmark, rekomendasi lowongan, ringkasan dashboard Recruiter, email notifikasi, mark-read, penutupan lowongan terjadwal.
- Modul FE M01–M13 mempertahankan kesesuaian nomor dengan ZIP BE M01–M13, meskipun fokus teknis M01 adalah fondasi presentasi bukan migrasi DB.
- Keputusan terbaru penghapusan Super Admin perlu perubahan dokumen resmi agar BR-ADM-04/05 tidak salah dianggap sudah selesai atau ditiadakan.
