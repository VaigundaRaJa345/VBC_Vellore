<?php

use App\Http\Controllers\Api\AchievementApiController;
use App\Http\Controllers\Api\TrackingController;
use App\Http\Middleware\VerifyHubToken;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/achievements', [AchievementApiController::class, 'index']);
    Route::post('/achievements', [AchievementApiController::class, 'store'])
        ->middleware(VerifyHubToken::class);
    Route::post('/track/enquiry', [TrackingController::class, 'storeEnquiry']);
});
