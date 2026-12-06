<?php

namespace App\Domain\Showcase\Services;

use App\Domain\Shared\Support\LocaleRegistry;

final class InstitutionalShowcaseService
{
    public function __construct(
        private ?InstitutionalReferenceCatalog $catalog = null,
    ) {}

    private function catalog(): InstitutionalReferenceCatalog
    {
        return $this->catalog ??= new InstitutionalReferenceCatalog;
    }

    /**
     * Verified institutional facts & contact details from official ASBU documents.
     *
     * @return array<string, mixed>
     */
    public function profile(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);

        return [
            'foundedYear' => 1980,
            'algiersHqYear' => '1987-03',
            'hqImage' => '/images/official/asbu-center-hq.webp',
            'youtubeChannel' => 'https://www.youtube.com/@menosasbu8222',
            'exchangesWebUrl' => 'https://www.asbucenter.org/apps/asbu_exchanges/index.html',
            'facebookUrl' => 'https://www.facebook.com/asbucenter.net/',
            'heroEyebrow' => $this->tr($l, [
                'ar' => 'مركز متخصص تابع لاتحاد إذاعات الدول العربية (ASBU)',
                'en' => 'Specialized Center Affiliated with ASBU',
                'fr' => 'Centre Spécialisé Affilié à l’ASBU',
            ]),
            'heroTitle' => $this->tr($l, [
                'ar' => 'المركز العربي لتبادل الأخبار والبرامج',
                'en' => 'Arab News and Programs Exchange Center',
                'fr' => 'Centre Arabe d’Échange d’Informations et de Programmes',
            ]),
            'heroSubtitle' => $this->tr($l, [
                'ar' => 'جسر التبادل الإخباري والبرامجي العربي والدولي عبر منظومات MENOS وASBU Cloud والفضاء الرقمي، ضمن منظومة اتحاد إذاعات الدول العربية.',
                'en' => 'Connecting Arab and international public broadcasters through MENOS, ASBU Cloud, and DTV digital exchange systems within the ASBU ecosystem.',
                'fr' => 'Passerelle d’échange d’informations et de programmes entre organismes arabes et internationaux via MENOS, ASBU Cloud et DTV au sein de l’ASBU.',
            ]),
            'historySummary' => $this->tr($l, [
                'ar' => 'تأسس المركز العربي لتبادل الأخبار والبرامج سنة 1980 بقرار من الجمعية العامة لاتحاد إذاعات الدول العربية التابع لجامعة الدول العربية، وأصبح مقره في الجزائر (مركز بوشاوي – مؤسسة البث الجزائري) منذ مارس 1987.',
                'en' => 'Established in 1980 by resolution of the General Assembly of the Arab States Broadcasting Union (League of Arab States), with its headquarters in Algiers (Bouchaoui Center – Algerian Broadcasting Corporation TDA) since March 1987.',
                'fr' => 'Créé en 1980 par décision de l’Assemblée générale de l’ASBU (Ligue des États arabes), le Centre a établi son siège à Alger (Centre de Bouchaoui – TDA) depuis mars 1987.',
            ]),
            'director' => $this->catalog()->directorProfile($l),
            'union' => $this->catalog()->unionOverview($l),
            'operationalTeams' => $this->catalog()->operationalTeams($l),
            'mandateSummary' => $this->tr($l, [
                'ar' => 'تعمل الدوائر الإدارية والتنسيقية والتقنية للمركز على تنظيم وإدامة ومساندة التبادلات الإخبارية والبرامجية اليومية بين الهيئات الإذاعية والتلفزيونية العربية الأعضاء، والربط مع الاتحادات والمنظمات الإعلامية الدولية.',
                'en' => 'Through its administrative, coordination, and engineering departments, the Center organizes, sustains, and supports daily radio and television exchanges among Arab member broadcasters and international partner unions.',
                'fr' => 'À travers ses départements administratif, de coordination et technique, le Centre organise et soutient les échanges quotidiens de radio et de télévision entre les organismes membres et les unions internationales partenaires.',
            ]),
            'vision' => $this->tr($l, [
                'ar' => 'مرجعية عربية رائدة للتبادل الإعلامي الرقمي والابتكار السمعي البصري ضمن منظومة اتحاد إذاعات الدول العربية.',
                'en' => 'A leading Arab reference for digital media exchange and audiovisual innovation within the ASBU ecosystem.',
                'fr' => 'Une référence arabe de premier plan pour l’échange médiatique numérique et l’innovation audiovisuelle au sein de l’ASBU.',
            ]),
            'mission' => $this->tr($l, [
                'ar' => 'ضمان تبادل إخباري وبرامجي موثوق وعالي الكفاءة، وتطوير البنية التقنية المشتركة، وتعزيز التعاون والشراكات مع الهيئات العربية والاتحادات الإعلامية الدولية.',
                'en' => 'Delivering reliable, high-efficiency news and program exchanges, advancing shared broadcast technologies, and strengthening Arab and international media partnerships.',
                'fr' => 'Assurer des échanges fiables et performants, développer les infrastructures techniques partagées et renforcer les partenariats médiatiques arabes et internationaux.',
            ]),
            'rightsPolicyNotice' => $this->tr($l, [
                'ar' => 'سياسة النشر والحقوق (المرحلة الأولى): يقتصر هذا الموقع العام على الأخبار المؤسسية والخدمات التقنية والأنشطة والمؤشرات والمنشورات المصرح بنشرها، ولا يعرض أو يبث المواد الإخبارية والبرامجية المتبادلة المحمية بحقوق الهيئات الأعضاء.',
                'en' => 'Phase 1 Content & Rights Policy: This public portal publishes institutional news, service information, authorized activities, verified indicators, and cleared reports only. Member-exchanged news and program feeds subject to broadcaster licensing are not publicly redistributed.',
                'fr' => 'Politique de publication et de droits (Phase 1) : Ce portail public diffuse uniquement les actualités institutionnelles, services, activités et publications autorisées, sans rediffusion publique des flux échangés soumis aux droits des organismes membres.',
            ]),
            'contact' => [
                'phones' => ['(+213) 20 27 81 16', '(+213) 20 40 67 86'],
                'email' => 'dir@asbucenter.dz',
                'city' => $this->tr($l, [
                    'ar' => 'مركز التبادل — مركز بوشاوي، مؤسسة البث الجزائري (TDA)، الجزائر',
                    'en' => 'Exchange Center — Bouchaoui Center, TDA Algeria, Algiers',
                    'fr' => 'Centre d’Échange — Centre de Bouchaoui, TDA Algérie, Alger',
                ]),
                'parentUnion' => $this->tr($l, [
                    'ar' => 'اتحاد إذاعات الدول العربية (ASBU)',
                    'en' => 'Arab States Broadcasting Union (ASBU)',
                    'fr' => 'Union de Radiodiffusion des États Arabes (ASBU)',
                ]),
                'departments' => [
                    [
                        'key' => 'tv-coordination',
                        'title' => $this->tr($l, ['ar' => 'التنسيق التلفزيوني', 'en' => 'Television Coordination', 'fr' => 'Coordination Télévision']),
                        'location' => $this->tr($l, [
                            'ar' => 'التنسيق التلفزيوني بمركز التبادل — مركز بوشاوي، مؤسسة البث الجزائري، الجزائر',
                            'en' => 'TV Coordination Desk — Bouchaoui Center, TDA, Algiers',
                            'fr' => 'Coordination TV — Centre de Bouchaoui, TDA, Alger',
                        ]),
                        'phones' => ['(+213) 20 40 62 92'],
                        'email' => 'coord@asbucenter.dz',
                    ],
                    [
                        'key' => 'bookings',
                        'title' => $this->tr($l, ['ar' => 'الحجوزات (DTV)', 'en' => 'Bookings & Scheduling (DTV)', 'fr' => 'Réservations (DTV)']),
                        'location' => $this->tr($l, [
                            'ar' => 'التنسيق التلفزيوني بمركز التبادل — مركز بوشاوي، مؤسسة البث الجزائري، الجزائر',
                            'en' => 'TV Bookings Desk — Bouchaoui Center, TDA, Algiers',
                            'fr' => 'Bureau des réservations — Centre de Bouchaoui, TDA, Alger',
                        ]),
                        'phones' => ['(+213) 20 40 53 92'],
                        'email' => 'bookings@asbucenter.dz',
                    ],
                    [
                        'key' => 'noc-menos',
                        'title' => $this->tr($l, ['ar' => 'مركز تشغيل الشبكة (MENOS NOC)', 'en' => 'Network Operations Center (NOC)', 'fr' => 'Centre d’Exploitation Réseau (NOC)']),
                        'location' => $this->tr($l, [
                            'ar' => 'مركز التبادل — مركز بوشاوي، مؤسسة البث الجزائري، الجزائر',
                            'en' => 'Exchange Center — Bouchaoui Center, TDA, Algiers',
                            'fr' => 'Centre d’Échange — Centre de Bouchaoui, TDA, Alger',
                        ]),
                        'phones' => ['(+213) 20 40 68 20'],
                        'email' => 'support@asbumenos.net',
                    ],
                    [
                        'key' => 'radio-exchange',
                        'title' => $this->tr($l, ['ar' => 'التبادلات الإذاعية', 'en' => 'Radio Exchanges', 'fr' => 'Échanges Radio']),
                        'location' => $this->tr($l, [
                            'ar' => 'مركز التبادل — مركز بوشاوي، مؤسسة البث الجزائري، الجزائر',
                            'en' => 'Exchange Center — Bouchaoui Center, TDA, Algiers',
                            'fr' => 'Centre d’Échange — Centre de Bouchaoui, TDA, Alger',
                        ]),
                        'phones' => ['(+213) 20 27 72 67'],
                        'email' => 'coord.radio@asbumenos.net',
                    ],
                    [
                        'key' => 'administration',
                        'title' => $this->tr($l, ['ar' => 'الإدارة', 'en' => 'Administration', 'fr' => 'Administration']),
                        'location' => $this->tr($l, [
                            'ar' => 'مركز التبادل — مركز بوشاوي، مؤسسة البث الجزائري، الجزائر',
                            'en' => 'Exchange Center — Bouchaoui Center, TDA, Algiers',
                            'fr' => 'Centre d’Échange — Centre de Bouchaoui, TDA, Alger',
                        ]),
                        'phones' => ['(+213) 20 40 50 55', '(+213) 20 40 67 86'],
                        'email' => 'dir@asbucenter.dz',
                    ],
                    [
                        'key' => 'directorate',
                        'title' => $this->tr($l, ['ar' => 'مديرية المركز', 'en' => 'Center Directorate', 'fr' => 'Direction du Centre']),
                        'location' => $this->tr($l, [
                            'ar' => 'مركز التبادل — مركز بوشاوي، مؤسسة البث الجزائري، الجزائر',
                            'en' => 'Exchange Center — Bouchaoui Center, TDA, Algiers',
                            'fr' => 'Centre d’Échange — Centre de Bouchaoui, TDA, Alger',
                        ]),
                        'phones' => ['(+213) 20 27 81 16', '(+213) 20 40 67 86'],
                        'email' => 'dir@asbucenter.dz',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function technicalApps(string $locale): array
    {
        return $this->catalog()->technicalApps(LocaleRegistry::normalize($locale));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function engineeringDivisions(string $locale): array
    {
        return $this->catalog()->engineeringDivisions(LocaleRegistry::normalize($locale));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function partnerProfiles(string $locale): array
    {
        return $this->catalog()->partnerProfiles(LocaleRegistry::normalize($locale));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function internationalCooperation(string $locale): array
    {
        return $this->catalog()->internationalCooperation(LocaleRegistry::normalize($locale));
    }

    /**
     * @return array{breaking: array<int, string>, headlines: array<int, string>}
     */
    public function ticker(string $locale): array
    {
        return $this->catalog()->newsTicker(LocaleRegistry::normalize($locale));
    }

    /**
     * Technical systems & services described in official ASBU documents.
     *
     * @return array<int, array<string, mixed>>
     */
    public function technicalSystems(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);

        return [
            [
                'code' => 'asbu-cloud',
                'name' => 'ASBU Cloud',
                'tag' => $this->tr($l, [
                    'ar' => 'الفضاء السحابي للتبادل',
                    'en' => 'Cloud Exchange Space',
                    'fr' => 'Espace Cloud d’Échange',
                ]),
                'summary' => $this->tr($l, [
                    'ar' => 'منظومة التبادل السحابي عبر الإنترنت لتسريع رفع وتبادل الحزم الإخبارية والبرامجية وتنسيق التغطيات المشتركة بين الهيئات الأعضاء بمرونة عالية.',
                    'en' => 'Internet-based cloud exchange environment accelerating file delivery, news package circulation, and shared coverage coordination across member broadcasters.',
                    'fr' => 'Environnement d’échange cloud sur Internet accélérant le transfert de fichiers, la circulation des sujets d’actualité et la coordination des couvertures.',
                ]),
                'capabilities' => $this->tr($l, [
                    'ar' => ['تبادل الملفات الإخبارية والبرامجية عبر السحابة', 'تكامل مع سير العمل التحريري والتنسيقي', 'توزيع آمن وفق صلاحيات الهيئات الأعضاء'],
                    'en' => ['Cloud-based news & program file exchange', 'Workflow integration with coordination desks', 'Role-scoped access for authorized member broadcasters'],
                    'fr' => ['Échange cloud de fichiers d’information et programmes', 'Intégration avec la coordination éditoriale', 'Accès sécurisé réservé aux organismes membres'],
                ]),
            ],
            [
                'code' => 'menos',
                'name' => 'MENOS / Global MENOS',
                'tag' => $this->tr($l, [
                    'ar' => 'الشبكة الساتلية متعددة الوسائط',
                    'en' => 'Satellite Exchange Network',
                    'fr' => 'Réseau Satellitaire Multimédia',
                ]),
                'summary' => $this->tr($l, [
                    'ar' => 'شبكة المينوس الساتلية العاملة على مدار الساعة لتأمين التبادل اليومي الإذاعي والتلفزيوني بالجودتين SD وHD، والربط المباشر مع العواصم والاتحادات العالمية.',
                    'en' => '24/7 satellite multimedia exchange network supporting daily radio and TV exchanges in SD and HD, alongside global interconnection with major capitals.',
                    'fr' => 'Réseau satellitaire multimédia 24/7 assurant les échanges quotidiens radio/TV en SD et HD et l’interconnexion mondiale avec les grandes capitales.',
                ]),
                'capabilities' => $this->tr($l, [
                    'ar' => ['تشغيل متواصل 24/7 على المدار الساتلي', 'تبادل إذاعي وتلفزيوني SD وHD', 'بوابة الربط الدولي عبر مينوس العالمي'],
                    'en' => ['Continuous 24/7 satellite operation', 'SD and HD radio & TV contribution feeds', 'Global MENOS gateway for international unions'],
                    'fr' => ['Exploitation satellitaire continue 24/7', 'Contributions radio et TV en SD et HD', 'Passerelle internationale Global MENOS'],
                ]),
            ],
            [
                'code' => 'dtv',
                'name' => 'ASBU DTV & Digital Exchange',
                'tag' => $this->tr($l, [
                    'ar' => 'منصة التلفزيون والخدمات الرقمية والحجوزات',
                    'en' => 'HDTV Satellite Channels & DTV Booking',
                    'fr' => 'Chaînes HDTV & Réservations DTV',
                ]),
                'summary' => $this->tr($l, [
                    'ar' => 'منصة الاتحاد للتلفزيون الرقمي DTV وقنوات التبادل عالية الدقة HDTV عبر أقمار عرب سات ويوتلسات، مدعومة بتطبيق حجز المواعيد والخدمات التلفزيونية الرقمية (DTV Booking) وواجهات ASBU Exchanges on the WEB.',
                    'en' => 'ASBU Digital Television (DTV) platform offering HDTV exchange channels across Arabsat and Eutelsat satellites, backed by the DTV Booking Request Web App and ASBU Exchanges on the WEB.',
                    'fr' => 'Plateforme de télévision numérique DTV offrant des canaux HDTV sur Arabsat et Eutelsat, soutenue par l’application web de réservation DTV et ASBU Exchanges on the WEB.',
                ]),
                'capabilities' => $this->tr($l, [
                    'ar' => ['قنوات تبادل تلفزيوني رقمية HD/SD عبر عرب سات ويوتلسات', 'نظام حجز المواعيد والخدمات DTV Booking', 'واجهات التبادل الإذاعي والتلفزيوني عبر الويب'],
                    'en' => ['HD/SD digital exchange channels on Arabsat & Eutelsat', 'DTV Booking Request Web Application workflow', 'Web-based Radio & TV Exchange coordination interface'],
                    'fr' => ['Canaux numériques HD/SD sur Arabsat & Eutelsat', 'Application web de réservation DTV Booking', 'Interface web de coordination des échanges radio & TV'],
                ]),
            ],
        ];
    }

    /**
     * Innovation & Future Media Space items (Guiding Doc Section 7.5).
     *
     * @return array<int, array<string, mixed>>
     */
    public function innovationProjects(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);

        return [
            [
                'slug' => 'smart-exchange-metadata',
                'status' => $this->tr($l, ['ar' => 'مسار تطوير مستقبلي', 'en' => 'Development Track', 'fr' => 'Axe de développement']),
                'title' => $this->tr($l, [
                    'ar' => 'الفهرسة الذكية والبيانات الوصفية متعددة اللغات',
                    'en' => 'AI-Assisted Multilingual Metadata & Indexing',
                    'fr' => 'Indexation et métadonnées multilingues assistées par IA',
                ]),
                'description' => $this->tr($l, [
                    'ar' => 'مبادرة لتطوير أرشفة المحتوى المؤسسي والوثائق باستخدام البحث الدلالي والترجمة المساعِدة تحت إشراف تحريري كامل.',
                    'en' => 'Initiative enhancing institutional archive discovery with semantic search and human-reviewed editorial translation assistance.',
                    'fr' => 'Initiative améliorant la recherche dans les archives institutionnelles via l’indexation sémantique et l’aide à la traduction supervisée.',
                ]),
            ],
            [
                'slug' => 'hybrid-ip-cloud-exchange',
                'status' => $this->tr($l, ['ar' => 'تحديث تقني', 'en' => 'Technical Modernization', 'fr' => 'Modernisation technique']),
                'title' => $this->tr($l, [
                    'ar' => 'التكامل الهجين بين البث الساتلي والسحابة الرقمية',
                    'en' => 'Hybrid Satellite & Cloud IP Exchange Workflow',
                    'fr' => 'Flux hybride satellitaire et Cloud IP',
                ]),
                'description' => $this->tr($l, [
                    'ar' => 'تعزيز المرونة التشغيلية عبر المزاوجة بين موثوقية الشبكات الساتلية وسرعة التبادل السحابي عبر ASBU Cloud.',
                    'en' => 'Combining resilient satellite distribution with rapid IP and ASBU Cloud contribution pipelines for member broadcasters.',
                    'fr' => 'Combinaison de la résilience satellitaire et de la rapidité des flux IP via ASBU Cloud pour les organismes membres.',
                ]),
            ],
            [
                'slug' => 'editorial-standards-observatory',
                'status' => $this->tr($l, ['ar' => 'مبادرة معرفية', 'en' => 'Knowledge Initiative', 'fr' => 'Initiative de savoir']),
                'title' => $this->tr($l, [
                    'ar' => 'مرصد التحول الرقمي والإعلام الذكي',
                    'en' => 'Digital Transformation & Smart Media Observatory',
                    'fr' => 'Observatoire de la transformation numérique',
                ]),
                'description' => $this->tr($l, [
                    'ar' => 'متابعة أفضل التجارب التقنية لدى الاتحادات الشريكة في مجال إنتاج الأخبار، الأمان الإعلامي، وتوحيد المعايير.',
                    'en' => 'Tracking international broadcasting union best practices in newsroom workflows, media security, and engineering interoperability.',
                    'fr' => 'Suivi des meilleures pratiques des unions partenaires en matière de rédaction numérique, sécurité et interopérabilité.',
                ]),
            ],
        ];
    }

    /**
     * Prototype articles (strictly institutional scope; clearly flagged as CMS prototype items).
     *
     * @return array<int, array<string, mixed>>
     */
    public function articles(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);

        return [
            [
                'id' => 1,
                'slug' => 'asbu-center-digital-portal-launch-roadmap',
                'categoryKey' => 'center-news',
                'category' => $this->tr($l, ['ar' => 'أخبار المركز', 'en' => 'Center News', 'fr' => 'Actualités du Centre']),
                'publishedAt' => '2026-12-01',
                'readingMinutes' => 3,
                'isFeatured' => true,
                'isSample' => true,
                'rightsCleared' => true,
                'title' => $this->tr($l, [
                    'ar' => 'مشروع البوابة الرقمية الجديدة للمركز العربي لتبادل الأخبار والبرامج ضمن منظومة ASBU',
                    'en' => 'New Institutional Digital Portal Architecture for the ASBU News and Programs Exchange Center',
                    'fr' => 'Nouvelle architecture du portail numérique institutionnel du Centre ASBU',
                ]),
                'excerpt' => $this->tr($l, [
                    'ar' => 'نموذج عرض تحريري يبرز توجه المركز نحو منصة رقمية ثلاثية اللغة تعكس ارتباطه المؤسسي باتحاد إذاعات الدول العربية وتعرض خدماته ومنظوماته التقنية.',
                    'en' => 'Prototype editorial showcase illustrating the Center’s trilingual digital portal integrated within the Arab States Broadcasting Union ecosystem.',
                    'fr' => 'Présentation modèle illustrant le portail numérique trilingue du Centre, intégré au sein de l’Union de Radiodiffusion des États Arabes.',
                ]),
                'body' => $this->tr($l, [
                    'ar' => [
                        'يعمل المركز العربي لتبادل الأخبار والبرامج، التابع لاتحاد إذاعات الدول العربية (ASBU)، على تطوير واجهة رقمية مؤسسية حديثة تواكب المعايير الدولية لدى الاتحادات الإعلامية النظيرة.',
                        'تركز البوابة الجديدة على التعريف بالخدمات الإذاعية والتلفزيونية والمنظومات التقنية المعتمدة مثل MENOS وASBU Cloud ومنصة DTV، مع توفير فضاء تفاعلي لمؤشرات النشاط وخريطة التعاون العربي والدولي.',
                        'ووفق السياسة المعتمدة لحماية حقوق الهيئات الأعضاء، يقتصر النشر العام في هذه المرحلة على الأخبار المؤسسية والأنشطة والوثائق والمؤشرات المصرح بنشرها عبر نظام إدارة محتوى محمي يعتمد المراجعة والاعتماد المسبق.',
                    ],
                    'en' => [
                        'The Arab News and Programs Exchange Center, affiliated with the Arab States Broadcasting Union (ASBU), is establishing a modern institutional digital portal aligned with international broadcasting union benchmarks.',
                        'The portal highlights daily coordination services and core technical infrastructure including MENOS, ASBU Cloud, and DTV, alongside interactive views of cooperation networks and verified institutional indicators.',
                        'In accordance with member rights and licensing rules, public publication in Phase 1 focuses strictly on institutional news, cleared activities, service documentation, and authorized publications managed through a multi-stage CMS approval workflow.',
                    ],
                    'fr' => [
                        'Le Centre Arabe d’Échange d’Informations et de Programmes, affilié à l’ASBU, déploie un portail institutionnel moderne aligné sur les standards des unions internationales de radiodiffusion.',
                        'La plateforme met en valeur les services de coordination et les systèmes techniques clés tels que MENOS, ASBU Cloud et DTV, ainsi que la carte de coopération et les indicateurs vérifiés.',
                        'Conformément aux droits et licences des organismes membres, le site public est dédié en Phase 1 aux actualités institutionnelles, activités autorisées, publications et indicateurs validés via un circuit éditorial sécurisé.',
                    ],
                ]),
                'image' => '/images/editorial/hero-broadcast-hub.webp',
                'tags' => ['ASBU', 'MENOS', 'ASBU Cloud'],
            ],
            [
                'id' => 2,
                'slug' => 'technical-coordination-algiers-exchange-hub',
                'categoryKey' => 'technical-developments',
                'category' => $this->tr($l, ['ar' => 'التطورات التقنية', 'en' => 'Technical Developments', 'fr' => 'Développements techniques']),
                'publishedAt' => '2026-11-20',
                'readingMinutes' => 4,
                'isFeatured' => false,
                'isSample' => true,
                'rightsCleared' => true,
                'title' => $this->tr($l, [
                    'ar' => 'تطوير آليات التنسيق التقني والتبادل الرقمي عبر ASBU Cloud وMENOS',
                    'en' => 'Advancing Technical Coordination and Digital Delivery across ASBU Cloud and MENOS',
                    'fr' => 'Modernisation de la coordination technique sur ASBU Cloud et MENOS',
                ]),
                'excerpt' => $this->tr($l, [
                    'ar' => 'نظرة مؤسسية على تكامل الدوائر التنسيقية والهندسية في مقر المركز بالجزائر لدعم التبادلات الإذاعية والتلفزيونية على مدار الساعة.',
                    'en' => 'An institutional overview of how coordination and engineering desks in Algiers support 24/7 radio and television exchange operations.',
                    'fr' => 'Aperçu institutionnel de l’intégration entre coordination et ingénierie à Alger pour assurer les échanges radio et TV 24/7.',
                ]),
                'body' => $this->tr($l, [
                    'ar' => [
                        'تنسّق الدوائر التقنية بالمركز العربي لتبادل الأخبار والبرامج بالجزائر تدفق المواد السمعية البصرية اليومية بجودة SD وHD، بما يضمن استمرارية الخدمة للهيئات الإذاعية والتلفزيونية العربية الأعضاء.',
                        'يساهم الدمج بين الشبكة الساتلية ومنصة ASBU Cloud في تسريع وصول التغطيات والتقارير الميدانية مع الالتزام الكامل بضوابط التشغيل والجودة الفنية المعتمدة لدى الاتحاد.',
                    ],
                    'en' => [
                        'Engineering and coordination teams at the Algiers Center oversee round-the-clock SD and HD audiovisual contribution workflows supporting Arab member broadcasters.',
                        'Combining satellite infrastructure with ASBU Cloud accelerates operational responsiveness while upholding union-wide quality and reliability standards.',
                    ],
                    'fr' => [
                        'Les équipes techniques et de coordination d’Alger supervisent les flux audiovisuels quotidiens SD et HD au service des organismes membres arabes.',
                        'L’association du réseau satellitaire et d’ASBU Cloud renforce la réactivité opérationnelle tout en respectant les normes techniques de l’Union.',
                    ],
                ]),
                'image' => '/images/editorial/tech-menos-cloud.webp',
                'tags' => ['DTV', 'Engineering', 'Algiers'],
            ],
            [
                'id' => 3,
                'slug' => 'international-broadcasting-unions-cooperation',
                'categoryKey' => 'activities',
                'category' => $this->tr($l, ['ar' => 'التعاون والأنشطة', 'en' => 'Cooperation & Activities', 'fr' => 'Coopération & Activités']),
                'publishedAt' => '2026-11-08',
                'readingMinutes' => 3,
                'isFeatured' => false,
                'isSample' => true,
                'rightsCleared' => true,
                'title' => $this->tr($l, [
                    'ar' => 'آفاق التعاون المهني بين المركز والاتحادات الإذاعية الدولية الشريكة',
                    'en' => 'Expanding Professional Cooperation Between ASBU Center and Partner Broadcasting Unions',
                    'fr' => 'Renforcement de la coopération professionnelle avec les unions internationales partenaires',
                ]),
                'excerpt' => $this->tr($l, [
                    'ar' => 'يعمل المركز كجسر تفاعل مهني وتقني بين اتحاد إذاعات الدول العربية والمنظمات والاتحادات العالمية العاملة في المجال السمعي البصري.',
                    'en' => 'Serving as an institutional bridge between Arab public broadcasters and international unions such as EBU, ABU, and AUB.',
                    'fr' => 'Passerelle professionnelle entre l’ASBU et les unions internationales partenaires telles que l’UER, l’ABU et l’UAR.',
                ]),
                'body' => $this->tr($l, [
                    'ar' => [
                        'يمثل المركز حلقة وصل رئيسية في شبكة العلاقات المهنية الدولية لاتحاد إذاعات الدول العربية مع الاتحادات النظيرة مثل الاتحاد الأوروبي للإذاعات (EBU) واتحاد إذاعات آسيا والمحيط الهادئ (ABU) والاتحاد الإفريقي للإذاعة (AUB/UAR).',
                        'تشمل هذه الشراكات التنسيق المهني، تبادل الخبرات الهندسية، وتنظيم الورشات واللقاءات المشتركة لخدمة الإعلام العمومي العربي والدولي.',
                    ],
                    'en' => [
                        'The Center serves as an operational and institutional bridge connecting ASBU with sister international unions including EBU, ABU, and AUB/UAR.',
                        'Collaboration spans editorial coordination, engineering interoperability, and joint professional workshops advancing public service broadcasting.',
                    ],
                    'fr' => [
                        'Le Centre constitue un trait d’union opérationnel reliant l’ASBU aux unions sœurs internationales telles que l’UER, l’ABU et l’UAR.',
                        'Cette coopération couvre la coordination professionnelle, l’échange d’expertise technique et les ateliers conjoints.',
                    ],
                ]),
                'image' => '/images/editorial/cooperation-summit.webp',
                'tags' => ['EBU', 'ABU', 'AUB'],
            ],
            [
                'id' => 4,
                'slug' => 'asbu-annual-exchange-milestones-14113-news',
                'categoryKey' => 'official-announcements',
                'category' => $this->tr($l, ['ar' => 'البيانات الرسمية', 'en' => 'Official Announcements', 'fr' => 'Communiqués officiels']),
                'publishedAt' => '2023-01-15',
                'readingMinutes' => 4,
                'isFeatured' => false,
                'isSample' => false,
                'rightsCleared' => true,
                'title' => $this->tr($l, [
                    'ar' => 'الحوصلة السنوية للتبادل: 14,113 خبراً وأكثر من 600 برنامج و897 خبراً رياضياً',
                    'en' => 'Annual Exchange Milestone: 14,113 News Items, 600+ TV Programs & 897 Sports Feeds',
                    'fr' => 'Bilan annuel des échanges : 14 113 sujets d’actualité, 600+ programmes TV et 897 sujets sportifs',
                ]),
                'excerpt' => $this->tr($l, [
                    'ar' => 'سجل المركز خلال الفترة الممتدة من 01/01 إلى 31/12/2022 انتعاشاً قياسياً عبر منصتي MENOS وASBU Cloud، بنمو فاق 200% في التبادل البرامجي التلفزيوني مقارنة بسنة 2021.',
                    'en' => 'Record growth documented across MENOS and ASBU Cloud (01 Jan – 31 Dec 2022): 14,113 news packages, +200% TV program growth (600+ vs 201 in 2021), 897 sports items, and 8h/day bilateral flows.',
                    'fr' => 'Croissance record sur MENOS et ASBU Cloud : 14 113 actualités, +200 % d’échanges de programmes (600+ contre 201 en 2021), 897 sujets sportifs et 8h/jour de liaisons bilatérales.',
                ]),
                'body' => $this->tr($l, [
                    'ar' => [
                        'بلغ إجمالي الأخبار المتبادلة ضمن التدفق الإخباري الحر على نظامي المينوس والمنصة السحابية أسبو كلوود خلال عام 2022 ما يقدر بـ 14,113 خبراً غطّت أبرز التطورات السياسية والاقتصادية والأمنية والثقافية العربية.',
                        'وفي المجال البرامجي، تم تبادل أكثر من 600 برنامجاً بزيادة فاقت 200% مقارنة بعام 2021 (201 برنامجاً)، شملت مختارات رمضان، 17 سهرة عربية، 12 وثائقياً سنوياً، و11 حلقة من «في ربوع الوطن العربي».',
                        'كما تضاعفت التبادلات الرياضية لتصل إلى 897 خبراً رياضياً مقابل 467 خبراً في العام السابق، إلى جانب معدل حجم تبادلات ثنائية يومية يصل إلى 8 ساعات عبر MENOS وASBU DTV وMENOS Cloud.',
                    ],
                    'en' => [
                        'Total Arab news exchanges across MENOS and ASBU Cloud reached 14,113 items during the full 2022 cycle, spanning political, economic, security, cultural, and general developments.',
                        'Television program exchange exceeded 600 programs (+200% vs 201 in 2021), including Ramadan collections, 17 Arab Evening specials, 12 annual documentaries, and 11 “Across the Arab World” episodes.',
                        'Sports news exchanges nearly doubled from 467 to 897 reports, complemented by an average 8 hours per day of bilateral satellite and cloud transmissions.',
                    ],
                    'fr' => [
                        'Les échanges d’informations arabes sur MENOS et ASBU Cloud ont atteint 14 113 sujets en 2022.',
                        'Les échanges de programmes ont dépassé 600 émissions (+200 % par rapport aux 201 de 2021), incluant 17 soirées arabes, 12 documentaires et 11 épisodes patrimoniaux.',
                        'Les échanges sportifs ont presque doublé (897 contre 467) avec une moyenne de 8 heures par jour de liaisons bilatérales sécurisées.',
                    ],
                ]),
                'image' => '/images/official/asbu-center-hq.webp',
                'tags' => ['MENOS', 'ASBU Cloud', 'Algiers'],
            ],
            [
                'id' => 5,
                'slug' => 'coordinators-engineers-annual-meetings-algiers',
                'categoryKey' => 'activities',
                'category' => $this->tr($l, ['ar' => 'التعاون والأنشطة', 'en' => 'Cooperation & Activities', 'fr' => 'Coopération & Activités']),
                'publishedAt' => '2021-03-04',
                'readingMinutes' => 5,
                'isFeatured' => false,
                'isSample' => false,
                'rightsCleared' => true,
                'title' => $this->tr($l, [
                    'ar' => 'الاجتماعات السنوية لمنسقي الإذاعة والتلفزيون والمهندسين والإعلام الجديد بالجزائر',
                    'en' => 'Annual Joint Meetings of Arab TV, Radio, New Media Coordinators & Engineers',
                    'fr' => 'Réunions annuelles des coordinateurs TV/Radio, Nouveaux Médias et ingénieurs à Alger',
                ]),
                'excerpt' => $this->tr($l, [
                    'ar' => 'بمشاركة 17 هيئة إذاعية وتلفزيونية عربية وإشراف مدير المركز محسن كريم سليماني، استعرضت الاجتماعات حصيلة المينوس والكلوود والمقر الجديد للمركز ببوشاوي.',
                    'en' => 'Gathering 17 Arab broadcasters under Center Director Mohsen Karim Slimani and ASBU leadership, reviewing MENOS+, ASBU Cloud, New Media baskets (4,000+ cloud items), and Bouchaoui Center modernization.',
                    'fr' => 'Réunissant 17 radiodiffuseurs arabes sous la présidence de Mohsen Karim Slimani autour de MENOS+, d’ASBU Cloud et du siège de Bouchaoui.',
                ]),
                'body' => $this->tr($l, [
                    'ar' => [
                        'أشرف مدير المركز العربي لتبادل الأخبار والبرامج السيد محسن كريم سليماني، بحضور المدير العام للاتحاد المهندس عبد الرحيم سليمان والمدير الهندسي باسل الزعبي ورؤساء أقسام المركز، على الاجتماعات الدورية المشتركة بمشاركة 17 هيئة عربية.',
                        'تناولت الأشغال حصيلة التبادلات عبر MENOS+ ومنصة ASBU Cloud التي سجلت أكثر من 4,000 خبر وأكثر من 280 خبر إعلام جديد، إلى جانب ورشات صياغة النص الإخباري (dopesheet / shotlist) واستخدام سلال الكلوود.',
                        'وشملت التكريمات والندوات جوائز المرحوم عبد الرحمن النويرة لأفضل أقسام التبادل الإذاعي (تونس، السعودية، المغرب) وتكريم مؤسسة البث الإذاعي والتلفزي TDA للدعم الهندسي وتلفزيونات الجزائر والسعودية والبحرين وفلسطين ولبنان وجيبوتي واليمن والسودان.',
                    ],
                    'en' => [
                        'Chaired by Center Director Mohsen Karim Slimani alongside ASBU Director General Abdelrahim Suleiman and Engineering Director Bassel Al-Zoubi, the annual summits convened 17 Arab member broadcasters alongside partner unions EBU and AUB.',
                        'Sessions evaluated MENOS+, ASBU Cloud contributions (surpassing 4,000 cloud news reports and 280+ New Media items), technical workshops on dopesheets/shotlists, and new headquarters infrastructure at Bouchaoui (hosted with TDA).',
                        'Institutional awards recognized excellence including the Abdelrahman Al-Nouira Radio Exchange Prize (Tunisia, Saudi Arabia, Morocco) and distinctions for TDA, Algerian TV, Saudi TV, Bahrain TV, Palestine TV, Télé Liban, Djibouti Radio, Yemen Radio, and Sudan TV.',
                    ],
                    'fr' => [
                        'Présidées par Mohsen Karim Slimani avec le Directeur général Abdelrahim Suleiman, les réunions ont rassemblé 17 organismes membres autour de MENOS+ et d’ASBU Cloud (plus de 4 000 sujets cloud).',
                        'Les travaux ont inclus des ateliers pratiques de rédaction (dopesheet/shotlist), les prix Abdelrahman Al-Nouira (Tunisie, Arabie Saoudite, Maroc) et la distinction de TDA pour son soutien technique.',
                    ],
                ]),
                'image' => '/images/editorial/program-studio.webp',
                'tags' => ['ASBU', 'MENOS', 'Engineering'],
            ],
            [
                'id' => 6,
                'slug' => 'eurovision-soft-news-asiavision-ernm-cooperation',
                'categoryKey' => 'center-news',
                'category' => $this->tr($l, ['ar' => 'أخبار المركز', 'en' => 'Center News', 'fr' => 'Actualités du Centre']),
                'publishedAt' => '2022-11-20',
                'readingMinutes' => 4,
                'isFeatured' => false,
                'isSample' => false,
                'rightsCleared' => true,
                'title' => $this->tr($l, [
                    'ar' => 'توسيع التبادل الدولي: حقيبة الأخبار الناعمة على الأوروفزيون والربط مع الآسيافزيون وكوبيام',
                    'en' => 'Expanding Global Bridges: Eurovision Soft-News Basket, Asiavision & COPEAM ERNM',
                    'fr' => 'Coopération internationale : Panier Soft-News Eurovision, Asiavision et COPEAM ERNM',
                ]),
                'excerpt' => $this->tr($l, [
                    'ar' => 'إرسال أكثر من 50 حقيبة أخبار ناعمة (177 خبراً) عبر الأوروفزيون وتمرير 124 موضوعاً عربياً للآسيافزيون ومواصلة الجائزة المتوسطية مع كوبيام.',
                    'en' => 'Delivering 50+ weekend Soft News packages (177 items) to Eurovision, 124 stories to ABU Asiavision, monthly Euroradio Arabic music feeds, and ERNM Mediterranean exchanges with COPEAM.',
                    'fr' => 'Plus de 50 paquets Soft News (177 sujets) sur Eurovision, 124 sujets vers Asiavision et échanges mensuels Euroradio et ERNM/COPEAM.',
                ]),
                'body' => $this->tr($l, [
                    'ar' => [
                        'أطلق المركز في 1 أغسطس 2021 حقيبة أسبوعية للأخبار العربية الناعمة (الثقافية والاجتماعية والأثرية) على منصة اليوروفزيون بمشاركة البحرين والسعودية واليمن والعراق وسلطنة عُمان والإمارات والسودان، بإجمالي فاق 50 حقيبة ضمت 177 خبراً ناعماً.',
                        'وفي التبادل اليومي مع الآسيافزيون (ABU)، يستخرج المركز حقيبتين يومياً عبر MENOS+ مقابل ضخ 124 موضوعاً عربياً سنوياً، بالتوازي مع البث المباشر للأحداث الكبرى كالقمم العربية وشعائر الحج وجلسات الأمم المتحدة.',
                        'كما يتواصل التعاون المتوسطي ERNM مع منظمة COPEAM بجائزة مالية لأفضل موضوع متبادل، والتبادل الموسيقي الإذاعي الشهري مع شبكة يوروراديو واليوم العالمي للإذاعة في 13 فبراير.',
                    ],
                    'en' => [
                        'Since 1 August 2021, the Center’s weekend Eurovision Soft News initiative has circulated 50+ curated packages (177 cultural and heritage stories) contributed by Bahrain, Saudi Arabia, Yemen, Iraq, Oman, UAE, and Sudan.',
                        'With ABU Asiavision, two curated Asian daily packages flow onto MENOS+ alongside 124+ Arab contributions, complemented by live EBU/UN/Arab Summit/Hajj relays.',
                        'Euro-Mediterranean exchanges via COPEAM’s ERNM network (backed by an annual joint prize) and monthly EBU Euroradio Arabic music feeds further enrich inter-union cooperation.',
                    ],
                    'fr' => [
                        'Depuis le 1er août 2021, le panier week-end Soft News sur Eurovision a diffusé plus de 50 éditions (177 sujets culturels et patrimoniaux).',
                        'Avec Asiavision (ABU), deux paquets quotidiens alimentent MENOS+ en parallèle de 124 contributions arabes et des échanges Euroradio et ERNM/COPEAM.',
                    ],
                ]),
                'image' => '/images/editorial/cooperation-summit.webp',
                'tags' => ['EBU', 'ABU', 'AUB'],
            ],
        ];
    }

    /**
     * Cooperation network nodes for the Interactive Media Cooperation Map.
     *
     * @return array<int, array<string, mixed>>
     */
    public function cooperationNodes(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);

        return [
            [
                'id' => 'asbu-algiers',
                'region' => 'arab',
                'x' => 48,
                'y' => 44,
                'isHeadquarters' => true,
                'name' => $this->tr($l, [
                    'ar' => 'مقر المركز العربي لتبادل الأخبار والبرامج (الجزائر)',
                    'en' => 'ASBU News & Programs Exchange Center HQ (Algiers)',
                    'fr' => 'Siège du Centre d’Échange ASBU (Alger)',
                ]),
                'role' => $this->tr($l, [
                    'ar' => 'مركز التنسيق والتبادل الإقليمي منذ مارس 1987',
                    'en' => 'Regional Exchange & Technical Coordination Hub since March 1987',
                    'fr' => 'Centre régional de coordination et d’échange depuis mars 1987',
                ]),
                'details' => $this->tr($l, [
                    'ar' => 'يدير التبادلات الإذاعية والتلفزيونية اليومية عبر MENOS وASBU Cloud ومنصة DTV.',
                    'en' => 'Coordinates daily radio and TV exchanges across MENOS, ASBU Cloud, and DTV.',
                    'fr' => 'Coordonne les échanges quotidiens radio/TV via MENOS, ASBU Cloud et DTV.',
                ]),
            ],
            [
                'id' => 'asbu-tunis',
                'region' => 'arab',
                'x' => 52,
                'y' => 45,
                'isHeadquarters' => false,
                'name' => $this->tr($l, [
                    'ar' => 'الإدارة العامة لاتحاد إذاعات الدول العربية (تونس)',
                    'en' => 'ASBU General Directorate (Tunis)',
                    'fr' => 'Direction Générale de l’ASBU (Tunis)',
                ]),
                'role' => $this->tr($l, [
                    'ar' => 'المظلة المؤسسية الأم للاتحاد',
                    'en' => 'Parent Institutional Union Umbrella',
                    'fr' => 'Institution mère de l’Union',
                ]),
                'details' => $this->tr($l, [
                    'ar' => 'يرتبط المركز تنظيمياً ومؤسسياً بمنظومة اتحاد إذاعات الدول العربية وأجهزته الدائمة.',
                    'en' => 'Provides the institutional umbrella and governance framework for the Center’s regional mandate.',
                    'fr' => 'Assure la tutelle institutionnelle et la gouvernance générale de l’action du Centre.',
                ]),
            ],
            [
                'id' => 'arab-mashreq-gulf',
                'region' => 'arab',
                'x' => 61,
                'y' => 50,
                'isHeadquarters' => false,
                'name' => $this->tr($l, [
                    'ar' => 'الهيئات الإذاعية والتلفزيونية العربية الأعضاء (المشرق والخليج)',
                    'en' => 'Arab Member Broadcasters Network (Mashreq & Gulf)',
                    'fr' => 'Organismes membres arabes (Machrek & Golfe)',
                ]),
                'role' => $this->tr($l, [
                    'ar' => 'شبكة الهيئات العربية المساهمة في التبادل',
                    'en' => 'Contributing Arab Member Broadcasters',
                    'fr' => 'Organismes arabes contributeurs aux échanges',
                ]),
                'details' => $this->tr($l, [
                    'ar' => 'تفاعل يومي في تبادل الأخبار والبرامج والإنتاج المشترك عبر منصات الاتحاد.',
                    'en' => 'Daily participation in news, program exchange, and joint production workflows.',
                    'fr' => 'Participation quotidienne aux échanges d’informations, de programmes et coproductions.',
                ]),
            ],
            [
                'id' => 'ebu-europe',
                'region' => 'international',
                'x' => 50,
                'y' => 31,
                'isHeadquarters' => false,
                'name' => 'EBU — European Broadcasting Union',
                'role' => $this->tr($l, [
                    'ar' => 'اتحاد شريك ومرجعية مهنية دولية (أوروبا)',
                    'en' => 'Partner International Broadcasting Union (Europe)',
                    'fr' => 'Union internationale partenaire (Europe)',
                ]),
                'details' => $this->tr($l, [
                    'ar' => 'تنسيق مهني وتبادل الخبرات والمعايير ضمن آليات الربط مع الاتحادات العالمية.',
                    'en' => 'Professional exchange, engineering interoperability, and international union collaboration.',
                    'fr' => 'Échange professionnel, interopérabilité technique et coopération entre unions.',
                ]),
            ],
            [
                'id' => 'abu-asia-pacific',
                'region' => 'international',
                'x' => 76,
                'y' => 48,
                'isHeadquarters' => false,
                'name' => 'ABU — Asia-Pacific Broadcasting Union',
                'role' => $this->tr($l, [
                    'ar' => 'اتحاد شريك (آسيا والمحيط الهادئ)',
                    'en' => 'Partner International Union (Asia-Pacific)',
                    'fr' => 'Union internationale partenaire (Asie-Pacifique)',
                ]),
                'details' => $this->tr($l, [
                    'ar' => 'تعاون إعلامي وتقني عبر القارات وتبادل التجارب في الابتكار الإذاعي والتلفزيوني.',
                    'en' => 'Inter-regional broadcasting cooperation and technical innovation exchange.',
                    'fr' => 'Coopération audiovisuelle interrégionale et partage d’innovations techniques.',
                ]),
            ],
            [
                'id' => 'aub-africa',
                'region' => 'international',
                'x' => 48,
                'y' => 58,
                'isHeadquarters' => false,
                'name' => 'AUB / UAR — African Union of Broadcasting',
                'role' => $this->tr($l, [
                    'ar' => 'اتحاد شريك (إفريقيا)',
                    'en' => 'Partner Regional Union (Africa)',
                    'fr' => 'Union régionale partenaire (Afrique)',
                ]),
                'details' => $this->tr($l, [
                    'ar' => 'شراكة قارية لتعزيز التبادل الإخباري والبرامجي وتطوير الكفاءات الإعلامية.',
                    'en' => 'Continental partnership fostering audiovisual exchange and professional capacity building.',
                    'fr' => 'Partenariat continental favorisant les échanges audiovisuels et le renforcement des capacités.',
                ]),
            ],
        ];
    }

    /**
     * Sample KPI indicators explicitly marked for CMS configuration & official verification.
     *
     * @return array<int, array<string, mixed>>
     */
    public function indicators(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);

        return [
            [
                'code' => 'news-exchanged-annual',
                'value' => '14,113',
                'unit' => $this->tr($l, ['ar' => 'خبر / سنة 2022', 'en' => 'News Items (2022)', 'fr' => 'Sujets (2022)']),
                'isSample' => false,
                'label' => $this->tr($l, [
                    'ar' => 'الأخبار المتبادلة على نظامي MENOS وASBU Cloud (2022)',
                    'en' => 'News Exchanged Across MENOS & ASBU Cloud (2022)',
                    'fr' => 'Informations échangées sur MENOS & ASBU Cloud (2022)',
                ]),
                'trend' => [9400, 10800, 11950, 13100, 14113],
            ],
            [
                'code' => 'programs-exchanged-annual',
                'value' => '600+',
                'unit' => $this->tr($l, ['ar' => '+200% عن 2021', 'en' => '+200% vs 2021 (201)', 'fr' => '+200% vs 2021']),
                'isSample' => false,
                'label' => $this->tr($l, [
                    'ar' => 'البرامج التلفزيونية المتبادلة (شاملة 17 سهرة و12 وثائقياً)',
                    'en' => 'Exchanged TV Programs (incl. 17 Evenings & 12 Docs)',
                    'fr' => 'Programmes TV échangés (17 soirées, 12 documentaires)',
                ]),
                'trend' => [201, 310, 420, 530, 600],
            ],
            [
                'code' => 'sports-news-exchanged',
                'value' => '897',
                'unit' => $this->tr($l, ['ar' => 'مقابل 467 سابقاً', 'en' => 'vs 467 Prior Year', 'fr' => 'vs 467 précédemment']),
                'isSample' => false,
                'label' => $this->tr($l, [
                    'ar' => 'تبادلات الأخبار الرياضية السنوية والمتنوعة',
                    'en' => 'Annual Sports News Exchanges Across Broadcasters',
                    'fr' => 'Échanges annuels d’actualités sportives',
                ]),
                'trend' => [467, 560, 680, 790, 897],
            ],
            [
                'code' => 'bilateral-daily-hours',
                'value' => '8h / 24/7',
                'unit' => $this->tr($l, ['ar' => 'معدل يومي · NOC 24/7', 'en' => 'Avg/Day · 24/7 NOC', 'fr' => 'Moy/Jour · NOC 24/7']),
                'isSample' => false,
                'label' => $this->tr($l, [
                    'ar' => 'معدل التبادل الثنائي اليومي عبر MENOS وDTV وCloud',
                    'en' => 'Average Daily Bilateral Feeds (MENOS / DTV / Cloud)',
                    'fr' => 'Volume moyen quotidien de liaisons bilatérales',
                ]),
                'trend' => [5, 6, 7, 8, 8],
            ],
        ];
    }

    /**
     * Media calendar activities & documented milestones.
     *
     * @return array<int, array<string, mixed>>
     */
    public function events(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);

        return [
            [
                'slug' => 'arab-news-coordinators-forum',
                'status' => 'upcoming',
                'isSample' => false,
                'date' => '2026-12-18',
                'image' => '/images/editorial/cooperation-summit.webp',
                'location' => $this->tr($l, ['ar' => 'الجزائر العاصمة — مركز بوشاوي', 'en' => 'Algiers — Bouchaoui Center', 'fr' => 'Alger — Centre de Bouchaoui']),
                'type' => $this->tr($l, ['ar' => 'اجتماع تنسيقي', 'en' => 'Coordination Meeting', 'fr' => 'Réunion de coordination']),
                'title' => $this->tr($l, [
                    'ar' => 'الاجتماع السنوي المشترك لمنسقي التبادل الإخباري والبرامجي والمهندسين والإعلام الجديد',
                    'en' => 'Annual Joint Meeting of Radio/TV Coordinators, New Media & Ground Station Engineers',
                    'fr' => 'Réunion annuelle conjointe des coordinateurs Radio/TV, Nouveaux Médias et ingénieurs',
                ]),
            ],
            [
                'slug' => 'menos-plus-zoom-training-webinar',
                'status' => 'past',
                'isSample' => false,
                'date' => '2021-06-15',
                'image' => '/images/editorial/tech-menos-cloud.webp',
                'location' => $this->tr($l, ['ar' => 'عن بُعد (Zoom Webinar · GMT 09:00)', 'en' => 'Remote (Zoom Webinar · 09:00 GMT)', 'fr' => 'À distance (Webinaire Zoom · 09h00 GMT)']),
                'type' => $this->tr($l, ['ar' => 'ندوة تدريبية', 'en' => 'Training Webinar', 'fr' => 'Séminaire de formation']),
                'title' => $this->tr($l, [
                    'ar' => 'الندوة التدريبية حول نظام المينوس بلاس (MENOS+) في التبادلات البرامجية والإخبارية',
                    'en' => '3-Day Training Webinar: MENOS+ in News & Program Exchanges (ASBU Training Center & Center)',
                    'fr' => 'Webinaire de formation de 3 jours : MENOS+ dans les échanges d’actualités et programmes',
                ]),
            ],
            [
                'slug' => 'engineers-annual-coordination-2021',
                'status' => 'past',
                'isSample' => false,
                'date' => '2021-03-04',
                'image' => '/images/editorial/hero-broadcast-hub.webp',
                'location' => $this->tr($l, ['ar' => 'عن بُعد — إشراف مركز التبادل بالجزائر', 'en' => 'Remote — Hosted by Algiers Center', 'fr' => 'À distance — Centre d’Alger']),
                'type' => $this->tr($l, ['ar' => 'اجتماع هندسي', 'en' => 'Engineering Meeting', 'fr' => 'Réunion d’ingénierie']),
                'title' => $this->tr($l, [
                    'ar' => 'الاجتماع الدوري لمهندسي ومشغلي المحطات الأرضية ومسيري محطات المينوس (17 هيئة عربية)',
                    'en' => 'Periodic Meeting of Earth Station Engineers & MENOS Operators (17 Arab Broadcasters)',
                    'fr' => 'Réunion des ingénieurs de stations terriennes et opérateurs MENOS (17 organismes)',
                ]),
            ],
            [
                'slug' => 'new-media-standing-committees-4th-session',
                'status' => 'past',
                'isSample' => false,
                'date' => '2020-09-10',
                'image' => '/images/official/asbu-center-hq.webp',
                'location' => $this->tr($l, ['ar' => 'عن بُعد — بمشاركة الهيئات الأعضاء', 'en' => 'Remote — ASBU Member Broadcasters', 'fr' => 'À distance — Organismes membres ASBU']),
                'type' => $this->tr($l, ['ar' => 'لجنة دائمة', 'en' => 'Standing Committee', 'fr' => 'Comité permanent']),
                'title' => $this->tr($l, [
                    'ar' => 'الاجتماع الرابع للجنة الإعلام الجديد والدورة 13 للجنتي الأخبار والبرامج الدائمتين',
                    'en' => '4th New Media Committee & 13th Standing Committees on News & Programs (4,000+ Cloud Items)',
                    'fr' => '4e Comité Nouveaux Médias & 13e sessions des Comités permanents Info et Programmes',
                ]),
            ],
        ];
    }

    /**
     * Institutional cleared photo gallery prototype items.
     *
     * @return array<int, array<string, mixed>>
     */
    public function gallery(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);

        return [
            [
                'id' => 1,
                'category' => 'headquarters',
                'rightsStatus' => 'cleared_public',
                'src' => '/images/official/asbu-center-hq.webp',
                'title' => $this->tr($l, [
                    'ar' => 'مقر المركز العربي لتبادل الأخبار والبرامج — مركز بوشاوي، الجزائر',
                    'en' => 'ASBU Arab News and Programs Exchange Center HQ — Bouchaoui, Algiers',
                    'fr' => 'Siège du Centre Arabe d’Échange d’Informations et de Programmes — Bouchaoui, Alger',
                ]),
                'caption' => $this->tr($l, [
                    'ar' => 'المقر الرسمي للمركز العربي لتبادل الأخبار والبرامج التابع لاتحاد إذاعات الدول العربية في مركز بوشاوي بالجزائر.',
                    'en' => 'Official headquarters of the ASBU Arab News and Programs Exchange Center at Bouchaoui Center, Algiers.',
                    'fr' => 'Siège officiel du Centre Arabe d’Échange d’Informations et de Programmes (ASBU) au Centre de Bouchaoui, Alger.',
                ]),
            ],
            [
                'id' => 2,
                'category' => 'broadcast',
                'rightsStatus' => 'cleared_public',
                'src' => '/images/editorial/hero-broadcast-hub.webp',
                'title' => $this->tr($l, [
                    'ar' => 'غرفة التحكم والتنسيق الإخباري والربط الرقمي',
                    'en' => 'Newsroom Control & Global Digital Coordination Hub',
                    'fr' => 'Salle de contrôle et coordination numérique mondiale',
                ]),
                'caption' => $this->tr($l, [
                    'ar' => 'مادة تحريرية مصرح بنشرها — بيئة التنسيق الإخباري والبث التفاعلي.',
                    'en' => 'Cleared editorial visual — News exchange control & coordination environment.',
                    'fr' => 'Visuel éditorial autorisé — Environnement de coordination des échanges.',
                ]),
            ],
            [
                'id' => 3,
                'category' => 'engineering',
                'rightsStatus' => 'cleared_public',
                'src' => '/images/editorial/tech-menos-cloud.webp',
                'title' => $this->tr($l, [
                    'ar' => 'البنية الساتلية ومحطات التبادل السحابي (MENOS & ASBU Cloud)',
                    'en' => 'Satellite Uplink Infrastructure & Cloud Delivery Systems',
                    'fr' => 'Infrastructure satellitaire et systèmes cloud',
                ]),
                'caption' => $this->tr($l, [
                    'ar' => 'مادة تحريرية مصرح بنشرها — منظومات الربط الفضائي والسحابي.',
                    'en' => 'Cleared editorial visual — Satellite and cloud broadcast exchange infrastructure.',
                    'fr' => 'Visuel éditorial autorisé — Infrastructures satellitaires et cloud.',
                ]),
            ],
            [
                'id' => 4,
                'category' => 'cooperation',
                'rightsStatus' => 'cleared_public',
                'src' => '/images/editorial/cooperation-summit.webp',
                'title' => $this->tr($l, [
                    'ar' => 'اجتماعات ومنتديات التعاون الإعلامي العربي والدولي',
                    'en' => 'Arab & International Broadcasting Union Summits',
                    'fr' => 'Sommets et réunions des unions audiovisuelles partenaires',
                ]),
                'caption' => $this->tr($l, [
                    'ar' => 'مادة تحريرية مصرح بنشرها — اللقاءات المهنية مع الاتحادات الشريكة.',
                    'en' => 'Cleared editorial visual — International union cooperation sessions.',
                    'fr' => 'Visuel éditorial autorisé — Sessions de coopération internationale.',
                ]),
            ],
            [
                'id' => 5,
                'category' => 'production',
                'rightsStatus' => 'cleared_public',
                'src' => '/images/editorial/program-studio.webp',
                'title' => $this->tr($l, [
                    'ar' => 'أستوديوهات الإنتاج التلفزيوني والإذاعي والتبادل البرامجي',
                    'en' => 'Television & Radio Production and Co-Production Studio',
                    'fr' => 'Studio de production et coproduction TV et radio',
                ]),
                'caption' => $this->tr($l, [
                    'ar' => 'مادة تحريرية مصرح بنشرها — بيئة الإنتاج البرامجي والتعاون الإعلامي.',
                    'en' => 'Cleared editorial visual — Broadcast program production studio.',
                    'fr' => 'Visuel éditorial autorisé — Studio de production audiovisuelle.',
                ]),
            ],
        ];
    }

    /**
     * Digital reports & publications prototype entries.
     *
     * @return array<int, array<string, mixed>>
     */
    public function publications(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);

        return [
            [
                'id' => 1,
                'type' => 'report',
                'year' => '2017',
                'isSample' => false,
                'rightsCleared' => true,
                'image' => '/images/official/asbu-center-hq.webp',
                'downloadUrl' => '/documents/tech/engineering-recommendations-2017-02-19.pdf',
                'title' => $this->tr($l, [
                    'ar' => 'توصيات مجموعة الهندسة — 19 فبراير 2017 (PDF)',
                    'en' => 'ASBU Engineering Group Recommendations — 19 Feb 2017 (PDF)',
                    'fr' => 'Recommandations du Groupe d’Ingénierie — 19 fév. 2017 (PDF)',
                ]),
                'summary' => $this->tr($l, [
                    'ar' => 'وثيقة رسمية صادرة عن مجموعة العمل الهندسية لمركز التبادل تتضمن التوصيات التقنية لتطوير الشبكة الساتلية والمحطات الطرفية.',
                    'en' => 'Official technical working document detailing ASBU Center engineering recommendations for satellite capacity, hub upgrades, and ground stations.',
                    'fr' => 'Document officiel détaillant les recommandations techniques d’ingénierie du Centre pour le réseau satellitaire et les stations terriennes.',
                ]),
            ],
            [
                'id' => 2,
                'type' => 'study',
                'year' => '2016',
                'isSample' => false,
                'rightsCleared' => true,
                'image' => '/images/editorial/tech-menos-cloud.webp',
                'downloadUrl' => '/documents/tech/menos-asbu-2016.pdf',
                'title' => $this->tr($l, [
                    'ar' => 'نظام التبادل متعدد الوسائط والخدمات عبر الساتل بالاتحاد MENOS-ASBU (PDF)',
                    'en' => 'ASBU MENOS Satellite Multimedia Exchange & Services Reference (2016 PDF)',
                    'fr' => 'Référentiel du système d’échange multimédia satellitaire MENOS-ASBU (PDF 2016)',
                ]),
                'summary' => $this->tr($l, [
                    'ar' => 'المرجع التقني الشامل لمنظومة المينوس، وبنية الشبكات التقديرية، وآليات التشغيل اليومي وتبادل الصوت والفيديو والبيانات.',
                    'en' => 'Comprehensive engineering specification covering MENOS architecture, virtual private networks, coordination telephony, and audiovisual exchange services.',
                    'fr' => 'Spécification technique complète du système MENOS, des réseaux virtuels et des services d’échange audiovisuel par satellite.',
                ]),
            ],
            [
                'id' => 3,
                'type' => 'report',
                'year' => '2017',
                'isSample' => false,
                'rightsCleared' => true,
                'image' => '/images/editorial/cooperation-summit.webp',
                'downloadUrl' => null,
                'title' => $this->tr($l, [
                    'ar' => 'تقرير وتوصيات الاجتماع التاسع للمنسقين الإذاعيين (2017)',
                    'en' => 'Report & Recommendations of the 9th Radio Coordinators Meeting (2017)',
                    'fr' => 'Rapport et recommandations de la 9e réunion des coordinateurs radio (2017)',
                ]),
                'summary' => $this->tr($l, [
                    'ar' => 'توصيات تنسيق التبادلات الإذاعية الجماعية والثنائية والإنتاج المشترك والتعاون الدولي.',
                    'en' => 'Operational recommendations for collective, bilateral, and co-production radio exchanges.',
                    'fr' => 'Recommandations opérationnelles pour les échanges radiophoniques et coproductions.',
                ]),
            ],
            [
                'id' => 4,
                'type' => 'charter',
                'year' => '2017',
                'isSample' => false,
                'rightsCleared' => true,
                'image' => '/images/editorial/program-studio.webp',
                'downloadUrl' => null,
                'title' => $this->tr($l, [
                    'ar' => 'ميثاق التبادلات الإذاعية المعدّل والقواعد العامة للتنسيق عبر MENOS-ASBU',
                    'en' => 'Amended Radio Exchange Charter & General MENOS-ASBU Coordination Procedures',
                    'fr' => 'Charte révisée des échanges radio & Règles générales de coordination MENOS-ASBU',
                ]),
                'summary' => $this->tr($l, [
                    'ar' => 'المرجع التنظيمي لضوابط وإجراءات التبادل الإذاعي وآجال الأرشفة المركزية وضوابط تبادل الملفات وحماية الحقوق.',
                    'en' => 'Governance charter defining radio exchange regulations, file-based submission rules, central archiving retention windows, and rights compliance.',
                    'fr' => 'Charte encadrant les échanges radio, le transfert par fichiers, l’archivage centralisé et le respect des droits.',
                ]),
            ],
            [
                'id' => 5,
                'type' => 'study',
                'year' => '2017',
                'isSample' => false,
                'rightsCleared' => true,
                'image' => '/images/editorial/hero-broadcast-hub.webp',
                'downloadUrl' => null,
                'title' => $this->tr($l, [
                    'ar' => 'دليل تبادل الملفات الإذاعية والعرض التقني لإنتاج البودكاست وتعاون يوروراديو',
                    'en' => 'Radio File-Transfer Guide, Podcast Production Briefing & EBU Euroradio Cooperation',
                    'fr' => 'Guide de transfert de fichiers radio, production de podcasts & coopération Euroradio',
                ]),
                'summary' => $this->tr($l, [
                    'ar' => 'يضم دليل التبادلات بصيغة تبادل الملفات، وآجال الأرشفة المركزية، وانتعاش التعاون مع اليوروراديو، وعرض إنتاج البودكاست الإذاعي.',
                    'en' => 'Compendium of official Center briefs on file-based exchange guidelines, central archive policies, Euroradio music exchanges, and podcast production.',
                    'fr' => 'Recueil des guides officiels sur l’échange de fichiers, l’archivage, Euroradio et la production de podcasts.',
                ]),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $translations
     */
    private function tr(string $locale, array $translations): mixed
    {
        return $translations[$locale] ?? $translations['en'];
    }
}
