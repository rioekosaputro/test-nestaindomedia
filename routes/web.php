<?php

use Illuminate\Support\Facades\Route;

/*
| Route web HANYA mengembalikan view. Tidak ada query DB/Eloquent di sini.
| Seluruh data diambil dan dikirim oleh halaman Blade lewat Fetch API
| ke endpoint REST /api/customers (lihat routes/api.php).
*/

Route::redirect('/', '/customers');

Route::view('/customers', 'customers.index')->name('customers.index');
Route::view('/customers/create', 'customers.create')->name('customers.create');
Route::get('/customers/{id}/edit', fn (int $id) => view('customers.edit', ['id' => $id]))
    ->whereNumber('id')
    ->name('customers.edit');
