<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\ChatbotController;
use App\Http\Controllers\Admin\CmsModulesController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PageBuilderController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\TranslationsController;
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

            // Messages & Notifications Center
            Route::get('/notifications', [NotificationController::class, 'index'])->name('admin.notifications.index');
            Route::post('/notifications', [NotificationController::class, 'store'])->name('admin.notifications.store');
            Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('admin.notifications.read');
            Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('admin.notifications.read-all');
            Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('admin.notifications.destroy');

            // Site Management: Pages & Visual Builder
            Route::middleware('permission:pages.manage')->group(function (): void {
                Route::get('/pages', [PageBuilderController::class, 'index'])->name('admin.pages.index');
                Route::get('/pages/create', [PageBuilderController::class, 'create'])->name('admin.pages.create');
                Route::post('/pages', [PageBuilderController::class, 'store'])->name('admin.pages.store');
                Route::get('/pages/{page}/edit', [PageBuilderController::class, 'edit'])->name('admin.pages.edit');
                Route::put('/pages/{page}', [PageBuilderController::class, 'update'])->name('admin.pages.update');
                Route::post('/pages/{page}/transition', [PageBuilderController::class, 'transition'])->name('admin.pages.transition');
                Route::post('/pages/{page}/duplicate', [PageBuilderController::class, 'duplicate'])->name('admin.pages.duplicate');
                Route::post('/pages/{page}/revisions/{revision}/restore', [PageBuilderController::class, 'restoreRevision'])->name('admin.pages.revision.restore');
                Route::delete('/pages/{page}', [PageBuilderController::class, 'destroy'])->name('admin.pages.destroy');
                Route::post('/pages/{id}/restore', [PageBuilderController::class, 'restore'])->name('admin.pages.restore');
            });

            // Site Management: Menus & Navigation
            Route::middleware('permission:menus.manage')->group(function (): void {
                Route::get('/menus', [MenuController::class, 'index'])->name('admin.menus.index');
                Route::post('/menus/items', [MenuController::class, 'storeItem'])->name('admin.menus.items.store');
                Route::put('/menus/items/{item}', [MenuController::class, 'updateItem'])->name('admin.menus.items.update');
                Route::post('/menus/reorder', [MenuController::class, 'reorder'])->name('admin.menus.reorder');
                Route::delete('/menus/items/{item}', [MenuController::class, 'destroyItem'])->name('admin.menus.items.destroy');
            });

            // Site Management: Visual Identity & Theme
            Route::middleware('permission:theme.manage')->group(function (): void {
                Route::get('/theme', [ThemeController::class, 'index'])->name('admin.theme.index');
                Route::post('/theme/draft', [ThemeController::class, 'saveDraft'])->name('admin.theme.draft');
                Route::post('/theme/publish', [ThemeController::class, 'publish'])->name('admin.theme.publish');
                Route::post('/theme/presets', [ThemeController::class, 'storePreset'])->name('admin.theme.presets.store');
                Route::post('/theme/presets/{preset}/activate', [ThemeController::class, 'activatePreset'])->name('admin.theme.presets.activate');
                Route::post('/theme/reset', [ThemeController::class, 'resetOfficial'])->name('admin.theme.reset');
                Route::post('/theme/upload-asset', [ThemeController::class, 'uploadBrandAsset'])->name('admin.theme.upload');
            });

            // Site & System Settings
            Route::middleware('permission:settings.manage')->group(function (): void {
                Route::get('/settings', [SettingsController::class, 'siteSettings'])->name('admin.settings.index');
                Route::get('/system', [SettingsController::class, 'systemSettings'])->name('admin.system.index');
                Route::put('/settings/{group}', [SettingsController::class, 'updateGroup'])->name('admin.settings.update');
            });

            // Languages & Translations
            Route::middleware('permission:translations.manage')->group(function (): void {
                Route::get('/translations', [TranslationsController::class, 'index'])->name('admin.translations.index');
                Route::post('/translations', [TranslationsController::class, 'store'])->name('admin.translations.store');
                Route::put('/translations/{entry}', [TranslationsController::class, 'update'])->name('admin.translations.update');
                Route::delete('/translations/{entry}', [TranslationsController::class, 'destroy'])->name('admin.translations.destroy');
            });

            // Backups & Restore
            Route::middleware('permission:backups.manage')->group(function (): void {
                Route::get('/backups', [BackupController::class, 'index'])->name('admin.backups.index');
                Route::post('/backups', [BackupController::class, 'store'])->name('admin.backups.store');
                Route::get('/backups/{backup}/download', [BackupController::class, 'download'])->name('admin.backups.download');
                Route::post('/backups/{backup}/restore', [BackupController::class, 'restore'])->name('admin.backups.restore');
                Route::delete('/backups/{backup}', [BackupController::class, 'destroy'])->name('admin.backups.destroy');
            });

            // News & Editorial
            Route::get('/articles', [ArticleController::class, 'index'])->middleware('permission:articles.view')->name('admin.articles.index');
            Route::get('/articles/create', [ArticleController::class, 'create'])->middleware('permission:articles.create')->name('admin.articles.create');
            Route::post('/articles', [ArticleController::class, 'store'])->middleware('permission:articles.create')->name('admin.articles.store');
            Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('admin.articles.edit');
            Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('admin.articles.update');
            Route::post('/articles/{article}/transition', [ArticleController::class, 'transition'])->name('admin.articles.transition');
            Route::post('/articles/{article}/comment', [ArticleController::class, 'comment'])->name('admin.articles.comment');
            Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('admin.articles.destroy');

            // Unified DAM Media Library
            Route::get('/media', [MediaController::class, 'index'])->middleware('permission:media.view')->name('admin.media.index');
            Route::post('/media', [MediaController::class, 'store'])->middleware('permission:media.upload')->name('admin.media.store');
            Route::post('/media/{media}/replace', [MediaController::class, 'replaceFile'])->middleware('permission:media.upload')->name('admin.media.replace');
            Route::post('/media/folders', [MediaController::class, 'storeFolder'])->middleware('permission:media.upload')->name('admin.media.folders.store');
            Route::patch('/media/{media}/clearance', [MediaController::class, 'updateClearance'])->middleware('permission:media.clear_rights')->name('admin.media.clearance');
            Route::get('/media/{media}/download', [MediaController::class, 'downloadPrivate'])->middleware('permission:media.view')->name('admin.media.download');
            Route::delete('/media/{media}', [MediaController::class, 'destroy'])->middleware('permission:media.delete')->name('admin.media.destroy');

            // Indicators CRUD
            Route::middleware('permission:indicators.manage')->group(function (): void {
                Route::get('/indicators', [CmsModulesController::class, 'indicators'])->name('admin.indicators.index');
                Route::post('/indicators', [CmsModulesController::class, 'storeIndicator'])->name('admin.indicators.store');
                Route::put('/indicators/{indicator}', [CmsModulesController::class, 'updateIndicator'])->name('admin.indicators.update');
                Route::delete('/indicators/{indicator}', [CmsModulesController::class, 'destroyIndicator'])->name('admin.indicators.destroy');
            });

            // Partners CRUD
            Route::middleware('permission:partners.manage')->group(function (): void {
                Route::get('/partners', [CmsModulesController::class, 'partners'])->name('admin.partners.index');
                Route::post('/partners', [CmsModulesController::class, 'storePartner'])->name('admin.partners.store');
                Route::put('/partners/{partner}', [CmsModulesController::class, 'updatePartner'])->name('admin.partners.update');
                Route::delete('/partners/{partner}', [CmsModulesController::class, 'destroyPartner'])->name('admin.partners.destroy');
            });

            // Events, Publications & Inquiries CRUD
            Route::middleware('permission:events.manage')->group(function (): void {
                Route::get('/events', [CmsModulesController::class, 'eventsAndPublications'])->name('admin.events.index');
                Route::post('/events', [CmsModulesController::class, 'storeEvent'])->name('admin.events.store');
                Route::put('/events/{event}', [CmsModulesController::class, 'updateEvent'])->name('admin.events.update');
                Route::delete('/events/{event}', [CmsModulesController::class, 'destroyEvent'])->name('admin.events.destroy');
                Route::post('/publications', [CmsModulesController::class, 'storePublication'])->name('admin.publications.store');
                Route::put('/publications/{publication}', [CmsModulesController::class, 'updatePublication'])->name('admin.publications.update');
                Route::delete('/publications/{publication}', [CmsModulesController::class, 'destroyPublication'])->name('admin.publications.destroy');
                Route::patch('/inquiries/{inquiry}', [CmsModulesController::class, 'updateInquiryStatus'])->name('admin.inquiries.update');
                Route::post('/inquiries/{inquiry}/reply', [CmsModulesController::class, 'replyInquiry'])->name('admin.inquiries.reply');
                Route::delete('/inquiries/{inquiry}', [CmsModulesController::class, 'destroyInquiry'])->name('admin.inquiries.destroy');
            });

            // Users & RBAC CRUD
            Route::middleware('permission:users.manage')->group(function (): void {
                Route::get('/users', [CmsModulesController::class, 'users'])->name('admin.users.index');
                Route::post('/users', [CmsModulesController::class, 'storeUser'])->name('admin.users.store');
                Route::patch('/users/{user}', [CmsModulesController::class, 'updateUserRole'])->name('admin.users.update');
                Route::delete('/users/{user}', [CmsModulesController::class, 'destroyUser'])->name('admin.users.destroy');
            });

            // Chatbot Assistant Control & Visitor Inbox
            Route::middleware('permission:chatbot.manage')->group(function (): void {
                Route::get('/chatbot', [ChatbotController::class, 'index'])->name('admin.chatbot.index');
                Route::put('/chatbot/settings', [ChatbotController::class, 'updateSettings'])->name('admin.chatbot.settings');
                Route::post('/chatbot/qa', [ChatbotController::class, 'storeQa'])->name('admin.chatbot.qa.store');
                Route::put('/chatbot/qa/{qa}', [ChatbotController::class, 'updateQa'])->name('admin.chatbot.qa.update');
                Route::delete('/chatbot/qa/{qa}', [ChatbotController::class, 'destroyQa'])->name('admin.chatbot.qa.destroy');
                Route::post('/chatbot/conversations/{conversation}/reply', [ChatbotController::class, 'replyConversation'])->name('admin.chatbot.conversations.reply');
                Route::patch('/chatbot/conversations/{conversation}/status', [ChatbotController::class, 'updateConversationStatus'])->name('admin.chatbot.conversations.status');
                Route::delete('/chatbot/conversations/{conversation}', [ChatbotController::class, 'destroyConversation'])->name('admin.chatbot.conversations.destroy');
            });

            Route::get('/audit-logs', [CmsModulesController::class, 'auditLogs'])->middleware('permission:audit.view')->name('admin.audit.index');
        });
    });
