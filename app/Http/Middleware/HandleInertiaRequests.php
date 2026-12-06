<?php

namespace App\Http\Middleware;

use App\Domain\Navigation\Services\NavigationService;
use App\Domain\Shared\Support\LocaleRegistry;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function __construct(
        private readonly NavigationService $navigationService,
    ) {}

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Share global institutional metadata, locale direction, navigation, and flash alerts.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $routeLocale = $request->route('locale');
        $locale = LocaleRegistry::normalize(is_string($routeLocale) ? $routeLocale : app()->getLocale());
        $meta = LocaleRegistry::meta($locale);
        $user = $request->user();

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
                'centerName' => $meta['centerName'],
                'affiliation' => $meta['affiliation'],
                'fullTitle' => $meta['fullTitle'],
                'logoPath' => $meta['logoPath'],
                'emblemPath' => '/images/brand/asbu-emblem.png',
                'logos' => [
                    'ar' => '/images/brand/asbu-logo-ar.png',
                    'en' => '/images/brand/asbu-logo-en.png',
                    'emblem' => '/images/brand/asbu-emblem.png',
                ],
            ],
            'navigation' => $this->navigationService->forRequest($request, $locale),
            'flash' => [
                'success' => $request->hasSession() ? $request->session()->get('success') : null,
                'error' => $request->hasSession() ? $request->session()->get('error') : null,
            ],
        ];
    }
}
