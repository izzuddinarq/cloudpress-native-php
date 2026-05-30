# Desain Database CloudPress Native PHP

## Database

Nama database:

```text
cloudpress
```

## Tabel

### 1. users

Menyimpan akun admin.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT | Primary key |
| name | VARCHAR | Nama admin |
| email | VARCHAR | Email login |
| password | VARCHAR | Password hash |
| created_at | TIMESTAMP | Waktu dibuat |

### 2. categories

Menyimpan kategori artikel.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT | Primary key |
| name | VARCHAR | Nama kategori |
| slug | VARCHAR | URL slug |
| description | TEXT | Deskripsi kategori |
| created_at | TIMESTAMP | Waktu dibuat |

### 3. posts

Menyimpan artikel blog.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT | Primary key |
| category_id | INT | Relasi ke categories |
| title | VARCHAR | Judul artikel |
| slug | VARCHAR | URL slug |
| excerpt | TEXT | Ringkasan artikel |
| body | TEXT | Isi artikel |
| cover_image | VARCHAR | Path gambar |
| status | VARCHAR | draft atau published |
| created_at | TIMESTAMP | Waktu dibuat |

### 4. comments

Menyimpan komentar pembaca.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT | Primary key |
| post_id | INT | Relasi ke posts |
| name | VARCHAR | Nama pengirim |
| email | VARCHAR | Email pengirim |
| body | TEXT | Isi komentar |
| status | VARCHAR | pending atau approved |
| created_at | TIMESTAMP | Waktu dibuat |

## Relasi

1. categories memiliki banyak posts.
2. posts memiliki banyak comments.
3. comments terkait ke satu post.

## Catatan Keamanan

1. Password admin disimpan dalam bentuk hash.
2. Input komentar divalidasi sebelum disimpan.
3. Query database memakai prepared statement.
4. Kredensial database tidak disimpan di repository.
