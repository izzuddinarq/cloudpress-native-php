# Rencana Arsitektur AWS CloudPress Native PHP

## Komponen

1. Internet User
2. CloudFront
3. Application Load Balancer
4. Auto Scaling Group
5. EC2 App Server
6. RDS MySQL
7. S3 Bucket
8. Secrets Manager
9. CloudWatch
10. SNS

## Alur Request

1. User membuka website.
2. Request masuk ke CloudFront.
3. Aset statis dilayani dari cache CloudFront.
4. Request dinamis diteruskan ke ALB.
5. ALB mengirim traffic ke EC2 yang sehat.
6. EC2 menjalankan aplikasi PHP.
7. EC2 membaca dan menulis data ke RDS MySQL.
8. Gambar artikel disimpan di S3.
9. Metrik dan log dikirim ke CloudWatch.
10. Alarm CloudWatch mengirim notifikasi melalui SNS.

## Diagram Sederhana

```text
User
  |
  v
CloudFront CDN
  |
  v
Application Load Balancer
  |
  v
Auto Scaling Group
  |
  +--> EC2 App Server AZ-a
  +--> EC2 App Server AZ-b
  |
  v
RDS MySQL Private Subnet

EC2 App Server ---> S3 Bucket
EC2 App Server ---> Secrets Manager
EC2 / ALB / RDS ---> CloudWatch ---> SNS Alert
```
