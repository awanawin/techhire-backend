\# TechHire — Backend API\
\
\*\*TechHire\*\* adalah platform recruitment berbasis REST API yang menghubungkan pencari kerja (Applicant) dengan perusahaan (Recruiter). Sistem ini menyediakan pengelolaan profil, lowongan pekerjaan, lamaran, pencocokan skill, proses screening, undangan interview, serta notifikasi.\
\
\##  Tech Stack\
\
\- \*\*Backend:\*\* Laravel\
\- \*\*Database:\*\* MariaDB\
\- \*\*Containerization:\*\* Docker & Docker Compose\
\- \*\*Authentication:\*\* Laravel Sanctum\
\- \*\*Admin Panel:\*\* Filament v3\
\- \*\*API Format:\*\* REST API (JSON)\
\- \*\*Testing:\*\* cURL\
\- \*\*Timezone:\*\* Asia/Jakarta\
\
\##  Fitur Utama\
\
\- Multi-role authentication & authorization\
\- Applicant profile management\
\- CV upload dan download secara privat\
\- Portfolio management\
\- Skill management\
\- Master category dan skill\
\- Recruiter & company profile\
\- CRUD lowongan pekerjaan\
\- Job catalog & filtering\
\- Job application\
\- Skill matching system\
\- Application screening\
\- Interview invitation & response\
\- Notification system\
\- Read & unread notification management\
\
\##  User Roles\
\
\| Role | Deskripsi |\
\|---|---|\
\| \`APPLICANT\` | Pengguna yang mencari dan melamar pekerjaan |\
\| \`RECRUITER\` | Perusahaan atau perekrut yang mengelola lowongan dan pelamar |\
\| \`ADMIN\` | Administrator sistem |\
\| \`SUPER_ADMIN\` | Administrator dengan akses tertinggi |\
\
\##  Modul Backend\
\
\### 1. Database & Migration\
\
Mengelola struktur database dan relasi antar tabel menggunakan Laravel Migration.\
\
Fitur:\
\- Pembuatan struktur tabel.\
\- Foreign key dan relational database.\
\- Migration management.\
\- Database seeding.\
\- Data integrity.\
\
\### 2. Authentication & Authorization\
\
Menggunakan Laravel Sanctum untuk autentikasi berbasis token.\
\
Fitur:\
\- Register.\
\- Login.\
\- Logout.\
\- Get authenticated user.\
\- Token authentication.\
\- Role-based access control.\
\- Middleware role.\
\- Proteksi endpoint.\
\
\### 3. Applicant Management\
\
Mengelola data pencari kerja.\
\
Fitur:\
\- Profile applicant.\
\- Update informasi personal.\
\- CV management.\
\- Upload dan download CV.\
\- Portfolio.\
\- Applicant skills.\
\- Pengelolaan skill yang dimiliki.\
\
\### 4. Master Data\
\
Mengelola data referensi yang digunakan dalam sistem.\
\
\*\*Category:\*\*\
\- Daftar kategori pekerjaan.\
\- Pengelolaan kategori aktif/nonaktif.\
\
\*\*Skill:\*\*\
\- Daftar skill.\
\- Pengelolaan skill aktif/nonaktif.\
\- Relasi skill dengan applicant dan lowongan.\
\
\### 5. Recruiter Management\
\
Mengelola data recruiter dan perusahaan.\
\
Fitur:\
\- Recruiter profile.\
\- Verification status.\
\- Company profile.\
\- Informasi perusahaan.\
\- Validasi recruiter sebelum publikasi lowongan.\
\
\### 6. Job Management\
\
Recruiter dapat mengelola lowongan pekerjaan miliknya.\
\
Fitur:\
\- Create job.\
\- Update job.\
\- Publish job.\
\- Withdraw job.\
\- Pengelolaan required skills.\
\- Validasi status recruiter.\
\- Validasi company profile.\
\- Validasi deadline.\
\- Validasi kategori.\
\- Validasi salary range.\
\
Status lowongan:\
\
\| Status | Deskripsi |\
\|---|---|\
\| \`DRAFT\` | Lowongan sedang dibuat dan belum dipublikasikan |\
\| \`PUBLISHED\` | Lowongan tersedia untuk applicant |\
\| \`WITHDRAWN\` | Lowongan ditarik oleh recruiter |\
\
\### 7. Job Catalog\
\
Applicant dapat mencari dan melihat lowongan yang tersedia.\
\
Fitur:\
\- Daftar lowongan published.\
\- Detail lowongan.\
\- Search berdasarkan keyword.\
\- Filter kategori.\
\- Filter lokasi.\
\- Filter tipe pekerjaan.\
\- Filter tingkat pengalaman.\
\- Sorting lowongan.\
\
Applicant hanya dapat mengakses lowongan yang memenuhi status publikasi dan ketentuan deadline.\
\
\### 8. Application & Skill Matching\
\
Mengelola proses applicant melamar pekerjaan.\
\
Fitur:\
\- Submit application.\
\- Cover letter.\
\- Portfolio URL.\
\- Validasi duplikasi lamaran.\
\- Skill matching.\
\- Matched skills.\
\- Missing skills.\
\- Match score.\
\- Snapshot hasil matching ketika lamaran dikirim.\
\
Hasil matching disimpan pada lamaran agar tidak berubah meskipun applicant memperbarui skill profilnya di kemudian hari.\
\
\*\*Matching Score:\*\*\
\
Sistem membandingkan skill applicant dengan required skills pada lowongan.\
\
\- Matched Skills: skill yang dimiliki applicant dan dibutuhkan pekerjaan.\
\- Missing Skills: skill yang dibutuhkan tetapi belum dimiliki applicant.\
\- Match Score: persentase kesesuaian skill.\
\
\### 9. Screening & Interview\
\
Recruiter dapat melakukan proses seleksi applicant dan mengelola undangan interview.\
\
\*\*Application status:\*\*\
\
\| Status | Deskripsi |\
\|---|---|\
\| \`PENDING\` | Lamaran baru masuk |\
\| \`REVIEWED\` | Lamaran sudah ditinjau |\
\| \`SHORTLISTED\` | Applicant masuk kandidat pilihan |\
\| \`ACCEPTED\` | Applicant diterima |\
\| \`REJECTED\` | Applicant ditolak |\
\
Transisi status divalidasi oleh backend agar tidak terjadi perubahan status yang tidak sesuai alur.\
\
\*\*Interview management:\*\*\
\- Membuat undangan interview.\
\- Menentukan jadwal.\
\- Menambahkan catatan interview.\
\- Applicant melihat undangan.\
\- Applicant mengonfirmasi undangan.\
\- Applicant menolak undangan.\
\
\| Interview Status | Deskripsi |\
\|---|---|\
\| \`SENT\` | Undangan dikirim |\
\| \`CONFIRMED\` | Applicant mengonfirmasi |\
\| \`DECLINED\` | Applicant menolak |\
\
\### 10. Notification System\
\
Sistem notifikasi internal untuk memberikan informasi kepada pengguna mengenai aktivitas recruitment.\
\
\*\*Event notifikasi:\*\*\
\
\| Event | Penerima |\
\|---|---|\
\| Applicant mengirim lamaran | Recruiter |\
\| Status lamaran diperbarui | Applicant |\
\| Undangan interview dibuat | Applicant |\
\| Respons interview diberikan | Recruiter |\
\
\*\*Fitur notification:\*\*\
\- Daftar notifikasi.\
\- Detail notifikasi.\
\- Filter notifikasi belum dibaca.\
\- Mark notification as read.\
\- Mark all as read.\
\- Unread notification counter.\
\- Notification reference ke application atau interview.\
\
\##  Security\
\
Implementasi keamanan backend meliputi:\
\
\- Token-based authentication menggunakan Sanctum.\
\- Role-based authorization.\
\- Endpoint protection.\
\- Ownership validation.\
\- Validasi request.\
\- Private CV storage.\
\- Pembatasan akses data berdasarkan user.\
\- Validasi perubahan status application.\
\- Validasi perubahan status interview.\
\- Transaction database pada proses kritis.\
\
\##  Instalasi & Menjalankan Project\
\
\### Requirements\
\
\- Docker\
\- Docker Compose\
\- Git\
\
\### 1. Clone repository\
\
\`\`\`bash\
git clone \<repository-url>\
cd techhiree\
\`\`\`\
\
\### 2. Konfigurasi environment\
\
Masuk ke folder Laravel:\
\
\`\`\`bash\
cd src\
cp .env.example .env\
\`\`\`\
\
Sesuaikan konfigurasi database pada \`.env\` dengan environment Docker yang digunakan.\
\
\### 3. Jalankan container\
\
Dari root project:\
\
\`\`\`bash\
dcu\
\`\`\`\
\
\> \`dcu\` merupakan custom command untuk menjalankan Docker Compose.\
\
\### 4. Generate application key\
\
\`\`\`bash\
dca key:generate\
\`\`\`\
\
\### 5. Migrasi database\
\
\`\`\`bash\
dca migrate\
\`\`\`\
\
\### 6. Seed database\
\
\`\`\`bash\
dca db:seed\
\`\`\`\
\
\### 7. Clear cache jika diperlukan\
\
\`\`\`bash\
dca optimize:clear\
\`\`\`\
\
\##  Custom Commands\
\
Project menggunakan beberapa custom command untuk mempercepat development.\
\
\| Command | Fungsi |\
\|---|---|\
\| \`dcu\` | Menjalankan Docker Compose (\`up\`) |\
\| \`dcd\` | Menghentikan container Docker Compose (\`down\`) |\
\| \`dca\` | Menjalankan perintah Artisan di container PHP |\
\| \`Dcm\` | Membuat scaffold model, migration, seeder, controller, dan Filament resource |\
\
Contoh penggunaan:\
\
\`\`\`bash\
dca migrate\
dca route:list --path=api\
dca optimize:clear\
dca make:middleware RoleMiddleware\
\`\`\`\
\
\##  API Routes\
\
Base URL development:\
\
\`\`\`text\
https\://localhost/api\
\`\`\`\
\
Karena development menggunakan sertifikat HTTPS lokal, pengujian menggunakan \`curl -k\` atau \`curl -sk\`.\
\
\### Authentication\
\
\| Method | Endpoint | Deskripsi |\
\|---|---|---|\
\| POST | \`/register\` | Registrasi pengguna |\
\| POST | \`/login\` | Login |\
\| POST | \`/logout\` | Logout |\
\| GET | \`/user\` | Informasi user login |\
\
\### Notifications\
\
\| Method | Endpoint | Deskripsi |\
\|---|---|---|\
\| GET | \`/notifications\` | Daftar notifikasi |\
\| GET | \`/notifications/{id}\` | Detail notifikasi |\
\| PATCH | \`/notifications/{id}/read\` | Tandai notifikasi dibaca |\
\| PATCH | \`/notifications/read-all\` | Tandai semua notifikasi dibaca |\
\
\### Applicant\
\
\| Method | Endpoint | Deskripsi |\
\|---|---|---|\
\| GET/PUT | \`/applicant/profile\` | Profil applicant |\
\| GET/POST | \`/applicant/cv\` | CV management |\
\| GET | \`/applicant/cv/download\` | Download CV |\
\| GET/POST/DELETE | \`/applicant/portfolio\` | Portfolio management |\
\| GET/POST/DELETE | \`/applicant/skills\` | Applicant skills |\
\| GET | \`/applicant/interviews\` | Daftar undangan interview |\
\| PATCH | \`/applicant/interviews/{id}/respond\` | Respons interview |\
\
\### Job Catalog\
\
\| Method | Endpoint | Deskripsi |\
\|---|---|---|\
\| GET | \`/jobs\` | Daftar lowongan |\
\| GET | \`/jobs/{id}\` | Detail lowongan |\
\| POST | \`/jobs/{id}/applications\` | Melamar pekerjaan |\
\
\### Recruiter\
\
\| Method | Endpoint | Deskripsi |\
\|---|---|---|\
\| GET | \`/recruiter/profile\` | Profil recruiter |\
\| GET/POST | \`/recruiter/company\` | Company profile |\
\| GET/POST | \`/recruiter/jobs\` | Daftar & tambah lowongan |\
\| GET/PUT | \`/recruiter/jobs/{id}\` | Detail & update lowongan |\
\| PATCH | \`/recruiter/jobs/{id}/publish\` | Publish lowongan |\
\| PATCH | \`/recruiter/jobs/{id}/withdraw\` | Withdraw lowongan |\
\| GET | \`/recruiter/jobs/{id}/applications\` | Daftar pelamar |\
\| PATCH | \`/recruiter/applications/{id}/status\` | Update status lamaran |\
\| POST | \`/recruiter/applications/{id}/interviews\` | Membuat undangan interview |\
\
\> Endpoint di atas merupakan ringkasan berdasarkan modul. Detail request, response, dan middleware dapat dilihat pada file \`routes/api.php\`.\
\
\##  Testing\
\
Pengujian backend dilakukan menggunakan HTTP request melalui cURL.\
\
Contoh request login:\
\
\`\`\`bash\
curl -sk -X POST https\://localhost/api/login \\\
-H "Accept: application/json" \\\
-H "Content-Type: application/json" \\\
-d '{\
&#x20;   "email": "applicant.test\@techhire.test",\
&#x20;   "password": "TechHire123!"\
}'\
\`\`\`\
\
Contoh request menggunakan token:\
\
\`\`\`bash\
curl -sk https\://localhost/api/jobs \\\
-H "Accept: application/json" \\\
-H "Authorization: Bearer TOKEN"\
\`\`\`\
\
\### Testing Coverage\
\
\- [x] Authentication & login\
\- [x] Role authorization\
\- [x] Applicant profile\
\- [x] CV upload & download\
\- [x] Portfolio\
\- [x] Applicant skills\
\- [x] Master category\
\- [x] Master skills\
\- [x] Recruiter profile\
\- [x] Company profile\
\- [x] Job CRUD\
\- [x] Publish & withdraw job\
\- [x] Job catalog\
\- [x] Job filtering\
\- [x] Application submission\
\- [x] Skill matching\
\- [x] Match snapshot\
\- [x] Screening status\
\- [x] Interview invitation\
\- [x] Interview response\
\- [x] Notification creation\
\- [x] Notification listing\
\- [x] Unread filtering\
\- [x] Mark as read\
\- [x] Mark all as read\
\
\##  Project Structure\
\
\`\`\`text\
techhiree/\
├── docker-compose.yml\
└── src/\
&#x20;   ├── app/\
&#x20;   │   ├── Http/\
&#x20;   │   │   ├── Controllers/\
&#x20;   │   │   │   └── Api/\
&#x20;   │   │   ├── Middleware/\
&#x20;   │   │   └── Requests/\
&#x20;   │   ├── Models/\
&#x20;   │   ├── Services/\
&#x20;   │   ├── Filament/\
&#x20;   │   ├── database/\
&#x20;   │   │   ├── migrations/\
&#x20;   │   │   └── seeders/\
&#x20;   │   ├── routes/\
&#x20;   │   │   └── api.php\
&#x20;   │   └── storage/\
&#x20;   └── README.md\
\`\`\`\
\
\##  Development Status\
\
\| Stage | Module | Status |\
\|---|---|---|\
\| 1 | Database & Migration | ✅ Completed |\
\| 2 | Authentication & Authorization | ✅ Completed |\
\| 3 | Applicant Management | ✅ Completed |\
\| 4 | Master Data | ✅ Completed |\
\| 5 | Recruiter Management | ✅ Completed |\
\| 6 | Job Catalog | ✅ Completed |\
\| 7 | Application & Skill Matching | ✅ Completed |\
\| 8 | Screening & Interview | ✅ Completed |\
\| 9 | Notification System | ✅ Completed |\
\| 10 | Testing & Security Audit | 🔄 Next Phase |\
\
\##  Development\
\
Project dikembangkan untuk kebutuhan pembelajaran dan implementasi backend recruitment system berbasis Laravel dengan pendekatan modular, REST API, dan containerized environment.\
\
\---\
\
\*\*TechHire — Connecting Talent with Opportunity.\*\*\
\

