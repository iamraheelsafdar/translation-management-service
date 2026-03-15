<?php

use App\Helper;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Translation\TranslationController;
use App\Http\Controllers\Translation\TranslationExportController;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

Route::prefix('auth')->group(function (): void {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function (): void {
    Route::prefix('auth')->group(function (): void {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    Route::get('translations/export/json', [TranslationExportController::class, 'exportJson']);
    Route::get('translations', [TranslationController::class, 'getTranslations']);
    Route::post('translations', [TranslationController::class, 'createTranslation']);
    Route::get('translations/{translationId}', [TranslationController::class, 'getTranslation']);
    Route::put('translations/{translationId}', [TranslationController::class, 'updateTranslation']);
    Route::patch('translations/{translationId}', [TranslationController::class, 'updateTranslation']);
    Route::delete('translations/{translationId}', [TranslationController::class, 'deleteTranslation']);
});
Route::any('{any}', function () {
    return Helper::finalResponse(
        ResponseAlias::HTTP_METHOD_NOT_ALLOWED,
        'Requested url not found or check your method.',
    );
})->where('any', '.*');
