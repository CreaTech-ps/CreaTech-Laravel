<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SitemapController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/works', [HomeController::class, 'works'])->name('works');
Route::post('/contact', [HomeController::class, 'storeContact'])->name('contact.store');

// Authentication Routes
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (Protected)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Services Management
    Route::get('/services', [AdminController::class, 'services'])->name('services');
    Route::get('/services/create', [AdminController::class, 'createService'])->name('services.create');
    Route::post('/services', [AdminController::class, 'storeService'])->name('services.store');
    Route::get('/services/{id}/edit', [AdminController::class, 'editService'])->name('services.edit');
    Route::put('/services/{id}', [AdminController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{id}', [AdminController::class, 'deleteService'])->name('services.delete');
    
    // Sections Management
    Route::get('/sections', [AdminController::class, 'sections'])->name('sections');
    Route::get('/sections/create', [AdminController::class, 'createSection'])->name('sections.create');
    Route::post('/sections', [AdminController::class, 'storeSection'])->name('sections.store');
    Route::get('/sections/{id}/edit', [AdminController::class, 'editSection'])->name('sections.edit');
    Route::put('/sections/{id}', [AdminController::class, 'updateSection'])->name('sections.update');
    Route::delete('/sections/{id}', [AdminController::class, 'deleteSection'])->name('sections.delete');
    
    // Works Management
    Route::get('/works', [AdminController::class, 'works'])->name('works');
    Route::get('/works/create', [AdminController::class, 'createWork'])->name('works.create');
    Route::post('/works', [AdminController::class, 'storeWork'])->name('works.store');
    Route::get('/works/{id}/edit', [AdminController::class, 'editWork'])->name('works.edit');
    Route::put('/works/{id}', [AdminController::class, 'updateWork'])->name('works.update');
    Route::delete('/works/{id}', [AdminController::class, 'deleteWork'])->name('works.delete');
    
    // Contact Requests Management
    Route::get('/contacts', [AdminController::class, 'contacts'])->name('contacts');
    Route::get('/contacts/{id}', [AdminController::class, 'showContact'])->name('contacts.show');
    Route::delete('/contacts/{id}', [AdminController::class, 'deleteContact'])->name('contacts.delete');
    
    // Settings Management
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
});

Route::get('storage/{file}', function ($file) {
    $path = storage_path('app/public/' . $file);
    if (!is_file($path)) {
        abort(404);
    }
    return response()->file($path);
})->where('file', '.+');