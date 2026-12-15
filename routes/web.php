<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DeviceCategoryController;
use App\Http\Controllers\Admin\DeviceController as AdminDeviceController;
use App\Http\Controllers\Admin\PartController;
use App\Http\Controllers\Admin\ProblemController;
use App\Http\Controllers\Admin\RepairGuideController as AdminRepairGuideController;
use App\Http\Controllers\Admin\ServiceCenterController as AdminServiceCenterController;
use App\Http\Controllers\Admin\ToolController;
use App\Http\Controllers\Admin\TroubleshootingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CommunityGuideController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\GuideExplorerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RepairGuideController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceCenterController;
use App\Http\Controllers\TroubleshootController;
use App\Http\Controllers\UserNotificationController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/media/{path}', [MediaController::class, 'show'])->where('path', '.*')->name('media.show');

Route::get('/search', [SearchController::class, 'index'])->name('search');

// Alur Guide utama: Kategori > Brand > Series (opsional) > Model > Guide
Route::get('/guides', [GuideExplorerController::class, 'index'])->name('guides.index');
Route::redirect('/guides/laptop', '/guides/laptop-pc', 301);
Route::redirect('/guides/pc', '/guides/laptop-pc', 301);
Route::get('/guides/laptop/{rest}', fn (string $rest) => redirect('/guides/laptop-pc/' . $rest, 301))->where('rest', '.*');
Route::get('/guides/pc/{rest}', fn (string $rest) => redirect('/guides/laptop-pc/' . $rest, 301))->where('rest', '.*');
Route::get('/guides/{category_slug}', [GuideExplorerController::class, 'category'])->name('guides.category');
Route::get('/guides/{category_slug}/{brand_slug}', [GuideExplorerController::class, 'brand'])->name('guides.brand');
Route::get('/guides/{category_slug}/{brand_slug}/series/{series_slug}', [GuideExplorerController::class, 'series'])->name('guides.series');
Route::get('/guides/{category_slug}/{brand_slug}/{device_slug}', [GuideExplorerController::class, 'model'])->name('guides.model');

// Self-Service Essentials (edukasi peralatan dasar servis)
Route::get('/essentials', [GuideExplorerController::class, 'essentials'])->name('essentials.index');
Route::get('/essentials/{tool_slug}', [GuideExplorerController::class, 'essentialShow'])->name('essentials.show');

// Katalog perangkat langsung (tetap didukung agar tautan lama tidak putus)
Route::get('/brands/{brand_slug}', [DeviceController::class, 'brand'])->name('brands.show');
Route::get('/devices', [DeviceController::class, 'index'])->name('devices.index');
Route::get('/devices/d/{device_slug}', [DeviceController::class, 'show'])->name('devices.show');
Route::get('/devices/{category_slug}', [DeviceController::class, 'category'])->name('devices.category');

// Cek Gejala Cepat (Diagnosa)
Route::get('/troubleshoot', [TroubleshootController::class, 'index'])->name('troubleshoot.index');
Route::get('/troubleshoot/f/{flow_slug}', [TroubleshootController::class, 'flow'])->name('troubleshoot.flow');
Route::post('/troubleshoot/f/{flow_slug}', [TroubleshootController::class, 'process'])->name('troubleshoot.process');
Route::get('/troubleshoot/f/{flow_slug}/result/{result_id}', [TroubleshootController::class, 'result'])->name('troubleshoot.result');

// Daftar & Detail Panduan Servis
Route::get('/repair-guides', [RepairGuideController::class, 'index'])->name('repair-guides.index');
Route::get('/repair-guides/{guide_slug}', [RepairGuideController::class, 'show'])->name('repair-guides.show');

// Direktori Service Center Resmi
Route::get('/service-centers', [ServiceCenterController::class, 'index'])->name('service-centers.index');

// Ruang Komunitas (halaman kosong jujur / segera hadir sesuai tahap pengembangan)
Route::view('/community', 'community.index')->name('community.index');

Route::middleware(['auth'])->prefix('notifications')->name('notifications.')->group(function () {
    Route::post('/read-all', [UserNotificationController::class, 'readAll'])->name('read-all');
    Route::post('/{notification}/read', [UserNotificationController::class, 'markRead'])->name('read');
    Route::delete('/{notification}', [UserNotificationController::class, 'destroy'])->name('destroy');
    Route::delete('/', [UserNotificationController::class, 'clearAll'])->name('clear');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::post('/repair-guides/{guide}/save', [AccountController::class, 'toggleSavedGuide'])->name('repair-guides.save');
    Route::post('/repair-guides/{guide}/history', [AccountController::class, 'storeGuideHistory'])->name('repair-guides.history');

    // Kontribusi Panduan Komunitas (khusus panduan, tidak bisa ubah master device/model)
    Route::prefix('community/guides')->name('community.guides.')->group(function () {
        Route::get('/create', [CommunityGuideController::class, 'create'])->name('create');
        Route::post('/', [CommunityGuideController::class, 'store'])->name('store');
        Route::get('/{guide}/edit', [CommunityGuideController::class, 'edit'])->name('edit');
        Route::put('/{guide}', [CommunityGuideController::class, 'update'])->name('update');
        Route::post('/{guide}/steps', [CommunityGuideController::class, 'storeStep'])->name('steps.store');
        Route::delete('/{guide}/steps/{step}', [CommunityGuideController::class, 'destroyStep'])->name('steps.destroy');
        Route::post('/{guide}/tools', [CommunityGuideController::class, 'syncTools'])->name('tools.sync');
        Route::post('/{guide}/parts', [CommunityGuideController::class, 'syncParts'])->name('parts.sync');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware([AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', DeviceCategoryController::class)->except(['show']);
        Route::resource('brands', BrandController::class)->except(['show']);

        Route::resource('devices', AdminDeviceController::class)->except(['show']);
        Route::post('devices/{device}/scores', [AdminDeviceController::class, 'storeScore'])->name('devices.scores.store');
        Route::delete('devices/{device}/scores/{score}', [AdminDeviceController::class, 'destroyScore'])->name('devices.scores.destroy');
        Route::post('devices/{device}/problems', [AdminDeviceController::class, 'syncProblems'])->name('devices.problems.sync');

        Route::resource('guides', AdminRepairGuideController::class)->except(['show']);
        Route::post('guides/{guide}/approve', [AdminRepairGuideController::class, 'approve'])->name('guides.approve');
        Route::post('guides/{guide}/reject', [AdminRepairGuideController::class, 'reject'])->name('guides.reject');
        Route::post('guides/{guide}/steps', [AdminRepairGuideController::class, 'storeStep'])->name('guides.steps.store');
        Route::delete('guides/{guide}/steps/{step}', [AdminRepairGuideController::class, 'destroyStep'])->name('guides.steps.destroy');
        Route::post('guides/{guide}/tools', [AdminRepairGuideController::class, 'syncTools'])->name('guides.tools.sync');
        Route::post('guides/{guide}/parts', [AdminRepairGuideController::class, 'syncParts'])->name('guides.parts.sync');

        Route::resource('problems', ProblemController::class)->except(['show']);

        Route::resource('troubleshoot', TroubleshootingController::class)->except(['show']);
        Route::post('troubleshoot/{troubleshoot}/questions', [TroubleshootingController::class, 'storeQuestion'])->name('troubleshoot.questions.store');
        Route::delete('troubleshoot/{troubleshoot}/questions/{question}', [TroubleshootingController::class, 'destroyQuestion'])->name('troubleshoot.questions.destroy');
        Route::post('troubleshoot/{troubleshoot}/questions/{question}/options', [TroubleshootingController::class, 'storeOption'])->name('troubleshoot.options.store');
        Route::delete('troubleshoot/{troubleshoot}/options/{option}', [TroubleshootingController::class, 'destroyOption'])->name('troubleshoot.options.destroy');
        Route::post('troubleshoot/{troubleshoot}/results', [TroubleshootingController::class, 'storeResult'])->name('troubleshoot.results.store');
        Route::delete('troubleshoot/{troubleshoot}/results/{result}', [TroubleshootingController::class, 'destroyResult'])->name('troubleshoot.results.destroy');

        Route::resource('tools', ToolController::class)->except(['show']);
        Route::resource('parts', PartController::class)->except(['show']);
        Route::resource('service-centers', AdminServiceCenterController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
