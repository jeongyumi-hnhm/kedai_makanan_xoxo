<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;

// 1. Halaman Awal
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Rute Pelanggan / Scan QR Meja
Route::prefix('pesan')->group(function () {
    Route::get('/{token}', [OrderController::class, 'showMenu'])->name('customer.menu');
    Route::post('/{token}/add', [OrderController::class, 'addToCart'])->name('customer.cart.add');
    Route::post('/{token}/update', [OrderController::class, 'updateCart'])->name('customer.cart.update');
    Route::post('/{token}/checkout', [OrderController::class, 'checkout'])->name('customer.checkout');
    Route::get('/status/{invoice}', [OrderController::class, 'orderStatus'])->name('customer.order.status');
    Route::post('/status/{invoice}/upload-proof', [OrderController::class, 'uploadProof'])->name('customer.upload.proof');
});

// 4. Rute Khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        $todayRevenue = \App\Models\Payment::where('payment_status', 'lunas')
            ->whereDate('paid_at', today())
            ->sum('amount_due');

        $todayOrdersCount = \App\Models\Order::whereDate('created_at', today())->count();

        $menuCount = \App\Models\Menu::count();

        $occupiedTablesCount = \App\Models\Table::where('status', 'terisi')->count();
        $totalTablesCount = \App\Models\Table::count();

        $recentOrders = \App\Models\Order::with(['table', 'payment'])
            ->whereDate('created_at', today())
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'todayRevenue',
            'todayOrdersCount',
            'menuCount',
            'occupiedTablesCount',
            'totalTablesCount',
            'recentOrders'
        ));
    })->name('admin.dashboard');

    // CRUD Menu
    Route::resource('menus', MenuController::class)->names([
        'index'   => 'admin.menus.index',
        'create'  => 'admin.menus.create',
        'store'   => 'admin.menus.store',
        'edit'    => 'admin.menus.edit',
        'update'  => 'admin.menus.update',
        'destroy' => 'admin.menus.destroy',
    ]);
    Route::patch('menus/{menu}/toggle', [MenuController::class, 'toggleStatus'])->name('admin.menus.toggle');

    // Kelola Meja & Cetak QR
    Route::get('/tables', [TableController::class, 'index'])->name('admin.tables.index');
    Route::post('/tables', [TableController::class, 'store'])->name('admin.tables.store');
    Route::get('/tables/{id}/print', [TableController::class, 'printQr'])->name('admin.tables.print');
    Route::patch('/tables/{table}/reset', [TableController::class, 'resetStatus'])->name('admin.tables.reset');
    Route::delete('/tables/{table}', [TableController::class, 'destroy'])->name('admin.tables.destroy');
    Route::post('/tables/generate-tokens', [TableController::class, 'generateMissingTokens'])->name('admin.tables.generate_tokens');

    // Laporan Penjualan & Transaksi
    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('admin.reports.print');

    // Pintasan Admin untuk Simulasi Meja Pelanggan (bisa pilih meja atau default meja pertama)
    Route::get('/simulasi-pelanggan/{table?}', function ($tableId = null) {
        $table = $tableId
            ? \App\Models\Table::find($tableId)
            : \App\Models\Table::orderBy('table_number', 'asc')->first();

        if (!$table) {
            return back()->with('error', 'Meja tidak ditemukan atau belum terdaftar.');
        }

        if (empty($table->qr_token)) {
            $table->update(['qr_token' => \Illuminate\Support\Str::random(32)]);
        }

        return redirect()->route('customer.menu', $table->qr_token);
    })->name('admin.simulate.customer');
});

// 5. Rute Kasir & Admin
Route::middleware(['auth', 'role:kasir,admin'])->prefix('kasir')->group(function () {
    Route::get('/dashboard', [CashierController::class, 'index'])->name('kasir.dashboard');
    Route::post('/order/{order}/pay', [CashierController::class, 'processPayment'])->name('kasir.order.pay');
    Route::patch('/order/{order}/complete', [CashierController::class, 'markAsCompleted'])->name('kasir.order.complete');
    Route::get('/order/{order}/receipt', [CashierController::class, 'printReceipt'])->name('kasir.receipt');
});