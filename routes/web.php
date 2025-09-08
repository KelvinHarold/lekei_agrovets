<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DailySalesCloseController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\ExpenseController;

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('layouts.app'); // admin dashboard
    })->name('admin.dashboard');

    Route::get('/customer/dashboard', function () {
        return view('layouts.customer'); // customer dashboard
    })->name('customer.dashboard');
});




// Redirect root to login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// Home/Dashboard
Route::get('/index', [DashboardController::class, 'index'])->name('index.page');




Route::middleware(['auth'])->group(function () {
    // Profile
    Route::put('/profile', [ProfileController::class, 'update'])->name('user.update-profile');
    Route::post('/profile/password', [ProfileController::class,'updatePassword'])->name('profile.update-password');

    // Products
    Route::resource('products', ProductController::class);

    // Sales
    Route::get('/sales/create', [StockTransactionController::class, 'createSale'])->name('sales.create');
    Route::post('/sales', [StockTransactionController::class, 'storeSale'])->name('sales.store');

    // Purchases
    Route::get('/purchases/create', [StockTransactionController::class, 'createPurchase'])->name('purchases.create');
    Route::post('/purchases', [StockTransactionController::class, 'storePurchase'])->name('purchases.store');

    // Transactions listing & details
    Route::resource('transactions', StockTransactionController::class)->only(['index','show']);

    // Reports
    Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock');

    // Route to close today's sales and send summary email
    Route::post('/transactions/close-sales', [ReportController::class, 'closeSales'])->name('transactions.closeSales');

    //route to view closed transactions
    Route::get('/reports/closed', [ReportController::class, 'closedTransactions'])->name('report.closed');
});





// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// Register Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');




// Daily Sales Close Routes
Route::get('/daily-sales-closes', [DailySalesCloseController::class, 'index'])
    ->name('daily-sales-closes.index');


    // Export daily sales close details to Excel
    Route::get('/daily-sales-closes/export', [DailySalesCloseController::class, 'export'])->name('daily-sales-closes.export');


// Export product stock range to Excel
    Route::get('products/{product}/export-stock-range', [ProductController::class, 'exportStockRange'])
    ->name('products.export-stock-range');


   

// List all expenses
Route::get('expenses', [ExpenseController::class, 'index'])->name('expenses.index');

// Show form to create a new expense
Route::get('expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');

// Store a new expense
Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');

// Show a single expense (optional)
Route::get('expenses/{expense}', [ExpenseController::class, 'show'])->name('expenses.show');

// Show form to edit an expense
Route::get('expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');

// Update an existing expense
Route::put('expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');

// Delete an expense
Route::delete('expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');


// Profit & Loss Report
Route::get('/reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');
Route::post('/reports/profit-loss/calculate', [ReportController::class, 'calculateProfitLoss'])->name('reports.profit-loss.calculate');


// Profit & Loss PDF
Route::post('/reports/profit-loss/pdf', [ReportController::class, 'profitLossPDF'])->name('reports.profit-loss.pdf');
