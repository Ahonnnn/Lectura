# Product Requirements Document (PRD): Lectura

**Nama Proyek:** Lectura (Aplikasi Manajemen Jadwal & Pengingat Kuliah)

**Platform:** Web Application (Standard Web)

**Tech Stack:** Laravel 13, MySQL, WhatsApp API Gateway

**Cloud Infrastructure:** Amazon Web Services (AWS)

---

## 1. Problem Statement (Pernyataan Masalah)

Mahasiswa sering menghadapi kendala dalam mengelola jadwal akademik mereka yang dinamis. Masalah utama yang ingin diselesaikan oleh produk ini adalah:

* **Kesulitan Mengingat Detail Kelas:** Mahasiswa sering lupa ruang kelas, dosen pengampu, atau perubahan jadwal mendadak karena padatnya aktivitas.
* **Pengingat yang Tidak Efektif:** Aplikasi kalender standar kurang efektif karena hanya mengandalkan *push notification* biasa yang mudah tertumpuk dan terlewat di antara notifikasi aplikasi lain.
* **Antarmuka yang Membosankan:** Aplikasi manajemen waktu yang ada di pasaran saat ini cenderung kaku, sangat administratif, dan membosankan, sehingga menurunkan motivasi mahasiswa untuk rutin mengecek jadwal mereka.

---

## 2. Goals & Success Metrics (Tujuan dan Metrik Keberhasilan)

### **Goals (Tujuan Utama):**
* Membantu mahasiswa mengelola jadwal akademik mereka secara terstruktur, mudah, dan efisien.
* Menyediakan sistem pengingat berintensitas tinggi (berbasis pesan WhatsApp) untuk memastikan mahasiswa bersiap sebelum kelas dimulai.
* Menciptakan *User Experience* (UX) yang menyenangkan melalui *User Interface* (UI) yang bersih, penuh warna, dan sangat mudah dipahami.

### **Success Metrics (Indikator Keberhasilan):**
* **Kecepatan Kognitif:** Pengguna dapat mengenali jadwal dan informasi kelas mereka dalam waktu kurang dari **3 detik** saat melihat dasbor.
* **Performa Sistem:** Waktu muat (*Load time*) Dasbor Visual berada di bawah **1,5 detik**.
* **Keberhasilan Notifikasi:** Tingkat keberhasilan pengiriman notifikasi pengingat via WhatsApp minimal **98%**.

---

## 3. Target User (Pengguna Sasaran)

* Mahasiswa aktif perguruan tinggi pada berbagai tingkat (Diploma, Sarjana, maupun Pascasarjana).
* Pelajar tingkat akhir atau siswa sekolah tinggi yang memiliki sistem pergantian kelas dan jadwal yang dinamis/berubah-ubah.

---

## 4. Scope (Ruang Lingkup Proyek)

### **In Scope (Termasuk dalam Pengerjaan):**
* **Otentikasi Ganda (Manual & Single Sign-On / SSO):** Pengguna dapat mendaftar/masuk menggunakan kombinasi Email & Password manual atau sekali klik via Google Sign-In.
* **Dasbor Visual Berbasis Warna (Color-Coded Dashboard):** Antarmuka utama berbasis web untuk melihat jadwal harian/mingguan.
* **Sistem Pengingat via WhatsApp:** Integrasi API untuk mengirimkan notifikasi kelas langsung ke WhatsApp pengguna.
* **Mode Kehadiran & Catatan Singkat:** Fitur terintegrasi untuk melacak absensi dan mencatat informasi penting per mata kuliah.
* **Pengaturan Profil & Tes Notifikasi:** Fitur verifikasi nomor WhatsApp dan tombol uji coba pengiriman pesan pengingat.

### **Out of Scope (Di Luar Pengerjaan):**
* **Progressive Web App (PWA) & Service Worker:** Aplikasi dibangun sebagai website standar tanpa fitur *offline caching* atau penambahan ke *home screen* via PWA manifest.
* **Pembuatan Home Screen Widget Native:** Ditiadakan karena keterbatasan kapabilitas platform web standar.
* **Fitur Auto-Mute Profil Suara Ponsel:** Ditiadakan karena peramban web (*browser*) tidak memiliki hak akses ke kontrol volume perangkat.

---

## 5. User Flow & Design (Alur Pengguna & Desain)

### **Alur Kerja & Akses:**
1. Pengguna mengakses platform **Lectura** langsung melalui alamat URL website pada *browser* (seluler maupun desktop).
2. Pengguna memilih metode autentikasi pada halaman Login/Register:
   * **Masuk Manual:** Menginput email dan kata sandi.
   * **Masuk via Google:** Menekan tombol *"Continue with Google"*, melakukan otorisasi akun Google, dan otomatis terdaftar/masuk ke dalam sistem.
3. Pada akses pertama, pengguna melengkapi profil dengan memasukkan nomor WhatsApp serta memilih zona waktu lokal (`Asia/Jakarta`, `Asia/Makassar`, `Asia/Jayapura`).
4. Pengguna menekan tombol **"Kirim Pesan Uji Coba"** pada halaman profil untuk memastikan nomor WhatsApp aktif menerima pengingat.
5. Setelah *login*, pengguna langsung disajikan dasbor interaktif yang menampilkan jadwal mata kuliah berikutnya secara instan (*glanceable*).

### **Panduan Desain (UI/UX):**
* **Style:** *Flat design* / *Minimalist design*.
* **Visual:** Menggunakan *Color-Coded Interface* (kode warna) yang intuitif. Setiap mata kuliah atau jenis kelas memiliki palet warna tersendiri.
* **Prinsip Utama:** Informasi dapat langsung dipahami dalam sekali lihat (*Glanceable*).

---

## 6. User Stories & Acceptance Criteria

### **Epic 1: Otentikasi & Akun Pengguna (Authentication)**
* **User Story:** Sebagai pengguna, saya ingin dapat masuk ke platform menggunakan akun Google agar proses registrasi/login menjadi lebih cepat tanpa perlu mengingat kata sandi baru.
* **Acceptance Criteria:**
  * Halaman login menyajikan opsi login manual dan tombol *"Sign in with Google"*.
  * Sistem mengikat `google_id` dan foto profil Google pengguna ke tabel `users`.
  * Pengguna baru yang mendaftar via Google otomatis diarahkan ke halaman kelengkapan profil (nomor WA & zona waktu).

### **Epic 2: Pengingat Kelas (Class Reminders)**
* **User Story:** Sebagai pengguna, saya ingin mendapat pengingat khusus melalui WhatsApp agar saya tidak terlambat masuk kelas.
* **Acceptance Criteria:**
  * Pengguna dapat mengatur waktu pengingat (opsi: 10 menit, 30 menit, atau 1 jam sebelum kelas dimulai).
  * Sistem berhasil mengirimkan pesan yang memuat detail nama mata kuliah, waktu, ruang kelas (*offline*), atau tautan daring (*online*).
  * Pengguna menerima notifikasi persis pada interval waktu yang dikonfigurasi berdasarkan zona waktu lokal masing-masing.

### **Epic 3: Manajemen Kelas (Class Management)**
* **User Story:** Sebagai pengguna, saya ingin melacak performa kehadiran kelas harian saya dan menyimpan catatan penting.
* **Acceptance Criteria:**
  * Sistem memiliki antarmuka untuk mencentang/mencatat persentase kehadiran (absensi) pada setiap mata kuliah.
  * Terdapat kolom input "Catatan Cepat" (*Quick Notes*) yang menempel pada jadwal untuk menulis tugas atau instruksi dosen.

### **Epic 4: Manajemen Profil & Validasi Nomor (Profile & Verification)**
* **User Story:** Sebagai pengguna, saya ingin memastikan nomor WhatsApp saya dikonfigurasi dengan benar agar notifikasi pengingat tidak gagal terkirim.
* **Acceptance Criteria:**
  * Input nomor telepon secara otomatis disanitasi dari format lokal (`0812...`) menjadi format internasional (`62812...`).
  * Tersedia fitur *"Kirim Pesan Uji Coba"* untuk menguji pengiriman WhatsApp secara langsung dari sistem.

---

## 7. Functional Requirements (Persyaratan Fungsional Backend)

### **7.1. Social Login Architecture (Laravel Socialite & Google OAuth 2.0)**
* **Laravel Socialite Integration:** Proses OAuth 2.0 Google ditangani menggunakan package resmi `laravel/socialite`.
* **Database Schema Support (`users` table):**
  * `google_id` (string, nullable, unique)
  * `avatar` (string, nullable)
  * `password` (string, nullable — dikosongkan jika registrasi murni mendaftar via Google).
* **Account Linking:** Jika pengguna sudah pernah mendaftar secara manual menggunakan `email@domain.com` dan di kemudian hari menekan *"Sign in with Google"* dengan email yang sama, sistem secara otomatis menghubungkan akun tersebut (*account linking*) dengan menyimpan `google_id` tanpa membuat duplikasi data pengguna.

### **7.2. WhatsApp Gateway Integration Architecture**
* **Driver / Adapter Pattern:** Logika pengiriman WhatsApp memanfaatkan konsep Interface (`WhatsAppGatewayInterface`) agar fleksibel berganti *vendor* gateway.
* **Pilihan Provider Gateway:**
  * *Primary Driver:* Third-party Gateway lokal (Fonnte / Wablas / Starsender / Baileys microservice) berbasis pengiriman HTTP POST JSON.
  * *Secondary / Fallback Driver:* WhatsApp Cloud API resmi Meta.
* **Format & Sanitasi Nomor:** Input nomor seluler dikonversi secara otomatis menggunakan regex ke format ISO `628...`.

### **7.3. Task Scheduling, Queues & Error Handling**
1. **Cron Job Schedule Execution:** Server mengeksekusi `php artisan schedule:run` setiap menit via Cron Job.
2. **Database Querying & Timezone Check:** Server membandingkan waktu saat ini berdasarkan atribut `timezone` milik pengguna (WIB/WITA/WIT) terhadap interval pemicu pengingat.
3. **Queue Push & Retries:** Job dimasukkan ke **Laravel Queue** dengan batas retri maksimal 3 kali (`public $tries = 3`) dan jeda *backoff* 30 detik.
4. **Delivery Status Logging:** Status eksekusi dicatat dalam log (`SENT`, `FAILED`, `PENDING`) untuk kemudahan pemantauan.

### **7.4. Format Pesan Standar**
> *"🚨 [Lectura] Pengingat Kelas! Mata kuliah Pemrograman Web dengan Pak Dosen X di Ruang H2.4 akan dimulai dalam 30 menit."*

---

## 8. Non-Functional Requirements (Persyaratan Non-Fungsional)

### **Performa & Kecepatan:**
* Antarmuka (UI) dirender dengan cepat. Struktur visual dan warna memastikan *Cognitive Load* rendah (waktu rekognisi < 3 detik).

### **Infrastruktur Cloud (Deployment):**
* Aplikasi di-host dan dijalankan pada layanan **Amazon Web Services (AWS)** (seperti AWS EC2 / Lightsail dan Amazon RDS MySQL) untuk menjamin kestabilan dan ketersediaan tinggi.

### **Keamanan (Security):**
* **Enkripsi HTTPS:** Seluruh komunikasi data antara *browser* pengguna dan server dienkripsi menggunakan protokol **HTTPS**.
* **OAuth 2.0 Security:** Autentikasi Google dilindungi dari serangan replay/CSRF menggunakan verifikasi *state parameter* bawaan Laravel Socialite.
* **Hashing Password (Bcrypt):** Kata sandi login manual di-hash menggunakan **Bcrypt** bawaan dari Laravel.
* **Perlindungan SQL Injection (Eloquent ORM):** Seluruh query database memanfaatkan **Eloquent ORM** bawaan Laravel (*prepared statements*).
* **Perlindungan CSRF (CSRF Token):** Setiap formulir pengiriman data menggunakan **CSRF Token** bawaan Laravel.