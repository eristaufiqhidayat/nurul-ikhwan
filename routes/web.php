<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\BarangHargaController;
use App\Http\Controllers\Admin\BarangMasukController;
use App\Http\Controllers\Admin\BarangMasukInvController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PembeliController;
use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\Admin\DetailPenjualanController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ShopController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CartController;
use App\Http\Controllers\Admin\TabunganQurbanController;
use App\Http\Controllers\Admin\PengaturanQobliyahController;
use App\Http\Controllers\Admin\PengaturanWaktuSholatController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MenuRoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PageInfoController;
use App\Http\Controllers\Admin\JadwalSholatController;
use App\Http\Controllers\Admin\KeuanganMasjidController;
use App\Http\Controllers\Admin\GaleriKegiatanController;
use App\Http\Controllers\Admin\SekilasInfoController;
use App\Http\Controllers\TvController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rute untuk REST API ada di routes/api.php dan TIDAK diubah oleh
| penambahan sistem admin/homepage ini.
|
*/

// Homepage publik - sebelumnya redirect paksa ke /web/ (app Flutter), sekarang
// menampilkan halaman sendiri berisi data real (Produk, Kegiatan, Kajian).
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{produk}', [HomeController::class, 'produk'])->name('home.produk');
Route::get('/info/{info}', [HomeController::class, 'info'])->name('home.info');

// Layar info TV masjid - halaman publik, tidak perlu login. Data diambil dari database.
Route::get('/tv-nuris', [TvController::class, 'index'])->name('tv-nuris');
// Endpoint JSON untuk sinkron data berkala dari layar TV tanpa reload penuh
// (supaya tahan jaringan tidak stabil - lihat script di tv.blade.php).
Route::get('/tv-nuris/data', [TvController::class, 'data'])->name('tv-nuris.data');

/*
|--------------------------------------------------------------------------
| Admin Backoffice (session-based, guard "web" - terpisah dari JWT "api")
|--------------------------------------------------------------------------
*/

// Login admin: nama route "admin-nuris" sesuai permintaan
Route::get('/admin-nuris', [AdminAuthController::class, 'showLoginForm'])->name('admin-nuris');
Route::post('/admin-nuris', [AdminAuthController::class, 'login'])->name('admin-nuris.login');
Route::post('/admin-nuris/logout', [AdminAuthController::class, 'logout'])->name('admin-nuris.logout');

Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {

    // Data untuk layar TV (/tv-nuris) - boleh diakses role "admin" ATAU "tv"
    Route::resource('jadwal-sholat', JadwalSholatController::class);
    Route::resource('keuangan-masjid', KeuanganMasjidController::class);
    Route::resource('galeri-kegiatan', GaleriKegiatanController::class);
    Route::get('pengaturan-qobliyah', [PengaturanQobliyahController::class, 'edit'])->name('pengaturan-qobliyah.edit');
    Route::put('pengaturan-qobliyah', [PengaturanQobliyahController::class, 'update'])->name('pengaturan-qobliyah.update');
    Route::get('pengaturan-waktu-sholat', [PengaturanWaktuSholatController::class, 'edit'])->name('pengaturan-waktu-sholat.edit');
    Route::put('pengaturan-waktu-sholat', [PengaturanWaktuSholatController::class, 'update'])->name('pengaturan-waktu-sholat.update');

    // Semua modul di bawah ini HANYA untuk role "admin" (role "tv" ditolak 403)
    Route::middleware('admin.only')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Inventori
        Route::resource('barang', BarangController::class);
        Route::resource('barang-harga', BarangHargaController::class);
        Route::resource('barang-masuk', BarangMasukController::class);
        Route::resource('barang-masuk-inv', BarangMasukInvController::class);
        Route::resource('supplier', SupplierController::class);
        Route::resource('pembeli', PembeliController::class);
        Route::resource('penjualan', PenjualanController::class);
        Route::resource('detail-penjualan', DetailPenjualanController::class);

        // Toko online
        Route::resource('category', CategoryController::class);
        Route::resource('product', ProductController::class);
        Route::resource('shop', ShopController::class);
        Route::resource('order', OrderController::class)->only(['index', 'show', 'update']);
        Route::resource('cart', CartController::class)->only(['index', 'show', 'destroy']);

        // Qurban
        Route::resource('tabungan-qurban', TabunganQurbanController::class);
        Route::post('tabungan-qurban/{tabunganQurban}/setoran', [TabunganQurbanController::class, 'addSetoran'])->name('tabungan-qurban.setoran');
        Route::delete('tabungan-qurban/detail/{detail}', [TabunganQurbanController::class, 'destroyDetail'])->name('tabungan-qurban.detail.destroy');

        // Pengaturan / RBAC
        Route::resource('role', RoleController::class);
        Route::resource('menu', MenuController::class);
        Route::get('menu-role', [MenuRoleController::class, 'index'])->name('menu-role.index');
        Route::get('menu-role/{role}/edit', [MenuRoleController::class, 'edit'])->name('menu-role.edit');
        Route::put('menu-role/{role}', [MenuRoleController::class, 'update'])->name('menu-role.update');
        Route::resource('user', UserController::class);
        Route::resource('pageinfo', PageInfoController::class);
        Route::resource('sekilas-info', SekilasInfoController::class)->except(['show']);
    });
});
