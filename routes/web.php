<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\atmin;
use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| 1. RUTE PUBLIK (Tanpa Login)
|--------------------------------------------------------------------------
*/

// Halaman depan website (Landing Page)
Route::get('/', [atmin::class, 'landing']);

// Halaman Login
Route::get('/login', function () {
    // Jika user sudah login tapi coba buka /login lagi, arahkan ke welcome
    if (Auth::check()) {
        return redirect('/welcome');
    }
    return view('login');
})->name('login'); // Nama 'login' ini WAJIB ada agar middleware auth berfungsi

// Proses Login
Route::post('/login/proses', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        // Arahkan ke dashboard jika berhasil
        return redirect()->intended('/welcome');
    }

    // Jika gagal, balikkan ke login dengan pesan error
    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
});


/*
|--------------------------------------------------------------------------
| 2. RUTE TERPROTEKSI (Wajib Login)
|--------------------------------------------------------------------------
| Semua rute di bawah ini hanya bisa diakses jika admin sudah login.
| Jika belum login, otomatis akan mental ke halaman /login.
*/

Route::middleware(['auth'])->group(function () {

    // --- MANAJEMEN BERITA (Controller: atmin) ---
    Route::get('/welcome', [atmin::class, 'index']); // Dashboard Utama
    Route::get('/berita/create', [atmin::class, 'create']);
    Route::post('/berita/store', [atmin::class, 'store']);
    Route::put('/berita/{id}', [atmin::class, 'update']);
    Route::delete('/berita/{id}', [atmin::class, 'destroy']);

    // --- MANAJEMEN KATEGORI (Controller: CategoryController) ---
    Route::get('/manage-categories', [CategoryController::class, 'category_index']);
    Route::post('/category-store', [CategoryController::class, 'category_store']);
    Route::put('/category-update/{id}', [CategoryController::class, 'category_update']);
    Route::delete('/category-delete/{id}', [CategoryController::class, 'category_delete']);

    // --- PROSES LOGOUT ---
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    });

});