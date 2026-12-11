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

        Route::resource('customers', CustomerController::class)
            ->middlewareFor(['index', 'show'], 'canAbility:customers.view')
            ->middlewareFor(['create', 'store'], 'canAbility:customers.create')
            ->middlewareFor(['edit', 'update'], 'canAbility:customers.update')
            ->middlewareFor(['destroy'], 'canAbility:customers.delete');

        Route::resource('devices', DeviceController::class)
            ->middlewareFor(['index', 'show'], 'canAbility:devices.view')
            ->middlewareFor(['create', 'store'], 'canAbility:devices.create')
            ->middlewareFor(['edit', 'update'], 'canAbility:devices.update')
            ->middlewareFor(['destroy'], 'canAbility:devices.delete');

        Route::resource('repair-orders', RepairOrderController::class)
            ->middlewareFor(['index', 'show'], 'canAbility:repair-orders.view')
            ->middlewareFor(['create', 'store'], 'canAbility:repair-orders.create')
            ->middlewareFor(['edit', 'update'], 'canAbility:repair-orders.update')
            ->middlewareFor(['destroy'], 'canAbility:repair-orders.delete');

        Route::post('repair-orders/{repairOrder}/parts', [RepairOrderController::class, 'storePart'])
            ->middleware('canAbility:repair-orders.update')
            ->name('repair-orders.parts.store');
        Route::delete('repair-orders/{repairOrder}/parts/{usage}', [RepairOrderController::class, 'destroyPart'])
            ->middleware('canAbility:repair-orders.update')
            ->name('repair-orders.parts.destroy');

        Route::resource('spare-parts', SparePartController::class)
            ->middlewareFor(['index', 'show'], 'canAbility:spare-parts.view')
            ->middlewareFor(['create', 'store'], 'canAbility:spare-parts.create')
            ->middlewareFor(['edit', 'update'], 'canAbility:spare-parts.update')
            ->middlewareFor(['destroy'], 'canAbility:spare-parts.delete');

        Route::resource('invoices', InvoiceController::class)
            ->middlewareFor(['index', 'show'], 'canAbility:invoices.view')
            ->middlewareFor(['create', 'store'], 'canAbility:invoices.create')
            ->middlewareFor(['edit', 'update'], 'canAbility:invoices.update')
            ->middlewareFor(['destroy'], 'canAbility:invoices.delete');

        Route::resource('categories', CategoryController::class)
            ->middlewareFor(['index', 'show'], 'canAbility:categories.view')
            ->middlewareFor(['create', 'store'], 'canAbility:categories.create')
            ->middlewareFor(['edit', 'update'], 'canAbility:categories.update')
            ->middlewareFor(['destroy'], 'canAbility:categories.delete');

        Route::resource('products', ProductController::class)
            ->middlewareFor(['index', 'show'], 'canAbility:products.view')
            ->middlewareFor(['create', 'store'], 'canAbility:products.create')
            ->middlewareFor(['edit', 'update'], 'canAbility:products.update')
            ->middlewareFor(['destroy'], 'canAbility:products.delete');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::prefix('hr')->name('hr.')->group(function () {
            Route::resource('departments', HrDepartmentController::class)
                ->except(['show'])
                ->middlewareFor(['index'], 'canAbility:hr.departments.view')
                ->middlewareFor(['create', 'store'], 'canAbility:hr.departments.create')
                ->middlewareFor(['edit', 'update'], 'canAbility:hr.departments.update')
                ->middlewareFor(['destroy'], 'canAbility:hr.departments.delete');

            Route::resource('employees', HrEmployeeController::class)
                ->middlewareFor(['index', 'show'], 'canAbility:hr.employees.view')
                ->middlewareFor(['create', 'store'], 'canAbility:hr.employees.create')
                ->middlewareFor(['edit', 'update'], 'canAbility:hr.employees.update')
                ->middlewareFor(['destroy'], 'canAbility:hr.employees.delete');

            Route::resource('leave-requests', HrLeaveRequestController::class)
                ->middlewareFor(['index', 'show'], 'canAbility:hr.leave-requests.view')
                ->middlewareFor(['create', 'store'], 'canAbility:hr.leave-requests.create')
                ->middlewareFor(['edit', 'update'], 'canAbility:hr.leave-requests.update')
                ->middlewareFor(['destroy'], 'canAbility:hr.leave-requests.delete');

            Route::resource('bonuses', HrBonusController::class)
                ->except(['show'])
                ->middlewareFor(['index'], 'canAbility:hr.bonuses.view')
                ->middlewareFor(['create', 'store'], 'canAbility:hr.bonuses.create')
                ->middlewareFor(['edit', 'update'], 'canAbility:hr.bonuses.update')
                ->middlewareFor(['destroy'], 'canAbility:hr.bonuses.delete');

            Route::resource('deducations', HrDeducationController::class)
                ->except(['show'])
                ->middlewareFor(['index'], 'canAbility:hr.deducations.view')
                ->middlewareFor(['create', 'store'], 'canAbility:hr.deducations.create')
                ->middlewareFor(['edit', 'update'], 'canAbility:hr.deducations.update')
                ->middlewareFor(['destroy'], 'canAbility:hr.deducations.delete');

            Route::resource('payrolls', HrPayrollController::class)
                ->middlewareFor(['index', 'show'], 'canAbility:hr.payrolls.view')
                ->middlewareFor(['create', 'store'], 'canAbility:hr.payrolls.create')
                ->middlewareFor(['edit', 'update'], 'canAbility:hr.payrolls.update')
                ->middlewareFor(['destroy'], 'canAbility:hr.payrolls.delete');
        });
    });
