<img width="1366" height="768" alt="Screenshot (258)" src="https://github.com/user-attachments/assets/a196d5b8-5ccb-4bc5-9244-e97adac46f80" /># Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Integrasi fitur **Registrasi, Login, Logout, Manajemen Session, dan Pembatasan Hak Akses (Role)** pada base project Praktikum 10 (*PHP OOP dan Framework Modular*).

## 1. Struktur Direktori

```text
Lab10Web/
├── .htaccess
├── config.php
├── index.php
├── README.md
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   └── dashboard/
│       └── index.php
└── template/
    ├── footer.php
    ├── header.php
    └── sidebar.php
```

## 2. Konfigurasi Database

Konfigurasi koneksi database berada pada file `config.php` (menggunakan database yang sama dengan Praktikum 10):

```php
<?php
$config = [
    'host'     => 'localhost',
    'username' => 'root',
    'password' => '',
    'db_name'  => 'latihan1' // sesuaikan dengan nama database Praktikum 10
];
```

Konfigurasi URL rewrite pada `.htaccess` di root folder `Lab10Web/`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /Lab10Web/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php/$1 [L]
</IfModule>
```

## 3. Perubahan Skema Tabel `users`

Pada tabel `users` dari Praktikum 10 (`id`, `nama`, `email`), ditambahkan kolom `password_hash` dan `role` menggunakan query SQL berikut:

```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Struktur akhir kolom `users`:

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT` (`AUTO_INCREMENT`) | Primary Key |
| `nama` | `VARCHAR` | Nama lengkap pengguna |
| `email` | `VARCHAR` (`UNIQUE`) | Alamat email unik pengguna |
| `password_hash` | `VARCHAR(255)` | Hash password (`password_hash(..., PASSWORD_DEFAULT)`) |
| `role` | `VARCHAR(20)` | Hak akses pengguna (`DEFAULT 'user'`) |

## 4. Daftar Route

Seluruh routing dikelola oleh front controller `index.php` menggunakan whitelist:

| Route | File Tujuan | Akses | Keterangan |
| :--- | :--- | :--- | :--- |
| `/artikel/index` | `module/artikel/index.php` | Publik | Menampilkan daftar artikel |
| `/artikel/tambah` | `module/artikel/tambah.php` | Login | Menambah data artikel |
| `/artikel/ubah` | `module/artikel/ubah.php` | Login | Mengubah data artikel |
| `/auth/register` | `module/auth/register.php` | Publik | Form registrasi pengguna baru |
| `/auth/login` | `module/auth/login.php` | Publik | Form login pengguna |
| `/auth/logout` | `module/auth/logout.php` | Login | Menghapus session dan cookie |
| `/dashboard/index` | `module/dashboard/index.php` | Login | Halaman dashboard pengguna |

## 5. Akun Uji (Tanpa Password Asli)

| Nama | Email | Role | Cara Pembuatan |
| :--- | :--- | :--- | :--- |
| Dio Surya Pratama | `diosurya149@gmail.com` | `user` | Registrasi melalui `/auth/register` |
| Admin Uji (opsional) | `admin@example.com` | `admin` | Registrasi lalu diubah via SQL `UPDATE users SET role = 'admin'` |

Password tidak dicantumkan demi keamanan; seluruh password tersimpan dalam bentuk hash (`$2y$...`) di kolom `password_hash`.

## 6. Langkah Menjalankan Aplikasi

1. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
2. Pastikan folder project berada di `C:\xampp\htdocs\Lab10Web\`.
3. Periksa database melalui `http://localhost/phpmyadmin` dan pastikan tabel `users` sudah memiliki kolom `password_hash` serta `role`.
4. Buka browser dan akses halaman berikut:
   - Registrasi: `http://localhost/Lab10Web/auth/register`
   - Login: `http://localhost/Lab10Web/auth/login`
   - Dashboard: `http://localhost/Lab10Web/dashboard/index`
   - Daftar Artikel: `http://localhost/Lab10Web/artikel/index`

## 7. Kendala yang Ditemui dan Solusinya

1. **Error `Class "Auth" not found` dan `404 Not Found` akibat konflik folder dan `.htaccess`**
   - **Kendala:** Saat mengakses `/Lab10Web/auth/login`, Apache sempat menjalankan `index.php` dari folder Praktikum 10 lama (`lab10_php_oop`) karena konfigurasi `RewriteBase` di `.htaccess` masih mengarah ke folder lama, serta `Auth.php` belum dimuat sebelum `template/sidebar.php`.
   - **Solusi:** Memperbaiki `RewriteBase /Lab10Web/` pada `.htaccess`, memastikan `require_once __DIR__ . "/class/Auth.php";` dipanggil sebelum `include __DIR__ . "/template/header.php";` di `index.php`, serta menyatukan modul Praktikum 10 ke dalam folder `Lab10Web`.

2. **Kembali ke halaman Login setelah berhasil login (session tidak terbaca di Dashboard)**
   - **Kendala:** `template/header.php` sudah mencetak output HTML sebelum `module/auth/login.php` menjalankan `session_regenerate_id(true)` dan `header("Location: ...")`, sehingga cookie session baru gagal terkirim ke browser dan halaman dashboard menganggap user belum login.
   - **Solusi:** Menambahkan `ob_start();` tepat di bawah `session_start();` pada baris awal `index.php` agar output HTML ditahan hingga proses header dan redirect selesai.

3. **Warning `Failed to open stream` pada `module/dashboard/index.php` dan `module/artikel/index.php`**
   - **Kendala:** Router sudah terdaftar di `index.php`, tetapi file modul dashboard belum dibuat dan folder `module/artikel/` dari Praktikum 10 belum disalin ke `Lab10Web/module/`.
   - **Solusi:** Membuat `module/dashboard/index.php` dan menyalin folder `module/artikel/` beserta file CRUD Praktikum 10 ke `Lab10Web/module/`.

<img width="1366" height="768" alt="Screenshot (259)" src="https://github.com/user-attachments/assets/ac513222-4c90-4cda-8dc7-c2cb183a881b" /><img width="1366" height="768" alt="Screenshot (257)" src="https://github.com/user-attachments/assets/f2519563-8017-4b36-9e82-15cd02ec0c45" />
<img width="1366" height="768" alt="Screenshot (256)" src="https://github.com/user-attachments/assets/e7cb46cc-e36d-40f8-abe9-09e966ad8c73" />
<img width="1366" height="768" alt="Screenshot (255)" src="https://github.com/user-attachments/assets/a387d42b-f65a-4da3-b2bd-dfb88442e11a" />
<img width="1366" height="768" alt="Screenshot (263)" src="https://github.com/user-attachments/assets/8a200365-2a79-4d49-a6c4-ec2ef5533ba5" />
<img width="1366" height="768" alt="Screenshot (261)" src="https://github.com/user-attachments/assets/e2ccb516-d7b6-454a-aad0-5ce41bfdd4c2" />
<img width="1366" height="768" alt="Screenshot (260)" src="https://github.com/user-attachments/assets/0f2fe960-15d7-4277-82af-681b9f209c20" />
