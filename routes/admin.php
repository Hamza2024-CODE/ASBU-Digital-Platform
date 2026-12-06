<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CmsModulesController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Middleware\AdminSecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->middleware(['web', SetLocale::class, AdminSecurityHeaders::class])
    ->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
        Route::post('/login', [AuthController::class, 'login'])->name('admin.login.store');
        Route::post('/locale', [AuthController::class, 'switchLocale'])->name('admin.locale.switch');

        Route::middleware(['auth'])->group(function (): void {
            Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
            Route::get('/mfa/challenge', [AuthController::class, 'showMfaChallenge'])->name('admin.mfa.challenge');
            Route::post('/mfa/challenge', [AuthController::class, 'verifyMfa'])->name('admin.mfa.verify');
        });

        Route::middleware(['auth', 'admin.mfa'])->group(function (): void {
            Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

            Route::get('/profile', [ProfileController::class, 'edit'])->name('admin.profile.edit');
            Route::put('/profile', [ProfileController::class, 'updateInfo'])->name('admin.profile.update');
            Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('admin.profile.password');

            Route::get('/security', [SecurityController::class, 'index'])->name('admin.security');
            Route::post('/security/mfa/enable', [SecurityController::class, 'enableMfa'])->name('admin.security.mfa.enable');
            Route::post('/security/mfa/disable', [SecurityController::class, 'disableMfa'])->name('admin.security.mfa.disable');
            Route::post('/security/sessions/revoke', [SecurityController::class, 'revokeOtherSessions'])->name('admin.security.sessions.revoke');

            Route::get('/articles', [ArticleController::class, 'index'])->middleware('permission:articles.view')->name('admin.articles.index');
            Route::get('/articles/create', [ArticleController::class, 'create'])->middleware('permission:articles.create')->name('admin.articles.create');
            Route::post('/articles', [ArticleController::class, 'store'])->middleware('permission:articles.create')->name('admin.articles.store');
            Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('admin.articles.edit');
            Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('admin.articles.update');
            Route::post('/articles/{article}/transition', [ArticleController::class, 'transition'])->name('admin.articles.transition');
            Route::post('/articles/{article}/comment', [ArticleController::class, 'comment'])->name('admin.articles.comment');

            Route::get('/media', [MediaController::class, 'index'])->middleware('permission:media.view')->name('admin.media.index');
            Route::post('/media', [MediaController::class, 'store'])->middleware('permission:media.upload')->name('admin.media.store');
            Route::patch('/media/{media}/clearance', [MediaController::class, 'updateClearance'])->middleware('permission:media.clear_rights')->name('admin.media.clearance');
            Route::get('/media/{media}/download', [MediaController::class, 'downloadPrivate'])->middleware('permission:media.view')->name('admin.media.download');
            Route::delete('/media/{media}', [MediaController::class, 'destroy'])->middleware('permission:media.delete')->name('admin.media.destroy');

            Route::get('/indicators', [CmsModulesController::class, 'indicators'])->middleware('permission:indicators.manage')->name('admin.indicators.index');
            Route::put('/indicators/{indicator}', [CmsModulesController::class, 'updateIndicator'])->middleware('permission:indicators.manage')->name('admin.indicators.update');

            Route::get('/partners', [CmsModulesController::class, 'partners'])->middleware('permission:partners.manage')->name('admin.partners.index');
            Route::post('/partners', [CmsModulesController::class, 'storePartner'])->middleware('permission:partners.manage')->name('admin.partners.store');

            Route::get('/events', [CmsModulesController::class, 'eventsAndPublications'])->middleware('permission:events.manage')->name('admin.events.index');
            Route::post('/events', [CmsModulesController::class, 'storeEvent'])->middleware('permission:events.manage')->name('admin.events.store');

            Route::get('/users', [CmsModulesController::class, 'users'])->middleware('permission:users.manage')->name('admin.users.index');
            Route::post('/users', [CmsModulesController::class, 'storeUser'])->middleware('permission:users.manage')->name('admin.users.store');
            Route::patch('/users/{user}', [CmsModulesController::class, 'updateUserRole'])->middleware('permission:users.manage')->name('admin.users.update');

            Route::get('/audit-logs', [CmsModulesController::class, 'auditLogs'])->middleware('permission:audit.view')->name('admin.audit.index');
        });
    });
