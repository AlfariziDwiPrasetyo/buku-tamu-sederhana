# Buku Tamu - Laravel + Filament

Sebuah aplikasi **Buku Tamu** sederhana menggunakan **Laravel 12**, **Filament Admin**, **Tailwind CSS**, dan **SweetAlert2** untuk alert. Tamu bisa mengisi sendiri formulir di PC kantor, dan admin bisa melihat daftar tamu serta statistik.

---

## Fitur

- Formulir tamu: Nama, Instansi, Keperluan, Waktu Kedatangan  
- Notifikasi sukses menggunakan SweetAlert2  
- Admin panel menggunakan Filament  
- Statistik tamu: total, bulan ini  
- Chart statistik

---

## Prasyarat

- PHP >= 8.1  
- Composer  
- Node.js & NPM (untuk frontend build, optional jika pakai Tailwind CDN)  
- Git  

---

## Instalasi

1. **Clone repository**

```bash
git clone https://github.com/username/buku-tamu.git
cd buku-tamu
```
2. **Install Dependencies**

```bash
composer install
```

3. **Buat file environment**
```bash
cp .env.example .env
```

4. **Generate key aplikasi**

```bash
php artisan key:generate
```

5. **Jalankan migrasi**

```bash
php artisan migrate
```

6. **Seed Database**
```bash
php artisan db:seed
```

7. **Buat Admin Filament**
```bash
php artisan make:filament-user
```
Panel admin akan menampilkan:
- List tamu
- Statistik tamu (total, hari ini, bulan ini)

Chart (opsional)

7. **Jalankan Aplikasi**
```bash
php artisan serve
```

Buka di browser: http://127.0.0.1:8000
- Form tamu: /
- Admin panel Filament: /admin (login pakai user dari seeder)
