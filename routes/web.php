
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OwnerAuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PembeliAuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\RiwayatController;

// =====================================================
// HALAMAN UMUM
// =====================================================

Route::get('/', function () {
    return view('home');
});

Route::view('/about', 'about');
Route::view('/contact', 'contact');


// =====================================================
// AUTENTIKASI OWNER
// =====================================================

Route::get('/owner/login', [OwnerAuthController::class, 'showLogin']);

Route::post('/owner/login', [OwnerAuthController::class, 'login'])
    ->middleware('throttle:5,1');
Route::post('/logoutowner', [OwnerAuthController::class, 'logout'])
    ->name('logout.owner');


// =====================================================
// AREA OWNER
// =====================================================

Route::middleware('role:pemilik')->prefix('owner')->group(function () {

    Route::get('/dashboard', [OwnerAuthController::class, 'dashboard'])
        ->name('owner.dashboard');

    // Pengelolaan produk
    Route::get('/produk', [ProdukController::class, 'index']);

    Route::post('/produk/simpan', [ProdukController::class, 'simpan']);

    Route::get('/produk/edit/{id}', [ProdukController::class, 'edit']);

    Route::delete('/produk/hapus/{id}', [ProdukController::class, 'hapus']);

    // Pengelolaan pesanan
    Route::get('/pesanan', [PesananController::class, 'index']);

    // Pengelolaan pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index']);

    Route::post('/pembayaran/update', [PembayaranController::class, 'update'])
        ->name('pembayaran.update');

    // Riwayat penjualan
    Route::get('/riwayat', [RiwayatController::class, 'index']);
});


// =====================================================
// AUTENTIKASI PEMBELI
// =====================================================

Route::get('/pembeli/login', [PembeliAuthController::class, 'showLogin'])
    ->name('pembeli.login');

Route::post('/pembeli/login', [PembeliAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('pembeli.login.process');

// Registrasi akun pembeli
Route::get('/pembeli/daftar', [PembeliAuthController::class, 'showRegister'])
    ->name('pembeli.register');

Route::post('/pembeli/daftar', [PembeliAuthController::class, 'register'])
    ->name('pembeli.register.process');

Route::post('/logoutpembeli', [PembeliAuthController::class, 'logout'])
    ->name('logout.pembeli');


// =====================================================
// AREA PEMBELI
// =====================================================

Route::middleware('role:pembeli')->group(function () {

    // Katalog dan detail produk
    Route::get('/pembeli/katalog', [KatalogController::class, 'index']);

    Route::get('/detail_produk/{id}', [KatalogController::class, 'detail']);

    // Checkout
    Route::get('/checkout', function () {
        return redirect('/pembeli/katalog')
            ->with('error', 'Akses tidak valid');
    });

    Route::post('/checkout', [KatalogController::class, 'checkout'])
        ->name('checkout');

    // Proses pemesanan
    Route::post('/proses-pesanan', [KatalogController::class, 'prosesPesanan'])
        ->name('proses.pesanan');

    // Riwayat pesanan pembeli
    Route::get('/riwayat/{id}', [KatalogController::class, 'riwayat'])
        ->name('riwayat');

    Route::get('/lihat_pesanan', [KatalogController::class, 'lihatPesanan'])
        ->name('lihat.pesanan');
});


// =====================================================
// AUTENTIKASI ADMIN
// =====================================================

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm']);

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1');

Route::post('/logoutadmin', [AdminAuthController::class, 'logout'])
    ->name('logout.admin');


// =====================================================
// AREA ADMIN
// =====================================================

Route::middleware('role:admin')->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'index']);

    // Pengelolaan pesanan
    Route::get('/pesanan', [AdminController::class, 'pesanan']);

    Route::post('/pesanan/update-status', [AdminController::class, 'updateStatus']);

    Route::post('/pesanan/update-pembayaran', [AdminController::class, 'updatePembayaran']);

    // Pembayaran
    Route::get('/pembayaran', [AdminController::class, 'pembayaran']);

    // Grafik penjualan
    Route::get('/grafik', [AdminController::class, 'grafik']);

    // Daftar pesanan
    Route::get('/lihatpesanan', [AdminController::class, 'lihatPesanan']);

    // Pengelolaan produk
    Route::get('/produk', [ProdukController::class, 'index']);

    Route::get('/produk/edit/{id}', [ProdukController::class, 'edit']);

    Route::post('/produk/simpan', [ProdukController::class, 'simpan']);
});


// =====================================================
// DETAIL PESANAN ADMIN DAN OWNER
// =====================================================

Route::middleware('role:admin,pemilik')->group(function () {

    Route::get('/admin/detail-pesanan/{id}', [PesananController::class, 'detail']);

});

// Route Gambar
Route::get('/storage/gambar_produk/{filename}', function (string $filename) {
    $safeName = basename($filename);
    $path = storage_path('app/public/gambar_produk/' . $safeName);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->where('filename', '[A-Za-z0-9._-]+');
