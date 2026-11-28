<div align="center">

# 🚀 TechHire — Backend API

**Connecting Talent with Opportunity.**

Platform recruitment berbasis REST API yang menghubungkan **Applicant** (pencari kerja) dengan **Recruiter** (perusahaan).

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-003545?style=for-the-badge&logo=mariadb&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![Filament](https://img.shields.io/badge/Filament_v3-FDAE4B?style=for-the-badge&logoColor=black)

</div>

---

## 📑 Daftar Isi

- [Tentang Project](#-tentang-project)
- [Tech Stack](#-tech-stack)
- [Fitur Utama](#-fitur-utama)
- [User Roles](#-user-roles)
- [Instalasi & Menjalankan Project](#-instalasi--menjalankan-project)
- [Custom Commands](#-custom-commands)
- [Modul Backend](#-modul-backend)
- [API Routes](#-api-routes)
- [Testing](#-testing)
- [Security](#-security)
- [Project Structure](#-project-structure)
- [Development Status](#-development-status)

---

## 📖 Tentang Project

TechHire menyediakan pengelolaan profil, lowongan pekerjaan, lamaran, pencocokan skill, proses screening, undangan interview, serta notifikasi.

Project dikembangkan untuk pembelajaran dan implementasi backend recruitment system berbasis Laravel dengan pendekatan **modular**, **REST API**, dan **containerized environment**.

---

## 🛠 Tech Stack

| Komponen | Teknologi |
|---|---|
| Backend | Laravel |
| Database | MariaDB |
| Containerization | Docker & Docker Compose |
| Authentication | Laravel Sanctum |
| Admin Panel | Filament v3 |
| API Format | REST API (JSON) |
| Testing | cURL |
| Timezone | `Asia/Jakarta` |

---

## ✨ Fitur Utama

| Applicant | Recruiter | Sistem |
|---|---|---|
| Profile management | Recruiter & company profile | Multi-role auth & authorization |
| CV upload & download (privat) | CRUD lowongan pekerjaan | Master category & skill |
| Portfolio management | Publish & withdraw lowongan | Skill matching system |
| Skill management | Application screening | Notification system |
| Job catalog & filtering | Interview invitation | Read & unread notification |
| Job application | — | — |
| Interview response | — | — |

---

## 👥 User Roles

| Role | Deskripsi |
|---|---|
| `APPLICANT` | Pengguna yang mencari dan melamar pekerjaan |
| `RECRUITER` | Perusahaan atau perekrut yang mengelola lowongan dan pelamar |
| `ADMIN` | Administrator sistem |
| `SUPER_ADMIN` | Administrator dengan akses tertinggi |

---

## ⚙️ Instalasi & Menjalankan Project

### Requirements

- Docker
- Docker Compose
- Git

### 1. Clone repository

```bash
git clone <repository-url>
cd techhiree
```

### 2. Konfigurasi environment

```bash
cd src
cp .env.example .env
```

Sesuaikan konfigurasi database di `.env` dengan environment Docker yang digunakan.

### 3. Jalankan container

Dari root project:

```bash
dcu
```

### 4. Generate application key

```bash
dca key:generate
```

### 5. Migrasi database

```bash
dca migrate
```

### 6. Seed database

```bash
dca db:seed
```

### 7. Clear cache (jika diperlukan)

```bash
dca optimize:clear
```

> [!NOTE]
> `dcu` dan `dca` adalah custom command (alias). Lihat [Custom Commands](#-custom-commands) untuk detail dan padanan perintah Docker Compose biasa.

---

## ⌨️ Custom Commands

Project memakai beberapa custom command untuk mempercepat development.

| Command | Fungsi |
|---|---|
| `dcu` | Menjalankan Docker Compose (`up`) |
| `dcd` | Menghentikan container Docker Compose (`down`) |
| `dca` | Menjalankan perintah Artisan di container PHP |
| `Dcm` | Membuat scaffold model, migration, seeder, controller, dan Filament resource |

Contoh penggunaan:

```bash
dca migrate
dca route:list --path=api
dca optimize:clear
dca make:middleware RoleMiddleware
```

> [!TIP]
> Belum punya alias ini? Pakai perintah Docker Compose biasa. Ganti `<php-service>` dengan nama service PHP di `docker-compose.yml`.
>
> ```bash
> docker compose up -d                                  # = dcu
> docker compose down                                   # = dcd
> docker compose exec <php-service> php artisan migrate # = dca migrate
> ```

---

## 🧩 Modul Backend

<details>
<summary><b>1. Database & Migration</b></summary>

Mengelola struktur database dan relasi antar tabel menggunakan Laravel Migration.

- Pembuatan struktur tabel
- Foreign key dan relational database
- Migration management
- Database seeding
- Data integrity

</details>

<details>
<summary><b>2. Authentication & Authorization</b></summary>

Autentikasi berbasis token menggunakan Laravel Sanctum.

- Register, login, logout
- Get authenticated user
- Token authentication
- Role-based access control
- Middleware role
- Proteksi endpoint

</details>

<details>
<summary><b>3. Applicant Management</b></summary>

Mengelola data pencari kerja.

- Profile applicant & update informasi personal
- CV management (upload & download)
- Portfolio
- Applicant skills

</details>

<details>
<summary><b>4. Master Data</b></summary>

Data referensi yang digunakan dalam sistem.

**Category**
- Daftar kategori pekerjaan
- Pengelolaan kategori aktif/nonaktif

**Skill**
- Daftar skill
- Pengelolaan skill aktif/nonaktif
- Relasi skill dengan applicant dan lowongan

</details>

<details>
<summary><b>5. Recruiter Management</b></summary>

Mengelola data recruiter dan perusahaan.

- Recruiter profile
- Verification status
- Company profile & informasi perusahaan
- Validasi recruiter sebelum publikasi lowongan

</details>

<details>
<summary><b>6. Job Management</b></summary>

Recruiter mengelola lowongan pekerjaan miliknya.

- Create, update, publish, withdraw job
- Pengelolaan required skills
- Validasi: status recruiter, company profile, deadline, kategori, salary range

**Status lowongan**

| Status | Deskripsi |
|---|---|
| `DRAFT` | Lowongan sedang dibuat, belum dipublikasikan |
| `PUBLISHED` | Lowongan tersedia untuk applicant |
| `WITHDRAWN` | Lowongan ditarik oleh recruiter |

</details>

<details>
<summary><b>7. Job Catalog</b></summary>

Applicant mencari dan melihat lowongan yang tersedia.

- Daftar & detail lowongan published
- Search berdasarkan keyword
- Filter: kategori, lokasi, tipe pekerjaan, tingkat pengalaman
- Sorting lowongan

> Applicant hanya dapat mengakses lowongan yang memenuhi status publikasi dan ketentuan deadline.

</details>

<details>
<summary><b>8. Application & Skill Matching</b></summary>

Mengelola proses applicant melamar pekerjaan.

- Submit application dengan cover letter & portfolio URL
- Validasi duplikasi lamaran
- Skill matching: matched skills, missing skills, match score
- Snapshot hasil matching saat lamaran dikirim

**Cara kerja matching**

Sistem membandingkan skill applicant dengan required skills lowongan:

| Output | Arti |
|---|---|
| **Matched Skills** | Skill yang dimiliki applicant dan dibutuhkan pekerjaan |
| **Missing Skills** | Skill yang dibutuhkan tetapi belum dimiliki applicant |
| **Match Score** | Persentase kesesuaian skill |

> Hasil matching disimpan pada lamaran, sehingga **tidak berubah** meskipun applicant memperbarui skill profilnya di kemudian hari.

</details>

<details>
<summary><b>9. Screening & Interview</b></summary>

Recruiter melakukan seleksi applicant dan mengelola undangan interview.

**Application status**

| Status | Deskripsi |
|---|---|
| `PENDING` | Lamaran baru masuk |
| `REVIEWED` | Lamaran sudah ditinjau |
| `SHORTLISTED` | Applicant masuk kandidat pilihan |
| `ACCEPTED` | Applicant diterima |
| `REJECTED` | Applicant ditolak |

> Transisi status divalidasi backend agar tidak terjadi perubahan status yang tidak sesuai alur.

**Interview management**
- Membuat undangan interview, menentukan jadwal, menambahkan catatan
- Applicant melihat, mengonfirmasi, atau menolak undangan

| Interview Status | Deskripsi |
|---|---|
| `SENT` | Undangan dikirim |
| `CONFIRMED` | Applicant mengonfirmasi |
| `DECLINED` | Applicant menolak |

</details>

<details>
<summary><b>10. Notification System</b></summary>

Notifikasi internal mengenai aktivitas recruitment.

**Event notifikasi**

| Event | Penerima |
|---|---|
| Applicant mengirim lamaran | Recruiter |
| Status lamaran diperbarui | Applicant |
| Undangan interview dibuat | Applicant |
| Respons interview diberikan | Recruiter |

**Fitur**
- Daftar & detail notifikasi
- Filter notifikasi belum dibaca
- Mark as read & mark all as read
- Unread notification counter
- Referensi notifikasi ke application atau interview

</details>

---

## 🔌 API Routes

**Base URL (development):**

```text
https://localhost/api
```

> [!IMPORTANT]
> Development memakai sertifikat HTTPS lokal, jadi pengujian cURL memakai flag `-k` atau `-sk`.

### Authentication

| Method | Endpoint | Deskripsi |
|---|---|---|
| `POST` | `/register` | Registrasi pengguna |
| `POST` | `/login` | Login |
| `POST` | `/logout` | Logout |
| `GET` | `/user` | Informasi user login |

### Notifications

| Method | Endpoint | Deskripsi |
|---|---|---|
| `GET` | `/notifications` | Daftar notifikasi |
| `GET` | `/notifications/{id}` | Detail notifikasi |
| `PATCH` | `/notifications/{id}/read` | Tandai notifikasi dibaca |
| `PATCH` | `/notifications/read-all` | Tandai semua notifikasi dibaca |

### Applicant

| Method | Endpoint | Deskripsi |
|---|---|---|
| `GET` `PUT` | `/applicant/profile` | Profil applicant |
| `GET` `POST` | `/applicant/cv` | CV management |
| `GET` | `/applicant/cv/download` | Download CV |
| `GET` `POST` `DELETE` | `/applicant/portfolio` | Portfolio management |
| `GET` `POST` `DELETE` | `/applicant/skills` | Applicant skills |
| `GET` | `/applicant/interviews` | Daftar undangan interview |
| `PATCH` | `/applicant/interviews/{id}/respond` | Respons interview |

### Job Catalog

| Method | Endpoint | Deskripsi |
|---|---|---|
| `GET` | `/jobs` | Daftar lowongan |
| `GET` | `/jobs/{id}` | Detail lowongan |
| `POST` | `/jobs/{id}/applications` | Melamar pekerjaan |

### Recruiter

| Method | Endpoint | Deskripsi |
|---|---|---|
| `GET` | `/recruiter/profile` | Profil recruiter |
| `GET` `POST` | `/recruiter/company` | Company profile |
| `GET` `POST` | `/recruiter/jobs` | Daftar & tambah lowongan |
| `GET` `PUT` | `/recruiter/jobs/{id}` | Detail & update lowongan |
| `PATCH` | `/recruiter/jobs/{id}/publish` | Publish lowongan |
| `PATCH` | `/recruiter/jobs/{id}/withdraw` | Withdraw lowongan |
| `GET` | `/recruiter/jobs/{id}/applications` | Daftar pelamar |
| `PATCH` | `/recruiter/applications/{id}/status` | Update status lamaran |
| `POST` | `/recruiter/applications/{id}/interviews` | Membuat undangan interview |

> Endpoint di atas adalah ringkasan per modul. Detail request, response, dan middleware ada di `routes/api.php`.

---

## 🧪 Testing

Pengujian backend dilakukan dengan HTTP request melalui cURL.

**Login**

```bash
curl -sk -X POST https://localhost/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "applicant.test@techhire.test",
    "password": "TechHire123!"
  }'
```

**Request dengan token**

```bash
curl -sk https://localhost/api/jobs \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN"
```

### Testing Coverage

<table>
<tr>
<td valign="top">

**Auth & Applicant**
- [x] Authentication & login
- [x] Role authorization
- [x] Applicant profile
- [x] CV upload & download
- [x] Portfolio
- [x] Applicant skills

</td>
<td valign="top">

**Master & Recruiter**
- [x] Master category
- [x] Master skills
- [x] Recruiter profile
- [x] Company profile
- [x] Job CRUD
- [x] Publish & withdraw job

</td>
<td valign="top">

**Application & Interview**
- [x] Job catalog
- [x] Job filtering
- [x] Application submission
- [x] Skill matching
- [x] Match snapshot
- [x] Screening status
- [x] Interview invitation
- [x] Interview response

</td>
<td valign="top">

**Notification**
- [x] Notification creation
- [x] Notification listing
- [x] Unread filtering
- [x] Mark as read
- [x] Mark all as read

</td>
</tr>
</table>

---

## 🔒 Security

- Token-based authentication menggunakan Sanctum
- Role-based authorization
- Endpoint protection
- Ownership validation
- Validasi request
- Private CV storage
- Pembatasan akses data berdasarkan user
- Validasi perubahan status application dan interview
- Database transaction pada proses kritis

---

## 📁 Project Structure

```text
techhiree/
├── docker-compose.yml
└── src/
    ├── app/
    │   ├── Filament/
    │   ├── Http/
    │   │   ├── Controllers/
    │   │   │   └── Api/
    │   │   ├── Middleware/
    │   │   └── Requests/
    │   ├── Models/
    │   └── Services/
    ├── database/
    │   ├── migrations/
    │   └── seeders/
    ├── routes/
    │   └── api.php
    ├── storage/
    └── README.md
```

---

## 📊 Development Status

| Stage | Module | Status |
|:---:|---|:---:|
| 1 | Database & Migration | ✅ Completed |
| 2 | Authentication & Authorization | ✅ Completed |
| 3 | Applicant Management | ✅ Completed |
| 4 | Master Data | ✅ Completed |
| 5 | Recruiter Management | ✅ Completed |
| 6 | Job Catalog | ✅ Completed |
| 7 | Application & Skill Matching | ✅ Completed |
| 8 | Screening & Interview | ✅ Completed |
| 9 | Notification System | ✅ Completed |
| 10 | Testing & Security Audit | 🔄 Next Phase |

---

<div align="center">

**TechHire — Connecting Talent with Opportunity.**

</div>
