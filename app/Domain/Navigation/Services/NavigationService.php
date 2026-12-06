<?php

namespace App\Domain\Navigation\Services;

use App\Domain\Navigation\Models\Menu;
use App\Domain\Navigation\Models\MenuItem;
use App\Domain\Shared\Support\LocaleRegistry;
use Illuminate\Http\Request;

final class NavigationService
{
    /**
     * Build primary navigation, grouped footer/sitemap tree, and locale switch URLs.
     *
     * @return array{primary: array<int, array<string, mixed>>, sections: array<int, array<string, mixed>>, localeUrls: array<string, string>}
     */
    public function forRequest(Request $request, string $locale): array
    {
        $locale = LocaleRegistry::normalize($locale);

        $fallbackPrimary = [
            $this->item('home', $locale, '', [
                'ar' => 'الرئيسية',
                'en' => 'Home',
                'fr' => 'Accueil',
            ]),
            $this->item('about', $locale, 'about', [
                'ar' => 'عن المركز',
                'en' => 'About',
                'fr' => 'Le Centre',
            ]),
            $this->item('news-exchange', $locale, 'news-exchange', [
                'ar' => 'التبادل الإخباري',
                'en' => 'News Exchange',
                'fr' => 'Échange d’Informations',
            ]),
            $this->item('program-exchange', $locale, 'program-exchange', [
                'ar' => 'التبادل البرامجي',
                'en' => 'Program Exchange',
                'fr' => 'Échange de Programmes',
            ]),
            $this->item('technical-services', $locale, 'technical-services', [
                'ar' => 'المنظومات التقنية',
                'en' => 'Technical Systems',
                'fr' => 'Systèmes Techniques',
            ]),
            $this->item('cooperation', $locale, 'cooperation', [
                'ar' => 'التعاون والشراكات',
                'en' => 'Cooperation',
                'fr' => 'Coopération',
            ]),
            $this->item('news', $locale, 'news', [
                'ar' => 'الأخبار والفعاليات',
                'en' => 'News & Events',
                'fr' => 'Actualités & Événements',
            ]),
            $this->item('achievements', $locale, 'achievements', [
                'ar' => 'الإنجازات',
                'en' => 'Achievements',
                'fr' => 'Réalisations',
            ]),
            $this->item('publications', $locale, 'publications', [
                'ar' => 'التقارير والمنشورات',
                'en' => 'Publications',
                'fr' => 'Publications',
            ]),
            $this->item('contact', $locale, 'contact', [
                'ar' => 'اتصل بنا',
                'en' => 'Contact',
                'fr' => 'Contact',
            ]),
        ];

        $dbPrimary = $this->fromMenuLocation('primary', $locale);
        $primary = $dbPrimary !== [] ? $dbPrimary : $fallbackPrimary;

        $footerInst = $this->fromMenuLocation('footer_institution', $locale);
        $footerExch = $this->fromMenuLocation('footer_exchange', $locale);
        $footerMedia = $this->fromMenuLocation('footer_media', $locale);

        $sections = [
            [
                'key' => 'institution',
                'title' => $this->pick($locale, [
                    'ar' => 'المركز والانتماء المؤسسي',
                    'en' => 'Institution & Mandate',
                    'fr' => 'Institution & Mandat',
                ]),
                'items' => $footerInst !== [] ? $footerInst : [$fallbackPrimary[0], $fallbackPrimary[1], $fallbackPrimary[7], $fallbackPrimary[9]],
            ],
            [
                'key' => 'exchange',
                'title' => $this->pick($locale, [
                    'ar' => 'التبادل والمنظومات التقنية',
                    'en' => 'Exchange & Systems',
                    'fr' => 'Échanges & Systèmes',
                ]),
                'items' => $footerExch !== [] ? $footerExch : [$fallbackPrimary[2], $fallbackPrimary[3], $fallbackPrimary[4], $fallbackPrimary[5]],
            ],
            [
                'key' => 'media',
                'title' => $this->pick($locale, [
                    'ar' => 'الأخبار والأنشطة والأرشيف',
                    'en' => 'News, Calendar & Archive',
                    'fr' => 'Actualités, Calendrier & Archives',
                ]),
                'items' => $footerMedia !== [] ? $footerMedia : [
                    $fallbackPrimary[6],
                    $this->item('events', $locale, 'events', [
                        'ar' => 'الرزنامة والمعرض المؤسسي',
                        'en' => 'Media Calendar & Gallery',
                        'fr' => 'Calendrier & Galerie',
                    ]),
                    $fallbackPrimary[8],
                    $this->item('sitemap', $locale, 'sitemap', [
                        'ar' => 'خريطة الموقع',
                        'en' => 'Sitemap',
                        'fr' => 'Plan du site',
                    ]),
                ],
            ],
        ];

        return [
            'primary' => $primary,
            'sections' => $sections,
            'localeUrls' => $this->buildLocaleSwitchUrls($request),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function fromMenuLocation(string $location, string $locale): array
    {
        try {
            $menu = Menu::query()
                ->where('location', $location)
                ->with(['items' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->with('translations')])
                ->first();
        } catch (\Throwable) {
            return [];
        }

        if ($menu === null || $menu->items->isEmpty()) {
            return [];
        }

        return $menu->items->map(function (MenuItem $item) use ($locale): array {
            $path = trim($item->url_path);
            if (preg_match('#^https?://#i', $path)) {
                $href = $path;
            } else {
                $clean = trim($path, '/');
                $href = $clean === '' ? "/{$locale}" : "/{$locale}/{$clean}";
            }

            return [
                'key' => $item->route_key,
                'label' => $item->translation($locale)?->label
                    ?? $item->translation('ar')?->label
                    ?? $item->route_key,
                'href' => $href,
            ];
        })->values()->all();
    }

    /**
     * @param  array<string, string>  $labels
     * @return array<string, mixed>
     */
    private function item(string $key, string $locale, string $segment, array $labels): array
    {
        $href = $segment === '' ? "/{$locale}" : "/{$locale}/{$segment}";

        return [
            'key' => $key,
            'label' => $this->pick($locale, $labels),
            'href' => $href,
        ];
    }

    /**
     * @param  array<string, string>  $labels
     */
    private function pick(string $locale, array $labels): string
    {
        return $labels[$locale] ?? $labels['en'];
    }

    /**
     * Preserve current relative sub-path when switching between ar / en / fr.
     *
     * @return array<string, string>
     */
    private function buildLocaleSwitchUrls(Request $request): array
    {
        $segments = $request->segments();
        $subPath = '';

        if (isset($segments[0]) && LocaleRegistry::isSupported($segments[0])) {
            $rest = array_slice($segments, 1);
            $subPath = count($rest) > 0 ? '/'.implode('/', $rest) : '';
        }

        $urls = [];
        foreach (LocaleRegistry::SUPPORTED as $code) {
            $urls[$code] = "/{$code}{$subPath}";
        }

        return $urls;
    }
}
