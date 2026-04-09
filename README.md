# ⚽ IngfoFutsal- Sistem Booking Futsal Digital

Sistem manajemen pemesanan lapangan futsal berbasis web yang efisien, transparan, dan terintegrasi. Dibangun menggunakan **Laravel 12**, sistem ini fokus pada kepastian jadwal dengan kebijakan *Full Payment* (Lunas di Awal) untuk menghindari risiko *ghosting*.

## 🚀 Fitur Utama
* **Autentikasi User:** Login & Register menggunakan Email.
* **Manajemen Lapangan:** Katalog lapangan lengkap dengan deskripsi fasilitas dan foto.
* **Sistem Booking:** Validasi ketersediaan jadwal otomatis (Anti-bentrok).
* **Verifikasi Pembayaran:** Upload bukti transfer dan konfirmasi admin satu pintu.
* **Manajemen Role:** Pemisahan hak akses antara Admin dan Member.

---

## 🛠️ Persyaratan Sistem
Pastikan perangkat Anda sudah terinstall:
* PHP >= 8.2
* Composer
* Node.js & NPM
* MySQL

---

## 📥 Tahapan Instalasi

Ikuti langkah-langkah berikut untuk menjalankan project di lokal:

### 1. Clone Repositori
```bash
git clone https://github.com/ZckyF/ingfo-futsal.git

cd ingfo-futsal
```
### 2. Install Depensi PHP
```bash
composer install
```

### 3. Install Dependensi (Frontend)
```bash
npm install
npm run build
```

### 4. Konfigurasi Lingkungan (.env)
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Setup Database
Masuk ke .env, cari DB_CONNECTION dan ganti dibawah ini
```code
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ingfo_futsal_db
DB_USERNAME=root
DB_PASSWORD=
```
Lalu buat database manual dengan nama ingfo_futsal_db

### 6. Jalankan migration
```bash
php artisan migrate
```

### 7. Jalankan Server
```bash
php artisan serve
```


