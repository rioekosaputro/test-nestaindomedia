<?php

use Illuminate\Support\Facades\Route;

// Hanya return view, data diambil dari /api/customers lewat fetch

Route::redirect('/', '/customers');

Route::view('/customers', 'customers.index')->name('customers.index');
Route::view('/customers/create', 'customers.create')->name('customers.create');
Route::get('/customers/{id}/edit', fn (int $id) => view('customers.edit', ['id' => $id]))
    ->whereNumber('id')
    ->name('customers.edit');
