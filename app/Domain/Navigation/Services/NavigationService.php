<?php

namespace App\Domain\Navigation\Services;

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

        $primary = [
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

        $sections = [
            [
                'key' => 'institution',
                'title' => $this->pick($locale, [
                    'ar' => 'المركز والانتماء المؤسسي',
                    'en' => 'Institution & Mandate',
                    'fr' => 'Institution & Mandat',
                ]),
                'items' => [$primary[0], $primary[1], $primary[7], $primary[9]],
            ],
            [
                'key' => 'exchange',
                'title' => $this->pick($locale, [
                    'ar' => 'التبادل والمنظومات التقنية',
                    'en' => 'Exchange & Systems',
                    'fr' => 'Échanges & Systèmes',
                ]),
                'items' => [$primary[2], $primary[3], $primary[4], $primary[5]],
            ],
            [
                'key' => 'media',
                'title' => $this->pick($locale, [
                    'ar' => 'الأخبار والأنشطة والأرشيف',
                    'en' => 'News, Calendar & Archive',
                    'fr' => 'Actualités, Calendrier & Archives',
                ]),
                'items' => [
                    $primary[6],
                    $this->item('events', $locale, 'events', [
                        'ar' => 'الرزنامة والمعرض المؤسسي',
                        'en' => 'Media Calendar & Gallery',
                        'fr' => 'Calendrier & Galerie',
                    ]),
                    $primary[8],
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
