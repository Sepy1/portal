<?php

use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\ApplicationCategoryController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PortalSettingController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/aplikasi/{application:slug}', [PortalController::class, 'show'])->name('portal.show');
Route::get('/admin/setup',[AuthController::class,'setup'])->name('admin.setup');
Route::post('/admin/setup',[AuthController::class,'register'])->name('admin.setup.store');
Route::get('/admin/login',[AuthController::class,'create'])->name('login');
Route::post('/admin/login',[AuthController::class,'store'])->name('admin.login.store');
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function(){Route::post('/logout',[AuthController::class,'destroy'])->name('logout');Route::resource('applications',ApplicationController::class)->except('show');Route::resource('categories',ApplicationCategoryController::class)->except('show');Route::get('/settings',[PortalSettingController::class,'edit'])->name('settings.edit');Route::put('/settings',[PortalSettingController::class,'update'])->name('settings.update');});
