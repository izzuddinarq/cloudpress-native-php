# Dokumen Perencanaan Proyek Minggu 1

## 1. Identitas Proyek

| Komponen | Keterangan |
|---|---|
| Nama Proyek | CloudPress Native PHP |
| Jenis Proyek | Website blog profesional berbasis cloud |
| Platform Cloud | Amazon Web Services |
| Bahasa Pemrograman | PHP Native |
| Database | MySQL |
| Repository | https://github.com/izzuddinarq/cloudpress-native-php |
| Durasi Project | 5 Minggu |

## 2. Latar Belakang

Banyak website blog sederhana masih berjalan pada satu server tanpa pemisahan komponen aplikasi, database, storage, dan monitoring. Pola ini mudah dibuat, tetapi sulit dikembangkan ketika jumlah pengguna meningkat. Server tunggal juga memiliki risiko downtime yang lebih besar karena semua komponen bergantung pada satu mesin.

CloudPress Native PHP dibuat sebagai solusi blog profesional yang dapat dijalankan pada arsitektur cloud. Proyek ini memakai PHP native dan MySQL agar struktur aplikasi mudah dipahami. Sistem kemudian dirancang untuk berjalan di AWS dengan komponen compute, database, storage, load balancer, CDN, security, dan monitoring.

Proyek ini menjadi simulasi nyata penerapan cloud computing. Fokusnya bukan hanya membuat website berjalan, tetapi juga merancang arsitektur yang scalable, aman, mudah dipantau, dan sadar biaya.

## 3. Tujuan Proyek

Tujuan proyek ini adalah:

1. Membangun website blog profesional menggunakan PHP native dan MySQL.
2. Mendesain arsitektur cloud berbasis AWS untuk aplikasi web.
3. Menerapkan pemisahan komponen aplikasi, database, storage, dan monitoring.
4. Menggunakan Git sebagai version control.
5. Menyiapkan dasar deployment cloud untuk tahap implementasi minggu berikutnya.
6. Menerapkan prinsip keamanan seperti least privilege dan penyimpanan kredensial yang aman.
7. Membuat sistem yang siap dikembangkan menjadi aplikasi cloud yang scalable.

## 4. Ruang Lingkup Proyek

Ruang lingkup aplikasi meliputi:

1. Halaman utama blog.
2. Halaman detail artikel.
3. Kategori artikel.
4. Pencarian artikel.
5. Komentar pembaca.
6. Login admin.
7. Dashboard admin.
8. CRUD artikel.
9. Upload gambar artikel.
10. Database MySQL.
11. Endpoint health check untuk kebutuhan load balancer.

Ruang lingkup cloud meliputi:

1. Perancangan arsitektur AWS.
2. Pembuatan VPC, subnet publik, dan subnet privat.
3. Deployment aplikasi ke EC2.
4. Penggunaan RDS MySQL sebagai database.
5. Penggunaan S3 untuk penyimpanan gambar.
6. Penggunaan CloudFront sebagai CDN.
7. Penggunaan ALB dan Auto Scaling Group.
8. Penggunaan CloudWatch untuk monitoring.
9. Penggunaan IAM dan Secrets Manager untuk keamanan.
10. Estimasi biaya awal.

## 5. Platform Cloud yang Dipilih

Platform cloud yang dipilih adalah Amazon Web Services.

Alasan pemilihan AWS:

1. AWS memiliki dokumentasi yang lengkap untuk pemula.
2. Banyak layanan AWS mendukung Free Tier.
3. AWS menyediakan layanan lengkap untuk web application, database, storage, CDN, security, dan monitoring.
4. AWS mendukung penggunaan Terraform.
5. AWS sesuai dengan kebutuhan proyek web app scalable.

## 6. Tema Proyek

Tema proyek adalah Web App Scalable.

Aplikasi yang dibuat adalah blog profesional bernama CloudPress Native PHP. Website ini memungkinkan admin mengelola artikel, kategori, gambar, dan komentar. Pengunjung dapat membaca artikel, mencari konten, melihat kategori, dan mengirim komentar.

Tema ini dipilih karena memenuhi komponen utama cloud computing, yaitu compute, database, storage, networking, security, dan monitoring.

## 7. Layanan AWS yang Digunakan

| Layanan AWS | Fungsi dalam Proyek |
|---|---|
| Amazon VPC | Menyediakan jaringan virtual terisolasi untuk resource proyek |
| Public Subnet | Menempatkan ALB dan NAT Gateway |
| Private Subnet | Menempatkan EC2 aplikasi dan RDS agar lebih aman |
| Internet Gateway | Menghubungkan public subnet ke internet |
| NAT Gateway | Memberikan akses internet keluar untuk instance di private subnet |
| Amazon EC2 | Menjalankan Apache, PHP, dan kode aplikasi |
| Amazon RDS MySQL | Menyimpan data user, artikel, kategori, dan komentar |
| Amazon S3 | Menyimpan gambar artikel dan backup file |
| Amazon CloudFront | Mendistribusikan aset statis melalui CDN |
| Application Load Balancer | Membagi traffic ke beberapa EC2 |
| Auto Scaling Group | Menjaga jumlah EC2 sesuai kebutuhan beban |
| IAM | Mengatur role dan policy antar layanan |
| AWS Secrets Manager | Menyimpan kredensial database |
| Amazon CloudWatch | Monitoring metrik, log, dan alarm |
| Amazon SNS | Mengirim notifikasi alert |

## 8. Gambaran Arsitektur

Alur arsitektur yang direncanakan:

1. User mengakses website melalui domain atau URL CloudFront.
2. CloudFront menyajikan aset statis seperti gambar, CSS, dan JavaScript.
3. Request aplikasi diteruskan ke Application Load Balancer.
4. ALB mendistribusikan traffic ke EC2 dalam Auto Scaling Group.
5. EC2 menjalankan aplikasi PHP native.
6. EC2 mengambil kredensial database dari AWS Secrets Manager.
7. EC2 mengakses RDS MySQL yang berada di private subnet.
8. File gambar artikel disimpan di S3.
9. CloudWatch menerima log dan metrik dari EC2, ALB, dan RDS.
10. SNS mengirim notifikasi jika alarm aktif.

## 9. Desain Database

Database menggunakan MySQL dengan tabel utama berikut:

| Tabel | Fungsi |
|---|---|
| users | Menyimpan akun admin |
| categories | Menyimpan kategori artikel |
| posts | Menyimpan artikel blog |
| comments | Menyimpan komentar pembaca |

Relasi utama:

1. Satu kategori memiliki banyak artikel.
2. Satu artikel memiliki banyak komentar.
3. Satu admin dapat membuat banyak artikel.

## 10. Rencana IAM

| Komponen | Role | Permission Utama |
|---|---|---|
| EC2 App Server | EC2AppRole | Membaca secret database, menulis log ke CloudWatch, akses terbatas ke S3 |
| S3 Bucket | S3BucketPolicy | Mengizinkan akses object dari CloudFront dan EC2 role tertentu |
| CloudWatch Agent | CloudWatchAgentRole | Mengirim log dan metrik dari EC2 |
| Terraform User | TerraformProvisionRole | Membuat resource sesuai kebutuhan project |

Prinsip yang digunakan adalah least privilege. Setiap role hanya mendapat izin sesuai fungsi yang dibutuhkan.

## 11. Estimasi Biaya Awal

Estimasi biaya menggunakan skenario development dengan Free Tier.

| Layanan | Konfigurasi Awal | Estimasi Biaya |
|---|---|---|
| EC2 | t2.micro atau t3.micro, 1 sampai 2 instance | USD 0 sampai 5 per bulan |
| RDS MySQL | db.t3.micro, 20 GB | USD 0 sampai 5 per bulan |
| S3 | Storage kurang dari 5 GB | USD 0 sampai 1 per bulan |
| CloudFront | Traffic rendah | USD 0 sampai 1 per bulan |
| ALB | Development test | USD 5 sampai 20 per bulan jika aktif terus |
| CloudWatch | Basic metrics dan log terbatas | USD 0 sampai 2 per bulan |
| Secrets Manager | 1 sampai 2 secret | USD 0 sampai 1 per bulan |
| Total Estimasi | Development | USD 5 sampai 30 per bulan |

Catatan biaya:

1. Free Tier dapat menurunkan biaya untuk EC2, RDS, S3, dan CloudWatch.
2. ALB dan NAT Gateway dapat menambah biaya jika berjalan terus.
3. Resource akan dimatikan saat tidak digunakan untuk menghindari tagihan besar.
4. Budget alert akan dibuat pada batas USD 5 atau USD 10.

## 12. Pembagian Tugas Kelompok

| Nama | NIM | Peran | Tugas Utama |
|---|---|---|---|
| Izzuddin Ariq | isi NIM | Cloud Architect / Backend Developer | Merancang arsitektur, membuat aplikasi PHP, mendesain database |
| Nama Anggota 2 | isi NIM | DevOps Engineer | Menyiapkan Git, Terraform, EC2, ALB, dan Auto Scaling |
| Nama Anggota 3 | isi NIM | Security Engineer | Menyiapkan IAM, security group, Secrets Manager, dan audit keamanan |
| Nama Anggota 4 | isi NIM | Database Engineer | Menyiapkan RDS, schema database, backup, dan pengujian data |

Jika anggota hanya 3 orang, peran Database Engineer dapat digabung dengan Backend Developer.

## 13. Rencana Repository Git

Repository GitHub:

```text
https://github.com/izzuddinarq/cloudpress-native-php
```

Branch yang digunakan:

| Branch | Fungsi |
|---|---|
| main | Versi stabil |
| develop | Versi pengembangan |
| feature/* | Pengerjaan fitur tertentu |

Struktur repository:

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

File `.env` tidak akan di-commit ke Git karena berisi konfigurasi lokal dan data sensitif.

## 14. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Salah konfigurasi database | Aplikasi tidak bisa berjalan | Gunakan `.env.example` dan dokumentasi setup |
| Secret ikut masuk Git | Risiko keamanan | `.env` masuk `.gitignore` dan cek commit sebelum push |
| Biaya AWS meningkat | Tagihan tidak terkendali | Aktifkan budget alert dan matikan resource saat tidak digunakan |
| EC2 tidak bisa diakses | Deployment gagal | Gunakan security group yang jelas dan endpoint health check |
| Database terbuka ke internet | Risiko keamanan tinggi | Letakkan RDS di private subnet |
| Demo gagal karena koneksi | Nilai demo turun | Siapkan screenshot dan screen recording sebagai backup |

## 15. Deliverable Minggu 1

Deliverable yang disiapkan:

1. Diagram arsitektur AWS.
2. Dokumen perencanaan proyek.
3. Tabel pembagian tugas anggota.
4. Repository GitHub.
5. Presentasi singkat 5 sampai 7 slide.

## 16. Kesimpulan

CloudPress Native PHP adalah proyek web app scalable yang sesuai untuk Final Project Cloud Computing. Proyek ini memakai PHP native dan MySQL sebagai dasar aplikasi, lalu dirancang agar dapat di-deploy ke AWS menggunakan arsitektur yang terdiri dari EC2, RDS, S3, CloudFront, ALB, Auto Scaling, IAM, Secrets Manager, dan CloudWatch.

Pada Minggu 1, fokus utama adalah perencanaan, desain arsitektur, pembagian tugas, estimasi biaya, dan persiapan repository. Hasil Minggu 1 menjadi fondasi untuk implementasi infrastruktur pada Minggu 2.
