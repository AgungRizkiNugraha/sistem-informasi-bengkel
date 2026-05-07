<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardPemilikController;
use App\Http\Controllers\KasirPenjualanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanBarangKeluarController;
use App\Http\Controllers\LaporanBarangMasukController;
use App\Http\Controllers\LaporanjasaController;
use App\Http\Controllers\MinmaxController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NotificationGudangController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PembelianGudangController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PenjualanKasirController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\SparepartGudangController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UsersController;
use App\Models\Supplier;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['guest'])->group(function () {
    Route::get('/', [SesiController::class, 'index']);
    Route::post('/', [SesiController::class, 'login'])->name('login');
});

Route::get('/home', function () {
    return redirect('/admin');
});

Route::get('/sparepart/export', [SparepartController::class, 'export'])->name('sparepart.export');

// Middleware untuk pengguna yang sudah login (auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);

    // Middleware untuk akses berdasarkan peran (role)
    Route::middleware(['userAkses:pemilik'])->group(function () {
        Route::get('pemilik/dashboard', [AdminController::class, 'pemilik']);
        Route::get('pemilik/dashboard', [DashboardPemilikController::class, 'index'])->name('dashboardpemilik');

        Route::group([
            'prefix' => 'laporan barang keluar'
        ], function () {
            Route::get('index', [LaporanBarangKeluarController::class, 'index'])->name('laporan-keluar');
            Route::get('/index/cetak-excel', [LaporanBarangKeluarController::class, 'cetakExcel'])->name('laporan-keluar.cetak-excel');

        });

        Route::group([
            'prefix' => 'laporan jasa'
        ], function () {
            Route::get('index', [LaporanjasaController::class, 'index'])->name('laporan-jasa');
            Route::get('/index/cetak-excel', [LaporanjasaController::class, 'cetakExcel'])->name('laporan-jasa.cetak-excel');

        });


        Route::group([
            'prefix' => 'laporan barang masuk'
        ], function () {
            Route::get('index', [LaporanBarangMasukController::class, 'index'])->name('laporan-masuk');
            Route::get('/index/cetak-excel', [LaporanBarangMasukController::class, 'cetakExcel'])->name('laporan-masuk.cetak-excel');


        });

    });



    Route::middleware(['userAkses:staf_administrasi'])->group(function () {
        Route::get('dashboard', [AdminController::class, 'staf_administrasi'])->name('dashboard');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::group([
            'prefix' => 'users'
        ], function () {
            Route::get('index', [UsersController::class, 'index'])->name('usersindex');
            Route::get('create', [UsersController::class, 'create'])->name('userscreate');
            Route::post('store', [UsersController::class, 'store'])->name('usersstore');
            Route::delete('delete/{id}', [UsersController::class, 'destroy'])->name('usersdelete');

        });
        Route::resource('kategori', KategoriController::class);
        Route::resource('sparepart', SparepartController::class);

        Route::post('/sparepart/import', [SparepartController::class, 'import'])->name('sparepart.import');

        Route::resource('satuan', SatuanController::class);
        Route::resource('supplier', SupplierController::class);

        Route::resource('pembelian', PembelianController::class);



        Route::group([
            'prefix' => 'minmax'
        ], function () {
            Route::get('index', [MinmaxController::class, 'index'])->name('minmaxindex');
            Route::get('create', [MinmaxController::class, 'create'])->name('minmaxcreate');
            Route::post('store', [MinmaxController::class, 'store'])->name('minmaxstore');
            Route::delete('delete/{id}', [MinmaxController::class, 'destroy'])->name('minmaxsdelete');
            Route::get('/get-stok/{id}', [MinMaxController::class, 'getStok']);
            Route::get('minmax/get-usage', [MinmaxController::class, 'getUsage'])->name('minmaxgetUsage');
            Route::get('/minmax/update-status', [MinmaxController::class, 'updateStatus'])->name('minmaxupdateStatus');




        });

        Route::group([
            'prefix' => 'penjualan'
        ], function () {
            Route::get('index', [PenjualanController::class, 'index'])->name('penjualanindex');
            Route::post('/import', [PenjualanController::class, 'importExcel'])->name('penjualanimport'); // Perbaikan path

        });

        // Route::group([
        //     'prefix' => 'pembelian'
        // ], function () {
        //     Route::get('index', [PembelianController::class, 'index'])->name('pembelianindex');
        // });

        Route::post('/notifications/read/{id}', [NotificationController::class, 'markAsRead'])->name('notificationsread');
        Route::get('/notifications', [NotificationController::class, 'getNotifications'])->name('notificationsget');
        Route::get('/notifications/all', [NotificationController::class, 'showAll'])->name('notifications.all');




    });

    Route::middleware(['userAkses:bagian_gudang'])->group(function () {
        Route::get('sparepartt', [AdminController::class, 'bagian_gudang']);
        Route::resource('sparepartt', SparepartGudangController::class);

        Route::group([
            'prefix' => 'pembeliann'
        ], function () {
            // Menampilkan halaman pembelian di bagian gudang
            Route::get('/gudang/pembelian', [PembelianGudangController::class, 'index'])->name('pembelianindex');
            Route::post('/gudang/pembelian/approve/{id}', [PembelianGudangController::class, 'approve'])->name('pembelianapprove');

        });

        Route::post('/notificationsGudang/read/{id}', [NotificationGudangController::class, 'markAsRead'])->name('notificationsreadGudang');
        Route::get('/notificationsGudang', [NotificationGudangController::class, 'getNotifications'])->name('notificationsgetGudang');
    });


    Route::middleware(['userAkses:kasir'])->group(function () {
        Route::get('penjualans/index', [AdminController::class, 'kasir']);
        // Route::resource('sparepartt', SparepartGudangController::class);
        Route::group([
            'prefix' => 'penjualans'
        ], function () {
            Route::get('index', [KasirPenjualanController::class, 'index'])->name('penjualansindex');
            Route::post('store', [KasirPenjualanController::class, 'store'])->name('penjualansstore');
            Route::get('/penjualan/print/{id}', [KasirPenjualanController::class, 'printReceipt'])->name('penjualans.print');

        });


        Route::group([
            'prefix' => 'penjualann'
        ], function () {
            Route::get('index', [PenjualanKasirController::class, 'index'])->name('penjualannindex');


        });

    });

    // Logout route
    Route::post('/logout', [SesiController::class, 'logout'])->name('logout');;
});
