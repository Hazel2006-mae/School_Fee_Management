<?php

use App\Http\Controllers\BalanceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard (Accessible by all roles)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

  
    
    // Students (Module 1)
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    
    // Payments (Module 3)
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');

    // Balances (Module 4)
    Route::get('/balances', [BalanceController::class, 'index'])->name('balances.index');
    Route::get('/balances/{student}', [BalanceController::class, 'show'])->name('balances.show');

    // Export Routes (Shared)
    Route::get('/export/students', [StudentController::class, 'export'])->name('students.export');
    Route::get('/export/payments', [PaymentController::class, 'export'])->name('payments.export');
    Route::get('/export/balances', [BalanceController::class, 'export'])->name('balances.export');

    // paras Admin/Accounting Head Only (Module 2, 5, 6)
    Route::middleware('role:admin')->group(function () {
        
        // Fee Structure (Module 2)
        Route::get('/fees', [FeeStructureController::class, 'index'])->name('fees.index');
        Route::get('/fees/create', [FeeStructureController::class, 'create'])->name('fees.create');
        Route::post('/fees', [FeeStructureController::class, 'store'])->name('fees.store');
        Route::get('/fees/{fee}/edit', [FeeStructureController::class, 'edit'])->name('fees.edit');
        Route::put('/fees/{fee}', [FeeStructureController::class, 'update'])->name('fees.update');
        Route::delete('/fees/{fee}', [FeeStructureController::class, 'destroy'])->name('fees.destroy');

        // Reports (Module 5)
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
        Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
        Route::get('/reports/semester', [ReportController::class, 'semester'])->name('reports.semester');
        Route::get('/reports/consolidated', [ReportController::class, 'consolidated'])->name('reports.consolidated');

        // Report Exports
        Route::get('/export/reports/daily', [ReportController::class, 'exportDaily'])->name('reports.export.daily');
        Route::get('/export/reports/monthly', [ReportController::class, 'exportMonthly'])->name('reports.export.monthly');
        Route::get('/export/reports/semester', [ReportController::class, 'exportSemester'])->name('reports.export.semester');
        Route::get('/export/reports/consolidated', [ReportController::class, 'exportConsolidated'])->name('reports.export.consolidated');

        // Users (Module 6 - Admin)
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        
        // Programs (Admin Only)
        Route::post('/programs', [\App\Http\Controllers\ProgramController::class, 'store'])->name('programs.store');

        // Students - Admin specific (Create/Edit/Delete)
        Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
    });

    // Student Detail (Moved here to avoid conflict with /students/create)
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
});

require __DIR__.'/auth.php';
