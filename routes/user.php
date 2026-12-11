<?php

use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\Hr\HrDepartmentController;
use App\Http\Controllers\Hr\HrEmployeeController;
use App\Http\Controllers\Hr\HrLeaveRequestController;
use App\Http\Controllers\Hr\HrBonusController;
use App\Http\Controllers\Hr\HrDeducationController;
use App\Http\Controllers\Hr\HrPayrollController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\RepairOrderController;
use App\Http\Controllers\SparePartController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

Route::middleware(['auth:web'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        //موظف + صلاحية
        //الزبائن
        Route::middleware('canAbility:customers.view')->group(function () {
            Route::resource('customers', CustomerController::class);
        });
        //الأجهزة
        Route::middleware('canAbility:devices.view')->group(function () {
            Route::resource('devices', DeviceController::class);
        });
        //طلبات التصليح 
        Route::middleware('canAbility:repair-orders.view')->group(function () {
            Route::resource('repair-orders', RepairOrderController::class);
            Route::post('repair-orders/{repairOrder}/parts', [RepairOrderController::class, 'storePart'])
                ->name('repair-orders.parts.store');
            Route::delete('repair-orders/{repairOrder}/parts/{usage}', [RepairOrderController::class, 'destroyPart'])
                ->name('repair-orders.parts.destroy');
        });
        //قطع التبديل
        Route::middleware('canAbility:spare-parts.view')->group(function () {
            Route::resource('spare-parts', SparePartController::class);
        });
        //الفواتير
        Route::middleware('canAbility:invoices.view')->group(function () {
            Route::resource('invoices', InvoiceController::class);
        });
        //الفئات
        Route::middleware('canAbility:categories.view')->group(function () {
            Route::resource('categories', CategoryController::class);
        });
        //المنتجات
        Route::middleware('canAbility:products.view')->group(function () {
            Route::resource('products', ProductController::class);
        });


        //
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::prefix('hr')->name('hr.')->group(function () {
            Route::middleware('canAbility:hr.departments.view')->group(function () {
                Route::resource('departments', HrDepartmentController::class)->except(['show']);
            });
            Route::middleware('canAbility:hr.employees.view')->group(function () {
                Route::resource('employees', HrEmployeeController::class);
            });
            Route::middleware('canAbility:hr.leave-requests.view')->group(function () {
                Route::resource('leave-requests', HrLeaveRequestController::class);
            });
            Route::middleware('canAbility:hr.bonuses.view')->group(function () {
                Route::resource('bonuses', HrBonusController::class)->except(['show']);
            });
            Route::middleware('canAbility:hr.deducations.view')->group(function () {
                Route::resource('deducations', HrDeducationController::class)->except(['show']);
            });
            Route::middleware('canAbility:hr.payrolls.view')->group(function () {
                Route::resource('payrolls', HrPayrollController::class);
            });
        });
    });
