# Rencana Arsitektur AWS

## Alur Traffic

```text
User Internet
  -> CloudFront
  -> Application Load Balancer
  -> EC2 Auto Scaling Group
  -> PHP Application
  -> RDS MySQL

PHP Application
  -> S3 Bucket untuk upload gambar

CloudWatch
  -> Metrics, Logs, Alarm

Secrets Manager
  -> Kredensial database
```

## Komponen

| Komponen | Penempatan | Fungsi |
|---|---|---|
| CloudFront | Global edge | CDN untuk aset statis dan traffic publik. |
| ALB | Public subnet | Pintu masuk aplikasi dan health check. |
| EC2 | Private subnet | Menjalankan PHP dan web server. |
| RDS MySQL | Private subnet | Menyimpan data aplikasi. |
| S3 | Regional | Menyimpan file upload dan backup. |
| CloudWatch | Regional | Monitoring metrik dan log. |
| Secrets Manager | Regional | Menyimpan kredensial database. |

## Security Group

| SG | Inbound | Source |
|---|---|---|
| sg-alb | 80, 443 | 0.0.0.0/0 |
| sg-app | 80 atau 8080 | sg-alb |
| sg-db | 3306 | sg-app |

## Catatan Keamanan

- Tidak membuka SSH ke 0.0.0.0/0.
- Akses instance memakai Session Manager atau Bastion Host.
- RDS tidak public accessible.
- S3 block public access aktif.
- Secret tidak disimpan di repository.
