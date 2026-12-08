<?php

use App\Http\Controllers\Admin\ApplicationCategoryController;
use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\ApplicationVersionController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PortalSettingController;
use App\Http\Controllers\PortalAuthController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [PortalAuthController::class, 'create'])->name('portal.login');
Route::post('/login', [PortalAuthController::class, 'store'])->middleware('throttle:portal-login')->name('portal.login.store');
Route::middleware('portal.auth')->group(function (): void {
    Route::get('/', [PortalController::class, 'index'])->name('portal.index');
    Route::get('/bkk-app-store', [PortalController::class, 'store'])->name('portal.store');
    Route::get('/bkk-app-store/{application:slug}/download', [PortalController::class, 'download'])->name('portal.store.download');
    Route::get('/aplikasi/{application:slug}', [PortalController::class, 'show'])->name('portal.show');
    Route::post('/logout', [PortalAuthController::class, 'destroy'])->name('portal.logout');
});
Route::get('/admin/setup', [AuthController::class, 'setup'])->name('admin.setup');
Route::post('/admin/setup', [AuthController::class, 'register'])->name('admin.setup.store');
Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'store'])->name('admin.login.store');
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::resource('applications', ApplicationController::class)->except('show');
    Route::post('/applications/{application}/versions/{version}/activate', [ApplicationVersionController::class, 'activate'])->name('applications.versions.activate');
    Route::delete('/applications/{application}/versions/{version}', [ApplicationVersionController::class, 'destroy'])->name('applications.versions.destroy');
    Route::resource('categories', ApplicationCategoryController::class)->except('show');
    Route::get('/settings', [PortalSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [PortalSettingController::class, 'update'])->name('settings.update');
});
