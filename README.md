# Laravel 13 Project Installation Guide

Panduan ini digunakan untuk instalasi awal proyek Laravel 13 dari proses clone repository ke lokal, konfigurasi environment, migrasi database, seeding seluruh basis data, sampai aplikasi bisa berjalan.

## 1. Prasyarat Umum

Pastikan perangkat sudah memiliki software berikut:

| Kebutuhan | Versi Minimal | Keterangan |
|---|---:|---|
| PHP | 8.3 | Laravel 13 membutuhkan PHP 8.3 atau lebih baru |
| Composer | Terbaru | Untuk instalasi dependency Laravel |
| Node.js | 16 atau lebih baru | Untuk menjalankan Vite dan asset frontend |
| NPM | Ikut instalasi Node.js | Untuk instalasi package frontend |
| Git | Terbaru | Untuk clone repository |
| MySQL atau MariaDB | Sesuai environment lokal | Untuk database aplikasi |

Ekstensi PHP yang perlu aktif:

- Ctype
- cURL
- DOM
- Fileinfo
- Filter
- Hash
- Mbstring
- OpenSSL
- PCRE
- PDO
- Session
- Tokenizer
- XML

Cek versi yang terpasang:

```bash
php -v
composer -V
node -v
npm -v
git --version
```

## 2. Prasyarat untuk Windows dengan XAMPP

Untuk collaborator yang menggunakan Windows dan XAMPP, ikuti poin berikut.

### 2.1 Instal Software

Pastikan sudah menginstal:

- XAMPP dengan PHP 8.3 atau lebih baru
- Composer
- Node.js dan NPM
- Git
- Visual Studio Code atau editor lain

### 2.2 Aktifkan Extension PHP di XAMPP

Buka file berikut:

```text
C:\xampp\php\php.ini
```

Pastikan extension berikut aktif. Hapus tanda titik koma `;` jika masih ada di depan baris.

```ini
extension=curl
extension=fileinfo
extension=mbstring
extension=mysqli
extension=openssl
extension=pdo_mysql
```

Simpan file, lalu restart Apache dan MySQL dari XAMPP Control Panel.

### 2.3 Pastikan PHP XAMPP Terbaca di Terminal

Tambahkan path berikut ke Environment Variables Windows:

```text
C:\xampp\php
```

Setelah itu buka ulang terminal, lalu cek:

```bash
php -v
```

Jika versi PHP belum sesuai, pastikan terminal memakai PHP dari XAMPP yang benar.

### 2.4 Jalankan Apache dan MySQL

Buka XAMPP Control Panel, lalu klik Start pada:

- Apache
- MySQL

Buka phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Buat database baru sesuai nama database proyek, misalnya:

```text
nama_database
```

Gunakan collation:

```text
utf8mb4_unicode_ci
```

## 3. Prasyarat untuk Linux dengan LAMP

Untuk collaborator yang menggunakan Linux dan LAMP, ikuti poin berikut.

### 3.1 Update Package

```bash
sudo apt update
sudo apt upgrade -y
```

### 3.2 Instal Apache, MySQL, PHP, dan Extension

Contoh perintah untuk Ubuntu atau Debian:

```bash
sudo apt install -y apache2 mysql-server php php-cli php-common php-curl php-mbstring php-xml php-zip php-bcmath php-mysql php-tokenizer php-fileinfo unzip git curl
```

Pastikan PHP yang aktif adalah PHP 8.3 atau lebih baru:

```bash
php -v
```

Jika repository bawaan Linux belum menyediakan PHP 8.3, gunakan repository PHP yang sesuai dengan distribusi Linux masing-masing.

### 3.3 Instal Composer

```bash
cd ~
curl -sS https://getcomposer.org/installer -o composer-setup.php
php composer-setup.php
sudo mv composer.phar /usr/local/bin/composer
composer -V
```

### 3.4 Instal Node.js dan NPM

Gunakan Node.js versi LTS atau versi terbaru yang stabil.

```bash
node -v
npm -v
```

Jika belum tersedia, instal melalui NodeSource atau package manager distribusi Linux masing-masing.

### 3.5 Buat Database MySQL

Masuk ke MySQL:

```bash
sudo mysql
```

Buat database dan user:

```sql
CREATE DATABASE nama_database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'nama_user'@'localhost' IDENTIFIED BY 'password_database';
GRANT ALL PRIVILEGES ON nama_database.* TO 'nama_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

## 4. Clone Project ke Lokal

Pilih folder kerja lokal, lalu jalankan:

```bash
git clone https://github.com/username/nama-repository.git
cd nama-repository
```

Ganti URL repository sesuai repository proyek yang digunakan.

## 5. Instal Dependency Backend Laravel

Jalankan:

```bash
composer install
```

Jika muncul error karena versi PHP tidak sesuai, cek kembali versi PHP yang aktif:

```bash
php -v
```

## 6. Instal Dependency Frontend

Jalankan:

```bash
npm install
```

Untuk build asset production:

```bash
npm run build
```

Untuk development, jalankan Vite dengan:

```bash
npm run dev
```

## 7. Buat File Environment

Salin file `.env.example` menjadi `.env`.

Windows PowerShell:

```powershell
copy .env.example .env
```

Linux atau Git Bash:

```bash
cp .env.example .env
```

## 8. Generate Application Key

Jalankan:

```bash
php artisan key:generate
```

Pastikan nilai `APP_KEY` muncul di file `.env`.

## 9. Konfigurasi Database di File `.env`

Buka file `.env`, lalu sesuaikan konfigurasi database.

### 9.1 Contoh Konfigurasi XAMPP Windows

```env
APP_NAME="Laravel App"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

Catatan:

- Default user MySQL XAMPP adalah `root`.
- Default password MySQL XAMPP biasanya kosong.
- Pastikan nama database sama dengan database yang dibuat di phpMyAdmin.

### 9.2 Contoh Konfigurasi LAMP Linux

```env
APP_NAME="Laravel App"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=nama_user
DB_PASSWORD=password_database
```

Pastikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai dengan database MySQL yang sudah dibuat.

## 10. Jalankan Migrasi Database

Jalankan migrasi untuk membuat seluruh struktur tabel:

```bash
php artisan migrate
```

Jika ingin mengulang database dari awal, gunakan:

```bash
php artisan migrate:fresh
```

Perintah ini akan menghapus semua tabel dan membuat ulang tabel dari migration.

## 11. Jalankan Seeding Seluruh Basis Data

Pastikan seluruh seeder sudah dipanggil dari file berikut:

```text
database/seeders/DatabaseSeeder.php
```

Contoh:

```php
public function run(): void
{
    $this->call([
        UserSeeder::class,
        RoleSeeder::class,
        PermissionSeeder::class,
        CategorySeeder::class,
    ]);
}
```

Jalankan seluruh seeder:

```bash
php artisan db:seed
```

Jika ingin migrasi ulang sekaligus seeding seluruh data, gunakan:

```bash
php artisan migrate:fresh --seed
```

Gunakan perintah ini saat setup awal agar database bersih dan data awal masuk lengkap.

## 12. Buat Storage Link

Jika proyek memakai upload file, gambar, atau storage publik, jalankan:

```bash
php artisan storage:link
```

## 13. Bersihkan dan Optimalkan Cache Lokal

Jalankan perintah berikut setelah mengubah `.env` atau konfigurasi:

```bash
php artisan optimize:clear
```

Opsional:

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## 14. Jalankan Aplikasi

### 14.1 Cara Standar

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Buka aplikasi di browser:

```text
http://127.0.0.1:8000
```

### 14.2 Cara Laravel Dev Script

Jika proyek sudah memiliki script `dev` di `composer.json`, jalankan:

```bash
composer run dev
```

Perintah ini dapat menjalankan beberapa proses development sesuai konfigurasi proyek.

## 15. Alur Singkat Instalasi

Gunakan ringkasan ini jika semua prasyarat sudah siap.

```bash
git clone https://github.com/username/nama-repository.git
cd nama-repository
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan optimize:clear
npm run dev
```

Buka terminal baru:

```bash
php artisan serve
```

Akses aplikasi:

```text
http://127.0.0.1:8000
```

Untuk Windows PowerShell, ganti perintah salin `.env` menjadi:

```powershell
copy .env.example .env
```

## 16. Akun Default

Isi bagian ini sesuai data seeder proyek.

```text
Email    : admin@example.com
Password : password
Role     : Admin
```

Jika akun default berbeda, cek file seeder pada folder:

```text
database/seeders
```

## 17. Troubleshooting

### 17.1 Error `No application encryption key has been specified`

Jalankan:

```bash
php artisan key:generate
php artisan optimize:clear
```

### 17.2 Error koneksi database

Cek kembali bagian ini di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan MySQL sudah berjalan.

Untuk XAMPP, pastikan MySQL aktif dari XAMPP Control Panel.

Untuk Linux, cek status MySQL:

```bash
sudo systemctl status mysql
```

Jika belum aktif:

```bash
sudo systemctl start mysql
```

### 17.3 Error `Access denied for user`

Pastikan username dan password database benar.

Untuk XAMPP default:

```env
DB_USERNAME=root
DB_PASSWORD=
```

Untuk Linux, gunakan user MySQL yang dibuat pada tahap prasyarat.

### 17.4 Error `Class not found` atau autoload bermasalah

Jalankan:

```bash
composer dump-autoload
php artisan optimize:clear
```

### 17.5 Error package frontend

Hapus folder `node_modules` dan file `package-lock.json`, lalu install ulang.

Windows PowerShell:

```powershell
rmdir /s /q node_modules
del package-lock.json
npm install
npm run dev
```

Linux:

```bash
rm -rf node_modules package-lock.json
npm install
npm run dev
```

### 17.6 Halaman tampil tanpa CSS atau JavaScript

Pastikan Vite berjalan:

```bash
npm run dev
```

Jika mode production, jalankan:

```bash
npm run build
```

### 17.7 Error permission di Linux

Jalankan dari root proyek:

```bash
sudo chown -R $USER:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

## 18. Catatan untuk Collaborator

- Jangan commit file `.env`.
- Gunakan `.env.example` sebagai template konfigurasi.
- Jalankan `git pull` sebelum mulai bekerja.
- Jalankan `composer install` jika ada perubahan `composer.json` atau `composer.lock`.
- Jalankan `npm install` jika ada perubahan `package.json` atau `package-lock.json`.
- Jalankan `php artisan migrate` jika ada migration baru.
- Jalankan `php artisan db:seed` jika ada seeder baru atau data awal berubah.
- Buat branch baru untuk setiap fitur.

Contoh:

```bash
git checkout -b fitur/nama-fitur
```

## 19. Struktur Folder Penting

```text
app/                 Logika utama aplikasi
bootstrap/           Bootstrap framework dan cache
config/              File konfigurasi aplikasi
database/migrations/ File migrasi database
database/seeders/    File seeder data awal
public/              Entry point aplikasi dan asset publik
resources/           View, CSS, dan JavaScript
routes/              Definisi route aplikasi
storage/             File log, cache, dan upload
tests/               File testing aplikasi
```

## 20. Perintah Harian yang Sering Dipakai

```bash
php artisan serve
npm run dev
php artisan migrate
php artisan db:seed
php artisan migrate:fresh --seed
php artisan optimize:clear
composer dump-autoload
```

## 21. Lisensi

Sesuaikan bagian ini dengan lisensi proyek.

```text
Copyright (c) 2026.
All rights reserved.
```

## 22. Salam 5 Jari -> Ahh -> 💦💦💦💦💦