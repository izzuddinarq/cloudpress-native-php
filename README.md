# CloudPress Native PHP

CloudPress adalah website blog profesional berbasis PHP native dan MySQL. Proyek ini dibuat untuk Final Project Cloud Computing dengan target deploy ke AWS.

## Fitur

* Beranda profesional dengan statistik artikel.
* Daftar artikel terbaru.
* Detail artikel dengan komentar.
* Kategori artikel.
* Pencarian artikel.
* Login admin.
* Dashboard admin.
* CRUD artikel.
* CRUD kategori.
* Upload cover artikel.
* Endpoint health check untuk ALB.
* Database MySQL dengan tabel user, kategori, artikel, dan komentar.

## Stack

* PHP 8.1 atau lebih baru.
* MySQL 8 atau MariaDB 10.
* PDO prepared statement.
* HTML, CSS, JavaScript tanpa framework.

## Struktur Folder

```text
cloudpress-native-php/
├── app/
│   ├── auth.php
│   ├── config.php
│   ├── csrf.php
│   ├── db.php
│   ├── helpers.php
│   └── layout/
├── database/
│   ├── schema.sql
│   └── seed.sql
├── docs/
├── public/
│   ├── assets/
│   ├── uploads/
│   ├── index.php
│   ├── dashboard.php
│   └── health.php
├── .env.example
└── README.md
```

## Cara Menjalankan di Localhost

1. Salin file environment.

```bash
cp .env.example .env
```

2. Edit `.env` sesuai konfigurasi MySQL lokal.

```env
APP\_URL="http://localhost/cloudpress-native-php/public"
DB\_HOST="127.0.0.1"
DB\_PORT="3306"
DB\_NAME="cloudpress"
DB\_USER="root"
DB\_PASS=""
```

3. Import database.

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```

4. Jalankan server PHP lokal.

```bash
php -S localhost:8000 -t public
```

5. Buka website.

```text
http://localhost:8000
```

6. Login admin.

```text
Email: admin@cloudpress.test
Password: Admin123!
```

## Endpoint Penting

* `/index.php` untuk halaman utama.
* `/login.php` untuk login admin.
* `/dashboard.php` untuk admin.
* `/health.php` untuk health check ALB.

## Rencana Deploy AWS

Layanan AWS yang digunakan:

1. EC2 untuk menjalankan PHP dan web server.
2. RDS MySQL untuk database.
3. S3 untuk file upload dan aset statis.
4. CloudFront untuk CDN.
5. ALB untuk load balancing.
6. Auto Scaling Group untuk ketersediaan aplikasi.
7. CloudWatch untuk monitoring dan logging.
8. Secrets Manager untuk kredensial database.

## Catatan Keamanan

* Query database memakai PDO prepared statement.
* Password memakai `password\_hash` dan `password\_verify`.
* Form penting memakai CSRF token.
* File upload dibatasi JPG, PNG, dan WEBP.
* Secret tidak boleh masuk ke Git.
* Saat deploy, database harus berada di private subnet.


\## Anggota Kelompok





