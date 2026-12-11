<?php

use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\RepairOrderController;
use App\Http\Controllers\SparePartController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Hr\HrDepartmentController;
use App\Http\Controllers\Hr\HrEmployeeController;
use App\Http\Controllers\Hr\HrLeaveRequestController;
use App\Http\Controllers\Hr\HrBonusController;
use App\Http\Controllers\Hr\HrDeducationController;
use App\Http\Controllers\Hr\HrPayrollController;
use Illuminate\Support\Facades\Auth;

Route::middleware(['auth:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('customers', CustomerController::class);
        Route::resource('devices', DeviceController::class);
        Route::resource('repair-orders', RepairOrderController::class);
        Route::post('repair-orders/{repairOrder}/parts', [RepairOrderController::class, 'storePart'])
            ->name('repair-orders.parts.store');
        Route::delete('repair-orders/{repairOrder}/parts/{usage}', [RepairOrderController::class, 'destroyPart'])
            ->name('repair-orders.parts.destroy');
        Route::resource('spare-parts', SparePartController::class);
        Route::resource('invoices', InvoiceController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);

        Route::prefix('hr')->name('hr.')->group(function () {
            Route::resource('departments', HrDepartmentController::class)->except(['show']);
            Route::resource('employees', HrEmployeeController::class);
            Route::resource('leave-requests', HrLeaveRequestController::class);
            Route::resource('bonuses', HrBonusController::class)->except(['show']);
            Route::resource('deducations', HrDeducationController::class)->except(['show']);
            Route::resource('payrolls', HrPayrollController::class);
        });
        //
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

        Route::post('/logout', function () {
            Auth::guard('admin')->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect()->route('login');
        })->name('logout');
    });
