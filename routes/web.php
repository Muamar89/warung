<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/checkout', [HomeController::class, 'checkout'])->name('checkout');
Route::get('/invoice/{uuid}', [HomeController::class, 'invoice'])->name('invoice');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/dashboard/delete/{id}', [DashboardController::class, 'delete'])->name('pemesan.delete');
Route::post('/dashboard/lunas/{id}', [DashboardController::class, 'lunas'])->name('pemesan.lunas');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/produk/store', [ProdukController::class, 'store'])->name('produk.store');
Route::get('/produk/edit/{id}', [ProdukController::class, 'edit'])->name('produk.edit');
Route::post('/produk/delete/{id}', [ProdukController::class, 'delete'])->name('produk.delete');
Route::post('/produk/import', [ProdukController::class, 'import'])->name('produk.import');
Route::get('/produk/download-template', [ProdukController::class, 'downloadTemplate'])->name('produk.template');

Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
Route::post('/kategori/store', [KategoriController::class, 'store'])->name('kategori.store');
Route::get('/kategori/edit/{id}', [KategoriController::class, 'edit'])->name('kategori.edit');
Route::post('/kategori/delete/{id}', [KategoriController::class, 'delete'])->name('kategori.delete');

Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
Route::post('/user/delete/{id}', [UserController::class, 'delete'])->name('user.delete');

Route::get('/template', [TemplateController::class, 'edit'])->name('template.edit');
Route::post('/template/update', [TemplateController::class, 'update'])->name('template.update');

Route::get('/profile/password', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.password');
Route::post('/profile/password', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.password.update');
