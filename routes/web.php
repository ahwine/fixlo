<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\TroubleshootController;
use App\Http\Controllers\RepairGuideController;
use App\Http\Controllers\ServiceCenterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DeviceCategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\DeviceController as AdminDeviceController;
use App\Http\Controllers\Admin\RepairGuideController as AdminRepairGuideController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/devices', [DeviceController::class, 'index']);
Route::get('/devices/{category_slug}', [DeviceController::class, 'category']);
Route::get('/devices/d/{device_slug}', [DeviceController::class, 'show']);

Route::get('/troubleshoot', [TroubleshootController::class, 'index']);
Route::get('/troubleshoot/f/{flow_slug}', [TroubleshootController::class, 'flow']);
Route::post('/troubleshoot/f/{flow_slug}', [TroubleshootController::class, 'process']);
Route::get('/troubleshoot/f/{flow_slug}/result/{result_id}', [TroubleshootController::class, 'result']);

Route::get('/repair-guides', [RepairGuideController::class, 'index']);
Route::get('/repair-guides/{guide_slug}', [RepairGuideController::class, 'show']);

Route::get('/service-centers', [ServiceCenterController::class, 'index']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Admin Routes
    Route::middleware([\App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', DeviceCategoryController::class);
        Route::resource('brands', BrandController::class);
        Route::resource('devices', AdminDeviceController::class);
        Route::resource('guides', AdminRepairGuideController::class);
    });
});

require __DIR__.'/auth.php';
