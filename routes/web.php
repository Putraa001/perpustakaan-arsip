<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\Admin\AdminDocumentController;
use App\Http\Controllers\Admin\DashboardController;

// Public routes - accessible without login
Route::get('/', [DocumentController::class, 'index'])->name('home');
Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
Route::get('/search', [DocumentController::class, 'search'])->name('documents.search');

// Admin authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'login']);
});
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Redirect dashboard to admin dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware('auth');

// Admin only routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Document management
    Route::resource('documents', AdminDocumentController::class);
    Route::post('/documents/bulk', [AdminDocumentController::class, 'bulkAction'])->name('documents.bulk');
    
    // Category management
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    
    // Trash management
    Route::prefix('trash')->name('trash.')->group(function () {
        Route::get('/documents', [\App\Http\Controllers\Admin\TrashController::class, 'documents'])->name('documents');
        Route::get('/categories', [\App\Http\Controllers\Admin\TrashController::class, 'categories'])->name('categories');
        Route::post('/documents/{id}/restore', [\App\Http\Controllers\Admin\TrashController::class, 'restoreDocument'])->name('documents.restore');
        Route::post('/categories/{id}/restore', [\App\Http\Controllers\Admin\TrashController::class, 'restoreCategory'])->name('categories.restore');
        Route::delete('/documents/{id}/force', [\App\Http\Controllers\Admin\TrashController::class, 'forceDeleteDocument'])->name('documents.force');
        Route::delete('/categories/{id}/force', [\App\Http\Controllers\Admin\TrashController::class, 'forceDeleteCategory'])->name('categories.force');
    });
    
    // Database management
    Route::prefix('database')->name('database.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DatabaseController::class, 'index'])->name('index');
        Route::get('/tables', [\App\Http\Controllers\Admin\DatabaseController::class, 'tables'])->name('tables');
        Route::get('/tables/{table}', [\App\Http\Controllers\Admin\DatabaseController::class, 'showTable'])->name('table');
        Route::get('/migrations', [\App\Http\Controllers\Admin\DatabaseController::class, 'migrations'])->name('migrations');
        Route::post('/run-migration', [\App\Http\Controllers\Admin\DatabaseController::class, 'runMigration'])->name('run-migration');
        Route::get('/seeders', [\App\Http\Controllers\Admin\DatabaseController::class, 'seeders'])->name('seeders');
        Route::post('/run-seeder', [\App\Http\Controllers\Admin\DatabaseController::class, 'runSeeder'])->name('run-seeder');
        Route::post('/backup', [\App\Http\Controllers\Admin\DatabaseController::class, 'backup'])->name('backup');
        Route::post('/optimize', [\App\Http\Controllers\Admin\DatabaseController::class, 'optimize'])->name('optimize');
        Route::match(['GET', 'POST'], '/query', [\App\Http\Controllers\Admin\DatabaseController::class, 'query'])->name('query');
    });
});
