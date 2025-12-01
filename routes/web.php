<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\AdminMenuController; // Pastikan path Admin benar
use App\Http\Controllers\UserMenuController; // Pastikan path User benar
use App\Http\Controllers\Admin\AdminGaleriController; // <--- TAMBAHKAN INI
use App\Http\Controllers\GaleriController;

/*
|--------------------------------------------------------------------------
| Web Routes (FRONTEND / PENGUNJUNG)
|--------------------------------------------------------------------------
*/

// Halaman Beranda (Home)
Route::get('/', function () {
    return view('frontend.home'); 
})->name('home');

Route::get('/beranda', function () {
    return redirect()->route('home'); // Redirect /beranda ke / (biar rapi)
});

// Halaman Menu (Pakai Controller User)
Route::get('/menu', [UserMenuController::class, 'index'])->name('menu');

// Halaman Tentang
Route::get('/tentang', function () {
    return view('frontend.tentang');
})->name('tentang');

// Halaman Galeri
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');

// Halaman Kontak
Route::get('/kontak', function () {
    return view('frontend.kontak');
})->name('kontak');


/*
|--------------------------------------------------------------------------
| Admin Auth Routes (LOGIN & LOGOUT)
|--------------------------------------------------------------------------
*/

// Halaman Login Admin (Hanya bisa diakses jika BELUM login)
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('login')->middleware('guest');

// Proses Login
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

// Proses Logout
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Admin Routes (BACKEND / DASHBOARD) - Perlu Login & Middleware Admin
|--------------------------------------------------------------------------
*/

// Grup Route Admin (Hanya bisa diakses jika login sebagai Admin)
Route::middleware(['is_admin'])->prefix('admin')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', function () { return view('admin.dashboard'); })->name('admin.dashboard');

    // === ROUTE MANAJEMEN MENU ===
    
    // 1. Halaman Daftar Menu (Index)
    Route::get('/menu', [AdminMenuController::class, 'index'])->name('admin.menu.index'); 
    
    // 2. Halaman Form Tambah Menu (Create)
    Route::get('/menu/tambah', [AdminMenuController::class, 'create'])->name('admin.menu.create'); 
    
    // 3. Proses Simpan Menu (Store - POST)
    Route::post('/menu/simpan', [AdminMenuController::class, 'store'])->name('admin.menu.store'); 

    // --- TAMBAHAN BARU: FITUR EDIT ---
    // 4. Halaman Form Edit Menu (Edit)
    Route::get('/menu/{id}/edit', [AdminMenuController::class, 'edit'])->name('admin.menu.edit');

    // 5. Proses Update Menu (Update - PUT)
    Route::put('/menu/{id}', [AdminMenuController::class, 'update'])->name('admin.menu.update');
    // ---------------------------------
    
    // 6. Proses Hapus Menu (Destroy - DELETE)
    Route::delete('/menu/{id}', [AdminMenuController::class, 'destroy'])->name('admin.menu.destroy'); 
// ... route menu di atas ...

  // === MANAJEMEN GALERI ===
    Route::get('/galeri', [AdminGaleriController::class, 'index'])->name('admin.galeri.index');
    Route::get('/galeri/tambah', [AdminGaleriController::class, 'create'])->name('admin.galeri.create');
    Route::post('/galeri/simpan', [AdminGaleriController::class, 'store'])->name('admin.galeri.store');
    
    // --- PASTIKAN 2 BARIS INI ADA ---
    Route::get('/galeri/{id}/edit', [AdminGaleriController::class, 'edit'])->name('admin.galeri.edit'); // <--- INI PENTING
    Route::put('/galeri/{id}', [AdminGaleriController::class, 'update'])->name('admin.galeri.update');
    // --------------------------------
    
    Route::delete('/galeri/{id}', [AdminGaleriController::class, 'destroy'])->name('admin.galeri.destroy');
});