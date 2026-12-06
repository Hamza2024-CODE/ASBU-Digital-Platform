<?php

namespace App\Domain\Showcase\Services;

use App\Domain\Shared\Support\LocaleRegistry;

final class InstitutionalShowcaseService
{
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
            'director' => [
                'name' => $this->tr($l, [
                    'ar' => 'محسن كريم سليماني',
                    'en' => 'Mohsen Karim Slimani',
                    'fr' => 'Mohsen Karim Slimani',
                ]),
                'title' => $this->tr($l, [
                    'ar' => 'مدير المركز العربي لتبادل الأخبار والبرامج',
                    'en' => 'Director of the Arab News and Programs Exchange Center',
                    'fr' => 'Directeur du Centre Arabe d’Échange d’Informations et de Programmes',
                ]),
                'image' => '/images/official/center-director.webp',
                'bio' => $this->tr($l, [
                    'ar' => 'انتُخب من قبل الجمعية العامة لاتحاد إذاعات الدول العربية في تونس، وله مسيرة مهنية في الإذاعة الجزائرية شملت إدارة القناة الإذاعية الأولى وإذاعة الجزائر الدولية ورئاسة التحرير المركزي والنيابة الأولى لرئيس اللجنة الدائمة للإذاعة في الاتحاد (ملاحظة: تخضع بيانات الإدارة للتحديث الدوري من لوحة التحكم).',
                    'en' => 'Elected by the ASBU General Assembly in Tunis, following senior editorial and broadcasting leadership across Algerian Radio including Director of Channel 1 and Radio Algeria International (note: management details are CMS-updatable).',
                    'fr' => 'Élu par l’Assemblée générale de l’ASBU à Tunis, après un parcours de direction éditoriale et radiophonique à la Radio Algérienne (note : fiche direction éditable via le CMS).',
                ]),
            ],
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
                'code' => 'founded-legacy',
                'value' => '1980',
                'unit' => '',
                'isSample' => false,
                'label' => $this->tr($l, [
                    'ar' => 'سنة تأسيس المركز (ومقره بالجزائر 1987)',
                    'en' => 'Center Founded (Algiers HQ since 1987)',
                    'fr' => 'Année de création (Siège à Alger 1987)',
                ]),
                'trend' => [1980, 1987, 2017, 2024, 2026],
            ],
            [
                'code' => 'operation-window',
                'value' => '24/7',
                'unit' => '',
                'isSample' => false,
                'label' => $this->tr($l, [
                    'ar' => 'استمرارية التنسيق والتشغيل عبر MENOS وASBU Cloud',
                    'en' => 'Continuous Operations on MENOS & ASBU Cloud',
                    'fr' => 'Exploitation continue sur MENOS & ASBU Cloud',
                ]),
                'trend' => [24, 24, 24, 24, 24],
            ],
            [
                'code' => 'sample-contributing-broadcasters',
                'value' => '20+',
                'unit' => $this->tr($l, ['ar' => 'مؤشر تجريبي', 'en' => 'Sample KPI', 'fr' => 'Indicateur modèle']),
                'isSample' => true,
                'label' => $this->tr($l, [
                    'ar' => 'الهيئات الإذاعية والتلفزيونية المساهمة (يُحدّث من CMS)',
                    'en' => 'Contributing Member Broadcasters (CMS Editable)',
                    'fr' => 'Organismes contributeurs (Éditable CMS)',
                ]),
                'trend' => [14, 16, 18, 20, 22],
            ],
            [
                'code' => 'sample-exchanged-items',
                'value' => 'CMS',
                'unit' => $this->tr($l, ['ar' => 'بانتظار الإدخال الرسمي', 'en' => 'Pending Official Entry', 'fr' => 'À saisir officiellement']),
                'isSample' => true,
                'label' => $this->tr($l, [
                    'ar' => 'حجم المواد المتبادلة وساعات البث (إدخال دوري من الإدارة)',
                    'en' => 'Exchanged Items & Broadcast Hours (Periodic CMS Input)',
                    'fr' => 'Volume d’échanges & heures de diffusion (Saisie CMS)',
                ]),
                'trend' => [45, 58, 72, 84, 96],
            ],
        ];
    }

    /**
     * Media calendar prototype events.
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
                'isSample' => true,
                'date' => '2026-12-18',
                'location' => $this->tr($l, ['ar' => 'الجزائر العاصمة', 'en' => 'Algiers, Algeria', 'fr' => 'Alger, Algérie']),
                'type' => $this->tr($l, ['ar' => 'اجتماع تنسيقي', 'en' => 'Coordination Meeting', 'fr' => 'Réunion de coordination']),
                'title' => $this->tr($l, [
                    'ar' => 'الاجتماع التنسيقي الدوري لمنسقي التبادل الإخباري (نموذج عرض)',
                    'en' => 'Periodic Coordination Forum for News Exchange Desks (Prototype)',
                    'fr' => 'Forum de coordination périodique des échanges d’informations (Modèle)',
                ]),
            ],
            [
                'slug' => 'asbu-cloud-engineering-workshop',
                'status' => 'upcoming',
                'isSample' => true,
                'date' => '2027-01-22',
                'location' => $this->tr($l, ['ar' => 'الجزائر / عبر الإنترنت', 'en' => 'Algiers / Hybrid', 'fr' => 'Alger / Hybride']),
                'type' => $this->tr($l, ['ar' => 'ورشة تقنية', 'en' => 'Technical Workshop', 'fr' => 'Atelier technique']),
                'title' => $this->tr($l, [
                    'ar' => 'ورشة تطوير تدفقات التبادل السحابي عبر ASBU Cloud وMENOS (نموذج عرض)',
                    'en' => 'ASBU Cloud & MENOS Engineering Workflow Workshop (Prototype)',
                    'fr' => 'Atelier technique sur les flux ASBU Cloud & MENOS (Modèle)',
                ]),
            ],
            [
                'slug' => 'inter-union-liaison-review',
                'status' => 'past',
                'isSample' => true,
                'date' => '2026-10-14',
                'location' => $this->tr($l, ['ar' => 'تونس / الجزائر', 'en' => 'Tunis / Algiers', 'fr' => 'Tunis / Alger']),
                'type' => $this->tr($l, ['ar' => 'لقاء شراكة', 'en' => 'Partnership Meeting', 'fr' => 'Rencontre partenariale']),
                'title' => $this->tr($l, [
                    'ar' => 'اجتماع متابعة مشاريع التعاون مع الاتحادات الإعلامية الشريكة (نموذج عرض)',
                    'en' => 'Joint Cooperation Review with Partner Broadcasting Unions (Prototype)',
                    'fr' => 'Suivi de la coopération avec les unions audiovisuelles partenaires (Modèle)',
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
                'year' => '2026',
                'isSample' => true,
                'rightsCleared' => true,
                'title' => $this->tr($l, [
                    'ar' => 'التقرير التعريفي السنوي للمركز العربي لتبادل الأخبار والبرامج (نموذج PDF)',
                    'en' => 'ASBU Center Annual Institutional Overview Report (Sample PDF)',
                    'fr' => 'Rapport annuel de présentation du Centre ASBU (Modèle PDF)',
                ]),
                'summary' => $this->tr($l, [
                    'ar' => 'وثيقة تعريفية مصرح بنشرها تستعرض نشاط المركز ومنظومتي MENOS وASBU Cloud.',
                    'en' => 'Publicly cleared report summarizing Center activities across MENOS and ASBU Cloud.',
                    'fr' => 'Document public autorisé présentant les activités sur MENOS et ASBU Cloud.',
                ]),
            ],
            [
                'id' => 2,
                'type' => 'study',
                'year' => '2026',
                'isSample' => true,
                'rightsCleared' => true,
                'title' => $this->tr($l, [
                    'ar' => 'الدليل التقني لمعايير التبادل الرقمي السحابي (نموذج عرض)',
                    'en' => 'Technical Guide for Cloud & DTV Digital Exchange Standards (Sample)',
                    'fr' => 'Guide technique des normes d’échange numérique Cloud & DTV (Modèle)',
                ]),
                'summary' => $this->tr($l, [
                    'ar' => 'مرجع تقني موجه للمهندسين ومنسقي الأخبار بالهيئات الإذاعية والتلفزيونية الأعضاء.',
                    'en' => 'Engineering reference supporting member broadcasters on digital contribution workflows.',
                    'fr' => 'Référentiel d’ingénierie destiné aux organismes membres sur les flux numériques.',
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
