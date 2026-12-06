<?php

namespace Database\Seeders;

use App\Domain\Cooperation\Models\CooperationAgreement;
use App\Domain\Cooperation\Models\Partner;
use App\Domain\Editorial\Models\ArticleRevision;
use App\Domain\Editorial\Models\EditorialWorkflow;
use App\Domain\Events\Models\Event;
use App\Domain\Indicators\Models\Indicator;
use App\Domain\Indicators\Models\IndicatorSnapshot;
use App\Domain\Innovation\Models\InnovationProject;
use App\Domain\Media\Models\Media;
use App\Domain\Media\Models\MediaCollection;
use App\Domain\News\Models\Article;
use App\Domain\News\Models\Category;
use App\Domain\News\Models\Tag;
use App\Domain\Pages\Models\Page;
use App\Domain\Publications\Models\Publication;
use App\Domain\Settings\Models\Setting;
use App\Domain\Showcase\Services\InstitutionalShowcaseService;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AsbuInstitutionalSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@asbucenter.local')->first()
            ?? User::query()->firstOrFail();
        $showcase = app(InstitutionalShowcaseService::class);

        $mediaMap = $this->seedClearedBrandMedia($admin);
        $this->seedCategoriesAndTags();
        $this->seedArticles($admin, $mediaMap, $showcase);
        $this->seedPartners($showcase);
        $this->seedIndicators($admin, $showcase);
        $this->seedInnovation($showcase);
        $this->seedEvents($showcase);
        $this->seedPublications($showcase);
        $this->seedPagesAndSettings();
    }

    /**
     * @return array{ar: Media, en: Media, emblem: Media}
     */
    private function seedClearedBrandMedia(User $admin): array
    {
        $assets = [
            'hero-hub' => [
                'uuid' => '00000000-0000-4000-8000-000000000011',
                'path' => 'images/editorial/hero-broadcast-hub.webp',
                'filename' => 'hero-broadcast-hub.webp',
                'w' => 1440,
                'h' => 810,
                'size' => 120000,
                'ar' => ['title' => 'غرفة التحكم والتنسيق الإخباري والربط الرقمي', 'caption' => 'بيئة التنسيق الإخباري والربط الرقمي على مدار الساعة.'],
                'en' => ['title' => 'Newsroom Control & Global Coordination Hub', 'caption' => '24/7 broadcast newsroom and coordination operations.'],
                'fr' => ['title' => 'Salle de contrôle et coordination numérique mondiale', 'caption' => 'Coordination éditoriale et diffusion numérique 24/7.'],
            ],
            'tech-menos' => [
                'uuid' => '00000000-0000-4000-8000-000000000012',
                'path' => 'images/editorial/tech-menos-cloud.webp',
                'filename' => 'tech-menos-cloud.webp',
                'w' => 1440,
                'h' => 810,
                'size' => 93000,
                'ar' => ['title' => 'البنية الساتلية ومحطات التبادل السحابي (MENOS & ASBU Cloud)', 'caption' => 'منظومات التبادل الساتلي والسحابي لدى المركز.'],
                'en' => ['title' => 'Satellite Uplink & ASBU Cloud Infrastructure', 'caption' => 'Satellite and cloud broadcast exchange infrastructure.'],
                'fr' => ['title' => 'Infrastructure satellitaire et ASBU Cloud', 'caption' => 'Réseau satellitaire MENOS et plateforme ASBU Cloud.'],
            ],
            'coop-summit' => [
                'uuid' => '00000000-0000-4000-8000-000000000013',
                'path' => 'images/editorial/cooperation-summit.webp',
                'filename' => 'cooperation-summit.webp',
                'w' => 1440,
                'h' => 810,
                'size' => 94000,
                'ar' => ['title' => 'اجتماعات ومنتديات التعاون الإعلامي العربي والدولي', 'caption' => 'فضاء الشراكات واللقاءات المهنية مع الاتحادات الدولية.'],
                'en' => ['title' => 'Arab & International Broadcasting Union Summits', 'caption' => 'International partnership forums and union summits.'],
                'fr' => ['title' => 'Sommets des unions audiovisuelles partenaires', 'caption' => 'Forums et réunions de coopération internationale.'],
            ],
            'studio' => [
                'uuid' => '00000000-0000-4000-8000-000000000014',
                'path' => 'images/editorial/program-studio.webp',
                'filename' => 'program-studio.webp',
                'w' => 1440,
                'h' => 810,
                'size' => 76000,
                'ar' => ['title' => 'أستوديوهات الإنتاج التلفزيوني والإذاعي والتبادل البرامجي', 'caption' => 'التعاون الإنتاجي وتطوير المشاريع البرامجية المشتركة.'],
                'en' => ['title' => 'Television & Radio Production Studio', 'caption' => 'Program exchange and co-production studio infrastructure.'],
                'fr' => ['title' => 'Studio de production et coproduction TV et radio', 'caption' => 'Infrastructure de production et d’échange de programmes.'],
            ],
            'ar' => [
                'uuid' => '00000000-0000-4000-8000-000000000001',
                'path' => 'images/brand/asbu-logo-ar.png',
                'filename' => 'asbu-logo-ar.png',
                'w' => 445,
                'h' => 154,
                'size' => 102030,
                'hero-hub' => [
                    'uuid' => '00000000-0000-4000-8000-000000000011',
                    'path' => 'images/editorial/hero-broadcast-hub.webp',
                    'filename' => 'hero-broadcast-hub.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 120000,
                    'ar' => ['title' => 'غرفة التحكم والتنسيق الإخباري والربط الرقمي', 'caption' => 'بيئة التنسيق الإخباري والربط الرقمي على مدار الساعة.'],
                    'en' => ['title' => 'Newsroom Control & Global Coordination Hub', 'caption' => '24/7 broadcast newsroom and coordination operations.'],
                    'fr' => ['title' => 'Salle de contrôle et coordination numérique mondiale', 'caption' => 'Coordination éditoriale et diffusion numérique 24/7.'],
                ],
                'tech-menos' => [
                    'uuid' => '00000000-0000-4000-8000-000000000012',
                    'path' => 'images/editorial/tech-menos-cloud.webp',
                    'filename' => 'tech-menos-cloud.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 93000,
                    'ar' => ['title' => 'البنية الساتلية ومحطات التبادل السحابي (MENOS & ASBU Cloud)', 'caption' => 'منظومات التبادل الساتلي والسحابي لدى المركز.'],
                    'en' => ['title' => 'Satellite Uplink & ASBU Cloud Infrastructure', 'caption' => 'Satellite and cloud broadcast exchange infrastructure.'],
                    'fr' => ['title' => 'Infrastructure satellitaire et ASBU Cloud', 'caption' => 'Réseau satellitaire MENOS et plateforme ASBU Cloud.'],
                ],
                'coop-summit' => [
                    'uuid' => '00000000-0000-4000-8000-000000000013',
                    'path' => 'images/editorial/cooperation-summit.webp',
                    'filename' => 'cooperation-summit.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 94000,
                    'ar' => ['title' => 'اجتماعات ومنتديات التعاون الإعلامي العربي والدولي', 'caption' => 'فضاء الشراكات واللقاءات المهنية مع الاتحادات الدولية.'],
                    'en' => ['title' => 'Arab & International Broadcasting Union Summits', 'caption' => 'International partnership forums and union summits.'],
                    'fr' => ['title' => 'Sommets des unions audiovisuelles partenaires', 'caption' => 'Forums et réunions de coopération internationale.'],
                ],
                'studio' => [
                    'uuid' => '00000000-0000-4000-8000-000000000014',
                    'path' => 'images/editorial/program-studio.webp',
                    'filename' => 'program-studio.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 76000,
                    'ar' => ['title' => 'أستوديوهات الإنتاج التلفزيوني والإذاعي والتبادل البرامجي', 'caption' => 'التعاون الإنتاجي وتطوير المشاريع البرامجية المشتركة.'],
                    'en' => ['title' => 'Television & Radio Production Studio', 'caption' => 'Program exchange and co-production studio infrastructure.'],
                    'fr' => ['title' => 'Studio de production et coproduction TV et radio', 'caption' => 'Infrastructure de production et d’échange de programmes.'],
                ],
                'hero-hub' => [
                    'uuid' => '00000000-0000-4000-8000-000000000011',
                    'path' => 'images/editorial/hero-broadcast-hub.webp',
                    'filename' => 'hero-broadcast-hub.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 120000,
                    'ar' => ['title' => 'غرفة التحكم والتنسيق الإخباري والربط الرقمي', 'caption' => 'بيئة التنسيق الإخباري والربط الرقمي على مدار الساعة.'],
                    'en' => ['title' => 'Newsroom Control & Global Coordination Hub', 'caption' => '24/7 broadcast newsroom and coordination operations.'],
                    'fr' => ['title' => 'Salle de contrôle et coordination numérique mondiale', 'caption' => 'Coordination éditoriale et diffusion numérique 24/7.'],
                ],
                'tech-menos' => [
                    'uuid' => '00000000-0000-4000-8000-000000000012',
                    'path' => 'images/editorial/tech-menos-cloud.webp',
                    'filename' => 'tech-menos-cloud.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 93000,
                    'ar' => ['title' => 'البنية الساتلية ومحطات التبادل السحابي (MENOS & ASBU Cloud)', 'caption' => 'منظومات التبادل الساتلي والسحابي لدى المركز.'],
                    'en' => ['title' => 'Satellite Uplink & ASBU Cloud Infrastructure', 'caption' => 'Satellite and cloud broadcast exchange infrastructure.'],
                    'fr' => ['title' => 'Infrastructure satellitaire et ASBU Cloud', 'caption' => 'Réseau satellitaire MENOS et plateforme ASBU Cloud.'],
                ],
                'coop-summit' => [
                    'uuid' => '00000000-0000-4000-8000-000000000013',
                    'path' => 'images/editorial/cooperation-summit.webp',
                    'filename' => 'cooperation-summit.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 94000,
                    'ar' => ['title' => 'اجتماعات ومنتديات التعاون الإعلامي العربي والدولي', 'caption' => 'فضاء الشراكات واللقاءات المهنية مع الاتحادات الدولية.'],
                    'en' => ['title' => 'Arab & International Broadcasting Union Summits', 'caption' => 'International partnership forums and union summits.'],
                    'fr' => ['title' => 'Sommets des unions audiovisuelles partenaires', 'caption' => 'Forums et réunions de coopération internationale.'],
                ],
                'studio' => [
                    'uuid' => '00000000-0000-4000-8000-000000000014',
                    'path' => 'images/editorial/program-studio.webp',
                    'filename' => 'program-studio.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 76000,
                    'ar' => ['title' => 'أستوديوهات الإنتاج التلفزيوني والإذاعي والتبادل البرامجي', 'caption' => 'التعاون الإنتاجي وتطوير المشاريع البرامجية المشتركة.'],
                    'en' => ['title' => 'Television & Radio Production Studio', 'caption' => 'Program exchange and co-production studio infrastructure.'],
                    'fr' => ['title' => 'Studio de production et coproduction TV et radio', 'caption' => 'Infrastructure de production et d’échange de programmes.'],
                ],
                'ar' => ['title' => 'الهوية الرسمية للمركز العربي لتبادل الأخبار والبرامج (العربية)', 'caption' => 'مادة مصرح بنشرها — الهوية المؤسسية المعتمدة.'],
                'en' => ['title' => 'Official ASBU Center Identity Banner (Arabic)', 'caption' => 'Cleared institutional asset — Official ASBU Center identity.'],
                'fr' => ['title' => 'Identité officielle du Centre ASBU (Arabe)', 'caption' => 'Élément institutionnel autorisé — Identité officielle du Centre ASBU.'],
            ],
            'en' => [
                'uuid' => '00000000-0000-4000-8000-000000000002',
                'path' => 'images/brand/asbu-logo-en.png',
                'filename' => 'asbu-logo-en.png',
                'w' => 836,
                'h' => 288,
                'size' => 269578,
                'hero-hub' => [
                    'uuid' => '00000000-0000-4000-8000-000000000011',
                    'path' => 'images/editorial/hero-broadcast-hub.webp',
                    'filename' => 'hero-broadcast-hub.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 120000,
                    'ar' => ['title' => 'غرفة التحكم والتنسيق الإخباري والربط الرقمي', 'caption' => 'بيئة التنسيق الإخباري والربط الرقمي على مدار الساعة.'],
                    'en' => ['title' => 'Newsroom Control & Global Coordination Hub', 'caption' => '24/7 broadcast newsroom and coordination operations.'],
                    'fr' => ['title' => 'Salle de contrôle et coordination numérique mondiale', 'caption' => 'Coordination éditoriale et diffusion numérique 24/7.'],
                ],
                'tech-menos' => [
                    'uuid' => '00000000-0000-4000-8000-000000000012',
                    'path' => 'images/editorial/tech-menos-cloud.webp',
                    'filename' => 'tech-menos-cloud.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 93000,
                    'ar' => ['title' => 'البنية الساتلية ومحطات التبادل السحابي (MENOS & ASBU Cloud)', 'caption' => 'منظومات التبادل الساتلي والسحابي لدى المركز.'],
                    'en' => ['title' => 'Satellite Uplink & ASBU Cloud Infrastructure', 'caption' => 'Satellite and cloud broadcast exchange infrastructure.'],
                    'fr' => ['title' => 'Infrastructure satellitaire et ASBU Cloud', 'caption' => 'Réseau satellitaire MENOS et plateforme ASBU Cloud.'],
                ],
                'coop-summit' => [
                    'uuid' => '00000000-0000-4000-8000-000000000013',
                    'path' => 'images/editorial/cooperation-summit.webp',
                    'filename' => 'cooperation-summit.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 94000,
                    'ar' => ['title' => 'اجتماعات ومنتديات التعاون الإعلامي العربي والدولي', 'caption' => 'فضاء الشراكات واللقاءات المهنية مع الاتحادات الدولية.'],
                    'en' => ['title' => 'Arab & International Broadcasting Union Summits', 'caption' => 'International partnership forums and union summits.'],
                    'fr' => ['title' => 'Sommets des unions audiovisuelles partenaires', 'caption' => 'Forums et réunions de coopération internationale.'],
                ],
                'studio' => [
                    'uuid' => '00000000-0000-4000-8000-000000000014',
                    'path' => 'images/editorial/program-studio.webp',
                    'filename' => 'program-studio.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 76000,
                    'ar' => ['title' => 'أستوديوهات الإنتاج التلفزيوني والإذاعي والتبادل البرامجي', 'caption' => 'التعاون الإنتاجي وتطوير المشاريع البرامجية المشتركة.'],
                    'en' => ['title' => 'Television & Radio Production Studio', 'caption' => 'Program exchange and co-production studio infrastructure.'],
                    'fr' => ['title' => 'Studio de production et coproduction TV et radio', 'caption' => 'Infrastructure de production et d’échange de programmes.'],
                ],
                'hero-hub' => [
                    'uuid' => '00000000-0000-4000-8000-000000000011',
                    'path' => 'images/editorial/hero-broadcast-hub.webp',
                    'filename' => 'hero-broadcast-hub.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 120000,
                    'ar' => ['title' => 'غرفة التحكم والتنسيق الإخباري والربط الرقمي', 'caption' => 'بيئة التنسيق الإخباري والربط الرقمي على مدار الساعة.'],
                    'en' => ['title' => 'Newsroom Control & Global Coordination Hub', 'caption' => '24/7 broadcast newsroom and coordination operations.'],
                    'fr' => ['title' => 'Salle de contrôle et coordination numérique mondiale', 'caption' => 'Coordination éditoriale et diffusion numérique 24/7.'],
                ],
                'tech-menos' => [
                    'uuid' => '00000000-0000-4000-8000-000000000012',
                    'path' => 'images/editorial/tech-menos-cloud.webp',
                    'filename' => 'tech-menos-cloud.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 93000,
                    'ar' => ['title' => 'البنية الساتلية ومحطات التبادل السحابي (MENOS & ASBU Cloud)', 'caption' => 'منظومات التبادل الساتلي والسحابي لدى المركز.'],
                    'en' => ['title' => 'Satellite Uplink & ASBU Cloud Infrastructure', 'caption' => 'Satellite and cloud broadcast exchange infrastructure.'],
                    'fr' => ['title' => 'Infrastructure satellitaire et ASBU Cloud', 'caption' => 'Réseau satellitaire MENOS et plateforme ASBU Cloud.'],
                ],
                'coop-summit' => [
                    'uuid' => '00000000-0000-4000-8000-000000000013',
                    'path' => 'images/editorial/cooperation-summit.webp',
                    'filename' => 'cooperation-summit.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 94000,
                    'ar' => ['title' => 'اجتماعات ومنتديات التعاون الإعلامي العربي والدولي', 'caption' => 'فضاء الشراكات واللقاءات المهنية مع الاتحادات الدولية.'],
                    'en' => ['title' => 'Arab & International Broadcasting Union Summits', 'caption' => 'International partnership forums and union summits.'],
                    'fr' => ['title' => 'Sommets des unions audiovisuelles partenaires', 'caption' => 'Forums et réunions de coopération internationale.'],
                ],
                'studio' => [
                    'uuid' => '00000000-0000-4000-8000-000000000014',
                    'path' => 'images/editorial/program-studio.webp',
                    'filename' => 'program-studio.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 76000,
                    'ar' => ['title' => 'أستوديوهات الإنتاج التلفزيوني والإذاعي والتبادل البرامجي', 'caption' => 'التعاون الإنتاجي وتطوير المشاريع البرامجية المشتركة.'],
                    'en' => ['title' => 'Television & Radio Production Studio', 'caption' => 'Program exchange and co-production studio infrastructure.'],
                    'fr' => ['title' => 'Studio de production et coproduction TV et radio', 'caption' => 'Infrastructure de production et d’échange de programmes.'],
                ],
                'ar' => ['title' => 'الهوية الرسمية للمركز العربي لتبادل الأخبار والبرامج (الإنجليزية)', 'caption' => 'مادة مصرح بنشرها — النسخة المعتمدة باللغة الإنجليزية.'],
                'en' => ['title' => 'Official ASBU Center Identity Banner (English)', 'caption' => 'Cleared institutional asset — Official English banner.'],
                'fr' => ['title' => 'Identité officielle du Centre ASBU (Anglais)', 'caption' => 'Élément institutionnel autorisé — Version anglaise officielle.'],
            ],
            'emblem' => [
                'uuid' => '00000000-0000-4000-8000-000000000003',
                'path' => 'images/brand/asbu-emblem.png',
                'filename' => 'asbu-emblem.png',
                'w' => 128,
                'h' => 128,
                'size' => 28000,
                'hero-hub' => [
                    'uuid' => '00000000-0000-4000-8000-000000000011',
                    'path' => 'images/editorial/hero-broadcast-hub.webp',
                    'filename' => 'hero-broadcast-hub.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 120000,
                    'ar' => ['title' => 'غرفة التحكم والتنسيق الإخباري والربط الرقمي', 'caption' => 'بيئة التنسيق الإخباري والربط الرقمي على مدار الساعة.'],
                    'en' => ['title' => 'Newsroom Control & Global Coordination Hub', 'caption' => '24/7 broadcast newsroom and coordination operations.'],
                    'fr' => ['title' => 'Salle de contrôle et coordination numérique mondiale', 'caption' => 'Coordination éditoriale et diffusion numérique 24/7.'],
                ],
                'tech-menos' => [
                    'uuid' => '00000000-0000-4000-8000-000000000012',
                    'path' => 'images/editorial/tech-menos-cloud.webp',
                    'filename' => 'tech-menos-cloud.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 93000,
                    'ar' => ['title' => 'البنية الساتلية ومحطات التبادل السحابي (MENOS & ASBU Cloud)', 'caption' => 'منظومات التبادل الساتلي والسحابي لدى المركز.'],
                    'en' => ['title' => 'Satellite Uplink & ASBU Cloud Infrastructure', 'caption' => 'Satellite and cloud broadcast exchange infrastructure.'],
                    'fr' => ['title' => 'Infrastructure satellitaire et ASBU Cloud', 'caption' => 'Réseau satellitaire MENOS et plateforme ASBU Cloud.'],
                ],
                'coop-summit' => [
                    'uuid' => '00000000-0000-4000-8000-000000000013',
                    'path' => 'images/editorial/cooperation-summit.webp',
                    'filename' => 'cooperation-summit.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 94000,
                    'ar' => ['title' => 'اجتماعات ومنتديات التعاون الإعلامي العربي والدولي', 'caption' => 'فضاء الشراكات واللقاءات المهنية مع الاتحادات الدولية.'],
                    'en' => ['title' => 'Arab & International Broadcasting Union Summits', 'caption' => 'International partnership forums and union summits.'],
                    'fr' => ['title' => 'Sommets des unions audiovisuelles partenaires', 'caption' => 'Forums et réunions de coopération internationale.'],
                ],
                'studio' => [
                    'uuid' => '00000000-0000-4000-8000-000000000014',
                    'path' => 'images/editorial/program-studio.webp',
                    'filename' => 'program-studio.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 76000,
                    'ar' => ['title' => 'أستوديوهات الإنتاج التلفزيوني والإذاعي والتبادل البرامجي', 'caption' => 'التعاون الإنتاجي وتطوير المشاريع البرامجية المشتركة.'],
                    'en' => ['title' => 'Television & Radio Production Studio', 'caption' => 'Program exchange and co-production studio infrastructure.'],
                    'fr' => ['title' => 'Studio de production et coproduction TV et radio', 'caption' => 'Infrastructure de production et d’échange de programmes.'],
                ],
                'hero-hub' => [
                    'uuid' => '00000000-0000-4000-8000-000000000011',
                    'path' => 'images/editorial/hero-broadcast-hub.webp',
                    'filename' => 'hero-broadcast-hub.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 120000,
                    'ar' => ['title' => 'غرفة التحكم والتنسيق الإخباري والربط الرقمي', 'caption' => 'بيئة التنسيق الإخباري والربط الرقمي على مدار الساعة.'],
                    'en' => ['title' => 'Newsroom Control & Global Coordination Hub', 'caption' => '24/7 broadcast newsroom and coordination operations.'],
                    'fr' => ['title' => 'Salle de contrôle et coordination numérique mondiale', 'caption' => 'Coordination éditoriale et diffusion numérique 24/7.'],
                ],
                'tech-menos' => [
                    'uuid' => '00000000-0000-4000-8000-000000000012',
                    'path' => 'images/editorial/tech-menos-cloud.webp',
                    'filename' => 'tech-menos-cloud.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 93000,
                    'ar' => ['title' => 'البنية الساتلية ومحطات التبادل السحابي (MENOS & ASBU Cloud)', 'caption' => 'منظومات التبادل الساتلي والسحابي لدى المركز.'],
                    'en' => ['title' => 'Satellite Uplink & ASBU Cloud Infrastructure', 'caption' => 'Satellite and cloud broadcast exchange infrastructure.'],
                    'fr' => ['title' => 'Infrastructure satellitaire et ASBU Cloud', 'caption' => 'Réseau satellitaire MENOS et plateforme ASBU Cloud.'],
                ],
                'coop-summit' => [
                    'uuid' => '00000000-0000-4000-8000-000000000013',
                    'path' => 'images/editorial/cooperation-summit.webp',
                    'filename' => 'cooperation-summit.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 94000,
                    'ar' => ['title' => 'اجتماعات ومنتديات التعاون الإعلامي العربي والدولي', 'caption' => 'فضاء الشراكات واللقاءات المهنية مع الاتحادات الدولية.'],
                    'en' => ['title' => 'Arab & International Broadcasting Union Summits', 'caption' => 'International partnership forums and union summits.'],
                    'fr' => ['title' => 'Sommets des unions audiovisuelles partenaires', 'caption' => 'Forums et réunions de coopération internationale.'],
                ],
                'studio' => [
                    'uuid' => '00000000-0000-4000-8000-000000000014',
                    'path' => 'images/editorial/program-studio.webp',
                    'filename' => 'program-studio.webp',
                    'w' => 1440,
                    'h' => 810,
                    'size' => 76000,
                    'ar' => ['title' => 'أستوديوهات الإنتاج التلفزيوني والإذاعي والتبادل البرامجي', 'caption' => 'التعاون الإنتاجي وتطوير المشاريع البرامجية المشتركة.'],
                    'en' => ['title' => 'Television & Radio Production Studio', 'caption' => 'Program exchange and co-production studio infrastructure.'],
                    'fr' => ['title' => 'Studio de production et coproduction TV et radio', 'caption' => 'Infrastructure de production et d’échange de programmes.'],
                ],
                'ar' => ['title' => 'الشعار الدائري المعتمد لاتحاد إذاعات الدول العربية', 'caption' => 'مادة مصرح بنشرها — رمز الانتماء المؤسسي لجامعة الدول العربية واتحاد إذاعات الدول العربية.'],
                'en' => ['title' => 'Official Arab States Broadcasting Union Emblem', 'caption' => 'Cleared institutional asset — Official ASBU emblem.'],
                'fr' => ['title' => 'Emblème officiel de l’Union de Radiodiffusion des États Arabes', 'caption' => 'Élément institutionnel autorisé — Emblème officiel de l’ASBU.'],
            ],
        ];

        $models = [];
        foreach ($assets as $key => $item) {
            $media = Media::query()->updateOrCreate(
                ['uuid' => $item['uuid']],
                [
                    'uploader_id' => $admin->id,
                    'disk' => 'direct_public',
                    'visibility' => 'public',
                    'media_type' => 'image',
                    'rights_status' => Media::RIGHTS_CLEARED_PUBLIC,
                    'rights_holder' => 'ASBU Center',
                    'public_clearance_confirmed' => true,
                    'cleared_by' => $admin->id,
                    'cleared_at' => now(),
                    'original_filename' => $item['filename'],
                    'storage_path' => $item['path'],
                    'mime_type' => str_ends_with($item['filename'], '.webp') ? 'image/webp' : 'image/png',
                    'extension' => str_ends_with($item['filename'], '.webp') ? 'webp' : 'png',
                    'size_bytes' => $item['size'],
                    'width' => $item['w'],
                    'height' => $item['h'],
                    'sha256_hash' => hash('sha256', $item['path']),
                ],
            );

            foreach (['ar', 'en', 'fr'] as $locale) {
                $media->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'title' => $item[$locale]['title'],
                        'alt_text' => $item[$locale]['title'],
                        'caption' => $item[$locale]['caption'],
                        'credit' => 'ASBU',
                    ],
                );
            }

            $models[$key] = $media;
        }

        $gallery = MediaCollection::query()->updateOrCreate(
            ['slug' => 'institutional-identity-gallery'],
            ['collection_type' => 'photo_gallery', 'is_public' => true],
        );

        $gallery->items()->sync([
            $models['hero-hub']->id => ['sort_order' => 1],
            $models['tech-menos']->id => ['sort_order' => 2],
            $models['coop-summit']->id => ['sort_order' => 3],
            $models['studio']->id => ['sort_order' => 4],
        ]);

        return $models;
    }

    private function seedCategoriesAndTags(): void
    {
        $categories = [
            ['code' => 'center-news', 'sort' => 1, 'ar' => 'أخبار المركز', 'en' => 'Center News', 'fr' => 'Actualités du Centre'],
            ['code' => 'technical-developments', 'sort' => 2, 'ar' => 'التطورات التقنية', 'en' => 'Technical Developments', 'fr' => 'Développements techniques'],
            ['code' => 'activities', 'sort' => 3, 'ar' => 'التعاون والأنشطة', 'en' => 'Cooperation & Activities', 'fr' => 'Coopération & Activités'],
            ['code' => 'official-announcements', 'sort' => 4, 'ar' => 'البيانات الرسمية', 'en' => 'Official Announcements', 'fr' => 'Communiqués officiels'],
        ];

        foreach ($categories as $cat) {
            $model = Category::query()->updateOrCreate(
                ['code' => $cat['code']],
                ['type' => 'news', 'sort_order' => $cat['sort'], 'is_active' => true],
            );

            foreach (['ar', 'en', 'fr'] as $locale) {
                $model->translations()->updateOrCreate(
                    ['locale' => $locale],
                    ['name' => $cat[$locale], 'slug' => "{$cat['code']}"],
                );
            }
        }

        foreach (['ASBU', 'MENOS', 'ASBU Cloud', 'DTV', 'EBU', 'ABU', 'AUB', 'Engineering', 'Algiers'] as $tagName) {
            $code = Str::slug($tagName);
            $tag = Tag::query()->updateOrCreate(['code' => $code]);
            foreach (['ar', 'en', 'fr'] as $locale) {
                $tag->translations()->updateOrCreate(
                    ['locale' => $locale],
                    ['name' => $tagName, 'slug' => $code],
                );
            }
        }
    }

    /**
     * @param  array<string, Media>  $mediaMap
     */
    private function seedArticles(User $admin, array $mediaMap, InstitutionalShowcaseService $showcase): void
    {
        $arArticles = $showcase->articles('ar');
        $enArticles = $showcase->articles('en');
        $frArticles = $showcase->articles('fr');
        $mediaKeys = ['hero-hub', 'tech-menos', 'coop-summit'];

        foreach ($arArticles as $idx => $ar) {
            $en = $enArticles[$idx];
            $fr = $frArticles[$idx];
            $category = Category::query()->where('code', $ar['categoryKey'])->first();
            $featuredMedia = $mediaMap[$mediaKeys[$idx] ?? 'hero-hub'] ?? $mediaMap['emblem'];

            $article = Article::query()->updateOrCreate(
                ['uuid' => sprintf('10000000-0000-4000-8000-%012d', $ar['id'])],
                [
                    'category_id' => $category?->id,
                    'author_id' => $admin->id,
                    'reviewer_id' => $admin->id,
                    'approver_id' => $admin->id,
                    'featured_media_id' => $featuredMedia->id,
                    'status' => Article::STATUS_PUBLISHED,
                    'content_scope' => 'institutional_news',
                    'is_featured' => $ar['isFeatured'],
                    'is_breaking' => false,
                    'public_clearance_confirmed' => true,
                    'reading_time_minutes' => $ar['readingMinutes'],
                    'published_at' => $ar['publishedAt'].' 10:00:00',
                ],
            );

            foreach (['ar' => $ar, 'en' => $en, 'fr' => $fr] as $locale => $data) {
                $html = collect($data['body'])->map(fn (string $p) => "<p>{$p}</p>")->implode("\n");
                $plain = implode(' ', $data['body']);

                $article->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'title' => $data['title'],
                        'slug' => $data['slug'],
                        'excerpt' => $data['excerpt'],
                        'content_html' => $html,
                        'body_plain' => $plain,
                        'translation_status' => 'verified',
                    ],
                );

                ArticleRevision::query()->firstOrCreate(
                    ['article_id' => $article->id, 'locale' => $locale, 'version_number' => 1],
                    [
                        'title' => $data['title'],
                        'content_html' => $html,
                        'created_by' => $admin->id,
                        'created_at' => now(),
                    ],
                );
            }

            $tagIds = Tag::query()
                ->whereIn('code', array_map(fn (string $t) => Str::slug($t), $ar['tags']))
                ->pluck('id')
                ->all();
            $article->tags()->sync($tagIds);

            if ($article->workflows()->count() === 0) {
                EditorialWorkflow::query()->create([
                    'article_id' => $article->id,
                    'from_status' => Article::STATUS_APPROVED,
                    'to_status' => Article::STATUS_PUBLISHED,
                    'actor_id' => $admin->id,
                    'note' => 'Initial institutional prototype article published with public rights clearance.',
                    'created_at' => now(),
                ]);
            }
        }
    }

    private function seedPartners(InstitutionalShowcaseService $showcase): void
    {
        $arNodes = $showcase->cooperationNodes('ar');
        $enNodes = $showcase->cooperationNodes('en');
        $frNodes = $showcase->cooperationNodes('fr');

        foreach ($arNodes as $idx => $ar) {
            $en = $enNodes[$idx];
            $fr = $frNodes[$idx];

            $partner = Partner::query()->updateOrCreate(
                ['code' => $ar['id']],
                [
                    'partner_type' => $ar['region'] === 'arab' ? 'arab_member' : 'international_union',
                    'region' => $ar['region'],
                    'map_x' => $ar['x'],
                    'map_y' => $ar['y'],
                    'is_headquarters' => $ar['isHeadquarters'],
                    'is_featured_on_map' => true,
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ],
            );

            foreach (['ar' => $ar, 'en' => $en, 'fr' => $fr] as $locale => $data) {
                $partner->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'name' => $data['name'],
                        'role_label' => $data['role'],
                        'description' => $data['details'],
                    ],
                );
            }

            if ($partner->code === 'ebu-europe' && $partner->agreements()->count() === 0) {
                $agreement = CooperationAgreement::query()->create([
                    'partner_id' => $partner->id,
                    'status' => 'active',
                ]);
                $agreement->translations()->createMany([
                    ['locale' => 'ar', 'title' => 'التنسيق المهني والتبادل بين الاتحادات', 'summary' => 'تعاون مهني وتقني ضمن شبكة الاتحادات الإعلامية الدولية.'],
                    ['locale' => 'en', 'title' => 'Inter-Union Professional Coordination', 'summary' => 'Professional and engineering coordination among sister broadcasting unions.'],
                    ['locale' => 'fr', 'title' => 'Coordination professionnelle inter-unions', 'summary' => 'Coordination professionnelle et technique entre unions de radiodiffusion.'],
                ]);
            }
        }
    }

    private function seedIndicators(User $admin, InstitutionalShowcaseService $showcase): void
    {
        $arKpis = $showcase->indicators('ar');
        $enKpis = $showcase->indicators('en');
        $frKpis = $showcase->indicators('fr');

        foreach ($arKpis as $idx => $ar) {
            $en = $enKpis[$idx];
            $fr = $frKpis[$idx];

            $indicator = Indicator::query()->updateOrCreate(
                ['code' => $ar['code']],
                [
                    'category' => $ar['isSample'] ? 'exchange_volume' : 'institutional',
                    'display_value' => $ar['value'],
                    'is_verified' => ! $ar['isSample'],
                    'is_featured_home' => true,
                    'sort_order' => $idx + 1,
                ],
            );

            foreach (['ar' => $ar, 'en' => $en, 'fr' => $fr] as $locale => $data) {
                $indicator->translations()->updateOrCreate(
                    ['locale' => $locale],
                    ['label' => $data['label'], 'unit_label' => $data['unit']],
                );
            }

            if ($indicator->snapshots()->count() === 0) {
                foreach ($ar['trend'] as $i => $val) {
                    IndicatorSnapshot::query()->create([
                        'indicator_id' => $indicator->id,
                        'period_label' => 'P'.($i + 1),
                        'numeric_value' => $val,
                        'verified_by' => $ar['isSample'] ? null : $admin->id,
                    ]);
                }
            }
        }
    }

    private function seedInnovation(InstitutionalShowcaseService $showcase): void
    {
        $arItems = $showcase->innovationProjects('ar');
        $enItems = $showcase->innovationProjects('en');
        $frItems = $showcase->innovationProjects('fr');

        foreach ($arItems as $idx => $ar) {
            $project = InnovationProject::query()->updateOrCreate(
                ['slug' => $ar['slug']],
                ['stage' => 'pilot', 'sort_order' => $idx + 1, 'is_published' => true],
            );

            foreach (['ar' => $ar, 'en' => $enItems[$idx], 'fr' => $frItems[$idx]] as $locale => $data) {
                $project->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'status_badge' => $data['status'],
                        'title' => $data['title'],
                        'description' => $data['description'],
                    ],
                );
            }
        }
    }

    private function seedEvents(InstitutionalShowcaseService $showcase): void
    {
        $arEvents = $showcase->events('ar');
        $enEvents = $showcase->events('en');
        $frEvents = $showcase->events('fr');

        foreach ($arEvents as $idx => $ar) {
            $event = Event::query()->updateOrCreate(
                ['slug' => $ar['slug']],
                [
                    'starts_at' => $ar['date'],
                    'status' => $ar['status'],
                    'is_sample' => $ar['isSample'],
                    'is_published' => true,
                ],
            );

            foreach (['ar' => $ar, 'en' => $enEvents[$idx], 'fr' => $frEvents[$idx]] as $locale => $data) {
                $event->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'title' => $data['title'],
                        'event_type' => $data['type'],
                        'location' => $data['location'],
                    ],
                );
            }
        }
    }

    private function seedPublications(InstitutionalShowcaseService $showcase): void
    {
        $arPubs = $showcase->publications('ar');
        $enPubs = $showcase->publications('en');
        $frPubs = $showcase->publications('fr');

        foreach ($arPubs as $idx => $ar) {
            $pub = Publication::query()->updateOrCreate(
                ['uuid' => sprintf('20000000-0000-4000-8000-%012d', $ar['id'])],
                [
                    'publication_type' => $ar['type'],
                    'published_year' => (int) $ar['year'],
                    'rights_status' => Media::RIGHTS_CLEARED_PUBLIC,
                    'public_clearance_confirmed' => true,
                    'is_sample' => $ar['isSample'],
                    'is_published' => true,
                ],
            );

            foreach (['ar' => $ar, 'en' => $enPubs[$idx], 'fr' => $frPubs[$idx]] as $locale => $data) {
                $pub->translations()->updateOrCreate(
                    ['locale' => $locale],
                    ['title' => $data['title'], 'summary' => $data['summary']],
                );
            }
        }
    }

    private function seedPagesAndSettings(): void
    {
        $pages = [
            ['code' => 'about', 'section' => 'about', 'sort' => 1, 'ar' => 'عن المركز', 'en' => 'About the Center', 'fr' => 'À propos du Centre'],
            ['code' => 'news-exchange', 'section' => 'news-exchange', 'sort' => 2, 'ar' => 'التبادل الإخباري', 'en' => 'News Exchange', 'fr' => 'Échange d’Informations'],
            ['code' => 'program-exchange', 'section' => 'program-exchange', 'sort' => 3, 'ar' => 'التبادل البرامجي والإنتاج المشترك', 'en' => 'Program Exchange & Co-Production', 'fr' => 'Échange de programmes'],
            ['code' => 'technical-services', 'section' => 'technical-services', 'sort' => 4, 'ar' => 'الخدمات والمنظومات التقنية', 'en' => 'Technical Services & Systems', 'fr' => 'Systèmes techniques'],
            ['code' => 'cooperation', 'section' => 'cooperation', 'sort' => 5, 'ar' => 'التعاون والشراكات العربية والدولية', 'en' => 'Arab & International Cooperation', 'fr' => 'Coopération et partenariats'],
        ];

        foreach ($pages as $p) {
            $page = Page::query()->updateOrCreate(
                ['code' => $p['code']],
                ['section_key' => $p['section'], 'is_published' => true, 'sort_order' => $p['sort']],
            );

            foreach (['ar', 'en', 'fr'] as $locale) {
                $page->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'title' => $p[$locale],
                        'slug' => $p['code'],
                        'summary' => $p[$locale],
                        'content_html' => "<p>{$p[$locale]}</p>",
                    ],
                );
            }
        }

        $settings = [
            ['group' => 'contact', 'key' => 'official_email', 'value' => 'dir@asbucenter.dz', 'is_public' => true],
            ['group' => 'contact', 'key' => 'official_phones', 'value' => '(+213) 20 27 81 16 | (+213) 20 40 67 86', 'is_public' => true],
            ['group' => 'policy', 'key' => 'phase1_exclude_member_feeds', 'value' => '1', 'is_public' => true],
            ['group' => 'seo', 'key' => 'default_robots', 'value' => 'index,follow', 'is_public' => false],
        ];

        foreach ($settings as $s) {
            Setting::query()->updateOrCreate(['key' => $s['key']], $s);
        }
    }
}
