<?php

use App\Http\Controllers\AccessControlController;
use App\Http\Controllers\Api\AccessControlController as AccessControlApiController;
use App\Http\Controllers\Api\BrandPolicyController as BrandPolicyApiController;
use App\Http\Controllers\BrandPolicyController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// صفحه اصلی (نمای کارفرما / صابکار)
Route::get('/', [DashboardController::class, 'boss'])->name('boss.dashboard');

// چاپ / خروجی PDF بومی برای گزارش هفتگی (بدون نیاز به CDN)
Route::get('/reports/{report}/print', [DashboardController::class, 'printReport'])->name('reports.print');

// پنل مدیریت مجزا (مخصوص برنامه‌نویس)
Route::get('/admin', [DashboardController::class, 'admin'])
    ->middleware('admin.access')
    ->name('admin.dashboard');

// ------------------------------------------------------------------
// صفحه‌ی «سطوح دسترسی کارشناسان»
// ------------------------------------------------------------------
Route::get('/access-levels', [AccessControlController::class, 'index'])->name('access-levels.index');
Route::get('/access-levels/login', [AccessControlController::class, 'loginForm'])->name('access-levels.login');
Route::post('/access-levels/login', [AccessControlController::class, 'login'])->name('access-levels.login.post');
Route::post('/access-levels/logout', [AccessControlController::class, 'logout'])->name('access-levels.logout');

Route::prefix('access-levels/api')->name('access-levels.api.')->group(function () {
    Route::get('/data', [AccessControlApiController::class, 'data'])->name('data');

    Route::middleware('access.owner')->group(function () {
        Route::get('/logs', [AccessControlApiController::class, 'logs'])->name('logs');

        Route::post('/experts', [AccessControlApiController::class, 'storeExpert'])->name('experts.store');
        Route::put('/experts/{expert}', [AccessControlApiController::class, 'updateExpert'])->name('experts.update');
        Route::delete('/experts/{expert}', [AccessControlApiController::class, 'destroyExpert'])->name('experts.destroy');
        Route::post('/experts/{expert}/status', [AccessControlApiController::class, 'statusExpert'])->name('experts.status');
        Route::post('/experts/{expert}/assign', [AccessControlApiController::class, 'assignLevel'])->name('experts.assign');

        Route::post('/levels', [AccessControlApiController::class, 'storeLevel'])->name('levels.store');
        Route::put('/levels/{level}', [AccessControlApiController::class, 'updateLevel'])->name('levels.update');
        Route::delete('/levels/{level}', [AccessControlApiController::class, 'destroyLevel'])->name('levels.destroy');
        Route::post('/levels/{level}/copy', [AccessControlApiController::class, 'copyLevel'])->name('levels.copy');

        Route::post('/catalog/groups', [AccessControlApiController::class, 'storeGroup'])->name('catalog.groups.store');
        Route::put('/catalog/groups/{group}', [AccessControlApiController::class, 'updateGroup'])->name('catalog.groups.update');
        Route::delete('/catalog/groups/{group}', [AccessControlApiController::class, 'destroyGroup'])->name('catalog.groups.destroy');

        Route::post('/catalog/modules', [AccessControlApiController::class, 'storeModule'])->name('catalog.modules.store');
        Route::put('/catalog/modules/{module}', [AccessControlApiController::class, 'updateModule'])->name('catalog.modules.update');
        Route::delete('/catalog/modules/{module}', [AccessControlApiController::class, 'destroyModule'])->name('catalog.modules.destroy');

        Route::post('/catalog/modules/{module}/actions', [AccessControlApiController::class, 'storeAction'])->name('catalog.actions.store');
        Route::put('/catalog/actions/{action}', [AccessControlApiController::class, 'updateAction'])->name('catalog.actions.update');
        Route::delete('/catalog/actions/{action}', [AccessControlApiController::class, 'destroyAction'])->name('catalog.actions.destroy');
    });
});

// ------------------------------------------------------------------
// صفحه‌ی «سیاست برند»
// ------------------------------------------------------------------
Route::get('/brand-policies', [BrandPolicyController::class, 'index'])->name('brand-policies.index');
Route::get('/brand-policies/login', [BrandPolicyController::class, 'loginForm'])->name('brand-policies.login');
Route::post('/brand-policies/login', [BrandPolicyController::class, 'login'])->name('brand-policies.login.post');
Route::post('/brand-policies/logout', [BrandPolicyController::class, 'logout'])->name('brand-policies.logout');

Route::prefix('brand-policies/api')->name('brand-policies.api.')->group(function () {
    Route::get('/data', [BrandPolicyApiController::class, 'data'])->name('data');
    Route::get('/logs', [BrandPolicyApiController::class, 'logs'])->name('logs');
    Route::get('/brands/{brand}/versions', [BrandPolicyApiController::class, 'versions'])->name('brands.versions');

    Route::middleware('brand.editor')->group(function () {
        Route::post('/brands', [BrandPolicyApiController::class, 'store'])->name('brands.store');
        Route::put('/brands/{brand}', [BrandPolicyApiController::class, 'update'])->name('brands.update');
        Route::post('/bulk', [BrandPolicyApiController::class, 'bulk'])->name('bulk');
        Route::post('/brands/{brand}/copy', [BrandPolicyApiController::class, 'copy'])->name('brands.copy');
        Route::post('/brands/{brand}/revert/{version}', [BrandPolicyApiController::class, 'revert'])->name('brands.revert');
    });
});
