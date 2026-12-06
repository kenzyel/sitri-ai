# Sitri AI (`sitri-ai`) — AI Intelligent Assistant Workspace

Aplikasi web **Sitri AI** (*AI Intelligent Assistant*), sebuah *workspace* produktivitas dan kreatif serba ada yang dibangun menggunakan **Laravel 13**, **Tailwind CSS**, dan **Monaco Editor**. Dirancang dengan tampilan modern yang responsif untuk desktop maupun mobile, lengkap dengan dukungan **Dark/Light Mode**.

---

## Fitur Utama

- **Landing Page (`/`)**: Halaman utama perkenalan platform Sitri AI dengan animasi interaktif dan dukungan tema gelap/terang.
- **Dashboard (`/dash`)**: Pusat kendali utama untuk memantau aktivitas dan mengakses seluruh modul AI secara cepat.
- **Design Studio (`/design-studio`)**: Antarmuka studio desain visual berbasis web.
- **Code Sandbox (`/code-sandbox`)**: Editor kode interaktif bergaya VS Code yang ditenagai oleh **Monaco Editor** lengkap dengan panel *file tree*.
- **Image Generator (`/image-generator`)**: Antarmuka pembuatan gambar berbasis AI.
- **Video Generator (`/video-generator`)**: Antarmuka pembuatan video berbasis AI.
- **File Manager (`/files`)**: Halaman manajemen berkas dan aset proyek pengguna.
- **Profil & Pengaturan (`/profile`, `/settings`)**: Pengelolaan informasi akun pengguna serta preferensi aplikasi.
- **UI Responsif & Dark/Light Mode**: Dilengkapi komponen navigasi khusus desktop (*sidebar* & *navbar*) serta mobile (*mobile drawer sidebar* & *mobile bottom navigation*).

---

## Teknologi yang Dipakai

- **Backend**: PHP `^8.4`, Laravel `^13.8`
- **Database**: SQLite (default pada `.env.example`, mendukung MySQL / PostgreSQL melalui konfigurasi `.env`)
- **Frontend**: Blade Templates, Tailwind CSS `^4.0`, Font Awesome `6.5.1`, Google Fonts (*Inter*)
- **Code Editor**: Monaco Editor (`monaco-editor ^0.55.1`)
- **Build Tool**: Vite `^8.0`, `laravel-vite-plugin`, `@tailwindcss/vite`
- **Testing & Dev Tools**: PHPUnit `^12.5`, Laravel Pint, Laravel Pail, Laravel Tinker

---

## Cara Instalasi

### Prasyarat
Pastikan lingkungan lokal Anda sudah terpasang:
- **PHP >= 8.4** (dengan ekstensi standar Laravel: `pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, dll.)
- **Composer**
- **Node.js & npm**

### Langkah Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/kenzyel/sitri-ai.git
   cd sitri-ai
   ```

2. **Install dependensi PHP dan JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi file environment**
   Salin `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Secara default `.env.example` menggunakan **SQLite**. Buat file database SQLite (jika belum ada):
   ```bash
   touch database/database.sqlite
   ```
   *(Opsional: ubah `DB_CONNECTION=mysql` dan isi kredensial database di `.env` jika ingin menggunakan MySQL.)*

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan migrasi database**
   ```bash
   php artisan migrate
   ```

6. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   npm run dev
   ```
   Atau gunakan script Composer bawaan:
   ```bash
   composer run dev
   ```
   Untuk build aset produksi:
   ```bash
   npm run build
   ```

7. **Akses aplikasi**
   - Landing Page: `http://127.0.0.1:8000`
   - Dashboard: `http://127.0.0.1:8000/dash`

---

## Struktur Folder

```text
sitri-ai/
├── app/
│   ├── Http/Controllers/       # Controller per modul (Welcome, Dashboard, DesignStudio, CodeSandbox, ImageGenerator, VideoGenerator, Files, User)
│   ├── Models/                 # Model Eloquent (User)
│   └── Providers/              # Service providers aplikasi
├── bootstrap/                  # File inisialisasi framework Laravel
├── config/                     # Konfigurasi aplikasi Laravel
├── database/
│   ├── factories/              # Model factories
│   ├── migrations/             # Skema migrasi database (users, cache, jobs)
│   └── seeders/                # Database seeder
├── public/                     # Entry point publik (index.php, favicon, robots.txt)
├── resources/
│   ├── css/                    # Stylesheet aplikasi
│   ├── js/                     # Script frontend
│   └── views/
│       ├── components/         # Komponen UI (navbar, sidebar, mobile-sidebar, mobile-bottom-nav, theme-script)
│       ├── layouts/            # Layout utama (app.blade.php)
│       ├── welcome.blade.php   # Halaman Landing Page
│       ├── dashboard.blade.php # Halaman Dashboard
│       ├── design-studio.blade.php
│       ├── code-sandbox.blade.php
│       ├── image-generator.blade.php
│       ├── video-generator.blade.php
│       ├── files.blade.php
│       ├── profile.blade.php
│       └── settings.blade.php
├── routes/
│   ├── web.php                 # Routing halaman aplikasi
│   └── console.php             # Routing console
├── storage/                    # Penyimpanan cache, session, dan log
├── tests/                      # Pengujian otomatis (Feature & Unit)
├── .env.example                # Contoh konfigurasi environment
├── composer.json               # Daftar dependensi & script PHP
├── package.json                # Daftar dependensi & script Frontend
└── vite.config.js              # Konfigurasi bundler Vite
```

---

## Lisensi

Proyek ini dilisensikan di bawah **MIT License**. Lihat file [LICENSE](LICENSE) untuk informasi lebih lanjut.
