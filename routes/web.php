<?php

<<<<<<< HEAD
<<<<<<< HEAD
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\UserController;
=======
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\UploadController;
<<<<<<< HEAD
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
use App\Models\RateHistory;
use App\Models\Upload;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', [LanguageController::class, 'switchLang'])->name('lang.switch');

Route::get('/', function () {
    $allUpload = Upload::all();

    $historyByCurrency = RateHistory::where('tanggal', '>=', now()->subDays(30)->toDateString())
        ->orderBy('tanggal', 'asc')
        ->get()
        ->groupBy(function ($item) {
            return preg_replace('/[^A-Za-z0-9]/', '', $item->mata_uang . '_' . $item->pecahan);
        })
        ->map(function ($items) {
            return $items->map(function ($item) {
                return [
                    'tanggal' => $item->tanggal,
                    'beli'    => (float) $item->beli,
                    'jual'    => (float) $item->jual,
                ];
            })->values();
        });

    return view('home', compact('allUpload', 'historyByCurrency'));
})->name('home');

<<<<<<< HEAD
<<<<<<< HEAD
// =========================
// AUTH STAF (ADMIN & KASIR)
// =========================
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
Route::get('/admin/login', function () {
    return view('admin.login.index');
})->name('login');

Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');

<<<<<<< HEAD
<<<<<<< HEAD
Route::resource('admin', UploadController::class)->only(['index', 'store'])->middleware(['auth', 'staff:admin']);
=======
Route::resource('admin', UploadController::class)->middleware('auth');
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
Route::resource('admin', UploadController::class)->middleware('auth');
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6

Route::get('/display', function () {
    $allUpload = Upload::all();

    $lastUpdated = Upload::latest('updated_at')->first()?->updated_at?->translatedFormat('d F Y H:i');

    return view('display.index', compact('allUpload', 'lastUpdated'));
})->name('display.index');

<<<<<<< HEAD
<<<<<<< HEAD
=======
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
Route::get('/api/rates', function () {
    return response()->json(Upload::all());
})->name('api.rates');

<<<<<<< HEAD
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
Route::get('/api/rate-history', function () {
    $historyByCurrency = RateHistory::where('tanggal', '>=', now()->subDays(30)->toDateString())
        ->orderBy('tanggal', 'asc')
        ->get()
        ->groupBy(function ($item) {
            return preg_replace('/[^A-Za-z0-9]/', '', $item->mata_uang . '_' . $item->pecahan);
        })
        ->map(function ($items) {
            return $items->map(function ($item) {
                return [
                    'tanggal' => $item->tanggal,
                    'beli'    => (float) $item->beli,
                    'jual'    => (float) $item->jual,
                ];
            })->values();
        });

    return response()->json($historyByCurrency);
})->name('api.rate-history');

Route::get('/pemesanan-valas', function () {
    return view('pemesanan-valas');
})->name('pemesanan-valas');

<<<<<<< HEAD
<<<<<<< HEAD
// =========================
// AUTH PELANGGAN & LOGOUT
// =========================
=======
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
Route::get('/kasir', function () {
    return redirect()->away(config('app.kasir_url', env('KASIR_URL', 'http://127.0.0.1:8000')));
})->name('kasir');

Route::redirect('/cashier', '/kasir');

// =========================
// AUTH PELANGGAN
// =========================

<<<<<<< HEAD
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
Route::get('/register', function () {
    return view('auth.register');
})->name('customer.register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('customer.register.post');

Route::get('/login', function () {
    return view('auth.login');
})->name('customer.login');

Route::post('/login', [AuthController::class, 'customerLogin'])
    ->name('customer.login.post');

Route::post('/logout', [AuthController::class, 'customerLogout'])
<<<<<<< HEAD
<<<<<<< HEAD
    ->name('logout');

Route::post('/customer/logout', [AuthController::class, 'customerLogout'])
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
    ->name('customer.logout');

// =========================
// PEMESANAN VALAS - PELANGGAN
// =========================
<<<<<<< HEAD
<<<<<<< HEAD
=======

>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======

>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
Route::middleware('auth')->group(function () {

    Route::get('/pemesanan-valas/ktp', [CustomerController::class, 'ktp'])
        ->name('customer.ktp');

    Route::post('/pemesanan-valas/ktp', [CustomerController::class, 'saveKtp'])
        ->name('customer.ktp.save');

    Route::get('/pemesanan-valas/pesanan', [CustomerController::class, 'order'])
        ->name('customer.order');

    Route::post('/pemesanan-valas/pesanan', [CustomerController::class, 'saveOrder'])
        ->name('customer.order.save');

    Route::get('/pemesanan-valas/konfirmasi', [CustomerController::class, 'confirmation'])
        ->name('customer.order.confirmation');

    Route::post('/pemesanan-valas/konfirmasi', [CustomerController::class, 'confirmOrder'])
        ->name('customer.order.confirm');

    Route::get('/pemesanan-valas/berhasil', [CustomerController::class, 'success'])
        ->name('customer.order.success');

    Route::get('/pemesanan-valas/keranjang', [CustomerController::class, 'cart'])
        ->name('customer.cart');

    Route::post('/pemesanan-valas/keranjang', [CustomerController::class, 'addToCart'])
        ->name('customer.cart.add');

    Route::put('/pemesanan-valas/keranjang/{index}', [CustomerController::class, 'updateCart'])
        ->name('customer.cart.update');

    Route::delete('/pemesanan-valas/keranjang/{index}', [CustomerController::class, 'removeFromCart'])
        ->name('customer.cart.remove');

    Route::get('/pemesanan-valas/checkout', [CustomerController::class, 'checkout'])
        ->name('customer.checkout');
});
<<<<<<< HEAD
<<<<<<< HEAD

// =======================================================
// OPERASIONAL KASIR & BACKOFFICE (ADMIN & KASIR)
// =======================================================
Route::middleware(['auth', 'staff'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- 1. MODUL TRANSAKSI (Akses: Kasir & Admin) ---
    Route::get('/transaksi/history', [TransactionController::class, 'history'])->name('transactions.history');
    Route::get('/transaksi/struk/{id}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::post('/transaksi/{id}/verify', [TransactionController::class, 'verifyPayment'])->name('transactions.verify');

    // Modul Form Transaksi Kasir
    Route::middleware(['can:is-kasir'])->group(function () {
        Route::get('/transaksi/pembelian', [TransactionController::class, 'createBuy'])->name('transactions.buy');
        Route::get('/transaksi/penjualan', [TransactionController::class, 'createSell'])->name('transactions.sell');
        Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    });

    // --- 2. MODUL PEMESANAN VALAS ONLINE (Akses: Kasir & Admin) ---
    Route::get('/admin/pemesanan-valas', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.alias');
    Route::post('/admin/pemesanan-valas/{order}/confirm-pickup', [AdminOrderController::class, 'confirmPickup'])->name('admin.orders.confirm-pickup');
    Route::post('/admin/pemesanan-valas/{order}/undo-pickup', [AdminOrderController::class, 'undoPickup'])->name('admin.orders.undo-pickup');
    Route::get('/admin/pemesanan-valas/{order}/print', [AdminOrderController::class, 'printReceipt'])->name('admin.orders.print');

    // --- 3. MODUL STOK & LAPORAN (Akses: Kasir & Admin) ---
    Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
    Route::get('/stocks/report', [StockController::class, 'report'])->name('stocks.report');

    // --- 3. MODUL KHUSUS ADMIN (Dilindungi Gate 'is-admin') ---
    Route::middleware(['can:is-admin'])->group(function () {
        // Edit & Hapus Transaksi oleh Admin
        Route::get('/transaksi/{id}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
        Route::put('/transaksi/{id}', [TransactionController::class, 'update'])->name('transactions.update');
        Route::delete('/transaksi/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

        // Koreksi Stok Manual & Reset
        Route::post('/admin/stocks/adjust', [StockController::class, 'update'])->name('stocks.update');
        Route::post('/laporan/stok-harian/reset', [ReportController::class, 'resetStock'])->name('reports.reset_stock');
        Route::get('/laporan/laba-rugi', [ReportController::class, 'profitAndLoss'])->name('reports.profit_loss');

        // Manajemen User / Kasir
        Route::resource('users', UserController::class)->except(['show', 'edit', 'update']);

        // Tambah Valas Baru
        Route::post('/currencies', [StockController::class, 'storeCurrency'])->name('currencies.store');
    });

    // --- Profil Staf ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
