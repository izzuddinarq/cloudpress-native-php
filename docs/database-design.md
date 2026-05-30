# Desain Database

## Ringkasan

Database memakai MySQL. Tabel utama terdiri dari users, categories, posts, dan comments.

## Relasi

```text
users 1..n posts
categories 1..n posts
posts 1..n comments
```

## Tabel users

Menyimpan akun admin dan editor.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT | Primary key. |
| name | VARCHAR | Nama user. |
| email | VARCHAR | Email unik. |
| password_hash | VARCHAR | Password hasil hashing. |
| role | ENUM | admin atau editor. |
| created_at | TIMESTAMP | Waktu dibuat. |

## Tabel categories

Menyimpan kategori artikel.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT | Primary key. |
| name | VARCHAR | Nama kategori. |
| slug | VARCHAR | Slug unik. |
| description | VARCHAR | Deskripsi kategori. |
| created_at | TIMESTAMP | Waktu dibuat. |

## Tabel posts

Menyimpan artikel blog.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT | Primary key. |
| user_id | BIGINT | Penulis artikel. |
| category_id | BIGINT | Kategori artikel. |
| title | VARCHAR | Judul artikel. |
| slug | VARCHAR | URL artikel. |
| excerpt | VARCHAR | Ringkasan artikel. |
| content | TEXT | Isi artikel. |
| cover_image | VARCHAR | Nama file gambar. |
| status | ENUM | draft atau published. |
| views | INT | Jumlah view. |
| published_at | DATETIME | Tanggal publish. |
| created_at | TIMESTAMP | Waktu dibuat. |
| updated_at | TIMESTAMP | Waktu diperbarui. |

## Tabel comments

Menyimpan komentar pengunjung.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT | Primary key. |
| post_id | BIGINT | Artikel terkait. |
| name | VARCHAR | Nama komentator. |
| email | VARCHAR | Email komentator. |
| content | TEXT | Isi komentar. |
| status | ENUM | pending, approved, atau spam. |
| created_at | TIMESTAMP | Waktu dibuat. |
