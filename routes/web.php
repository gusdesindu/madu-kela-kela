<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Web - Madu Kela Kela (Tahap 1: Frontend)
|--------------------------------------------------------------------------
| Route::view(url, nama_view) langsung menampilkan file Blade
| tanpa Controller. Setiap route diberi nama agar link di Blade
| bisa memakai route('nama'), jadi aman kalau URL berubah.
*/

// ---------- Halaman pelanggan ----------
Route::view('/', 'home')->name('home');
Route::view('/tentang', 'about')->name('about');
Route::view('/produk', 'products')->name('products');
Route::view('/produk/detail', 'product-detail')->name('product.detail');
Route::view('/kontak', 'contact')->name('contact');

// ---------- Halaman admin (tampilan saja, belum ada login sungguhan) ----------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/login', 'admin.login')->name('login');
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('/produk', 'admin.products')->name('products');
    Route::view('/stok', 'admin.stock')->name('stock');
    Route::view('/pesanan', 'admin.orders')->name('orders');
    Route::view('/pelanggan', 'admin.customers')->name('customers');
    Route::view('/laporan', 'admin.reports')->name('reports');
});
