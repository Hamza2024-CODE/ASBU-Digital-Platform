<?php

use App\Domain\Shared\Support\LocaleRegistry;
use App\Http\Controllers\Public\ChatbotController;
use App\Http\Controllers\Public\PortalController;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $preferred = $request->session()->get('locale');
    $locale = LocaleRegistry::normalize(is_string($preferred) ? $preferred : null);

    return redirect("/{$locale}");
})->name('root');

Route::get('/sitemap.xml', [PortalController::class, 'sitemapXml'])->name('seo.sitemap');
Route::get('/robots.txt', [PortalController::class, 'robotsTxt'])->name('seo.robots');
Route::get('/offline', [PortalController::class, 'offline'])->name('pwa.offline');

Route::prefix('{locale}')
    ->whereIn('locale', LocaleRegistry::SUPPORTED)
    ->middleware(SetLocale::class)
    ->group(function (): void {
        Route::get('/', [PortalController::class, 'home'])->name('portal.home');
        Route::get('/about', [PortalController::class, 'about'])->name('portal.about');
        Route::get('/news-exchange', [PortalController::class, 'newsExchange'])->name('portal.news-exchange');
        Route::get('/program-exchange', [PortalController::class, 'programExchange'])->name('portal.program-exchange');
        Route::get('/technical-services', [PortalController::class, 'technicalServices'])->name('portal.technical-services');
        Route::get('/cooperation', [PortalController::class, 'cooperation'])->name('portal.cooperation');
        Route::get('/news', [PortalController::class, 'news'])->name('portal.news');
        Route::get('/news/{slug}', [PortalController::class, 'newsShow'])->name('portal.news.show');
        Route::get('/events', [PortalController::class, 'events'])->name('portal.events');
        Route::get('/achievements', [PortalController::class, 'achievements'])->name('portal.achievements');
        Route::get('/publications', [PortalController::class, 'publications'])->name('portal.publications');
        Route::get('/contact', [PortalController::class, 'contact'])->name('portal.contact');
        Route::post('/contact', [PortalController::class, 'submitContact'])
            ->middleware('throttle:10,1')
            ->name('portal.contact.submit');
        Route::get('/chatbot/history', [ChatbotController::class, 'history'])
            ->middleware('throttle:60,1')
            ->name('portal.chatbot.history');
        Route::post('/chatbot/message', [ChatbotController::class, 'sendMessage'])
            ->middleware('throttle:30,1')
            ->name('portal.chatbot.message');
        Route::post('/chatbot/escalate', [ChatbotController::class, 'escalate'])
            ->middleware('throttle:10,1')
            ->name('portal.chatbot.escalate');
        Route::get('/search', [PortalController::class, 'search'])->name('portal.search');
        Route::get('/sitemap', [PortalController::class, 'sitemapPage'])->name('portal.sitemap');
        Route::get('/p/{slug}', [PortalController::class, 'showPage'])->name('portal.dynamic-page');
    });
