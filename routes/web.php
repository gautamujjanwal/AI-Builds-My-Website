
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\WebsiteController;

Route::get('/', [BusinessController::class, 'create'])
    ->name('business.create');

Route::post('/business', [BusinessController::class, 'store'])
    ->name('business.store');

Route::post('/business/{business}/generate', [BusinessController::class, 'generate'])
    ->name('business.generate');

Route::get('/business/{business}/preview', [WebsiteController::class, 'preview'])
    ->name('website.preview');

Route::post('/business/{business}/publish', [BusinessController::class, 'publish'])
    ->name('business.publish');

Route::get('/site/{slug}', [WebsiteController::class, 'published'])
    ->name('website.published');

Route::get('/business/{business}/edit', [BusinessController::class, 'edit'])
    ->name('business.edit');

Route::put('/business/{business}/update-content', [BusinessController::class, 'updateContent'])
    ->name('business.updateContent');

Route::post(
    '/business/{business}/regenerate/{section}',
    [BusinessController::class, 'regenerateSection']
)->name('business.regenerateSection');

Route::post(
    '/business/{business}/upload-document',
    [BusinessController::class, 'uploadDocument']
)->name('business.uploadDocument');