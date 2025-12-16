<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SewaController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('home');
});

Route::get('/product', function () {
    return view('product');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/package', function () {
    return view('package');
});

Route::get('/blog', function () {
    return view('blog');
});


Route::get('/rental/form', [RentalController::class, 'create'])->name('rental.form');
Route::post('/rental/store', [RentalController::class, 'store'])->name('rental.store');


Route::get('/sewa/{product}', [SewaController::class, 'create'])->name('sewa.create');
Route::post('/sewa', [SewaController::class, 'store'])->name('sewa.store');


Route::get('/admin/penyewaan', [SewaController::class, 'index'])->name('admin.penyewaan');

use App\Http\Controllers\AdminController;

Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

Route::get('/sewa/{produk}', [SewaController::class, 'create'])->name('sewa.form');

Route::get('/sewa/invoice/{id}', [SewaController::class, 'invoice'])->name('sewa.invoice');
Route::get('/sewa/invoice/{id}/download', [SewaController::class, 'downloadInvoice'])->name('sewa.invoice.download');

Route::get('/admin/sewa/{id}/edit', [SewaController::class, 'edit'])->name('sewa.edit');
Route::put('/admin/sewa/{id}', [SewaController::class, 'update'])->name('sewa.update');
// Route::delete('/admin/sewa/{id}', [SewaController::class, 'destroy'])->name('sewa.destroy');

Route::get('/admin/sewa', [SewaController::class, 'index'])->name('sewa.index');

Route::delete('/sewa/{id}', [SewaController::class, 'destroy'])->name('sewa.destroy');

Route::post('/sewa/store', [SewaController::class, 'store'])->name('sewa.store');
Route::get('/invoice/{id}', [SewaController::class, 'invoice'])->name('sewa.invoice');

Route::get('/sewa/form', [SewaController::class, 'create'])->name('sewa.form');

Route::prefix('admin')->group(function () {
    Route::resource('products', ProductController::class)->names('admin.products');
});