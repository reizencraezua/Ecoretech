<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Root route - redirect based on admin auth state to avoid redirect loops
Route::get('/', function () {
	if (Auth::guard('admin')->check()) {
		return redirect()->route('admin.dashboard');
	}
	return redirect()->route('admin.login');
});

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\LayoutFeeController;
use App\Http\Controllers\Admin\DiscountRuleController;

// Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
	Route::middleware('guest:admin')->group(function () {
		Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
		Route::post('login', [AdminAuthController::class, 'login']);
	});

	Route::middleware('auth:admin')->group(function () {
		Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

		// Dashboard
		Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

		// Customers
		Route::resource('customers', CustomerController::class);

		// Suppliers
		Route::resource('suppliers', SupplierController::class);

		// Quotations
		Route::resource('quotations', QuotationController::class);
		Route::patch('quotations/{quotation}/status', [QuotationController::class, 'updateStatus'])->name('quotations.status');

		// Orders (Job Orders)
		Route::resource('orders', OrderController::class);
		Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

		// Products & Services
		Route::resource('products', ProductController::class);
		Route::resource('services', ServiceController::class);

		// Categories, Sizes, Units, Layout Fees
		Route::resource('categories', CategoryController::class);
		Route::resource('sizes', SizeController::class);
		Route::resource('units', UnitController::class);
		Route::resource('layout-fees', LayoutFeeController::class);
		Route::patch('layout-fees/{layoutFee}/activate', [LayoutFeeController::class, 'activate'])->name('layout-fees.activate');

		// Discount Rules
		Route::resource('discount-rules', DiscountRuleController::class);
		Route::post('discount-rules/{discountRule}/toggle-status', [DiscountRuleController::class, 'toggleStatus'])->name('discount-rules.toggle-status');

		// Employees
		Route::resource('employees', EmployeeController::class);
        Route::post('jobs', [AdminJobController::class, 'store'])->name('jobs.store');

		// Payments
		Route::resource('payments', PaymentController::class);
		Route::get('orders/{order}/payments', [PaymentController::class, 'orderPayments'])->name('orders.payments');

		// Delivery
		Route::resource('deliveries', DeliveryController::class);

		// Reports
		Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
		Route::get('reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
		Route::get('reports/income', [ReportController::class, 'incomeStatement'])->name('reports.income');
		Route::get('reports/aging', [ReportController::class, 'agingReport'])->name('reports.aging');
	});
});