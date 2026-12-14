# Customer Management

Project tes Fullstack Developer: REST API CRUD customer + halaman admin pakai Blade.

Halaman web tidak query database langsung, semua data diambil lewat API `/api/customers` pakai `fetch`.

## Stack

- Laravel 11 (PHP 8.2+)
- MySQL / MariaDB
- Blade + Bootstrap 5 (CDN), jadi tidak perlu `npm install`

## Cara install

```bash
git clone <url-repo> customer-management
cd customer-management
composer install
cp .env.example .env
php artisan key:generate
```

Buat database `customer_management` di MySQL. Kalau user/password MySQL beda, ubah `DB_USERNAME` dan `DB_PASSWORD` di `.env` (default `root` tanpa password).

```bash
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000. Seeder sudah mengisi 30 data customer.

## Fitur

- List customer dengan pagination
- Tambah customer + validasi (error ditampilkan dari response API)
- Edit customer, form terisi otomatis
- Hapus customer dengan modal konfirmasi

Validasi: `name`, `email`, `phone_number` wajib diisi, `email` harus unik, `address` boleh kosong.

## Struktur singkat

- `routes/web.php` hanya return view, tidak ada query
- `routes/api.php` route API
- `app/Http/Controllers/Api/CustomerController.php` controller API
- `app/Http/Requests/` validasi tambah & update
- `resources/views/customers/` halaman list, tambah, edit

## API

Base URL: `http://127.0.0.1:8000/api`, pakai header `Accept: application/json`.

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/customers?page=1&per_page=10` | List customer |
| POST | `/customers` | Tambah customer |
| GET | `/customers/{id}` | Detail customer |
| PUT | `/customers/{id}` | Update customer |
| DELETE | `/customers/{id}` | Hapus customer |

Contoh body tambah/update:

```json
{
    "name": "Budi Santoso",
    "email": "budi@example.com",
    "phone_number": "081234567890",
    "address": "Jl. Merdeka No. 1, Bandung"
}
```

Response sukses tambah (201):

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

List customer juga mengembalikan `links` dan `meta` (current_page, last_page, total, dll.) untuk pagination.

Kalau validasi gagal (422):

```json
{
    "message": "Nama wajib diisi. (and 2 more errors)",
    "errors": {
        "name": ["Nama wajib diisi."],
        "email": ["Email wajib diisi."],
        "phone_number": ["Nomor HP wajib diisi."]
    }
}
```

Kalau data tidak ada (404):

```json
{ "message": "Customer tidak ditemukan" }
```

Collection Postman ada di `postman/Customer-API.postman_collection.json`.

## Test

```bash
php artisan test
```

Test pakai SQLite in-memory, jadi tidak mengubah database MySQL.

## Screenshot

![List](docs/screenshots/list.png)
![Validasi](docs/screenshots/create-validation.png)
![Edit](docs/screenshots/edit.png)
![Hapus](docs/screenshots/delete-modal.png)
