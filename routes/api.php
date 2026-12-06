<?php

use App\Http\Controllers\Api\CrmController;
use Illuminate\Support\Facades\Route;

Route::get('/crm/bootstrap', [CrmController::class, 'bootstrap']);

// تسک‌ها (کارفرما هم می‌تواند تسک جدید و زیرتسک ثبت کند)
Route::post('/tasks', [CrmController::class, 'storeTask']);
Route::put('/tasks/{task}', [CrmController::class, 'updateTask']);
Route::delete('/tasks/{task}', [CrmController::class, 'destroyTask'])->middleware('admin.access');

// ایده‌ها
Route::post('/ideas', [CrmController::class, 'storeIdea']);
Route::put('/ideas/{idea}', [CrmController::class, 'updateIdea'])->middleware('admin.access');
Route::delete('/ideas/{idea}', [CrmController::class, 'destroyIdea'])->middleware('admin.access');

// گزارش‌های هفتگی (مخصوص ادمین)
Route::post('/reports', [CrmController::class, 'storeReport'])->middleware('admin.access');
Route::put('/reports/{report}', [CrmController::class, 'updateReport'])->middleware('admin.access');
Route::delete('/reports/{report}', [CrmController::class, 'destroyReport'])->middleware('admin.access');

// مشکلات مشتریان (مخصوص ادمین)
Route::post('/issues', [CrmController::class, 'storeIssue'])->middleware('admin.access');
Route::put('/issues/{issue}', [CrmController::class, 'updateIssue'])->middleware('admin.access');
Route::delete('/issues/{issue}', [CrmController::class, 'destroyIssue'])->middleware('admin.access');
