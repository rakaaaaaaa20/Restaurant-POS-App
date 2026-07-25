<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\LoginHistoryController;

/* ================= REDIRECT ================= */
Route::get('/', function () {
    if (auth()->check()) return redirect('/dashboard');
    return redirect('/login');
});

/* ================= LOGIN (public) ================= */
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

/* ================= SEMUA USER LOGIN ================= */
Route::middleware('auth')->group(function () {

    Route::get('/dashboard',  [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/products',   [ProductController::class, 'index'])->name('products');

    Route::get('/transactions',  [TransactionController::class, 'transaction'])->name('transactions');
    Route::post('/transactions', [TransactionController::class, 'storeCustomer']);
    Route::post('/payment',      [TransactionController::class, 'paymentPage']);
    Route::post('/checkout',     [TransactionController::class, 'store']);

    Route::get('/reports',            [TransactionController::class, 'report'])->name('reports');
    Route::get('/salesreport',        [TransactionController::class, 'salesReport'])->name('salesreport');
    Route::get('/reports/export',     [TransactionController::class, 'exportReport']);
    Route::get('/salesreport/export', [TransactionController::class, 'exportSalesReport']);

});

/* ================= KHUSUS ADMIN ================= */
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Produk
    Route::get('/admin/products',   [ProductController::class, 'adminIndex'])->name('admin.products');
    Route::get('/products/add',     [ProductController::class, 'addProduct']);
    Route::post('/products',        [ProductController::class, 'store']);
    Route::post('/products/store',  [ProductController::class, 'storeManual']);
    Route::put('/products/{id}',    [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    Route::post('/products/{id}/stock', [ProductController::class, 'addStock'])->name('products.stock');

    // Karyawan
    Route::get('/employees',         [EmployeeController::class, 'index'])->name('employees');
    Route::post('/employees',        [EmployeeController::class, 'store']);
    Route::put('/employees/{id}',    [EmployeeController::class, 'update']);
    Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']);

    // Metode Pembayaran
    Route::get('/payment-methods',          [PaymentMethodController::class, 'index'])->name('payment.methods');
    Route::post('/payment-methods',         [PaymentMethodController::class, 'store']);
    Route::post('/payment-methods/{id}/toggle', [PaymentMethodController::class, 'toggle']);
    Route::delete('/payment-methods/{id}',  [PaymentMethodController::class, 'destroy']);

    // Riwayat Login
    Route::get('/login-history', [LoginHistoryController::class, 'index'])->name('login.history');

});