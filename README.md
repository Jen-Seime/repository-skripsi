# Smart Thesis Repository

Repositori Karya Ilmiah Digital Berbasis Full-Stack (React & Laravel) dengan Mesin Pencari Cerdas AI Semantic Search & Vector Embedding menggunakan Official **Laravel AI SDK**.

---

## 1. Tentang Proyek

Smart Thesis Repository adalah platform repositori akademik digital modern yang dirancang untuk mempermudah pengelolaan, verifikasi, dan temu kembali karya ilmiah (skripsi) mahasiswa di perguruan tinggi.

Platform ini memadukan arsitektur decoupled antarmuka pengguna **React (Single Page Application)** dengan backend **Laravel RESTful API**. Keunggulan utama sistem ini terletak pada penerapan **Laravel AI SDK** yang mendukung berbagai provider AI (OpenAI, Gemini, Ollama, dll.) melalui konfigurasi dinamis. Sistem menggunakan algoritma **Hybrid Semantic Search** (kombinasi *Dense Vector Retrieval* dan *Lexical Keyword Matching*) untuk memungkinkan pencarian karya ilmiah menggunakan bahasa alami deskriptif.

---

## 2. Masalah & Solusi

### Masalah yang Dihadapi
- **Pencarian Katalog Kaku:** Sistem pencarian konvensional di perpustakaan hanya mencocokkan string teks persis. Jika mahasiswa mencari topik dengan sinonim atau istilah konseptual yang berbeda dari judul, sistem kerap gagal menampilkan referensi yang sebenarnya relevan.
- **Arsip & Verifikasi Terfragmentasi:** Pengumpulan naskah PDF dan kode sumber penelitian sering kali dilakukan terpisah (via email atau form manual), menyulitkan pelacakan status dan riwayat evaluasi.
- **Statistik Pasif:** Pengelola perpustakaan kesulitan melihat tren tahunan karya ilmiah mahasiswa dan proporsi status naskah secara terpusat.

### Solusi yang Dibangun
- **AI Hybrid Semantic Search:** Mengubah abstrak dan topik skripsi menjadi representasi vektor berdimensi tinggi untuk dihitung nilai kedekatan maknanya menggunakan *Cosine Similarity* dan *Lexical Boost*.
- **Alur Kerja Terpadu (Academic Workflow):** Mahasiswa mengunggah naskah PDF dan arsip source code ZIP/RAR dalam satu pintu. Status naskah (`menunggu`, `disetujui`, `ditolak`) terlacak secara transparan bersama catatan revisi.
- **Otomasi Vektor AI:** Begitu Kepala Perpustakaan menyetujui naskah, backend secara otomatis membuat representasi vektor dokumen ke database tanpa proses sinkronisasi manual.
- **Konfigurasi AI Fleksibel:** Administrator dapat mengatur provider AI, kunci API, dan model yang digunakan secara langsung melalui dashboard tanpa mengubah kode atau berkas lingkungan.
- **Dashboard Analitik Interaktif:** Visualisasi data statistik naskah per tahun dan sebaran status verifikasi secara real-time.

---

## 3. Teknologi yang Digunakan

### Frontend (React SPA)
- **Framework & Tooling:** React 18/19, Vite, TypeScript
- **Styling & UI Components:** Tailwind CSS, shadcn/ui, Radix UI Primitives, Lucide Icons
- **State Management & Data Fetching:** TanStack Query (React Query) dan Axios dengan interceptor Bearer Token
- **Formulir & Validasi:** React Hook Form dan Zod untuk skema validasi berkas dan input formulir
- **Visualisasi Data:** Recharts untuk diagram analitik pada dashboard
- **Routing:** React Router DOM dengan komponen pelindung rute peran pengguna

### Backend (Laravel REST API)
- **Framework Utama:** Laravel 13, PHP 8.3+
- **Arsitektur:** RESTful API, Service Layer Pattern, Form Request Validation, Eloquent API Resources
- **Autentikasi & Keamanan:** Laravel Sanctum (Bearer Token) dengan Role-Based Access Control (RBAC)
- **Official AI SDK:** `laravel/ai` untuk integrasi provider AI yang modular
- **Basis Data:** MySQL / PostgreSQL / SQLite
- **Testing & Standarisasi Kode:** Pest PHP untuk pengujian otomatis dan Laravel Pint untuk penegakan standar PSR-12

---

## 4. Fitur Berdasarkan Peran Pengguna

### A. Mahasiswa (`role: mahasiswa`)
- **Pencarian Semantik AI:** Mencari skripsi menggunakan bahasa alami deskriptif, dilengkapi badge persentase skor kemiripan (*similarity score*).
- **Katalog & Filter Repositori:** Menjelajahi skripsi yang telah disetujui dengan filter Program Studi, Kategori, dan Tahun Terbit.
- **Riwayat Pencarian:** Menyimpan jejak kueri pencarian dalam bentuk tombol klik cepat yang dapat dihapus satuan atau dibersihkan sekaligus.
- **Simpan Skripsi (Bookmark):** Menandai skripsi referensi favorit ke daftar simpanan pribadi.
- **Manajemen Skripsi Saya:** Mengunggah naskah PDF (hingga 20 MB) dan source code ZIP/RAR (hingga 50 MB), memantau status verifikasi, serta membaca catatan evaluasi dari verifikator.

### B. Kepala Perpustakaan (`role: kepala_perpustakaan`)
- **Dashboard Analitik:** Memantau metrik total skripsi, mahasiswa, naskah disetujui, antrean verifikasi, grafik tren publikasi per tahun, dan diagram proporsi status naskah.
- **Pusat Antrean Verifikasi:** Meninjau berkas naskah dan source code. Menyetujui naskah (*Approve*) yang langsung memicu pembuatan vektor AI, atau menolak (*Reject*) dengan catatan evaluasi.
- **Kelola Akun Mahasiswa:** Operasi tambah, ubah, dan hapus akun mahasiswa, serta tombol sakelar (*toggle*) status aktif yang otomatis mencabut token sesi login mahasiswa saat dinonaktifkan.
- **Kelola Data Master:** Manajemen data kategori topik skripsi dan program studi.

### C. Super Administrator (`role: super_admin`)
- **Hak Akses Seluruh Fitur Kepala Perpustakaan:** Mengelola repositori, verifikasi naskah, dan data mahasiswa.
- **Pengaturan AI Sistem:** Mengonfigurasi Provider AI (Base URL, API Key), Model Teks, Model Embedding, dan Dimensi Vektor secara dinamis.
- **Kelola Akun Administrator:** Hak eksklusif untuk menambah, mengubah, menonaktifkan, dan menghapus akun Kepala Perpustakaan.

---

## 5. Sorotan Rekayasa Teknis

### Arsitektur AI Dinamis
Sistem menggunakan `AiProviderService` untuk membangun instance provider AI secara real-time berdasarkan pengaturan yang tersimpan di database:
- **Modularitas:** Mendukung provider OpenAI-compatible (seperti Local LLM, vLLM) serta provider native seperti Google Gemini.
- **Keamanan:** API Key disimpan secara terenkripsi di database menggunakan Laravel Eloquent Encryption.
- **Uji Koneksi:** Dilengkapi fitur *Connection Test* untuk memastikan konfigurasi AI berjalan dengan benar sebelum digunakan.

### Mesin Pencarian Semantik Campuran (Hybrid Search Engine)
Sistem pencarian pada `SemanticSearchService` menerapkan pendekatan hibrida:
- **Pembersihan Bahasa Percakapan:** Menghapus kalimat pengantar bahasa Indonesia (seperti *"tolong carikan skripsi tentang"*) menggunakan regex agar vektor kueri terfokus pada topik inti.
- **Generasi Vektor Modular:** Mengonversi teks menjadi vektor menggunakan model embedding yang dikonfigurasi. Mendukung parameter khusus seperti `taskType` untuk Google Gemini.
- **Kalkulasi Cosine Similarity:** Menghitung skor kedekatan antara vektor kueri dengan vektor skripsi.
- **Lexical Keyword Boost:** Memberikan skor bonus ($+0.06$ hingga $+0.12$) apabila kata kunci kueri cocok secara harfiah pada judul atau abstrak skripsi.
- **Penyaringan Dinamis:** Memangkas hasil di bawah ambang batas kemiripan ($0.60$) dan melakukan *ranking* berdasarkan skor tertinggi.

### Pipeline Otomasi Verifikasi
- Persetujuan skripsi dibungkus dalam transaksi database atomik (`DB::transaction`).
- Begitu naskah disetujui, sistem mengeksekusi `EmbeddingService::generate()` untuk menyusun metadata (judul, kategori, prodi, kata kunci, abstrak) dan menyimpannya ke tabel embeddings secara otomatis.

---

## 6. Daftar Endpoint RESTful API

### Autentikasi & Profil
- `POST /api/login` — Autentikasi pengguna & penerbitan Bearer Token
- `GET /api/logout` — Pencabutan token sesi aktif
- `GET /api/profil` — Mengambil data identitas pengguna aktif

### Pengaturan AI (Khusus `super_admin`)
- `GET /api/settings` — Mengambil konfigurasi AI saat ini
- `PUT /api/settings` — Memperbarui Base URL, API Key, dan Model AI
- `POST /api/settings/test` — Menguji koneksi ke provider AI

### Katalog & Repositori
- `GET /api/repository/skripsi` — Daftar skripsi disetujui dengan filter & pencarian
- `GET /api/repository/skripsi/{id}` — Detail naskah skripsi & lampiran
- `GET /api/kategori` — Daftar master kategori skripsi
- `GET /api/program-studi` — Daftar master program studi

### Fitur Mahasiswa (`role: mahasiswa`)
- `POST /api/search/semantic` — Pencarian cerdas berbasis AI Semantic Search
- `GET /api/search-history` — Mengambil daftar riwayat pencarian
- `DELETE /api/search-history/all` — Menghapus seluruh riwayat pencarian
- `GET /api/my-skripsi` — Kelola naskah skripsi milik sendiri (CRUD + Upload)
- `GET /api/saved-skripsi` — Kelola daftar skripsi yang disimpan (bookmark)

### Fitur Administrasi & Verifikasi
- `GET /api/statistik` — Data agregasi dashboard
- `GET /api/verifikasi/skripsi` — Antrean verifikasi naskah
- `POST /api/verifikasi/skripsi/{id}/approve` — Setujui naskah & trigger AI Embedding
- `POST /api/verifikasi/skripsi/{id}/reject` — Tolak naskah dengan catatan
- `GET /api/mahasiswa` — Manajemen akun mahasiswa (CRUD + Toggle Status)
- `GET /api/admin` — Manajemen akun administrator (Khusus `super_admin`)

---

## 7. Akun Bawaan untuk Pengujian (Seeder)

Seluruh akun di bawah ini menggunakan kata sandi bawaan: `password`

- **Super Administrator:** `super.admin@universitas.ac.id`
- **Kepala Perpustakaan:** `kepala.perpus@universitas.ac.id`
- **Mahasiswa:** `ahmad.fauzi@mahasiswa.ac.id` (TI) atau `siti.nurhaliza@mahasiswa.ac.id` (SI)

---

## 8. Panduan Instalasi & Konfigurasi

### Prasyarat Sistem
- PHP versi 8.3+
- Composer 2.x
- Basis Data (MySQL/PostgreSQL/SQLite)

### Langkah Pemasangan
1. Kloning repositori dan pasang dependensi:
   ```bash
   composer install
   ```
2. Siapkan lingkungan:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Jalankan migrasi & seeder:
   ```bash
   php artisan migrate --seed
   ```
4. Jalankan server:
   ```bash
   php artisan serve
   ```

### Konfigurasi AI
Setelah masuk sebagai **Super Administrator**, buka menu Pengaturan AI pada dashboard (atau gunakan endpoint `/api/settings`) untuk mengatur:
- **Base URL:** URL API provider (contoh: `https://generativelanguage.googleapis.com/v1beta/` atau `http://localhost:11434/v1`)
- **API Key:** Kunci API Anda
- **Text Model:** Model untuk pemrosesan teks (contoh: `gemini-2.0-flash`)
- **Embedding Model:** Model untuk ekstraksi vektor (contoh: `text-embedding-004`)
- **Dimensions:** Dimensi vektor (contoh: `768` atau `1536`)

---

## 9. Pengujian & Standarisasi Kode

- Menjalankan pengujian otomatis: `php artisan test --compact`
- Merapikan format kode: `vendor/bin/pint --format agent`
