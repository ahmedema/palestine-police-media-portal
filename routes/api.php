<?php

use App\Http\Controllers\Api\V1\AlbumController;
use App\Http\Controllers\Api\V1\DepartmentController;
use App\Http\Controllers\Api\V1\FocusTopicController;
use App\Http\Controllers\Api\V1\MediaAssetController;
use App\Http\Controllers\Api\V1\NewsController;
use App\Http\Controllers\Api\V1\PoliceMagazineController;
use App\Http\Controllers\Api\V1\PortalController;
use App\Http\Controllers\Api\V1\PressInquiryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (v1) — Palestine Police Media Office
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->name('api.v1.')->group(function () {
    // Bootstrap payload & unified search
    Route::get('/portal', [PortalController::class, 'index'])->name('portal.index');
    Route::get('/search', [PortalController::class, 'search'])->name('portal.search');

    // News & Press Releases (with category/province/query filters + attachments)
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::get('/news/{article}', [NewsController::class, 'show'])->name('news.show');

    // In Focus Dossiers ("تحت المجهر")
    Route::get('/focus-topics', [FocusTopicController::class, 'index'])->name('focus.index');
    Route::get('/focus-topics/{topic}', [FocusTopicController::class, 'show'])->name('focus.show');

    // Official Media Hub Assets
    Route::get('/media-assets', [MediaAssetController::class, 'index'])->name('media.index');

    // Police Departments & Contact Channels
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::get('/departments/{department}', [DepartmentController::class, 'show'])->name('departments.show');

    // Photo Albums & Video Releases
    Route::get('/albums', [AlbumController::class, 'index'])->name('albums.index');
    Route::get('/albums/{album}', [AlbumController::class, 'show'])->name('albums.show');
    Route::get('/videos', [AlbumController::class, 'videos'])->name('videos.index');

    // Police Magazine (PDF Issues)
    Route::get('/magazines', [PoliceMagazineController::class, 'index'])->name('magazines.index');
    Route::get('/magazines/latest', [PoliceMagazineController::class, 'latest'])->name('magazines.latest');
    Route::get('/magazines/{magazine}', [PoliceMagazineController::class, 'show'])->name('magazines.show');

    // Journalist Services & Press Accreditation Inquiries
    Route::post('/press-inquiries', [PressInquiryController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('press-inquiries.store');
});
