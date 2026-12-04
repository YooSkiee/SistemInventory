<?php

use App\Http\Controllers\{
    DashboardController, UserController, ItemController, CategoryController,
    UnitController, SupplierController, LocationController,
    IncomingTransactionController, OutgoingTransactionController,
    StockController, StockOpnameController, ReportController,
    NotificationController, SettingController, AuditLogController
};
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware(['auth'])->group(function () {
    Route::get('/ping-session', fn () => response()->json(['status' => 'ok']));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class)->except(['create', 'edit', 'show']);
    Route::post('users/permissions', [UserController::class, 'updatePermissions'])->name('users.permissions');

    Route::resource('items', ItemController::class)->except(['create', 'edit']);
    Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);
    Route::resource('units', UnitController::class)->except(['create', 'edit', 'show']);
    Route::resource('suppliers', SupplierController::class)->except(['create', 'edit']);
    Route::resource('locations', LocationController::class)->except(['create', 'edit']);

    Route::resource('incoming', IncomingTransactionController::class)->only(['index', 'store', 'show']);
    Route::get('incoming/{incoming}/print', [IncomingTransactionController::class, 'print'])->name('incoming.print');

    Route::resource('outgoing', OutgoingTransactionController::class)->only(['index', 'store', 'show']);
    Route::get('outgoing/{outgoing}/print', [OutgoingTransactionController::class, 'print'])->name('outgoing.print');

    Route::get('stocks', [StockController::class, 'index'])->name('stocks.index');
    Route::get('stocks/export', [StockController::class, 'export'])->name('stocks.export');

    Route::resource('opnames', StockOpnameController::class)->only(['index', 'store', 'show']);
    Route::post('opnames/{opname}/adjust', [StockOpnameController::class, 'adjust'])->name('opnames.adjust');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.excel');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});

require __DIR__.'/auth.php';