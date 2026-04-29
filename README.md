# Lumière Gallery

> Platform galeri seni digital yang memungkinkan kreator mengunggah, mengelola, dan menjual karya digitalnya dalam suasana galeri yang elegan.

---

## Daftar Isi

- [Tentang Proyek](#tentang-proyek)
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Struktur Folder](#struktur-folder)
- [Author](#author)

---

## Tentang Proyek

**Lumière Gallery** adalah aplikasi web galeri seni digital berbasis CodeIgniter 4. Aplikasi ini menyediakan ruang bagi para kreator untuk memamerkan karya digital mereka, serta memungkinkan pengunjung untuk menjelajahi, menyukai, mengomentari, dan membeli karya tersebut.

---

## Fitur

- 🖼️ **Upload Karya** — Kreator dapat mengunggah gambar digital dengan judul dan deskripsi
- 🔍 **Galeri Publik** — Tampilan masonry grid untuk menjelajahi semua karya
- 👤 **Galeri Pribadi** — Halaman khusus kreator untuk mengelola koleksi milik sendiri
- ❤️ **Like** — Pengunjung dapat menyukai karya yang mereka gemari
- 💬 **Komentar** — Pengunjung dapat memberikan komentar pada setiap karya
- 🛒 **Beli & Unduh** — Pengunjung dapat membeli dan mengunduh karya digital
- ✏️ **Edit & Hapus** — Kreator dapat mengedit atau menghapus karya miliknya
- 🔐 **Autentikasi** — Sistem registrasi dan login untuk kreator

---

## Teknologi

| Komponen | Teknologi |
|---|---|
| Framework | CodeIgniter 4.7 |
| Bahasa | PHP ^8.2 |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript (Vanilla) |
| Testing | PHPUnit ^10.5 |
| Dev Tools | FakerPHP, VFS Stream |
| Package Manager | Composer |

---

## Persyaratan Sistem

- PHP >= 8.2
- Composer
- MySQL / MariaDB
- Web Server (Apache/Nginx) atau `php spark serve`
- Ekstensi PHP: `intl`, `mbstring`, `mysqlnd`, `curl`, `json`

---

## Instalasi

### 1. Clone repository atau unduh dan ekstark file ZIP

```bash
git clone https://github.com/rinesro/web_galeri.git atau unduh ZIP dari halaman GitHub dan ekstrak ke folder lokal kamu, 
lalu masuk ke direktori proyek:
cd lumiere-gallery
```

### 2. Install dependensi

```bash
composer install
```

### 3. Salin file environment

```bash
cp env .env
```

### 4. Buat database

Buat database baru di MySQL:

```sql
CREATE DATABASE lumiere_gallery;
```

### 5. Jalankan migrasi

```bash
php spark migrate
```

---

## Konfigurasi

Edit file `.env` dan sesuaikan dengan konfigurasi lokal kamu:

```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = lumiere_gallery
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306
```

---

## Menjalankan Aplikasi

### Development (lokal)

```bash
php spark serve
```

Aplikasi akan berjalan di `http://localhost:8080`

### Production (shared hosting)

1. Upload semua file ke folder `htdocs/`
2. Pastikan file `.htaccess` di root dan folder `public/` sudah dikonfigurasi dengan benar
3. Sesuaikan `.env` dengan kredensial database hosting
4. Set `CI_ENVIRONMENT = production` di `.env`

---

## Struktur Folder

```
lumiere-gallery/
├── app/
│   ├── Config/          # Konfigurasi aplikasi
│   ├── Controllers/     # AuthController, ImageController, CommentController, Home
│   ├── Models/          # ImageModel, dll
│   ├── Views/           # Tampilan halaman
│   │   ├── auth/        # Login & Register
│   │   ├── images/      # Galeri, detail, upload, edit
│   │   ├── layout.php   # Template utama
│   │   └── landing.php  # Halaman beranda
│   └── Database/
│       └── Migrations/  # Migrasi database
├── public/
│   ├── uploads/         # File gambar yang diunggah
│   │   └── thumbs/      # Thumbnail gambar
│   └── index.php        # Entry point
├── writable/
│   └── logs/            # Log aplikasi
├── vendor/              # Dependensi Composer
├── .env                 # Konfigurasi environment (tidak di-commit)
├── composer.json
└── README.md
```

---

## Author

**Kelompok Dagus**

Dibuat dengan ❤️ menggunakan CodeIgniter 4 & PHP 8.2
