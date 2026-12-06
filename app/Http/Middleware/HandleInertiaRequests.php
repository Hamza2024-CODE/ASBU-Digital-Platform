<?php

namespace App\Http\Middleware;

use App\Domain\Chatbot\Models\ChatbotConversation;
use App\Domain\Chatbot\Services\ChatbotEngineService;
use App\Domain\Navigation\Services\NavigationService;
use App\Domain\Settings\Models\AdminNotification;
use App\Domain\Settings\Models\ContactInquiry;
use App\Domain\Settings\Models\TranslationEntry;
use App\Domain\Settings\Services\GlobalSettingsService;
use App\Domain\Settings\Services\ThemeService;
use App\Domain\Shared\Support\LocaleRegistry;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function __construct(
        private readonly NavigationService $navigationService,
        private readonly ThemeService $themeService,
        private readonly GlobalSettingsService $settingsService,
        private readonly ChatbotEngineService $chatbotEngine,
    ) {}

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Share global institutional metadata, locale direction, navigation, theme tokens, and flash alerts.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $routeLocale = $request->route('locale');
        $locale = LocaleRegistry::normalize(is_string($routeLocale) ? $routeLocale : app()->getLocale());
        $meta = LocaleRegistry::meta($locale);
        $user = $request->user();

        $activeTheme = $this->themeService->resolveForRequest($request->boolean('theme_preview'), $user);
        $siteSettings = $this->settingsService->publicSnapshot();

        $customTranslations = [];
        try {
            $entries = TranslationEntry::query()->where('status', 'published')->get(['group', 'key', 'value_ar', 'value_en', 'value_fr']);
            foreach ($entries as $entry) {
                $customTranslations["{$entry->group}.{$entry->key}"] = match ($locale) {
                    'en' => $entry->value_en,
                    'fr' => $entry->value_fr,
                    default => $entry->value_ar,
                };
            }
        } catch (\Throwable) {
            $customTranslations = [];
        }

        $centerName = match ($locale) {
            'en' => (string) ($siteSettings['site']['site_name_en'] ?? $meta['centerName']),
            'fr' => (string) ($siteSettings['site']['site_name_fr'] ?? $meta['centerName']),
            default => (string) ($siteSettings['site']['site_name_ar'] ?? $meta['centerName']),
        };

        $affiliation = match ($locale) {
            'en' => (string) ($siteSettings['site']['tagline_en'] ?? $meta['affiliation']),
            'fr' => (string) ($siteSettings['site']['tagline_fr'] ?? $meta['affiliation']),
            default => (string) ($siteSettings['site']['tagline_ar'] ?? $meta['affiliation']),
        };

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'jobTitle' => match ($locale) {
                        'en' => $user->job_title_en ?: ($user->job_title_ar ?? ''),
                        'fr' => $user->job_title_fr ?: ($user->job_title_ar ?? ''),
                        default => $user->job_title_ar ?: ($user->job_title_en ?? ''),
                    },
                    'mfaEnabled' => $user->mfa_enabled,
                    'roles' => $user->roles()->pluck('slug')->all(),
                    'roleLabels' => $user->roles()->get(['slug', 'name_ar', 'name_en', 'name_fr'])->map(fn ($r) => match ($locale) {
                        'en' => $r->name_en,
                        'fr' => $r->name_fr,
                        default => $r->name_ar,
                    })->all(),
                    'permissions' => $user->permissionSlugs(),
                ] : null,
            ],
            'locale' => [
                'current' => $meta['code'],
                'dir' => $meta['dir'],
                'supported' => array_values(LocaleRegistry::all()),
            ],
            'branding' => [
                'centerName' => $centerName,
                'affiliation' => $affiliation,
                'fullTitle' => $meta['fullTitle'],
                'logoPath' => $locale === 'ar'
                    ? ($activeTheme['logoAr'] ?? $meta['logoPath'])
                    : ($activeTheme['logoEn'] ?? $meta['logoPath']),
                'emblemPath' => $activeTheme['emblem'] ?? '/images/brand/asbu-emblem.png',
                'logos' => [
                    'ar' => $activeTheme['logoAr'] ?? '/images/brand/asbu-logo-ar.png',
                    'en' => $activeTheme['logoEn'] ?? '/images/brand/asbu-logo-en.png',
                    'emblem' => $activeTheme['emblem'] ?? '/images/brand/asbu-emblem.png',
                    'arWhite' => '/images/brand/asbu-logo-ar-white.png',
                    'enWhite' => '/images/brand/asbu-logo-en-white.png',
                    'emblemWhite' => '/images/brand/asbu-emblem-white.png',
                ],
            ],
            'theme' => $activeTheme,
            'siteSettings' => $siteSettings,
            'chatbotConfig' => fn (): ?array => $request->is('admin*')
                ? null
                : $this->chatbotEngine->publicConfig($locale),
            'customTranslations' => $customTranslations,
            'navigation' => $this->navigationService->forRequest($request, $locale),
            'flash' => [
                'success' => $request->hasSession() ? $request->session()->get('success') : null,
                'error' => $request->hasSession() ? $request->session()->get('error') : null,
            ],
            'notifications' => $this->resolveNotificationsSummary($user),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function resolveNotificationsSummary(?\App\Models\User $user): ?array
    {
        if ($user === null) {
            return null;
        }

        try {
            $openInquiriesCount = ContactInquiry::query()->where('status', 'new')->count();
            $unreadChatbotCount = ChatbotConversation::query()
                ->where(function ($q): void {
                    $q->where('unread_by_admin', true)
                        ->orWhere('status', ChatbotConversation::STATUS_NEEDS_ADMIN);
                })
                ->count();
            $latestNotifs = AdminNotification::query()->orderByDesc('id')->limit(6)->get();
            $unreadAlerts = $latestNotifs->filter(fn (AdminNotification $n) => ! $n->isReadBy($user))->count();

            $recent = $latestNotifs->map(fn (AdminNotification $n) => [
                'id' => $n->id,
                'type' => 'notification',
                'title' => $n->subject,
                'severity' => $n->severity,
                'isRead' => $n->isReadBy($user),
                'createdAt' => $n->created_at?->toDateTimeString(),
            ])->values()->all();

            return [
                'unreadCount' => $unreadAlerts + $openInquiriesCount,
                'unreadAlerts' => $unreadAlerts,
                'openInquiriesCount' => $openInquiriesCount,
                'unreadChatbotCount' => $unreadChatbotCount,
                'recent' => $recent,
            ];
        } catch (\Throwable) {
            return [
                'unreadCount' => 0,
                'unreadAlerts' => 0,
                'openInquiriesCount' => 0,
                'unreadChatbotCount' => 0,
                'recent' => [],
            ];
        }
    }
}
