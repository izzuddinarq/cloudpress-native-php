# CloudPress Native PHP

CloudPress Native PHP adalah website blog profesional berbasis PHP native dan MySQL. Proyek ini dibuat untuk Final Project Cloud Computing dengan target deployment ke AWS. Aplikasi ini dirancang sebagai web app scalable yang dapat berjalan di EC2, memakai RDS MySQL sebagai database, S3 sebagai media storage, CloudFront sebagai CDN, ALB sebagai load balancer, Auto Scaling Group untuk ketersediaan layanan, dan CloudWatch untuk monitoring.

## Tujuan Proyek

Proyek ini bertujuan membangun website blog yang stabil, aman, dan siap di-deploy ke cloud. Website ini menjadi simulasi sistem cloud sederhana yang menerapkan prinsip Infrastructure as Code, keamanan berbasis least privilege, observability, dan cost awareness.

## Teknologi

- PHP Native
- MySQL
- HTML
- CSS
- JavaScript
- Apache Web Server
- AWS EC2
- AWS RDS MySQL
- AWS S3
- AWS CloudFront
- AWS Application Load Balancer
- AWS Auto Scaling Group
- AWS CloudWatch
- AWS Secrets Manager
- Terraform

## Fitur Aplikasi

- Halaman utama blog profesional
- Daftar artikel terbaru
- Detail artikel
- Kategori artikel
- Pencarian artikel
- Komentar pembaca
- Login admin
- Dashboard admin
- CRUD artikel
- Upload gambar artikel
- Health check endpoint untuk load balancer

## Struktur Folder

```text
cloudpress-native-php/
├── app/
├── database/
├── docs/
├── public/
├── .env.example
├── .gitignore
└── README.md
```

## Cara Menjalankan di Lokal

1. Clone repository.

```bash
git clone https://github.com/izzuddinarq/cloudpress-native-php.git
```

2. Masuk ke folder proyek.

```bash
cd cloudpress-native-php
```

3. Buat database MySQL dengan nama `cloudpress`.

4. Import file database:

```text
database/schema.sql
database/seed.sql
```

5. Salin file konfigurasi.

```bash
copy .env.example .env
```

6. Sesuaikan isi file `.env`.

```env
APP_NAME="CloudPress"
APP_URL="http://localhost/cloudpress-native-php/public"

DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_NAME="cloudpress"
DB_USER="root"
DB_PASS=""
```

7. Jalankan melalui XAMPP atau PHP built-in server.

```bash
php -S localhost:8000 -t public
```

8. Buka website.

```text
http://localhost:8000
```

## Akun Admin Default

```text
Email: admin@cloudpress.test
Password: Admin123!
```

## Target Arsitektur AWS

Aplikasi akan di-deploy dengan arsitektur berikut:

1. User mengakses website melalui CloudFront.
2. CloudFront meneruskan request dinamis ke Application Load Balancer.
3. ALB mendistribusikan traffic ke EC2 yang berada dalam Auto Scaling Group.
4. EC2 menjalankan Apache, PHP, dan kode aplikasi.
5. Database aplikasi berada di Amazon RDS MySQL pada private subnet.
6. Gambar artikel disimpan di Amazon S3 dan didistribusikan melalui CloudFront.
7. Kredensial database disimpan di AWS Secrets Manager.
8. Log dan metrik dikirim ke Amazon CloudWatch.

## Layanan AWS yang Digunakan

| Layanan | Fungsi |
|---|---|
| VPC | Jaringan virtual untuk seluruh resource |
| Public Subnet | Menempatkan ALB dan NAT Gateway |
| Private Subnet | Menempatkan EC2 dan RDS agar tidak langsung terbuka ke internet |
| EC2 | Menjalankan aplikasi PHP |
| RDS MySQL | Menyimpan data user, artikel, kategori, dan komentar |
| S3 | Menyimpan gambar artikel dan backup file |
| CloudFront | CDN untuk mempercepat akses aset statis |
| ALB | Mendistribusikan traffic ke beberapa instance |
| Auto Scaling Group | Menambah atau mengurangi EC2 sesuai beban |
| IAM | Mengatur izin akses antar layanan |
| Secrets Manager | Menyimpan kredensial database dengan aman |
| CloudWatch | Monitoring, logging, dan alerting |

## Branching Strategy

```text
main      = versi stabil
develop   = versi pengembangan
feature/* = branch fitur
```

Alur kerja:

1. Semua fitur dikerjakan dari branch `develop`.
2. Setiap fitur memakai branch `feature/nama-fitur`.
3. Perubahan masuk ke `develop` melalui pull request.
4. Versi stabil digabung ke `main`.

## Anggota Kelompok

| Nama | NIM | Peran |
|---|---|---|
| Izzuddin Ariq | isi NIM | Cloud Architect / Backend Developer |
| Nama Anggota 2 | isi NIM | DevOps Engineer |
| Nama Anggota 3 | isi NIM | Security Engineer |
| Nama Anggota 4 | isi NIM | Database Engineer |

## Status Minggu 1

- Tema proyek ditentukan.
- Platform cloud dipilih.
- Aplikasi PHP native dibuat.
- Database MySQL disiapkan.
- Repository GitHub dibuat.
- Branch `main` dan `develop` dibuat.
- Dokumen perencanaan awal tersedia.
