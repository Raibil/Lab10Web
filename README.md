# Lab10Web - PHP OOP dan Framework Modular

Praktikum 10 Pemrograman Web: PHP OOP dan Framework Modular
(Class, Object, Class Library, Form, Database, dan Routing).

## Deskripsi Project

Project ini adalah aplikasi PHP berbasis OOP dengan struktur modular. Fitur utamanya:

- **Class dan object**: contoh `Mobil` (`mobil.php`) untuk memahami property, method, constructor, dan visibility.
- **Class library** yang dapat dipakai ulang:
  - `Form` - membuat form dinamis (text, password, textarea, select, radio, checkbox).
  - `Database` - koneksi dan operasi database memakai MySQLi dan prepared statement.
- **Aplikasi modular** (`aplikasi_modular/`):
  - `index.php` sebagai front controller dan router dengan whitelist route.
  - `module/` berisi halaman fitur per modul (modul `artikel`).
  - `template/` berisi layout bersama (header, sidebar, footer).
  - `.htaccess` untuk URL rewrite agar URL tidak memuat `index.php`.
  - Halaman 404 untuk route yang tidak terdaftar.

## Kebutuhan Perangkat

- PHP 8.x
- Apache dengan `mod_rewrite` aktif dan `AllowOverride All` (XAMPP atau Laragon)
- MySQL / MariaDB
- Browser
- Visual Studio Code (atau editor lain)
- Git

## Instalasi

1. Clone repository ke folder `htdocs` (XAMPP) atau `www` (Laragon):

   ```bash
   git clone <url-repository> lab10_php_oop
   ```

   Hasil akhir: `htdocs/lab10_php_oop/aplikasi_modular/...`

2. Jalankan Apache dan MySQL dari XAMPP Control Panel / Laragon.
3. Aktifkan `mod_rewrite` pada `httpd.conf`:
   - Hapus tanda `#` pada baris `LoadModule rewrite_module modules/mod_rewrite.so`.
   - Pada blok `<Directory "C:/xampp/htdocs">`, ubah `AllowOverride None` menjadi `AllowOverride All`.
   - Restart Apache.
4. Buat database dan tabel sesuai bagian **Konfigurasi Database**.
5. Buka aplikasi di browser:

   ```
   http://localhost/lab10_php_oop/aplikasi_modular/artikel/index
   ```

![Tampilan awal aplikasi (artikel/index)](screenshots/halaman-awal.png)

> **[HASIL SCREENSHOT]** Tampilan awal aplikasi (artikel/index) - simpan gambar sebagai `screenshots/halaman-awal.png`

## Konfigurasi Database

Buat database dan tabel (misalnya melalui phpMyAdmin tab SQL):

```sql
CREATE DATABASE latihan_oop;
USE latihan_oop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Sesuaikan koneksi pada `aplikasi_modular/config.php`:

```php
<?php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

Jangan mengunggah kredensial database produksi ke repository publik.

Sesuaikan juga `RewriteBase` pada `aplikasi_modular/.htaccess` dengan nama folder project:

```apache
RewriteBase /lab10_php_oop/aplikasi_modular/
```

## Struktur Folder

![Struktur folder project di VS Code](screenshots/struktur-folder.png)

> **[HASIL SCREENSHOT]** Struktur folder project di VS Code - simpan gambar sebagai `screenshots/struktur-folder.png`

```
lab10_php_oop/
├── mobil.php                 # Praktik class dan object (class Mobil)
├── Database/                 # File SQL / dokumen database
└── aplikasi_modular/
    ├── .htaccess             # Aturan URL rewrite Apache
    ├── config.php            # Konfigurasi koneksi database
    ├── index.php             # Front controller dan router
    ├── class/
    │   ├── Database.php      # Class library koneksi dan operasi database
    │   └── Form.php          # Class library pembuat form dinamis
    ├── module/
    │   └── artikel/
    │       ├── index.php     # Daftar artikel
    │       ├── tambah.php    # Tambah artikel
    │       └── ubah.php      # Ubah artikel
    └── template/
        ├── header.php        # Header layout
        ├── sidebar.php       # Menu navigasi
        └── footer.php        # Footer layout
```

## Daftar Route

Base URL: `http://localhost/lab10_php_oop/aplikasi_modular`

| Route            | File                          | Keterangan                     |
|------------------|-------------------------------|--------------------------------|
| `/artikel/index`  | `module/artikel/index.php`   | Menampilkan daftar artikel     |
| `/artikel/tambah` | `module/artikel/tambah.php`  | Form tambah artikel            |
| `/artikel/ubah`   | `module/artikel/ubah.php`    | Form ubah artikel              |
| Route lain        | -                            | Menampilkan halaman 404        |

Route didaftarkan pada whitelist di `index.php`, sehingga hanya halaman yang terdaftar yang dapat dipanggil.

## Langkah Pengujian

1. **Class dan object**: buka `http://localhost/lab10_php_oop/mobil.php`. Pastikan warna Mobil pertama berubah dari Biru menjadi Merah, sedangkan Mobil kedua tetap Hijau.

   ![Hasil mobil.php](screenshots/mobil.png)

   > **[HASIL SCREENSHOT]** Hasil mobil.php - simpan gambar sebagai `screenshots/mobil.png`
2. **Koneksi database**: pastikan MySQL aktif, database `latihan_oop` sudah dibuat, lalu uji dengan membuat object `Database` (tidak boleh muncul pesan "Koneksi database gagal.").

   ![Hasil koneksi database berhasil](screenshots/koneksi-database.png)

   > **[HASIL SCREENSHOT]** Hasil koneksi database berhasil - simpan gambar sebagai `screenshots/koneksi-database.png`
3. **Routing**:
   - Akses `/artikel/index` - daftar artikel tampil.
   - Akses `/artikel/tambah` - form tambah artikel tampil.
   - Akses `/artikel/ubah` - halaman ubah tampil.
   - Akses `/admin/rahasia` - harus muncul halaman 404.

   ![Routing artikel/index](screenshots/routing-index.png)
   > **[HASIL SCREENSHOT]** artikel/index - `screenshots/routing-index.png`

   ![Routing artikel/tambah](screenshots/routing-tambah.png)
   > **[HASIL SCREENSHOT]** artikel/tambah - `screenshots/routing-tambah.png`

   ![Halaman 404](screenshots/routing-404.png)
   > **[HASIL SCREENSHOT]** admin/rahasia (404) - `screenshots/routing-404.png`
4. **CRUD**: tambah artikel, lihat di daftar, ubah, lalu hapus. Uji juga input dengan tanda kutip dan karakter khusus (misalnya `O'Brien "Test"`).

   ![CRUD tambah](screenshots/crud-tambah.png)
   > **[HASIL SCREENSHOT]** Form tambah artikel - `screenshots/crud-tambah.png`

   ![CRUD daftar](screenshots/crud-daftar.png)
   > **[HASIL SCREENSHOT]** Daftar artikel setelah ditambah - `screenshots/crud-daftar.png`

   ![CRUD ubah](screenshots/crud-ubah.png)
   > **[HASIL SCREENSHOT]** Form ubah artikel - `screenshots/crud-ubah.png`

   ![CRUD hapus](screenshots/crud-hapus.png)
   > **[HASIL SCREENSHOT]** Hasil hapus artikel - `screenshots/crud-hapus.png`
5. **Jika URL tidak terbaca (Not Found dari Apache)**: periksa `mod_rewrite`, `AllowOverride All`, nama file `.htaccess` (bukan `.htaccess.txt`), dan `RewriteBase`. Tes sementara tanpa rewrite: `.../aplikasi_modular/index.php/artikel/tambah`.

## Catatan Screenshot

Semua gambar disimpan di folder `screenshots/` pada root repository (sejajar dengan `README.md`). Setelah gambar ditaruh, hapus baris `> **[HASIL SCREENSHOT]** ...` agar README rapi.