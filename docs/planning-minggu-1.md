# Perencanaan Minggu 1

## Nama Proyek

CloudPress Native PHP

## Tema

Website blog cloud computing yang menampilkan artikel, kategori, komentar, dan dashboard admin.

## Latar Belakang

Banyak organisasi membutuhkan website publik yang cepat, mudah dikelola, dan siap berkembang. Blog menjadi contoh aplikasi web yang relevan karena memiliki alur publik, pengelolaan konten, database, upload file, dan kebutuhan monitoring.

## Tujuan

1. Membangun website profesional memakai PHP native dan MySQL.
2. Menyediakan dashboard admin untuk mengelola konten.
3. Menyiapkan arsitektur AWS yang memiliki compute, database, storage, networking, dan monitoring.
4. Menerapkan prinsip keamanan dasar pada aplikasi dan cloud.

## Ruang Lingkup

Fitur yang dibuat:

- Halaman publik.
- Artikel dan kategori.
- Pencarian artikel.
- Komentar.
- Login admin.
- CRUD artikel.
- CRUD kategori.
- Upload gambar.
- Health check endpoint.

Fitur yang tidak dibuat pada tahap awal:

- Multi user role lanjutan.
- Editor visual.
- Integrasi email.
- Pembayaran.

## Layanan AWS yang Direncanakan

| Layanan | Fungsi |
|---|---|
| EC2 | Menjalankan PHP dan web server. |
| RDS MySQL | Menyimpan user, artikel, kategori, dan komentar. |
| S3 | Menyimpan cover artikel dan aset upload. |
| CloudFront | Menyajikan aset statis lewat CDN. |
| ALB | Menjadi pintu masuk traffic HTTP dan health check. |
| Auto Scaling Group | Menjaga jumlah instance sesuai beban. |
| CloudWatch | Monitoring metrik, log, dan alarm. |
| Secrets Manager | Menyimpan kredensial database. |

## Peran Tim

| Peran | Tugas |
|---|---|
| Cloud Architect | Membuat desain arsitektur dan diagram. |
| DevOps Engineer | Menulis Terraform dan mengelola repository. |
| Backend Developer | Membuat aplikasi PHP dan database. |
| Security Engineer | Menyusun IAM, security group, dan audit keamanan. |

## Struktur Repository

```text
cloudpress-native-php/
├── app/
├── database/
├── docs/
├── public/
└── README.md
```
