<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

// Routes العامة (بدون Middleware)
Route::get('/', [MainController::class, 'showCars'])->name('cars.index');
Route::post('/search-vin', [MainController::class, 'searchVin'])->name('search.vin');
Route::get('/about', [MainController::class, 'about'])->name('about');
Route::get('/contact', [MainController::class, 'contact'])->name('contact');
Route::post('/contact', [MainController::class, 'submitContactForm'])->name('contact.submit');
Route::get('/terms', [MainController::class, 'terms'])->name('terms');
Route::get('/soon', [MainController::class, 'soon'])->name('soon');
Route::get('/hidden', [MainController::class, 'hiddenCars'])->name('hidden.cars');

// Routes خاصة بالإدارة (مع Middleware)
Route::middleware('admin.auth')->group(function () {
    Route::get('/car/vin/index/control/panel/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/car/vin/index/control/panel/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    Route::get('/car/vin/index/control/panel/admin/upload', [CarController::class, 'showUploadForm'])->name('admin.upload');
    Route::post('/car/vin/index/control/panel/admin/upload', [CarController::class, 'uploadFile'])->name('admin.upload.post');
    Route::get('/car/vin/index/control/panel/admin/cars/edit/{id}', [CarController::class, 'edit'])->name('admin.cars.edit');
    Route::post('/car/vin/index/control/panel/admin/cars/edit/{id}', [CarController::class, 'update'])->name('admin.cars.update');
    Route::delete('/car/vin/index/control/panel/admin/cars/delete/{id}', [CarController::class, 'destroy'])->name('admin.cars.delete');
    Route::delete('/car/vin/index/control/panel/admin/cars/bulk-delete', [CarController::class, 'bulkDelete'])->name('admin.cars.bulkDelete');
    Route::post('/car/vin/index/control/panel/admin/cars/export-selected', [CarController::class, 'exportSelected'])->name('admin.cars.exportSelected');
    Route::get('/car/vin/index/control/panel/admin/cars/export-all', [CarController::class, 'exportAll'])->name('admin.cars.exportAll');
    Route::delete('/car/vin/index/control/panel/admin/cars/delete-all', [CarController::class, 'deleteAll'])->name('admin.cars.deleteAll');
    Route::get('/car/vin/index/control/panel/admin/vins', [MainController::class, 'showVins'])->name('admin.vins');
});

// Routes تسجيل الدخول والإدارة (بدون Middleware)
Route::get('/car/vin/index/control/panel/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/car/vin/index/control/panel/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::get('/car/vin/index/control/panel/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::get('/sitemap.xml', [MainController::class, 'generateSitemapIndex']);
Route::get('/sitemap-{number}.xml', [MainController::class, 'generateSitemap']);
Route::get('/', [MainController::class, 'showCars'])->middleware('cache.headers:public;max_age=3600;etag');
Route::get('/robots.txt', function () {
    return response("User-agent: *\nDisallow: /admin\nSitemap: " . url('/sitemap.xml'), 200)
        ->header('Content-Type', 'text/plain');
});



// Route عام (يجب أن يكون آخر Route)
Route::get('/{slug}', [MainController::class, 'show'])
    ->where('slug', '.*(-[A-Za-z0-9]{17})?$') // اختياري: ينتهي برقم VIN (17 حرفًا) أو بدونه
    ->name('cars.show');
