# Customer Management

Aplikasi pengelolaan data customer yang terdiri dari dua bagian:

1. **REST API** CRUD customer (`/api/customers`).
2. **Halaman web admin** (Blade) yang **seluruh datanya diambil dan dikirim lewat REST API di atas**.

## Stack

- PHP 8.2+ / **Laravel 11**
- **MySQL** (atau MariaDB)
- Blade bawaan Laravel + **Bootstrap 5.3** (CDN) + **Fetch API** (JavaScript vanilla)
- PHPUnit untuk feature test

Tidak perlu `npm install` atau build asset. Bootstrap dimuat dari CDN, jadi cukup `composer install`.

## Requirement

- PHP **≥ 8.2** dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`
  (dan `pdo_sqlite` untuk menjalankan test)
- Composer 2
- MySQL 5.7+ / 8 atau MariaDB 10.4+

## Instalasi

```bash
git clone <url-repository> customer-management
cd customer-management

composer install
cp .env.example .env          # Windows (cmd): copy .env.example .env
php artisan key:generate
```

Buat database MySQL:

```sql
CREATE DATABASE customer_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan kredensial di `.env` bila berbeda (default: `root` tanpa password):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=customer_management
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi beserta data contoh (30 customer), lalu jalankan server:

```bash
php artisan migrate --seed
php artisan serve
```

Buka **http://127.0.0.1:8000** (otomatis diarahkan ke `/customers`).

## Fitur

**REST API**
- Tambah, list (dengan pagination), detail, update, dan hapus customer.
- Validasi: `name`, `email`, `phone_number` wajib diisi; `email` harus valid dan unik
  (saat update, email milik customer itu sendiri tetap diperbolehkan); `address` opsional.
- Error selalu berupa JSON: 422 untuk validasi, 404 untuk data yang tidak ditemukan.

**Halaman web admin**
- List customer dalam tabel dengan pagination (10 data per halaman).
- Form tambah dengan validasi. Pesan error ditampilkan di bawah tiap input, diambil dari respons 422 API.
- Form edit yang terisi otomatis dari `GET /api/customers/{id}`.
- Hapus dengan modal konfirmasi sebelum `DELETE` dikirim.

## Arsitektur

```
Browser (Blade + JavaScript fetch)
        │  GET / POST / PUT / DELETE  /api/customers
        ▼
routes/api.php → Api\CustomerController → FormRequest (validasi) → Eloquent → MySQL

routes/web.php → hanya mengembalikan view (TANPA query DB)
```

- **Halaman web tidak melakukan query DB/Eloquent sama sekali.** `routes/web.php` hanya berisi
  `Route::view(...)` / closure yang mengembalikan view, dan tidak ada controller web.
- Semua data diambil dan dikirim oleh halaman Blade lewat **Fetch API ke `/api/customers`**
  (helper `api()` di `resources/views/layouts/app.blade.php`).
- Validasi hanya ada di API (`StoreCustomerRequest`, `UpdateCustomerRequest`). Form memakai
  atribut `novalidate`, sehingga pesan error yang tampil di form adalah respons 422 dari API.
- Data dari API di-escape sebelum dirender ke HTML untuk mencegah XSS.

Struktur file utama:

| File | Keterangan |
|---|---|
| `app/Http/Controllers/Api/CustomerController.php` | Controller REST API |
| `app/Http/Requests/StoreCustomerRequest.php` | Validasi tambah customer |
| `app/Http/Requests/UpdateCustomerRequest.php` | Validasi update customer |
| `app/Http/Resources/CustomerResource.php` | Format JSON customer |
| `app/Models/Customer.php` | Model Eloquent |
| `database/migrations/*_create_customers_table.php` | Struktur tabel `customers` |
| `database/factories/CustomerFactory.php`, `database/seeders/DatabaseSeeder.php` | Data contoh |
| `routes/api.php` | Route API |
| `routes/web.php` | Route halaman web (hanya view) |
| `resources/views/layouts/app.blade.php` | Layout + helper JS (`api`, `e`, `showAlert`) |
| `resources/views/customers/*.blade.php` | Halaman list, tambah, edit, dan form bersama |
| `tests/Feature/CustomerApiTest.php` | Feature test API |
| `postman/Customer-API.postman_collection.json` | Postman collection |

## Dokumentasi API

Base URL: `http://127.0.0.1:8000/api`

Kirim header `Accept: application/json` (dan `Content-Type: application/json` untuk request dengan body).

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/customers?page=1&per_page=10` | List customer + pagination (`per_page` 1–100, default 10) |
| POST | `/customers` | Tambah customer |
| GET | `/customers/{id}` | Detail customer |
| PUT/PATCH | `/customers/{id}` | Update customer |
| DELETE | `/customers/{id}` | Hapus customer |

Body untuk POST/PUT:

| Field | Aturan |
|---|---|
| `name` | wajib, string, maks. 255 |
| `email` | wajib, email valid, maks. 255, unik |
| `phone_number` | wajib, string, maks. 20 |
| `address` | opsional (boleh `null`) |

### List customer

```http
GET /api/customers?page=1&per_page=10
```

`200 OK`

```json
{
    "data": [
        {
            "id": 30,
            "name": "Budi Santoso",
            "email": "budi@example.com",
            "phone_number": "081234567890",
            "address": "Jl. Merdeka No. 1, Bandung",
            "created_at": "2026-12-14 07:00:00",
            "updated_at": "2026-12-14 07:00:00"
        }
    ],
    "links": {
        "first": "http://127.0.0.1:8000/api/customers?page=1",
        "last": "http://127.0.0.1:8000/api/customers?page=3",
        "prev": null,
        "next": "http://127.0.0.1:8000/api/customers?page=2"
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 3,
        "path": "http://127.0.0.1:8000/api/customers",
        "per_page": 10,
        "to": 10,
        "total": 30
    }
}
```

### Tambah customer

```http
POST /api/customers
Content-Type: application/json

{
    "name": "Budi Santoso",
    "email": "budi@example.com",
    "phone_number": "081234567890",
    "address": "Jl. Merdeka No. 1, Bandung"
}
```

`201 Created`

```json
{
    "data": {
        "id": 31,
        "name": "Budi Santoso",
        "email": "budi@example.com",
        "phone_number": "081234567890",
        "address": "Jl. Merdeka No. 1, Bandung",
        "created_at": "2026-12-14 07:10:00",
        "updated_at": "2026-12-14 07:10:00"
    },
    "message": "Customer berhasil ditambahkan"
}
```

`422 Unprocessable Content` (validasi gagal)

```json
{
    "message": "Nama wajib diisi. (and 2 more errors)",
    "errors": {
        "name": ["Nama wajib diisi."],
        "email": ["Email sudah digunakan."],
        "phone_number": ["Nomor HP wajib diisi."]
    }
}
```

### Detail customer

```http
GET /api/customers/31
```

`200 OK` → `{ "data": { ...customer } }`

`404 Not Found`

```json
{
    "message": "Customer tidak ditemukan"
}
```

### Update customer

```http
PUT /api/customers/31
Content-Type: application/json

{
    "name": "Budi Santoso",
    "email": "budi@example.com",
    "phone_number": "089876543210",
    "address": null
}
```

`200 OK`

```json
{
    "data": { "id": 31, "name": "Budi Santoso", "...": "..." },
    "message": "Customer berhasil diperbarui"
}
```

Respons 422 dan 404 sama seperti di atas.

### Hapus customer

```http
DELETE /api/customers/31
```

`200 OK`

```json
{
    "message": "Customer berhasil dihapus"
}
```

### Postman

Import `postman/Customer-API.postman_collection.json` ke Postman. Variabel `base_url` default
`http://127.0.0.1:8000`, dan `customer_id` dipakai oleh request detail/update/hapus.

Contoh dengan curl:

```bash
curl -H "Accept: application/json" http://127.0.0.1:8000/api/customers
```

## Menjalankan test

```bash
php artisan test
```

Test memakai SQLite in-memory (diatur di `phpunit.xml`), sehingga **tidak menyentuh database MySQL**.
Yang diuji: list + pagination, tambah (termasuk `address` null), validasi field wajib, email unik,
update dengan email sendiri, detail, hapus, 404, dan halaman web.

## Screenshot

> Simpan screenshot di `docs/screenshots/`.

| Halaman | Screenshot |
|---|---|
| List customer + pagination | ![List](docs/screenshots/list.png) |
| Form tambah dengan error validasi | ![Validasi](docs/screenshots/create-validation.png) |
| Form edit terisi otomatis | ![Edit](docs/screenshots/edit.png) |
| Modal konfirmasi hapus | ![Hapus](docs/screenshots/delete-modal.png) |
