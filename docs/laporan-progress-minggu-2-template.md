# Laporan Progress Minggu 2

## 1. Ringkasan

Pada Minggu 2, kelompok mulai mengimplementasikan fondasi infrastruktur AWS untuk proyek CloudPress Native PHP. Fokus pekerjaan mencakup pembuatan VPC, subnet publik dan privat, route table, Internet Gateway, NAT Gateway, security group, IAM role, dan EC2 instance menggunakan Terraform.

## 2. Infrastruktur yang Dibuat

| Resource | Jumlah | Fungsi |
|---|---:|---|
| VPC | 1 | Jaringan utama proyek |
| Public Subnet | 2 | Menempatkan komponen publik seperti ALB dan NAT Gateway |
| Private App Subnet | 2 | Menempatkan EC2 aplikasi |
| Private DB Subnet | 2 | Menempatkan RDS pada minggu berikutnya |
| Internet Gateway | 1 | Akses internet untuk public subnet |
| NAT Gateway | 1 | Akses outbound untuk private subnet |
| Security Group ALB | 1 | Mengizinkan HTTP dan HTTPS dari internet |
| Security Group App | 1 | Mengizinkan HTTP dari ALB dan SSH dari IP terbatas |
| Security Group DB | 1 | Mengizinkan MySQL hanya dari app security group |
| IAM Role EC2 | 1 | Memberikan izin CloudWatch Agent kepada EC2 |
| EC2 Instance | 2 | Server aplikasi awal |

## 3. Prinsip Keamanan

1. EC2 ditempatkan di private subnet.
2. RDS disiapkan untuk private subnet pada Minggu 3.
3. SSH tidak dibuka ke `0.0.0.0/0`.
4. Database security group hanya menerima traffic MySQL dari app security group.
5. EC2 memakai IAM role, bukan access key statis.

## 4. Kendala

Tuliskan kendala yang terjadi. Contoh:

- NAT Gateway menambah potensi biaya.
- Key pair harus dibuat manual sebelum `terraform apply`.
- IP publik untuk SSH harus diganti sesuai jaringan yang digunakan.

## 5. Solusi

Tuliskan solusi yang dilakukan. Contoh:

- Menggunakan Free Tier untuk EC2.
- Mengatur `allowed_ssh_cidr` dengan IP publik pribadi.
- Menjalankan `terraform plan` sebelum `terraform apply`.

## 6. Status

| Komponen | Status |
|---|---|
| Terraform init | Belum/Selesai |
| Terraform plan | Belum/Selesai |
| Terraform apply | Belum/Selesai |
| VPC | Belum/Selesai |
| Subnet | Belum/Selesai |
| Security Group | Belum/Selesai |
| IAM Role | Belum/Selesai |
| EC2 | Belum/Selesai |

## 7. Kesimpulan

Fondasi infrastruktur cloud untuk CloudPress telah disiapkan menggunakan Terraform. Infrastruktur ini menjadi dasar untuk implementasi layanan inti pada Minggu 3, yaitu RDS MySQL, S3, ALB, Auto Scaling, dan deployment aplikasi PHP.
