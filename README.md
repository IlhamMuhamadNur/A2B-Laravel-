# PMR Competition 2026

Aplikasi website resmi **PMR Competition 2026** (Palang Merah Remaja) tingkat nasional untuk tingkat Wira & Madya. Website ini dirancang sebagai landing page interaktif yang memberikan informasi lengkap seputar kompetisi, kategori lomba, jadwal event, penghargaan, FAQ, serta portal pendaftaran kontingen secara mandiri.

Aplikasi ini dibangun menggunakan **Laravel** di sisi backend, didukung oleh **Vite**, **TypeScript**, dan **Tailwind CSS v4** untuk menyajikan antarmuka modern, responsif, dan berperforma tinggi.

---

## 🌟 Fitur Utama

- **Desain Modern & Responsif**: Antarmuka interaktif yang dioptimalkan untuk perangkat mobile maupun desktop menggunakan Tailwind CSS.
- **Scrollspy Navigation**: Navigasi bar yang melacak posisi scroll layar secara aktif dan menyinkronkan penanda menu.
- **Interactive Mobile Drawer**: Menu navigasi mobile yang ramah sentuh dan beranimasi mulus.
- **Daftar Kategori Lomba**: Panel filter informasi yang memuat detail detail setiap kategori kompetisi (Klinis, Tandu, Public Speaking, Akademik).
- **Alur Timeline Acara**: Urutan jadwal kegiatan (Registrasi, Verifikasi/TM, Hari H Lomba, Pengumuman Juara) yang informatif.
- **Accordion FAQ**: Tanya jawab dinamis dan interaktif untuk menjawab pertanyaan umum peserta.
- **Portal Registrasi Kontingen**: Formulir registrasi tim interaktif dengan validasi langsung di sisi klien (*client-side validation*).

---

## 📋 Persyaratan Sistem (Requirements)

Sebelum menjalankan aplikasi ini secara lokal, pastikan perangkat Anda telah memenuhi spesifikasi berikut:

- **PHP**: Versi `^8.2` atau lebih tinggi.
- **Composer**: Dependency manager untuk pustaka PHP.
- **Node.js**: Versi `^18.0` atau lebih tinggi (disertai **NPM**).
- **Database**: SQLite (default untuk kemudahan pengembangan lokal), PostgreSQL, atau MySQL.

---

## 🚀 Panduan Instalasi & Menjalankan Aplikasi

Ikuti langkah-langkah di bawah ini untuk memasang dan menjalankan proyek ini di komputer lokal Anda:

### 1. Gandakan / Unduh Proyek
Ekstrak berkas proyek atau klon repositori ini ke direktori lokal Anda.

### 2. Salin Konfigurasi Environment (`.env`)
Salin berkas template environment `.env.example` menjadi berkas `.env` aktif:
```bash
cp .env.example .env
```
*(Sesuaikan pengaturan koneksi database dan port di dalam berkas `.env` jika diperlukan).*

### 3. Instal Dependensi PHP
Instal paket-paket pustaka backend menggunakan Composer:
```bash
composer install
```

### 4. Instal Dependensi Frontend
Instal modul-modul Node.js untuk keperluan aset kompilasi:
```bash
npm install
```

### 5. Buat Kunci Enkripsi Aplikasi (App Key)
Generate key unik untuk keamanan sesi Laravel Anda:
```bash
php artisan key:generate
```

### 6. Migrasikan Database
Buat tabel-tabel database yang diperlukan (secara default menggunakan SQLite atau sesuai konfigurasi `.env` Anda):
```bash
php artisan migrate
```

### 7. Jalankan Server Pengembangan (Local Server)
Anda dapat menjalankan server backend Laravel dan compiler Vite secara bersamaan menggunakan perintah praktis berikut:
```bash
npm run dev
```

Aplikasi Anda kini siap diakses melalui browser di alamat:
- **Web App**: [http://localhost:3000](http://localhost:3000) atau [http://127.0.0.1:8000](http://127.0.0.1:8000) *(sesuai output terminal).*

---

## 🛠️ Perintah Pengembangan Tambahan (Command Reference)

Berikut beberapa perintah tambahan yang berguna selama fase pengembangan atau rilis:

| Perintah | Deskripsi |
|---|---|
| `npm run build` | Melakukan kompilasi aset frontend (JS, TS, CSS) untuk kebutuhan produksi (menghasilkan folder `public/build`). |
| `npm run start` | Menjalankan server Laravel local artisan serve saja. |
| `php artisan test` | Menjalankan rangkaian uji otomatis (automated tests) Unit & Feature. |
| `php artisan route:list` | Menampilkan semua rute (routes) yang terdaftar di aplikasi. |

---

## 📂 Struktur Folder Penting

Berikut adalah direktori utama tempat Anda dapat memodifikasi logika dan tampilan aplikasi:

- `app/` - Berisi logika backend utama (Controllers, Models, Providers).
- `resources/views/welcome.blade.php` - Halaman landing page utama aplikasi yang memuat struktur HTML dan template Blade.
- `resources/js/app.ts` - Logika interaktif sisi klien ditulis menggunakan TypeScript (meliputi inisialisasi menu, accordion FAQ, validasi form, scrollspy, dll).
- `resources/css/app.css` - Berkas konfigurasi gaya global yang menggunakan import Tailwind CSS.
- `routes/web.php` - Berkas definisi rute web utama.
- `vite.config.js` - Konfigurasi build runner Vite.
