<?php

use App\Http\Controllers\API\AuditLogController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\RequestController;
use App\Http\Controllers\API\ServiceController;
use App\Http\Controllers\API\SlaController;
use App\Http\Controllers\API\TemplateController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('categories', CategoryController::class);
    Route::get('categories/{category}/subcategories', [CategoryController::class, 'subcategories']);
    Route::post('categories/{category}/subcategories', [CategoryController::class, 'storeSubcategory']);
    Route::match(['put', 'patch'], 'categories/{category}/subcategories/{subcategory}', [CategoryController::class, 'updateSubcategory']);
    Route::delete('subcategories/{subcategory}', [CategoryController::class, 'destroySubcategory']);

    Route::apiResource('slas', SlaController::class)->parameters(['slas' => 'sla']);
    Route::apiResource('services', ServiceController::class);

    Route::get('templates', [TemplateController::class, 'index']);
    Route::post('templates', [TemplateController::class, 'store']);
    Route::get('templates/{template}', [TemplateController::class, 'show']);
    Route::put('templates/{template}', [TemplateController::class, 'update']);
    Route::delete('templates/{template}', [TemplateController::class, 'destroy']);

    Route::post('templates/{template}/fields', [TemplateController::class, 'addField']);
    Route::put('template-fields/{field}', [TemplateController::class, 'updateField']);
    Route::delete('template-fields/{field}', [TemplateController::class, 'destroyField']);

    Route::apiResource('requests', RequestController::class)
        ->parameters(['requests' => 'serviceRequest'])
        ->except(['update']);
    Route::put('requests/{serviceRequest}/status', [RequestController::class, 'updateStatus']);

    Route::get('audit-logs', [AuditLogController::class, 'index']);
});

// Public catalog endpoint
Route::get('catalog/categories', [CategoryController::class, 'publicIndex']);
Route::get('catalog/services', [ServiceController::class, 'publicCatalog']);
