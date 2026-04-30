<?php

use App\Http\Controllers\Web\AccountController;
use App\Http\Controllers\Web\ApplicationController;
use App\Http\Controllers\Web\ApplicationRoleController;
use App\Http\Controllers\Web\ApplicationUserController;
use App\Http\Controllers\Web\ArticleController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\ChangelogController;
use App\Http\Controllers\Web\ChangelogPublicController;
use App\Http\Controllers\Web\ClientController;
use App\Http\Controllers\Web\RatingController;
use App\Http\Controllers\Web\RatingQuestionController;
use App\Http\Controllers\Web\RatingModuleCycleController;
use App\Http\Controllers\Web\GuideController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ModuleController;
use App\Http\Controllers\Web\NavigationController;
use App\Http\Controllers\Web\SessionController;
use App\Http\Controllers\Web\StatisticController;
use App\Http\Controllers\Web\TableOfContentController;
use App\Models\Changelog;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    // Jika super admin maka diarahkan ke halaman panel
    if (auth()?->user()?->role !== User::ROLE_SUPERADMIN) {
        return redirect()->route('apps.navigations.index');
    }
    return redirect()->route('panel.home');
})->name('root');

Route::get('/changelog', [ChangelogPublicController::class, 'index'])->name('changelog.public');
Route::get('/changelog/{slug}', [ChangelogPublicController::class, 'show'])->name('changelog.public.show');

Route::prefix('auth')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'index'])->name('auth');
        Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
    });
    Route::get('/sso', [AuthController::class, 'sso'])->name('sso');
    Route::delete('/logout', [AuthController::class, 'logout'])->name('auth.logout');
});


Route::middleware('auth')->group(function () {
    Route::prefix('panel')->group(function () {
        Route::middleware('role.super')->group(function () {
            Route::get('/home', [HomeController::class, 'index'])->name('panel.home');
            Route::resource('/applications', ApplicationController::class, [
                'as' => 'panel'
            ])->except(['show']);
            Route::resource('/accounts', AccountController::class, [
                'as' => 'panel'
            ])->except(['show']);

            // invite user sso
            Route::get('/accounts/{id}/invite', [AccountController::class, 'inviteUser'])
                ->name('panel.accounts.invite');

            // Menambahkan perizinan aplikasi ke akun
            Route::post('/accounts/{id}/applications', [AccountController::class, 'setApplicationPermission'])
                ->name('panel.accounts.applications.add');
        });
    });


    Route::prefix('apps')->group(function () {
        Route::middleware('role.admin')->group(function () {
            Route::get('/statistics', [StatisticController::class, 'index'])->name('apps.statistics');
            Route::resource('/navigations', NavigationController::class, [
                'as' => 'apps'
            ])->except(['show']);
            Route::post('/navigations/sort', [NavigationController::class, 'postSort'])->name('apps.navigation.sort');
            Route::put('/navigations/{id}/publish', [NavigationController::class, 'publish'])->name('apps.navigation.publish');
            Route::put('/navigations/{id}/unpublish', [NavigationController::class, 'unpublish'])->name('apps.navigation.unpublish');
            Route::resource('/modules', ModuleController::class, [
                'as' => 'apps'
            ])->except(['show']);
            Route::resource('/roles', ApplicationRoleController::class, [
                'as' => 'apps'
            ])->except(['show']);
            // Sementara tidak dipakai
            Route::resource('/users', ApplicationUserController::class, [
                'as' => 'apps'
            ])->only(['index']);
            Route::get('integration', fn() => view('pages.apps.integration'))->name('apps.integration');
            if (config('app.helper')) {
                Route::get('/guides', [GuideController::class, 'index'])->name('apps.guides');
            }
            Route::resource('/clients', ClientController::class, [
                'as' => 'apps'
            ])->except(['edit', 'update', 'destroy', 'create']);
            Route::post('/clients/sync', [ClientController::class, 'sync'])->name('apps.clients.sync');
            Route::put('/clients/{id}/set-active', [ClientController::class, 'setActiveNavigation'])->name('apps.clients.set-active');
            Route::put('/clients/{id}/set-inactive', [ClientController::class, 'setInactiveNavigation'])->name('apps.clients.set-inactive');

            // Rating (daftar klien -> detail pengaturan rating + list user yang sudah rating)
            Route::get('/ratings', [RatingController::class, 'index'])->name('apps.ratings.index');
            Route::get('/rating-quality', [RatingController::class, 'qualityIndex'])->name('apps.rating-quality.index');
            Route::get('/rating-chart', [RatingController::class, 'qualityChart'])->name('apps.rating-quality.chart');
            Route::get('/ratings/{id}', [RatingController::class, 'show'])->name('apps.ratings.show');
            Route::put('/clients/{id}/rating/enable', [ClientController::class, 'setModuleRatingEnabled'])->name('apps.clients.rating.enable');
            Route::put('/clients/{id}/rating/disable', [ClientController::class, 'setModuleRatingDisabled'])->name('apps.clients.rating.disable');

            // Fitur Rating - Manajemen Pertanyaan
            Route::get('/rating-questions', [RatingQuestionController::class, 'index'])->name('apps.rating-questions.index');
            Route::get('/rating-questions/{id}', [RatingQuestionController::class, 'show'])->name('apps.rating-questions.show');
            Route::post('/rating-questions', [RatingQuestionController::class, 'store'])->name('apps.rating-questions.store');
            Route::put('/rating-questions/{id}', [RatingQuestionController::class, 'update'])->name('apps.rating-questions.update');
            Route::put('/rating-questions/{id}/archive', [RatingQuestionController::class, 'archive'])->name('apps.rating-questions.archive');
            Route::put('/rating-questions/{id}/restore', [RatingQuestionController::class, 'restore'])->name('apps.rating-questions.restore');

            // Fitur Rating - Manajemen Modul & Siklus
            Route::get('/rating-module-cycles', [RatingModuleCycleController::class, 'index'])->name('apps.rating-module-cycles.index');
            Route::get('/rating-module-cycles/{id}', [RatingModuleCycleController::class, 'show'])->name('apps.rating-module-cycles.show');
            Route::put('/rating-module-cycles/{id}', [RatingModuleCycleController::class, 'update'])->name('apps.rating-module-cycles.update');

            // Knowledgebase
            Route::resource('/articles', ArticleController::class, [
                'as' => 'apps'
            ])->except(['show']);
            Route::put('/articles/{id}/publish', [ArticleController::class, 'publish'])->name('apps.articles.publish');
            Route::put('/articles/{id}/unpublish', [ArticleController::class, 'unpublish'])->name('apps.articles.unpublish');
            Route::resource('/table-of-contents', TableOfContentController::class, [
                'as' => 'apps'
            ])->except(['show']);

            // Knowledgebase Changelog Management
            Route::resource('/changelogs', ChangelogController::class, [
                'as' => 'apps'
            ])->except(['show']);
            Route::put('/changelogs/{id}/publish', [ChangelogController::class, 'publish'])->name('apps.changelogs.publish');
            Route::put('/changelogs/{id}/unpublish', [ChangelogController::class, 'unpublish'])->name('apps.changelogs.unpublish');
        });
    });

    Route::prefix('sessions')->group(function () {
        Route::post('/application/{id}', [SessionController::class, 'setApplication'])
            ->name('session.application.set');
        Route::delete('/application', [SessionController::class, 'unsetApplication'])
            ->name('session.application.unset');
    });
});

// Healthy check untuk kebutuhan probe
Route::middleware('healthy.check')->group(function () {
    Route::get('/healthz', function () {
        return response()->json([
            'status' => 'OK!!!',
        ]);
    });
});
