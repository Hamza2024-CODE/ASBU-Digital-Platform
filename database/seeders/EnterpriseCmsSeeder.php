<?php

namespace Database\Seeders;

use App\Domain\Media\Models\MediaFolder;
use App\Domain\Navigation\Models\Menu;
use App\Domain\Navigation\Models\MenuItem;
use App\Domain\Pages\Models\Page;
use App\Domain\Pages\Models\PageRevision;
use App\Domain\Settings\Models\Setting;
use App\Domain\Settings\Models\ThemePreset;
use App\Domain\Settings\Models\TranslationEntry;
use App\Domain\Settings\Services\GlobalSettingsService;
use App\Domain\Settings\Services\ThemeService;
use Illuminate\Database\Seeder;

class EnterpriseCmsSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedThemePresets();
        $this->seedGlobalSettings();
        $this->seedMediaFolders();
        $this->seedMenus();
        $this->seedPages();
        $this->seedTranslations();
    }

    private function seedThemePresets(): void
    {
        $officialConfig = ThemeService::officialDefaultConfig();

        ThemePreset::query()->firstOrCreate(
            ['slug' => 'asbu-official-default'],
            [
                'name_ar' => 'الهوية الرسمية لاتحاد إذاعات الدول العربية (ASBU)',
                'name_en' => 'Official ASBU Institutional Identity',
                'name_fr' => 'Identité officielle ASBU',
                'is_official_asbu' => true,
                'is_active' => true,
                'config_json' => $officialConfig,
            ],
        );

        ThemePreset::query()->firstOrCreate(
            ['slug' => 'asbu-broadcast-cyan'],
            [
                'name_ar' => 'قالب البث الرقمي الأزرق والفيروزي',
                'name_en' => 'Broadcast Indigo & Cyan Executive',
                'name_fr' => 'Diffusion Indigo & Cyan',
                'is_official_asbu' => false,
                'is_active' => false,
                'config_json' => array_replace($officialConfig, [
                    'primaryColor' => '#14294A',
                    'secondaryColor' => '#0284C7',
                    'goldColor' => '#D4AF37',
                    'buttonRadius' => 'rounded-full',
                    'cardRadius' => 'rounded-3xl',
                ]),
            ],
        );

        Setting::query()->firstOrCreate(
            ['key' => 'theme.active'],
            [
                'group' => 'theme',
                'value' => json_encode($officialConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'is_public' => true,
                'updated_at' => now(),
            ],
        );
    }

    private function seedGlobalSettings(): void
    {
        $publicGroups = ['site', 'contact', 'branding', 'languages', 'seo', 'social', 'privacy', 'maintenance'];

        foreach (GlobalSettingsService::defaultsByGroup() as $group => $entries) {
            foreach ($entries as $shortKey => $val) {
                $fullKey = "{$group}.{$shortKey}";
                $serialized = is_array($val) || is_bool($val)
                    ? json_encode($val, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                    : (string) $val;

                Setting::query()->firstOrCreate(
                    ['key' => $fullKey],
                    [
                        'group' => $group,
                        'value' => $serialized,
                        'is_public' => in_array($group, $publicGroups, true),
                        'updated_at' => now(),
                    ],
                );
            }
        }
    }

    private function seedMediaFolders(): void
    {
        $folders = [
            ['slug' => 'hero-visuals', 'name' => 'الخلفيات والصور الرئيسية / Hero Visuals', 'color' => '#1B365D'],
            ['slug' => 'brand-assets', 'name' => 'الشعارات والهوية البصرية / Brand Assets', 'color' => '#C4A462'],
            ['slug' => 'partners-logos', 'name' => 'شعارات الشركاء / Partner Logos', 'color' => '#0284C7'],
            ['slug' => 'publications-pdf', 'name' => 'التقارير والوثائق PDF / Publications', 'color' => '#059669'],
            ['slug' => 'gallery-ops', 'name' => 'المعرض المؤسسي / Operations Gallery', 'color' => '#7C3AED'],
        ];

        foreach ($folders as $f) {
            MediaFolder::query()->firstOrCreate(['slug' => $f['slug']], $f);
        }
    }

    private function seedMenus(): void
    {
        $primaryMenu = Menu::query()->firstOrCreate(['location' => 'primary'], ['name' => 'Primary Header Navigation']);

        if ($primaryMenu->items()->count() === 0) {
            $primaryItems = [
                ['key' => 'home', 'path' => '', 'ar' => 'الرئيسية', 'en' => 'Home', 'fr' => 'Accueil'],
                ['key' => 'about', 'path' => 'about', 'ar' => 'عن المركز', 'en' => 'About', 'fr' => 'Le Centre'],
                ['key' => 'news-exchange', 'path' => 'news-exchange', 'ar' => 'التبادل الإخباري', 'en' => 'News Exchange', 'fr' => 'Échange d’Informations'],
                ['key' => 'program-exchange', 'path' => 'program-exchange', 'ar' => 'التبادل البرامجي', 'en' => 'Program Exchange', 'fr' => 'Échange de Programmes'],
                ['key' => 'technical-services', 'path' => 'technical-services', 'ar' => 'المنظومات التقنية', 'en' => 'Technical Systems', 'fr' => 'Systèmes Techniques'],
                ['key' => 'cooperation', 'path' => 'cooperation', 'ar' => 'التعاون والشراكات', 'en' => 'Cooperation', 'fr' => 'Coopération'],
                ['key' => 'news', 'path' => 'news', 'ar' => 'الأخبار والفعاليات', 'en' => 'News & Events', 'fr' => 'Actualités & Événements'],
                ['key' => 'achievements', 'path' => 'achievements', 'ar' => 'الإنجازات', 'en' => 'Achievements', 'fr' => 'Réalisations'],
                ['key' => 'publications', 'path' => 'publications', 'ar' => 'التقارير والمنشورات', 'en' => 'Publications', 'fr' => 'Publications'],
                ['key' => 'contact', 'path' => 'contact', 'ar' => 'اتصل بنا', 'en' => 'Contact', 'fr' => 'Contact'],
            ];

            foreach ($primaryItems as $idx => $itemData) {
                $item = MenuItem::query()->create([
                    'menu_id' => $primaryMenu->id,
                    'route_key' => $itemData['key'],
                    'url_path' => $itemData['path'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
                foreach (['ar', 'en', 'fr'] as $loc) {
                    $item->translations()->create(['locale' => $loc, 'label' => $itemData[$loc]]);
                }
            }
        }

        $footerDefs = [
            'footer_institution' => [
                'name' => 'Footer · Institution',
                'items' => [
                    ['key' => 'home', 'path' => '', 'ar' => 'الرئيسية', 'en' => 'Home', 'fr' => 'Accueil'],
                    ['key' => 'about', 'path' => 'about', 'ar' => 'عن المركز', 'en' => 'About', 'fr' => 'Le Centre'],
                    ['key' => 'achievements', 'path' => 'achievements', 'ar' => 'الإنجازات', 'en' => 'Achievements', 'fr' => 'Réalisations'],
                    ['key' => 'contact', 'path' => 'contact', 'ar' => 'اتصل بنا', 'en' => 'Contact', 'fr' => 'Contact'],
                ],
            ],
            'footer_exchange' => [
                'name' => 'Footer · Exchange & Systems',
                'items' => [
                    ['key' => 'news-exchange', 'path' => 'news-exchange', 'ar' => 'التبادل الإخباري', 'en' => 'News Exchange', 'fr' => 'Échange d’Informations'],
                    ['key' => 'program-exchange', 'path' => 'program-exchange', 'ar' => 'التبادل البرامجي', 'en' => 'Program Exchange', 'fr' => 'Échange de Programmes'],
                    ['key' => 'technical-services', 'path' => 'technical-services', 'ar' => 'المنظومات التقنية', 'en' => 'Technical Systems', 'fr' => 'Systèmes Techniques'],
                    ['key' => 'cooperation', 'path' => 'cooperation', 'ar' => 'التعاون والشراكات', 'en' => 'Cooperation', 'fr' => 'Coopération'],
                ],
            ],
            'footer_media' => [
                'name' => 'Footer · News & Archive',
                'items' => [
                    ['key' => 'news', 'path' => 'news', 'ar' => 'الأخبار والفعاليات', 'en' => 'News & Events', 'fr' => 'Actualités & Événements'],
                    ['key' => 'events', 'path' => 'events', 'ar' => 'الرزنامة والمعرض المؤسسي', 'en' => 'Media Calendar & Gallery', 'fr' => 'Calendrier & Galerie'],
                    ['key' => 'publications', 'path' => 'publications', 'ar' => 'التقارير والمنشورات', 'en' => 'Publications', 'fr' => 'Publications'],
                    ['key' => 'sitemap', 'path' => 'sitemap', 'ar' => 'خريطة الموقع', 'en' => 'Sitemap', 'fr' => 'Plan du site'],
                ],
            ],
        ];

        foreach ($footerDefs as $locKey => $def) {
            $menu = Menu::query()->firstOrCreate(['location' => $locKey], ['name' => $def['name']]);
            if ($menu->items()->count() === 0) {
                foreach ($def['items'] as $idx => $itemData) {
                    $item = MenuItem::query()->create([
                        'menu_id' => $menu->id,
                        'route_key' => $itemData['key'],
                        'url_path' => $itemData['path'],
                        'sort_order' => $idx + 1,
                        'is_active' => true,
                    ]);
                    foreach (['ar', 'en', 'fr'] as $loc) {
                        $item->translations()->create(['locale' => $loc, 'label' => $itemData[$loc]]);
                    }
                }
            }
        }
    }

    private function seedPages(): void
    {
        $corePages = [
            [
                'code' => 'home',
                'section_key' => 'home',
                'is_home' => true,
                'ar' => ['title' => 'الصفحة الرئيسية للمركز', 'slug' => 'home', 'summary' => 'البوابة الرئيسية للمركز العربي لتبادل الأخبار والبرامج'],
                'en' => ['title' => 'ASBU Center Home', 'slug' => 'home', 'summary' => 'Main gateway of the Arab News and Programs Exchange Center'],
                'fr' => ['title' => 'Accueil Centre ASBU', 'slug' => 'accueil', 'summary' => 'Portail principal du Centre Arabe d’Échange'],
                'sections' => [
                    ['id' => 'sec-hero', 'type' => 'hero_banner', 'title_ar' => 'جسر التبادل الإخباري والبرامجي العربي والدولي', 'title_en' => 'Arab & International Broadcast Exchange Bridge', 'title_fr' => 'Pont d’échange audiovisuel arabe et international', 'subtitle_ar' => 'عبر منظومات MENOS وASBU Cloud والفضاء الرقمي 24/7', 'subtitle_en' => 'Powered by MENOS, ASBU Cloud & DTV 24/7', 'subtitle_fr' => 'Propulsé par MENOS, ASBU Cloud et DTV 24/7', 'visible' => true],
                    ['id' => 'sec-kpi', 'type' => 'kpi_grid', 'title_ar' => 'الإنجازات والمؤشرات المؤسسية', 'title_en' => 'Institutional Milestones & KPIs', 'title_fr' => 'Réalisations & Indicateurs', 'subtitle_ar' => 'إحصائيات موثقة ومحدثة عبر لوحة التحكم', 'subtitle_en' => 'Verified operational statistics', 'subtitle_fr' => 'Statistiques opérationnelles vérifiées', 'visible' => true],
                    ['id' => 'sec-exchanges', 'type' => 'exchanges_hub', 'title_ar' => 'منظومة التبادلات العربية عبر الويب', 'title_en' => 'ASBU Exchanges on the WEB', 'title_fr' => 'ASBU Exchanges sur le Web', 'subtitle_ar' => 'بوابة MENOS وDTV الرسمية للتشغيل والتنسيق', 'subtitle_en' => 'Live MENOS & DTV operations portal', 'subtitle_fr' => 'Portail opérationnel MENOS & DTV', 'visible' => true],
                ],
            ],
            [
                'code' => 'about',
                'section_key' => 'about',
                'is_home' => false,
                'ar' => ['title' => 'عن المركز العربي لتبادل الأخبار والبرامج', 'slug' => 'about', 'summary' => 'النشأة والتاريخ منذ 1980 والمقر الرسمي بالجزائر'],
                'en' => ['title' => 'About the Exchange Center', 'slug' => 'about-center', 'summary' => 'History since 1980 and Algiers headquarters'],
                'fr' => ['title' => 'À propos du Centre d’Échange', 'slug' => 'a-propos', 'summary' => 'Histoire depuis 1980 et siège d’Alger'],
                'sections' => [
                    ['id' => 'sec-about-hero', 'type' => 'hero_banner', 'title_ar' => 'عن المركز والانتماء المؤسسي', 'title_en' => 'About the Center & Mandate', 'title_fr' => 'Le Centre & son mandat', 'subtitle_ar' => 'أحد المراكز المتخصصة لاتحاد إذاعات الدول العربية منذ 1980', 'subtitle_en' => 'Specialized Center affiliated with ASBU since 1980', 'subtitle_fr' => 'Centre spécialisé de l’ASBU depuis 1980', 'visible' => true],
                    ['id' => 'sec-about-body', 'type' => 'rich_text', 'title_ar' => 'النشأة والمهام المؤسسية', 'title_en' => 'History & Institutional Mission', 'title_fr' => 'Histoire et mission institutionnelle', 'subtitle_ar' => 'مقر المركز في بوشاوي بالجزائر منذ مارس 1987 لخدمة هيئات البث الأعضاء.', 'subtitle_en' => 'Headquartered in Bouchaoui, Algiers since March 1987 serving ASBU member broadcasters.', 'subtitle_fr' => 'Basé à Bouchaoui (Alger) depuis mars 1987 au service des membres de l’ASBU.', 'visible' => true],
                ],
            ],
            [
                'code' => 'news-exchange',
                'section_key' => 'news-exchange',
                'is_home' => false,
                'ar' => ['title' => 'منظومة التبادل الإخباري', 'slug' => 'news-exchange', 'summary' => 'التبادل الإخباري الإذاعي والتلفزيوني اليومي'],
                'en' => ['title' => 'Radio & TV News Exchange', 'slug' => 'news-exchange', 'summary' => 'Daily Arab & international news exchanges'],
                'fr' => ['title' => 'Échange d’informations', 'slug' => 'echange-informations', 'summary' => 'Échanges quotidiens radio et télévision'],
                'sections' => [
                    ['id' => 'sec-nx-hub', 'type' => 'exchanges_hub', 'title_ar' => 'بوابة التبادلات المباشرة', 'title_en' => 'Live Exchanges Dashboard', 'title_fr' => 'Tableau des échanges', 'subtitle_ar' => 'تطبيقات التبادل الإذاعي والتلفزيوني المباشر', 'subtitle_en' => 'Live Radio & TV operations', 'subtitle_fr' => 'Opérations Radio & TV en direct', 'visible' => true],
                ],
            ],
            [
                'code' => 'program-exchange',
                'section_key' => 'program-exchange',
                'is_home' => false,
                'ar' => ['title' => 'التبادل البرامجي والإنتاج المشترك', 'slug' => 'program-exchange', 'summary' => 'أكثر من 600 برنامج متبادل سنوياً وسهرات عربية'],
                'en' => ['title' => 'Program Exchange & Co-Production', 'slug' => 'program-exchange', 'summary' => '600+ annual programs & joint Arab productions'],
                'fr' => ['title' => 'Échange de programmes', 'slug' => 'echange-programmes', 'summary' => 'Plus de 600 programmes échangés par an'],
                'sections' => [],
            ],
            [
                'code' => 'technical-services',
                'section_key' => 'technical-services',
                'is_home' => false,
                'ar' => ['title' => 'الخدمات والمنظومات التقنية', 'slug' => 'technical-services', 'summary' => 'شبكة MENOS وASBU Cloud و6 قنوات DVB-S2'],
                'en' => ['title' => 'Engineering & Technical Systems', 'slug' => 'technical-services', 'summary' => 'MENOS, ASBU Cloud & 6 DVB-S2 channels'],
                'fr' => ['title' => 'Systèmes & services techniques', 'slug' => 'services-techniques', 'summary' => 'MENOS, ASBU Cloud & 6 canaux DVB-S2'],
                'sections' => [],
            ],
        ];

        foreach ($corePages as $idx => $pData) {
            $page = Page::query()->firstOrCreate(
                ['code' => $pData['code']],
                [
                    'section_key' => $pData['section_key'],
                    'status' => Page::STATUS_PUBLISHED,
                    'template_key' => 'default',
                    'is_published' => true,
                    'is_home' => $pData['is_home'],
                    'sort_order' => $idx + 1,
                    'published_at' => now(),
                ],
            );

            foreach (['ar', 'en', 'fr'] as $loc) {
                if ($page->translations()->where('locale', $loc)->doesntExist()) {
                    $tr = $page->translations()->create([
                        'locale' => $loc,
                        'title' => $pData[$loc]['title'],
                        'slug' => $pData[$loc]['slug'],
                        'summary' => $pData[$loc]['summary'],
                        'content_html' => '<p>'.e($pData[$loc]['summary']).'</p>',
                        'sections_json' => $pData['sections'],
                    ]);

                    PageRevision::query()->create([
                        'page_id' => $page->id,
                        'locale' => $loc,
                        'version_number' => 1,
                        'title' => $tr->title,
                        'slug' => $tr->slug,
                        'summary' => $tr->summary,
                        'content_html' => $tr->content_html,
                        'sections_json' => $tr->sections_json,
                        'status' => Page::STATUS_PUBLISHED,
                        'note' => 'Initial institutional baseline',
                        'created_at' => now(),
                    ]);
                }
            }
        }
    }

    private function seedTranslations(): void
    {
        $entries = [
            ['group' => 'ui', 'key' => 'heroBadge', 'value_ar' => 'مركز التبادل الرسمي · الجزائر', 'value_en' => 'Official Exchange Hub · Algiers', 'value_fr' => 'Centre officiel · Alger'],
            ['group' => 'footer', 'key' => 'affiliationNotice', 'value_ar' => 'تابع لاتحاد إذاعات الدول العربية (ASBU)', 'value_en' => 'Affiliated with Arab States Broadcasting Union (ASBU)', 'value_fr' => 'Affilié à l’Union de Radiodiffusion des États Arabes (ASBU)'],
        ];

        foreach ($entries as $entry) {
            TranslationEntry::query()->firstOrCreate(
                ['group' => $entry['group'], 'key' => $entry['key']],
                [...$entry, 'status' => 'published'],
            );
        }
    }
}
