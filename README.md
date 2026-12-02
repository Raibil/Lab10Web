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

<img width="454" height="343" alt="image" src="https://github.com/user-attachments/assets/88426e61-6150-4f19-b581-6ce629f5ca59" />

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

<img width="359" height="786" alt="image" src="https://github.com/user-attachments/assets/afa0dceb-15eb-4915-915e-36796701f762" />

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

<img width="355" height="377" alt="image" src="https://github.com/user-attachments/assets/911acb85-a26a-46e2-b054-f048018d04c5" />

2. **Koneksi database**: pastikan MySQL aktif, database `latihan_oop` sudah dibuat, lalu uji dengan membuat object `Database` (tidak boleh muncul pesan "Koneksi database gagal.").

<img width="581" height="100" alt="image" src="https://github.com/user-attachments/assets/1909b470-10f4-40e2-a61d-3b300e222e63" />

3. **Routing**:
   - Akses `/artikel/index` - daftar artikel tampil.
   - Akses `/artikel/tambah` - form tambah artikel tampil.
   - Akses `/artikel/ubah` - halaman ubah tampil.
   - Akses `/admin/rahasia` - harus muncul halaman 404.

<img width="373" height="300" alt="image" src="https://github.com/user-attachments/assets/8c01cb1f-208f-4295-894f-38891b2e1eee" />


<img width="378" height="337" alt="image" src="https://github.com/user-attachments/assets/76eb7dd0-f9bb-4861-9dfa-3ee70f5785fa" />

<img width="322" height="289" alt="image" src="https://github.com/user-attachments/assets/03f61f6b-107e-4aa4-bba9-7b84acf4f8de" />

<img width="489" height="215" alt="image" src="https://github.com/user-attachments/assets/17bd1e7d-1e04-40d8-904e-67ae6d36c752" />

4. **CRUD**: tambah artikel, lihat di daftar, ubah, lalu hapus. Uji juga input dengan tanda kutip dan karakter khusus (misalnya `O'Brien "Test"`).

 <img width="693" height="613" alt="image" src="https://github.com/user-attachments/assets/3d135953-b130-4084-875b-5b88b20310f8" />

<img width="684" height="609" alt="image" src="https://github.com/user-attachments/assets/f9421a66-125e-478f-adc6-4bba8bc053c1" />

<img width="686" height="592" alt="image" src="https://github.com/user-attachments/assets/a975c8ff-d358-4d89-8321-fab00407cd55" />

<img width="1236" height="662" alt="image" src="https://github.com/user-attachments/assets/c05ea577-ada5-41ca-b2c2-2086a220fae7" />

5. **Jika URL tidak terbaca (Not Found dari Apache)**: periksa `mod_rewrite`, `AllowOverride All`, nama file `.htaccess` (bukan `.htaccess.txt`), dan `RewriteBase`. Tes sementara tanpa rewrite: `.../aplikasi_modular/index.php/artikel/tambah`.
