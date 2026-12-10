# Adventure Travel Group — Technical Test (Server)

REST API **MiniShop** untuk manajemen **Category**, **Product**, dan **Order** yang dibangun dengan Laravel 13 dan autentikasi token Laravel Sanctum. Frontend ada di repository [tech-test-adventure-travel-group-client](https://github.com/ansthsys/tech-test-adventure-travel-group-client).

## Tech Stack

| Teknologi | Alasan |
| --- | --- |
| Laravel 13 (PHP 8.3) | Sesuai requirement; Form Request, Eloquent, dan transaksi database memudahkan validasi dan pengurangan stok yang aman |
| Laravel Sanctum | Autentikasi token sederhana untuk admin tanpa perlu OAuth |
| SQLite (default) | Tanpa setup server database sehingga mudah dijalankan lokal; bisa diganti MySQL/PostgreSQL lewat `.env` |

## Riwayat Pengembangan

| Commit    | Deskripsi                                                                                  |
| --------- | ------------------------------------------------------------------------------------------ |
| `fd6375f` | Initial commit (skeleton Laravel 13 + Laravel Boost)                                       |
| `4250709` | Install Sanctum dan endpoint login                                                         |
| `e4f749b` | CRUD Category + seeder                                                                     |
| `ce55666` | CRUD Product + seeder                                                                      |
| `01563d7` | Refactor route menggunakan `apiResource`, penyesuaian validasi update category             |
| `a855ed3` | Fitur Order (list, detail, store) dengan pengurangan stok dalam transaksi + `lockForUpdate` |
| `e83b5d6` | Response detail order menyertakan relasi items                                             |
| `e62196b` | `POST /orders` tidak lagi memerlukan login agar pembeli bisa checkout                      |
| `c3e93df` | Validasi `customer_name` mengizinkan spasi                                                 |

## Kebutuhan

- PHP >= 8.3
- Composer
- SQLite (default) atau MySQL/PostgreSQL

## Setup

```bash
# 1. Install dependency
composer install

# 2. Siapkan environment
cp .env.example .env
php artisan key:generate

# 3. Buat database SQLite (lewati jika memakai MySQL/PostgreSQL, sesuaikan DB_* di .env)
touch database/database.sqlite

# 4. Migrasi + seed data awal (akun admin, category, product)
php artisan migrate --seed

# 5. Jalankan server
php artisan serve
```

Server berjalan di `http://localhost:8000`.

> Untuk reset data dari awal: `php artisan migrate:fresh --seed`

## Akun Admin

Dibuat otomatis oleh `DatabaseSeeder`:

| Field    | Value                  |
| -------- | ---------------------- |
| Name     | Super Admin            |
| Email    | `superadmin@email.com` |
| Password | `Superadmin123!`       |

## API

Base URL:

| Environment | URL                                                            |
| ----------- | -------------------------------------------------------------- |
| Lokal       | `http://localhost:8000/api`                                    |
| Deployment  | `https://tech-test-adventure-travel-group-server.ansthsys.my.id/api` |

Frontend deployment: https://tech-test-adventure-travel-group-cl-woad.vercel.app

Akun admin yang sama berlaku di deployment.

### Autentikasi

Login untuk mendapatkan token:

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"superadmin@email.com","password":"Superadmin123!"}'
```

Response:

```json
{ "token": "1|xxxxxxxxxxxxxxxx" }
```

Gunakan token tersebut pada endpoint yang membutuhkan auth:

```
Authorization: Bearer <token>
Accept: application/json
```

### Daftar Endpoint

| Method      | Endpoint                | Auth | Keterangan                                                                  |
| ----------- | ----------------------- | ---- | --------------------------------------------------------------------------- |
| `POST`      | `/api/login`            | -    | Login admin, mengembalikan token                                            |
| `GET`       | `/api/user`             | Ya   | Data user yang sedang login                                                 |
| `GET`       | `/api/categories`       | -    | List category                                                               |
| `GET`       | `/api/categories/{id}`  | -    | Detail category                                                             |
| `POST`      | `/api/categories`       | Ya   | Buat category — body: `name`                                                |
| `PUT/PATCH` | `/api/categories/{id}`  | Ya   | Update category — body: `name`                                              |
| `DELETE`    | `/api/categories/{id}`  | Ya   | Hapus category                                                              |
| `GET`       | `/api/products`         | -    | List product — query: `search` (nama), `filter` (category_id)               |
| `GET`       | `/api/products/{id}`    | -    | Detail product                                                              |
| `POST`      | `/api/products`         | Ya   | Buat product — body: `category_id`, `name`, `stock`, `price`, `description`, `image_url` |
| `PUT/PATCH` | `/api/products/{id}`    | Ya   | Update product                                                              |
| `DELETE`    | `/api/products/{id}`    | Ya   | Hapus product                                                               |
| `GET`       | `/api/orders`           | Ya   | Riwayat order — query: `search` (customer_name), `startDate`, `endDate` (YYYY-MM-DD) |
| `GET`       | `/api/orders/{id}`      | Ya   | Detail order                                                                |
| `POST`      | `/api/orders`           | -    | Buat order (checkout)                                                       |

Contoh body `POST /api/orders`:

```json
{
  "customer_name": "Budi Santoso",
  "items": [
    { "product_id": 1, "quantity": 2 },
    { "product_id": 5, "quantity": 1 }
  ]
}
```

Order mengurangi stok product di dalam satu transaksi database. Item order menyimpan snapshot data product (nama, kategori, harga, deskripsi, gambar) sehingga riwayat order tetap utuh walaupun product atau category diubah/dihapus.

Response `201` berisi order beserta `items`. Jika stok tidak cukup, response `400` dengan `{ "message": "Item out of stock" }`. Error validasi menggunakan format standar Laravel (`422` dengan `message` dan `errors` per field).

## Koneksi Frontend

- Base URL API untuk FE: `http://localhost:8000/api` (lokal) atau `https://tech-test-adventure-travel-group-server.ansthsys.my.id/api` (deployment)
- CORS sudah terbuka untuk semua origin, tidak perlu konfigurasi tambahan.
- Autentikasi memakai Bearer token (bukan cookie). Kirim header `Authorization: Bearer <token>` dan `Accept: application/json`.
- `SANCTUM_STATEFUL_DOMAINS=` sudah ada di `.env.example` dan harus dibiarkan **tanpa nilai**. Tanpa baris ini, request dari `localhost:3000` dianggap request SPA berbasis cookie oleh Sanctum dan login gagal dengan **419 CSRF token mismatch**.

## Known Limitations

Tidak ada; seluruh requirement backend sudah terpenuhi.

## Penggunaan AI

Lihat [AI_USAGE.md](AI_USAGE.md).
