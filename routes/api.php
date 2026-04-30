<?php

use App\Http\Controllers\Api\v1\ChangelogController;
use App\Http\Controllers\Api\v1\NavigationController;
use App\Http\Controllers\Api\v1\RatingController;
use App\Http\Controllers\Api\v1\RatingQualityController;
use App\Http\Controllers\Api\v1\RatingQuestionController;
use App\Http\Controllers\Api\v1\RatingTemplateController;
use App\Http\Controllers\Api\v1\StepController;
use App\Http\Middleware\AdminAuthorization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('api.authorization')->group(function () {
    Route::prefix('v1')->group(function () {
        Route::get('changelogs', [ChangelogController::class, 'getChangelogs']);
        Route::get('changelogs/{id}', [ChangelogController::class, 'showChangelog']);
        Route::put('changelogs/{id}/read', [ChangelogController::class, 'readChangelog']);
        Route::get('navigations', [NavigationController::class, 'getNavigations']);
        Route::get('navigations/{id}', [NavigationController::class, 'showNavigations']);
        Route::put('navigations/{id}/reset', [NavigationController::class, 'resetNavigations']);
        Route::post('steps/check', [StepController::class, 'checkManySteps']);
        Route::put('steps/{id}/check', [StepController::class, 'checkStep']);
        Route::put('steps/{id}/uncheck', [StepController::class, 'uncheckStep']);
        
        // Rating routes
        Route::get('ratings/status', [RatingController::class, 'getRatingStatus']);
        Route::post('ratings', [RatingController::class, 'store']);
        Route::put('ratings/{id}', [RatingController::class, 'update']);
    });
});

Route::middleware(AdminAuthorization::class)->group(function () {
    Route::prefix('v1')->group(function () {
        Route::put('changelogs/{id}/cache', [ChangelogController::class, 'saveCache']);
        Route::delete('changelogs/cache', [ChangelogController::class, 'clearCache']);
        Route::get('rating-quality', [RatingQualityController::class, 'index']);

        // Manajemen Pertanyaan Rating
        Route::prefix('admin/rating-questions')->group(function () {
            Route::get('/', [RatingQuestionController::class, 'index']);
            Route::get('/archived', [RatingQuestionController::class, 'archived']);
            Route::get('/{id}', [RatingQuestionController::class, 'show']);
            Route::post('/', [RatingQuestionController::class, 'store']);
            Route::put('/{id}', [RatingQuestionController::class, 'update']);
            Route::delete('/{id}', [RatingQuestionController::class, 'destroy']);
            Route::put('/{id}/restore', [RatingQuestionController::class, 'restore']);
        });

        // Manajemen Template Role Rating
        Route::prefix('admin/rating-templates')->group(function () {
            Route::get('/', [RatingTemplateController::class, 'index']);
            Route::put('/{role}', [RatingTemplateController::class, 'update']);
        });
    });
});
