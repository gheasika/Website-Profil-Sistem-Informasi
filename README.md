# Website Profil Program Studi Sistem Informasi

## Deskripsi Proyek

Website Profil Program Studi Sistem Informasi merupakan proyek pengembangan website yang dibuat untuk menampilkan informasi mengenai Program Studi Sistem Informasi. Website ini dirancang dengan tampilan sederhana, modern, dan informatif menggunakan kombinasi warna ungu.

Website ini memberikan gambaran mengenai bidang Sistem Informasi yang menggabungkan teknologi informasi, proses bisnis, dan inovasi untuk menciptakan solusi digital yang bermanfaat.

## Fitur Website

- Halaman Beranda untuk menampilkan pengenalan Program Studi Sistem Informasi.
- Halaman Tentang untuk memberikan informasi mengenai program studi.
- Navigasi untuk memudahkan pengguna berpindah antarhalaman.
- Informasi mengenai hubungan teknologi informasi, bisnis, dan inovasi.
- Tampilan website yang menyesuaikan ukuran layar.

## Teknologi yang Digunakan

- PHP
- Laravel
- Blade Template
- HTML
- CSS
- JavaScript

## Struktur Proyek

Beberapa file utama yang digunakan dalam pengembangan website:

```text
resources/
└── views/
    ├── beranda.blade.php
    ├── tentang.blade.php
    ├── layouts/
    │   └── profil.blade.php
    ├── partials/
    │   ├── navbar.blade.php
    │   └── footer.blade.php
    └── components/
        └── info-card.blade.php

public/
├── css/
│   └── profil.css
└── js/
    └── profil.js

routes/
└── web.php
```

## Cara Menjalankan

1. Pastikan PHP dan Composer sudah terpasang.
2. Clone repository:

   ```bash
   git clone https://github.com/gheasika/website-profil-sistem-informasi.git
   ```

3. Masuk ke folder proyek:

   ```bash
   cd website-profil-sistem-informasi
   ```

4. Install dependency Laravel:

   ```bash
   composer install
   ```

5. Salin file `.env.example` menjadi `.env`:

   ```bash
   copy .env.example .env
   ```

6. Generate application key:

   ```bash
   php artisan key:generate
   ```

7. Jalankan server Laravel:

   ```bash
   php artisan serve --port=8001
   ```

8. Buka website melalui browser:

   ```text
   http://127.0.0.1:8001/beranda
   ```

## Tujuan Pengembangan

Proyek ini dibuat sebagai bagian dari proses pembelajaran dan penerapan kemampuan dalam pengembangan sistem informasi berbasis web. Melalui proyek ini, saya mempraktikkan penggunaan framework Laravel, pengelolaan tampilan menggunakan Blade Template, serta penerapan HTML, CSS, dan JavaScript untuk membangun website yang informatif.

## Pengembang

**Ghea Sika Aurelia**

Program Studi Sistem Informasi  
Universitas Teknologi Digital Indonesia
