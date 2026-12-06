<?php

namespace App\Domain\Showcase\Services;

final class InstitutionalReferenceCatalog
{
    /**
     * @return array<string, mixed>
     */
    public function directorProfile(string $l): array
    {
        return [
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
            'birthYear' => 1963,
            'degree' => $this->tr($l, [
                'ar' => 'ليسانس في العلوم السياسية (1986)',
                'en' => 'Bachelor’s Degree in Political Science (1986)',
                'fr' => 'Licence en Sciences Politiques (1986)',
            ]),
            'electedDate' => $this->tr($l, [
                'ar' => '18 ديسمبر 2017 (الجمعية العامة للاتحاد بتونس)',
                'en' => '18 December 2017 (ASBU General Assembly, Tunis)',
                'fr' => '18 décembre 2017 (Assemblée générale de l’ASBU, Tunis)',
            ]),
            'assumptionDate' => $this->tr($l, [
                'ar' => '15 جانفي (تسلّم المهام)',
                'en' => '15 January (Assumption of office)',
                'fr' => '15 janvier (Prise de fonction)',
            ]),
            'bio' => $this->tr($l, [
                'ar' => 'مولود في عام 1963، ومتحصل على شهادة الليسانس في العلوم السياسية سنة 1986. انتُخب من قبل الجمعية العامة لاتحاد إذاعات الدول العربية المنعقدة في تونس بتاريخ 18 ديسمبر 2017. يتمتع بمسيرة مهنية متميزة في الإذاعة الجزائرية حيث نشّط وأعدّ برامج سياسية لعدة سنوات وغطّى أبرز الأحداث السياسية والاقتصادية في الجزائر خلال عشرية التسعينات، وتدرّج في عدة مناصب قيادية وتحريرية عليا.',
                'en' => 'Born in 1963 and holding a Political Science degree (1986), Mohsen Karim Slimani was elected by the ASBU General Assembly in Tunis on 18 December 2017. He built an extensive career at Algerian Radio producing and anchoring political programming throughout the 1990s before holding senior channel and editorial leadership positions.',
                'fr' => 'Né en 1963 et titulaire d’une licence en sciences politiques (1986), Mohsen Karim Slimani a été élu par l’Assemblée générale de l’ASBU à Tunis le 18 décembre 2017. Il a mené une riche carrière à la Radio Algérienne avant d’occuper plusieurs fonctions de direction éditoriale et de chaînes.',
            ]),
            'careerMilestones' => $this->tr($l, [
                'ar' => [
                    'نائب رئيس التحرير لمدة أربع سنوات',
                    'رئيس تحرير مركزي لمدة سنتين',
                    'مدير القناة الإذاعية الأولى لمدة ثلاث سنوات',
                    'مدير إذاعة الجزائر الدولية لمدة تسع سنوات',
                    'مستشار المدير العام للإذاعة الجزائرية مكلف بالإذاعات الموضوعاتية',
                    'رئيس لجنة ترقية الصحافيين في الإذاعة الجزائرية',
                    'مستشار وزير العمل والشؤون الاجتماعية مكلف بالاتصال لمدة سنة ونصف',
                    'منشط لبرنامج تلفزيوني («تداول») أثناء الانتخابات الرئاسية لعام 1999',
                    'النائب الأول لرئيس اللجنة الدائمة للإذاعة في اتحاد إذاعات الدول العربية',
                ],
                'en' => [
                    'Deputy Editor-in-Chief (4 years)',
                    'Central Editor-in-Chief (2 years)',
                    'Director of Algerian Radio Channel 1 (3 years)',
                    'Director of Radio Algeria International (9 years)',
                    'Advisor to the Director General of Algerian Radio for Thematic Stations',
                    'Chair of the Journalists Promotion Committee at Algerian Radio',
                    'Communication Advisor to the Minister of Labour and Social Affairs (1.5 years)',
                    'Television Anchor for the political program “Tadawul” during the 1999 Presidential Election',
                    'First Vice-Chair of the ASBU Standing Radio Committee',
                ],
                'fr' => [
                    'Rédacteur en chef adjoint (4 ans)',
                    'Rédacteur en chef central (2 ans)',
                    'Directeur de la Chaîne 1 de la Radio Algérienne (3 ans)',
                    'Directeur de Radio Algérie Internationale (9 ans)',
                    'Conseiller du Directeur général chargé des radios thématiques',
                    'Président de la commission de promotion des journalistes à la Radio Algérienne',
                    'Conseiller chargé de la communication au ministère du Travail (1 an et demi)',
                    'Animateur de l’émission télévisée « Tadawul » lors de la présidentielle de 1999',
                    'Premier vice-président du Comité permanent de la radio de l’ASBU',
                ],
            ]),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function unionOverview(string $l): array
    {
        return [
            'name' => $this->tr($l, [
                'ar' => 'اتحاد إذاعات الدول العربية (ASBU)',
                'en' => 'Arab States Broadcasting Union (ASBU)',
                'fr' => 'Union de Radiodiffusion des États Arabes (ASBU)',
            ]),
            'foundedLabel' => $this->tr($l, [
                'ar' => 'تأسس في فبراير/شباط 1969 بالخرطوم',
                'en' => 'Established in February 1969 in Khartoum',
                'fr' => 'Fondée en février 1969 à Khartoum',
            ]),
            'headquartersImage' => '/images/official/asbu-union-hq.webp',
            'summary' => $this->tr($l, [
                'ar' => 'منظمة مهنية عربية عريقة أُنشئت في فبراير/شباط 1969 بالخرطوم بهدف تقوية الروابط وتوثيق التعاون بين إذاعات الدول العربية الصوتية والمرئية وتطوير إنتاجها شكلاً ومضموناً. يتمتع الاتحاد بمكانة دولية مرموقة وهو عضو نشيط في اتحاد الإذاعات العالمي.',
                'en' => 'A historic Arab professional broadcasting organization founded in February 1969 in Khartoum to strengthen ties, deepen cooperation among Arab radio and television broadcasters, and advance production quality in form and substance, while actively partnering across international broadcasting unions.',
                'fr' => 'Organisation professionnelle arabe historique créée en février 1969 à Khartoum pour renforcer la coopération entre les radiodiffuseurs arabes et développer leurs productions radiophoniques et télévisuelles.',
            ]),
            'sportsRightsNote' => $this->tr($l, [
                'ar' => 'يبذل الاتحاد مساعي هامة للحصول على حقوق بث البطولات والأحداث الرياضية الكبرى لهيئاته الأعضاء وتغطيتها بأسعار وشروط ميسّرة.',
                'en' => 'ASBU actively negotiates major sports broadcast rights and coverage packages on accessible terms for its member organizations.',
                'fr' => 'L’ASBU œuvre activement à l’acquisition des droits de diffusion sportive à des conditions accessibles pour ses membres.',
            ]),
            'menosSummary' => $this->tr($l, [
                'ar' => 'في أوائل عام 2009 أطلق الاتحاد رسمياً نظام «مينوس» (MENOS) متعدد الوسائط عبر الأقمار الصناعية، وهو الأول من نوعه عالمياً بتشبيك ثنائي الاتجاه عبر بروتوكول الإنترنت IP مع أدوات تنسيق وقيمة مضافة متكاملة.',
                'en' => 'In early 2009, ASBU officially launched MENOS, a pioneering two-way IP-over-satellite multimedia exchange network providing automated scheduling, coordination tools, and high-reliability delivery.',
                'fr' => 'Début 2009, l’ASBU a lancé MENOS, premier système mondial d’échange multimédia bidirectionnel sur IP par satellite doté d’outils complets de coordination.',
            ]),
            'menosAwards' => $this->tr($l, [
                'ar' => [
                    'جائزة الابتكار — المؤتمر العالمي للإذاعة والتلفزيون IBC 2009',
                    'جائزة المحكمين لأكثر المشاريع تأثيراً — IBC 2009',
                    'جائزة الاستوديوهات الرقمية كأكثر المشاريع ابتكاراً لعام 2010',
                ],
                'en' => [
                    'IBC 2009 Innovation Award',
                    'IBC 2009 Judges’ Prize for Most Influential Project',
                    'Digital Studios 2010 Most Innovative Project Award',
                ],
                'fr' => [
                    'Prix de l’Innovation — IBC 2009',
                    'Prix du Jury du projet le plus influent — IBC 2009',
                    'Prix Digital Studios 2010 du projet le plus innovant',
                ],
            ]),
            'membershipTypes' => [
                [
                    'key' => 'active',
                    'title' => $this->tr($l, ['ar' => 'الأعضاء العاملون', 'en' => 'Active Members', 'fr' => 'Membres actifs']),
                    'description' => $this->tr($l, [
                        'ar' => 'تقتصر على هيئات الإذاعة والتلفزيون الوطنية التابعة للدول العربية التي تعيّنها دولها كأعضاء عاملين في الاتحاد.',
                        'en' => 'National public radio and television corporations designated by Arab League member states.',
                        'fr' => 'Organismes nationaux de radio et de télévision désignés par les États arabes.',
                    ]),
                ],
                [
                    'key' => 'associate',
                    'title' => $this->tr($l, ['ar' => 'الأعضاء المشاركون', 'en' => 'Associate Members', 'fr' => 'Membres associés']),
                    'description' => $this->tr($l, [
                        'ar' => 'هيئات الإذاعة والتلفزيون التي تبث كلياً أو جزئياً بالعربية وتملكها أموال عربية وتلتزم بميثاق الشرف الإعلامي العربي وبموافقة 3/4 الجمعية العامة.',
                        'en' => 'Arabic-broadcasting public/private stations adhering to the Arab Media Honor Charter, approved by a three-quarters General Assembly vote.',
                        'fr' => 'Diffuseurs émettant en arabe, adhérant à la Charte d’honneur médiatique arabe, admis à la majorité des 3/4.',
                    ]),
                ],
                [
                    'key' => 'affiliated',
                    'title' => $this->tr($l, ['ar' => 'الأعضاء المنتسبون', 'en' => 'Affiliated Members', 'fr' => 'Membres affiliés']),
                    'description' => $this->tr($l, [
                        'ar' => 'هيئات الإذاعة والتلفزيون الأخرى التي توافق الجمعية العامة بأغلبية ثلاثة أرباع أعضائها العاملين على قبولها.',
                        'en' => 'Other international broadcasters admitted by a three-quarters majority of active General Assembly members.',
                        'fr' => 'Autres organismes de radiodiffusion admis par une majorité des 3/4 des membres actifs.',
                    ]),
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function operationalTeams(string $l): array
    {
        return [
            'tv' => [
                'description' => $this->tr($l, [
                    'ar' => 'يؤمّن قسم تنسيق التبادلات التلفزيونية ثلاث حقائب إخبارية يومية وتبادلين رياضيين أسبوعيين وبرامج منوعة طوال الأسبوع، مع شبكة تبادل ثنائية محمية عبر MENOS وDTV وMENOS Cloud.',
                    'en' => 'Coordinating 3 daily news packages, 2 weekly sports exchanges, diverse weekly programming, and secure bilateral TV feeds across MENOS, ASBU DTV, and MENOS Cloud.',
                    'fr' => 'Coordination de 3 paquets d’actualités quotidiens, 2 échanges sportifs hebdomadaires et liaisons bilatérales sécurisées sur MENOS, DTV et Cloud.',
                ]),
                'serviceHours' => $this->tr($l, [
                    'ar' => 'يومياً من 08:00 إلى 20:00 بتوقيت الجزائر (بما فيها الأعياد والعطل الرسمية)',
                    'en' => '08:00 – 20:00 Algiers time, 365 days/year (including holidays)',
                    'fr' => 'Tous les jours de 08h00 à 20h00 (heure d’Alger), jours fériés inclus',
                ]),
                'schedule' => $this->tr($l, [
                    'ar' => '3 حقائب إخبارية يومية · تبادلان رياضيان أسبوعياً · 8 ساعات معدل ثنائيات يومي',
                    'en' => '3 daily news bags · 2 weekly sports packages · 8h/day avg. bilateral feeds',
                    'fr' => '3 paquets news/jour · 2 éditions sport/semaine · 8h/jour bilatéral moyen',
                ]),
                'phones' => ['(+213) 20 40 62 92', '(+213) 20 40 53 92'],
                'email' => 'coord@asbucenter.dz',
                'members' => [
                    ['name' => $this->tr($l, ['ar' => 'محمد أحمد ابراهيم', 'en' => 'Mohamed Ahmed Ibrahim', 'fr' => 'Mohamed Ahmed Ibrahim']), 'role' => $this->tr($l, ['ar' => 'رئيس قسم تبادل الأخبار', 'en' => 'Head of News Exchange Department', 'fr' => 'Chef du département Échange d’Informations'])],
                    ['name' => $this->tr($l, ['ar' => 'سليمان ازرو', 'en' => 'Slimane Azrou', 'fr' => 'Slimane Azrou']), 'role' => $this->tr($l, ['ar' => 'مسؤول التبادلات البرامجية', 'en' => 'Program Exchange Officer', 'fr' => 'Responsable des échanges de programmes'])],
                    ['name' => $this->tr($l, ['ar' => 'العربي ميغاري', 'en' => 'Larbi Mighari', 'fr' => 'Larbi Mighari']), 'role' => $this->tr($l, ['ar' => 'مسؤول التبادلات الرياضية', 'en' => 'Sports Exchange Officer', 'fr' => 'Responsable des échanges sportifs'])],
                    ['name' => $this->tr($l, ['ar' => 'صفاء أحمد', 'en' => 'Safaa Ahmed', 'fr' => 'Safaa Ahmed']), 'role' => $this->tr($l, ['ar' => 'منسقة الأخبار', 'en' => 'News Coordinator', 'fr' => 'Coordinatrice des informations'])],
                    ['name' => $this->tr($l, ['ar' => 'هشام حراث', 'en' => 'Hichem Harrath', 'fr' => 'Hichem Harrath']), 'role' => $this->tr($l, ['ar' => 'مساعد التنسيق التلفزي', 'en' => 'TV Coordination Assistant', 'fr' => 'Assistant de coordination TV'])],
                    ['name' => $this->tr($l, ['ar' => 'ويس الداودي زكية', 'en' => 'Ouiss Daoudi Zakia', 'fr' => 'Ouiss Daoudi Zakia']), 'role' => $this->tr($l, ['ar' => 'مساعدة التنسيق التلفزي', 'en' => 'TV Coordination Assistant', 'fr' => 'Assistante de coordination TV'])],
                    ['name' => $this->tr($l, ['ar' => 'نعيمة كعباش', 'en' => 'Naima Kaabache', 'fr' => 'Naima Kaabache']), 'role' => $this->tr($l, ['ar' => 'مساعدة التنسيق التلفزي', 'en' => 'TV Coordination Assistant', 'fr' => 'Assistante de coordination TV'])],
                    ['name' => $this->tr($l, ['ar' => 'فريدة خميسي', 'en' => 'Farida Khemissi', 'fr' => 'Farida Khemissi']), 'role' => $this->tr($l, ['ar' => 'مساعدة التنسيق التلفزي', 'en' => 'TV Coordination Assistant', 'fr' => 'Assistante de coordination TV'])],
                ],
            ],
            'radio' => [
                'description' => $this->tr($l, [
                    'ar' => 'تنظيم التبادلات الإذاعية الجماعية والثنائية والإنتاج المشترك والتعاون الدولي (بما في ذلك اليوم العالمي للإذاعة في 13 فبراير والتبادل الموسيقي الشهري مع يوروراديو EBU Euroradio) عبر منظومة المينوس والفضاء السحابي.',
                    'en' => 'Coordinating collective, bilateral, and co-production radio exchanges alongside international collaborations including UNESCO World Radio Day (13 Feb) and monthly Arabic music exchanges with EBU Euroradio.',
                    'fr' => 'Organisation des échanges radiophoniques collectifs, bilatéraux, coproductions et coopération avec Euroradio (UER) et l’UNESCO (13 février).',
                ]),
                'summary' => $this->tr($l, [
                    'ar' => 'التبادلات الجماعية · التبادلات الثنائية · الإنتاج الإذاعي المشترك · التعاون الدولي ويوروراديو',
                    'en' => 'Collective Exchanges · Bilateral Feeds · Radio Co-Production · International & Euroradio Liaison',
                    'fr' => 'Échanges collectifs · Liaisons bilatérales · Coproduction radio · Coopération Euroradio',
                ]),
                'phones' => ['(+213) 20 27 72 67'],
                'email' => 'coord.radio@asbumenos.net',
                'members' => [
                    ['name' => $this->tr($l, ['ar' => 'سفيان بوكعباش', 'en' => 'Sofiane Boukaabache', 'fr' => 'Sofiane Boukaabache']), 'role' => $this->tr($l, ['ar' => 'مسؤول التبادلات الإذاعية', 'en' => 'Radio Exchanges Officer', 'fr' => 'Responsable des échanges radio'])],
                    ['name' => $this->tr($l, ['ar' => 'علاء حسين محمد', 'en' => 'Alaa Hussein Mohamed', 'fr' => 'Alaa Hussein Mohamed']), 'role' => $this->tr($l, ['ar' => 'منسق التبادلات الإذاعية', 'en' => 'Radio Exchange Coordinator', 'fr' => 'Coordinateur des échanges radio'])],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function technicalApps(string $l): array
    {
        $exchangesWebUrl = 'https://www.asbucenter.org/apps/asbu_exchanges/index.html';

        return [
            [
                'key' => 'menos-exchg',
                'name' => $this->tr($l, [
                    'ar' => 'واجهة التبادلات الإذاعية والتلفزيونية',
                    'en' => 'Radio & TV Exchanges Web Interface (MENOS)',
                    'fr' => 'Interface des échanges Radio & TV (MENOS)',
                ]),
                'subtitle' => $this->tr($l, ['ar' => 'ASBU Exchanges on the WEB · لوحة التبادل الحية', 'en' => 'ASBU Exchanges on the WEB · Live Dashboard', 'fr' => 'ASBU Exchanges on the WEB · Tableau en direct']),
                'url' => $exchangesWebUrl,
                'description' => $this->tr($l, [
                    'ar' => 'الواجهة الرقمية المباشرة لمتابعة التبادلات الإذاعية والتلفزيونية الجماعية والثنائية عبر شبكة المينوس وإدارة التدفقات والأرشفة المركزية.',
                    'en' => 'Live operational dashboard on ASBU Exchanges on the WEB for monitoring MENOS collective & bilateral feeds, bookings, and central archiving.',
                    'fr' => 'Tableau opérationnel en direct sur ASBU Exchanges on the WEB pour suivre les échanges MENOS collectifs et bilatéraux.',
                ]),
            ],
            [
                'key' => 'radio-schedule',
                'name' => $this->tr($l, [
                    'ar' => 'جدول الاستخدام للمواد الإذاعية',
                    'en' => 'Radio Material Usage Schedule',
                    'fr' => 'Calendrier d’utilisation des contenus radio',
                ]),
                'subtitle' => $this->tr($l, ['ar' => 'منظومة تنسيق البث الصوتي وطلبات القنوات', 'en' => 'Audio Exchange Scheduling & Booking', 'fr' => 'Planification et réservation des échanges audio']),
                'url' => $exchangesWebUrl,
                'description' => $this->tr($l, [
                    'ar' => 'بوابة جدولة المواد الصوتية والإخبارية والبرامج الإذاعية المتبادلة وتأكيد مواعيد الإرسال والاستقبال للهيئات الأعضاء.',
                    'en' => 'Dedicated online schedule for coordinating audio feeds, radio news packages, and transmission slots across member broadcasters.',
                    'fr' => 'Portail dédié à la planification des flux audio et des créneaux d’échange radiophonique entre organismes membres.',
                ]),
            ],
            [
                'key' => 'dtv-booking',
                'name' => 'DTV Booking Request Web App',
                'subtitle' => $this->tr($l, ['ar' => 'طلب حجز عبر القنوات الرقمية DTV', 'en' => 'DTV Reservation Request Portal', 'fr' => 'Demandes de réservation DTV']),
                'url' => $exchangesWebUrl,
                'description' => $this->tr($l, [
                    'ar' => 'تطبيق حجز السعات والمواعيد على قنوات التلفزيون الرقمي (DTV) وتأكيد المعطيات المدارية بالتنسيق المباشر مع مركزي عرب سات ويوتلسات.',
                    'en' => 'Web application for submitting digital TV (DTV) booking requests with transponder parameters, orbit footprint telemetry, and NOC confirmation.',
                    'fr' => 'Application web de réservation DTV avec paramètres satellitaires et validation auprès de la coordination TV.',
                ]),
            ],
            [
                'key' => 'dtv-planning',
                'name' => 'DTV Exchanges Web App',
                'subtitle' => $this->tr($l, ['ar' => 'تخطيط التبادلات التلفزيونية DVB-S2 (6 قنوات)', 'en' => 'TV Exchanges Planning Grid (Arabsat & Eutelsat)', 'fr' => 'Grille de planification des échanges TV DTV']),
                'url' => $exchangesWebUrl,
                'description' => $this->tr($l, [
                    'ar' => 'مخطط التوقيت اليومي للتبادلات التلفزيونية عبر قنوات ASBU DTV الست على عرب سات 5A (30.5°E) ويوتلسات E21B (21°E) بتقنيتي SD وHD.',
                    'en' => 'Live timeline grid planning ASBU’s 6 DVB-S2 exchange channels across Arabsat 5A (30.5°E) and Eutelsat E21B (21°E) in SD and merged HD.',
                    'fr' => 'Grille horaire des 6 canaux DVB-S2 sur Arabsat 5A (30.5°E) et Eutelsat E21B (21°E) en SD et HD.',
                ]),
            ],
            [
                'key' => 'asbu-support',
                'name' => 'ASBU Support Application',
                'subtitle' => $this->tr($l, ['ar' => 'متابعة الأعطال والدعم الفني 24/7', 'en' => '24/7 Fault Ticketing & Technical Support', 'fr' => 'Support technique et tickets d’incidents 24/7']),
                'url' => 'http://support.asbumenos.net',
                'description' => $this->tr($l, [
                    'ar' => 'تطبيق لمتابعة أعطال المحطات الطرفية لمينوس والمحطات الأرضية، يرسل إشعارات آلية بالبريد الإلكتروني ويوثق المعالجات والإحصاءات الدورية بالتعاون مع نيوتيك.',
                    'en' => 'Dedicated online ticketing system tracking MENOS and Earth station incidents with real-time notifications, NOC diagnostics, and reliability reports.',
                    'fr' => 'Application en ligne de suivi des incidents des stations MENOS et terriennes avec notifications par e-mail et statistiques périodiques.',
                ]),
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function engineeringDivisions(string $l): array
    {
        return [
            [
                'key' => 'noc-mcr',
                'title' => $this->tr($l, ['ar' => 'مركز التشغيل والمراقبة التقنية (NOC / MCR)', 'en' => 'Network Operations Center (NOC) & Master Control Room (MCR)', 'fr' => 'Centre d’exploitation (NOC) & Régie finale (MCR)']),
                'summary' => $this->tr($l, [
                    'ar' => 'ضمان التنفيذ الهندسي للتبادلات الجماعية والثنائية، وتجميع وتركيب الحقائب التلفزيونية اليومية، وضمان جاهزية السعات الساتلية والمحطة المركزية لمينوس وتأهيل مهندسي الهيئات بالتنسيق مع عربسات ومؤسسة البث الجزائري المستضيفة (TDA).',
                    'en' => 'Oversees engineering execution of collective/bilateral feeds, daily TV package assembly, central MENOS hub readiness, remote terminal support, Arabsat frequency alignment, and TDA infrastructure hosting in Algiers.',
                    'fr' => 'Assure l’exécution technique des échanges, l’assemblage des paquets TV quotidiens, la disponibilité du hub MENOS, la coordination avec Arabsat et l’infrastructure hébergée chez TDA.',
                ]),
                'highlights' => $this->tr($l, [
                    'ar' => ['تجميع الحقائب التلفزيونية اليومية', 'تسهيل الضبط والتوجيه مع عربسات ومواجهة التشويش', 'الشراكة الهندسية مع مؤسسة البث الجزائري TDA'],
                    'en' => ['Daily TV news package compilation & MCR monitoring', 'Arabsat RF calibration & interference mitigation', 'Infrastructure hosting with Algerian Broadcasting Corp. (TDA)'],
                    'fr' => ['Compilation des journaux quotidiens & contrôle MCR', 'Calibration RF avec Arabsat et gestion du brouillage', 'Infrastructure hébergée avec TDA Algérie'],
                ]),
            ],
            [
                'key' => 'menos-virtual',
                'title' => $this->tr($l, ['ar' => 'نظام المينوس والشبكات التقديرية', 'en' => 'MENOS Platform & Virtual Private Networks', 'fr' => 'Système MENOS & Réseaux Virtuels Privés']),
                'summary' => $this->tr($l, [
                    'ar' => 'طُوّر بالتعاون مع شركة نيوتيك (Newtec)، ويوفر الحجوزات الآلية وهواتف المينوس التنسيقية والمؤتمرات الصوتية والأرشفة المركزية وواجهات المراقبة، كما أتاح تأسيس شبكات تقديرية خاصة لكل من السعودية والسودان والجزائر والعراق.',
                    'en' => 'Developed with Newtec, combining automated bookings, MENOS coordination phones, audio conferencing, and central archiving, while powering dedicated national virtual networks for Saudi Arabia, Sudan, Algeria, and Iraq.',
                    'fr' => 'Développé avec Newtec, offrant réservations automatisées, téléphonie/conférence audio, archivage central et réseaux virtuels dédiés pour l’Arabie Saoudite, le Soudan, l’Algérie et l’Irak.',
                ]),
                'highlights' => $this->tr($l, [
                    'ar' => ['شراكة تكنولوجية مع شركة نيوتيك (Newtec)', 'شبكات تقديرية خاصة: السعودية، السودان، الجزائر، العراق', 'هواتف تنسيقية، مؤتمرات صوتية وأرشفة مركزية'],
                    'en' => ['Co-engineered with Newtec', 'Active Virtual Networks: Saudi Arabia, Sudan, Algeria, Iraq', 'Integrated coordination telephony, audio conferencing & archiving'],
                    'fr' => ['Co-développé avec Newtec', 'Réseaux virtuels : Arabie Saoudite, Soudan, Algérie, Irak', 'Téléphonie de coordination et archivage centralisé'],
                ]),
            ],
            [
                'key' => 'dvbs2-channels',
                'title' => $this->tr($l, ['ar' => 'قنوات تبادل التلفزيون الرقمي DVB-S2 (6 قنوات)', 'en' => '6 DVB-S2 Digital TV Exchange Channels (Arabsat & Eutelsat)', 'fr' => '6 Canaux TV numériques DVB-S2 (Arabsat & Eutelsat)']),
                'summary' => $this->tr($l, [
                    'ar' => 'تغطي المنطقة العربية كاملة عبر 6 قنوات: القنوات 1 و2 و3 على القمر عربسات 5A في الموقع المداري 30.5° شرقاً (بدمج القناتين 2 و3 للبث عالي الدقة HD)، و3 قنوات على القمر يوتلسات E21B في الموقع 21° شرقاً (بدمج القناتين 6 و7 للبث HD).',
                    'en' => 'Pan-Arab footprint across 6 channels: Channels 1, 2 & 3 on Arabsat 5A (30.5°E; merge Ch 2+3 for HD), plus 3 channels on Eutelsat E21B (21°E; merge Ch 6+7 for HD), scheduled via TV coordination.',
                    'fr' => 'Couverture panarabe sur 6 canaux : canaux 1-3 sur Arabsat 5A (30.5°E ; HD via 2+3) et 3 canaux sur Eutelsat E21B (21°E ; HD via 6+7).',
                ]),
                'highlights' => $this->tr($l, [
                    'ar' => ['عربسات 5A (30.5° شرقاً): القنوات 1 و2 و3 (SD / HD بدمج 2+3)', 'يوتلسات E21B (21° شرقاً): 3 قنوات (HD بدمج 6+7)', 'توجيه مسبق وتنسيق مباشر مع مركزي مراقبة عربسات ويوتلسات'],
                    'en' => ['Arabsat 5A (30.5°E): Ch 1, 2, 3 (SD / HD Ch 2+3)', 'Eutelsat E21B (21°E): 3 channels (HD Ch 6+7)', 'Pre-transmission line-up with Arabsat/Eutelsat NOC'],
                    'fr' => ['Arabsat 5A (30.5°E) : Canaux 1, 2, 3 (SD / HD 2+3)', 'Eutelsat E21B (21°E) : 3 canaux (HD 6+7)', 'Alignement préalable avec Arabsat/Eutelsat'],
                ]),
            ],
            [
                'key' => 'asbu-cloud-platform',
                'title' => $this->tr($l, ['ar' => 'الفضاء السحابي ASBU-CLOUD', 'en' => 'ASBU-CLOUD IP & Redundant Delivery', 'fr' => 'Plateforme Cloud ASBU-CLOUD']),
                'summary' => $this->tr($l, [
                    'ar' => 'أُنجز بالتعاون مع شركة ميدياكاست / بيبلوس (Byblos) لتمكين التبادلات الإذاعية والتلفزيونية المؤمّنة للفيديو والصوت والصور والنصوص عبر التدفق الحي أو الملفات المؤرشفة، مع تجهيزات رديفة في مقر الإدارة العامة بتونس ومركز التبادل بالجزائر.',
                    'en' => 'Deployed with Mediacast / Byblos for secure internet exchange of video, audio, images, and text via live streams or archive files, supported by redundant servers at Tunis Directorate and Algiers Center.',
                    'fr' => 'Déployé avec Mediacast / Byblos pour l’échange sécurisé vidéo/audio/photo/texte en direct ou par fichiers, avec redondance à Tunis et Alger.',
                ]),
                'highlights' => $this->tr($l, [
                    'ar' => ['تدفق حي Stream وأرشفة ملفات الفيديو والصوت والصور والنصوص', 'بنية رديفة مزدوجة بين تونس والجزائر', 'سلات مخصصة للأخبار والبرامج والإعلام الجديد'],
                    'en' => ['Live streaming & archived multimedia file workflows', 'Dual redundancy across Tunis HQ & Algiers Center', 'Dedicated news, program, and New Media exchange baskets'],
                    'fr' => ['Streaming en direct et archivage multimédia', 'Redondance croisée entre Tunis et Alger', 'Paniers dédiés Actualités, Programmes et Nouveaux Médias'],
                ]),
            ],
            [
                'key' => 'menos-plus-roadmap',
                'title' => $this->tr($l, ['ar' => 'الترقية إلى MENOS+ والمينوس العالمي', 'en' => 'MENOS+ & Global MENOS Modernization', 'fr' => 'Évolution MENOS+ & Global MENOS']),
                'summary' => $this->tr($l, [
                    'ar' => 'ترقية المحطة المركزية بالجزائر وتحديث المحطات الطرفية نحو MENOS+ لرفع كفاءة استغلال السعات الساتلية، والتوسع في التبادلات عالية الدقة HD، وإدماج تبادلات المينوس العالمي خارج نطاق التغطية الساتلية مع خدمات ASBU Cloud دون انقطاع.',
                    'en' => 'Seamless dual-mode upgrade of the Algiers central station to MENOS+, expanding HD throughput, virtual network features, Global MENOS coverage beyond satellite footprints, and ASBU Cloud integration.',
                    'fr' => 'Mise à niveau transparente du hub d’Alger vers MENOS+, accroissement des échanges HD, intégration Global MENOS et convergence ASBU Cloud.',
                ]),
                'highlights' => $this->tr($l, [
                    'ar' => ['انتقال تدريجي دون انقطاع في التشغيل', 'إدماج المينوس العالمي خارج المدار الساتلي', 'توسيع سعات البث عالي الدقة HD'],
                    'en' => ['Zero-downtime phased station migration', 'Global MENOS IP bridge outside satellite footprint', 'Expanded High-Definition exchange capacity'],
                    'fr' => ['Transition progressive sans interruption de service', 'Pont Global MENOS hors empreinte satellitaire', 'Capacités étendues pour la diffusion HD'],
                ]),
            ],
            [
                'key' => 'support-ticketing',
                'title' => $this->tr($l, ['ar' => 'التشغيل 24/7 وتذاكر الأعطال', 'en' => '24/7 Support & Ticketing Workflow', 'fr' => 'Exploitation 24/7 & Gestion des incidents']),
                'summary' => $this->tr($l, [
                    'ar' => 'تشغيل متواصل للمحطة المركزية والطرفيات، ومعالجة الأعطال عن بعد فور الإبلاغ مع التصعيد عند الحاجة لشركة نيوتيك، عبر بوابة التذاكر http://support.asbumenos.net التي توثّق التدخلات وتصدر إحصاءات الأعطال الدورية.',
                    'en' => 'Round-the-clock remote troubleshooting and Newtec escalation logged via support.asbumenos.net, linking Center engineers with station operators through instant email links, live notes, and audit logs.',
                    'fr' => 'Supervision continue 24/7 et suivi interactif des tickets sur support.asbumenos.net avec journalisation complète et statistiques par station.',
                ]),
                'highlights' => $this->tr($l, [
                    'ar' => ['فتح تذكرة آلية وإشعار مشغل المحطة بالبريد', 'تفاعل وتبادل ملاحظات آنية وتوثيق كامل للمساجلات', 'استخراج إحصاءات الأعطال الدورية لكل محطة'],
                    'en' => ['Automated ticket creation & operator e-mail tracking', 'Two-way real-time diagnostics log & Newtec escalation', 'Periodic station-level fault analytics'],
                    'fr' => ['Ouverture de ticket et lien de suivi par e-mail', 'Historique complet des échanges et escalade Newtec', 'Statistiques périodiques par station'],
                ]),
                'linkLabel' => 'support.asbumenos.net',
                'linkUrl' => 'http://support.asbumenos.net',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function partnerProfiles(string $l): array
    {
        return [
            [
                'code' => 'arabsat',
                'shortName' => 'ARABSAT',
                'name' => $this->tr($l, ['ar' => 'عرب سات (المؤسسة العربية للاتصالات الفضائية)', 'en' => 'Arabsat (Arab Satellite Communications Organization)', 'fr' => 'Arabsat (Organisation Arabe des Communications Spatiales)']),
                'founded' => '1976',
                'logo' => '/images/partners/arabsat.png',
                'url' => 'https://www.arabsat.com',
                'description' => $this->tr($l, [
                    'ar' => 'تأسست عام 1976 من 21 دولة عضو في جامعة الدول العربية، وتدير أسطولها من مقرها الرئيسي في الرياض ومحطتين أرضيتين بالرياض وتونس.',
                    'en' => 'Founded in 1976 by 21 Arab League states, operating from its Riyadh headquarters and ground control stations in Riyadh and Tunis.',
                    'fr' => 'Fondée en 1976 par 21 États de la Ligue arabe, pilotée depuis Riyad avec des stations de contrôle à Riyad et Tunis.',
                ]),
                'highlights' => $this->tr($l, [
                    'ar' => ['أكثر من 500 قناة تلفزيونية و200 محطة إذاعية', 'تغطية لأكثر من 100 دولة بالشرق الأوسط وإفريقيا وأوروبا وآسيا', 'أكثر من 170 مليون مشاهد في 21 دولة عربية'],
                    'en' => ['Over 500 TV channels and 200 radio stations', 'Reaches 100+ countries across MENA, Africa, Europe & Asia', 'Over 170 million viewers across 21 Arab states'],
                    'fr' => ['Plus de 500 chaînes TV et 200 radios', 'Couvre plus de 100 pays sur 4 continents', 'Plus de 170 millions de téléspectateurs'],
                ]),
            ],
            [
                'code' => 'abu',
                'shortName' => 'ABU / Asiavision',
                'name' => $this->tr($l, ['ar' => 'الاتحاد الآسيوي للإذاعة والتلفزيون وشبكة الآسيافزيون', 'en' => 'Asia-Pacific Broadcasting Union (ABU / Asiavision)', 'fr' => 'Union de Radiodiffusion Asie-Pacifique (ABU / Asiavision)']),
                'founded' => '1964 / 1984',
                'logo' => '/images/partners/abu.png',
                'description' => $this->tr($l, [
                    'ar' => 'تأسس عام 1964 كمنظمة مهنية غير تجارية في آسيا والمحيط الهادئ، وتُعد شبكة التبادل الإخباري التابعة له «الآسيافزيون» (منذ 1984) مصدراً رئيسياً للخبر من مركز عملياتها بكوالالمبور لـ 31 عضواً.',
                    'en' => 'Established in 1964 to serve Asia-Pacific broadcasters; its Asiavision TV news exchange network (since 1984, Kuala Lumpur hub) links 31+ members on a non-profit mutual-interest model.',
                    'fr' => 'Fondée en 1964 ; son réseau Asiavision (depuis 1984, basé à Kuala Lumpur) réunit 31 membres sur une base non commerciale.',
                ]),
                'highlights' => $this->tr($l, [
                    'ar' => ['نحو 16,000 خبر سنوياً عبر منصة تحويل الملفات بكوالالمبور', 'تبادل بدون كلفة وعلى أساس المصلحة المشتركة', 'تبادل يومي متبادل عبر حقيبتين على MENOS+ و124 مساهمة عربية'],
                    'en' => ['~16,000 news items/year via Kuala Lumpur file-transfer hub', 'Cost-free mutual-interest editorial exchange', '2 daily Asian bags on MENOS+ & 124 ASBU contributions'],
                    'fr' => ['Environ 16 000 sujets/an via Kuala Lumpur', 'Échange mutuel sans contrepartie commerciale', '2 paquets quotidiens sur MENOS+ & 124 contributions arabes'],
                ]),
            ],
            [
                'code' => 'aub',
                'shortName' => 'AUB / UAR',
                'name' => $this->tr($l, ['ar' => 'اتحاد الإذاعات الإفريقية', 'en' => 'African Union of Broadcasting (AUB / UAR)', 'fr' => 'Union Africaine de Radiodiffusion (UAR / AUB)']),
                'founded' => '1962 / 2006',
                'logo' => '/images/partners/aub.png',
                'description' => $this->tr($l, [
                    'ar' => 'تأسس عام 1962 باسم اتحاد هيئات الإذاعة والتلفزيون القومية الإفريقية (URTNA) وتحول إلى اتحاد الإذاعات الإفريقية AUB/UAR عام 2006 بقرار الجمعية العامة في أبوجا.',
                    'en' => 'Founded in 1962 as URTNA and transformed into the African Union of Broadcasting (AUB/UAR) in 2006 by General Assembly decision in Abuja.',
                    'fr' => 'Fondée en 1962 sous le nom d’URTNA et devenue UAR/AUB en 2006 à Abuja.',
                ]),
                'highlights' => $this->tr($l, [
                    'ar' => ['يضم هيئات الإذاعة والتلفزيون في القارة الإفريقية', 'شراكة مستمرة في تبادل الأخبار والفعاليات الرياضية القارية', 'تعاون مباشر ومشاركة دورية في اجتماعات المنسقين بالجزائر'],
                    'en' => ['Uniting national broadcasters across the African continent', 'Joint news & sports coverage including AFCON exchanges', 'Active participation in annual coordination summits in Algiers'],
                    'fr' => ['Fédère les radiodiffuseurs du continent africain', 'Échanges d’actualités et couvertures sportives africaines', 'Participation régulière aux réunions annuelles à Alger'],
                ]),
            ],
            [
                'code' => 'ebu',
                'shortName' => 'EBU / Eurovision',
                'name' => $this->tr($l, ['ar' => 'الاتحاد الأوروبي للإذاعة والتلفزيون', 'en' => 'European Broadcasting Union (EBU)', 'fr' => 'Union Européenne de Radio-Télévision (UER / EBU)']),
                'founded' => 'Eurovision & Euroradio',
                'logo' => '/images/partners/ebu.png',
                'url' => 'https://www.eurovision.net/',
                'description' => $this->tr($l, [
                    'ar' => 'أكبر تجمع للخدمة العمومية السمعية البصرية في العالم؛ يضم 73 عضواً من 56 دولة بالإضافة إلى 34 عضواً منتسباً، بأكثر من 2000 قناة ومنصة تصل لأكثر من مليار شخص بأكثر من 120 لغة عبر الأوروفزيون واليوروراديو.',
                    'en' => 'The world’s largest public service broadcasting alliance (73 members across 56 countries, 34 associates, 2,000+ channels reaching 1B+ people in 120+ languages via Eurovision & Euroradio).',
                    'fr' => 'Premier regroupement mondial de service public (73 membres dans 56 pays, 34 associés, plus de 2 000 chaînes en 120+ langues via Eurovision et Euroradio).',
                ]),
                'highlights' => $this->tr($l, [
                    'ar' => ['الأوروفزيون (Eurovision.net): تبادل إخباري ورياضي وثقافي يومي', 'اليوروراديو (Euroradio.net): تبادل موسيقي وإذاعي شهري مشترك', 'بث مباشر للندوات الدولية، الجمعية العامة للأمم المتحدة، الحج والقمم العربية'],
                    'en' => ['Eurovision.net: daily live & packaged news/sport exchange', 'Euroradio.net: monthly Arabic music & cultural audio feeds', 'Live relays of UN briefings, Arab Summits & Hajj ceremonies'],
                    'fr' => ['Eurovision.net : échanges quotidiens info, sport et culture', 'Euroradio.net : échanges musicaux mensuels et radio', 'Retransmissions ONU, Sommets arabes et Pèlerinage'],
                ]),
            ],
            [
                'code' => 'copeam',
                'shortName' => 'COPEAM',
                'name' => $this->tr($l, ['ar' => 'كوبيام (المؤتمر الدائم لمشغلي السمعي البصري المتوسطي)', 'en' => 'COPEAM (Permanent Conference of the Mediterranean Audiovisual Operators)', 'fr' => 'COPEAM (Conférence Permanente de l’Audiovisuel Méditerranéen)']),
                'founded' => '1990 / 1996',
                'logo' => '/images/partners/copeam.png',
                'description' => $this->tr($l, [
                    'ar' => 'جمعية غير ربحية دولية انطلقت في باليرمو (1990–1994) وتشكلت رسمياً بالقاهرة عام 1996، وتضم أكثر من 100 عضو متوسطي بينهم 39 هيئة بث في شراكة فاعلة عبر التبادل الجهوي المتوسطي ERNM.',
                    'en' => 'Non-profit Mediterranean audiovisual network initiated in Palermo (1990–1994) and formally established in Cairo in 1996, grouping 100+ members including 39 broadcasters through the ERNM regional exchange.',
                    'fr' => 'Association méditerranéenne née à Palerme (1990-1994) et constituée au Caire en 1996, réunissant plus de 100 membres dont 39 diffuseurs autour d’ERNM.',
                ]),
                'highlights' => $this->tr($l, [
                    'ar' => ['تنسيق التبادل الجهوي المتوسطي ERNM لهيئات الحوض المتوسطي', 'جائزة مالية سنوية مشتركة بين كوبيام وASBU لأحسن موضوع متبادل', 'تمثيل ومناوبة المركز عن هيئات عربية في بث مواضيعها الثقافية'],
                    'en' => ['Mediterranean Regional Exchange (ERNM) coordination', 'Annual COPEAM–ASBU prize for best exchanged cultural report', 'Supporting participation of Mediterranean and non-Mediterranean Arab broadcasters'],
                    'fr' => ['Coordination des échanges méditerranéens ERNM', 'Prix annuel COPEAM–ASBU du meilleur sujet échangé', 'Relais actif des sujets culturels des membres arabes'],
                ]),
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function internationalCooperation(string $l): array
    {
        return [
            [
                'key' => 'eurovision-coop',
                'title' => $this->tr($l, ['ar' => 'التعاون مع الأوروفزيون (EBU)', 'en' => 'Eurovision (EBU) Live & Daily Feeds', 'fr' => 'Coopération Eurovision (UER)']),
                'stat' => '100+ / yr',
                'description' => $this->tr($l, [
                    'ar' => 'اقتراح عشرات المواضيع العربية وترجمتها يومياً وتنزيل مئات المواضيع الدولية وإعادة بثها عبر MENOS+، إلى جانب النقل المباشر لندوات مجلس الأمن والجمعية العامة للأمم المتحدة وقائع القمة العربية وشعائر الحج.',
                    'en' => 'Translating and proposing Arab news stories daily while redistributing hundreds of international feeds on MENOS+, including live UN Security Council, General Assembly, Arab Summit, and Hajj feeds.',
                    'fr' => 'Proposition quotidienne de sujets arabes traduits, redistribution de centaines de sujets internationaux sur MENOS+ et directs ONU / Sommets arabes.',
                ]),
            ],
            [
                'key' => 'soft-news-basket',
                'title' => $this->tr($l, ['ar' => 'حقيبة الأخبار الناعمة المستحدثة على اليوروفزيون', 'en' => 'Eurovision Arab Soft-News Weekly Basket', 'fr' => 'Panier hebdomadaire « Soft News » sur Eurovision']),
                'stat' => '50+ / 177',
                'description' => $this->tr($l, [
                    'ar' => 'أُطلقت بمبادرة من المركز في 1 أغسطس 2021 كل سبت وأحد للأخبار الثقافية والاجتماعية والأثرية من الهيئات غير المتوسطية (البحرين، السعودية، اليمن، العراق، عُمان، الإمارات، السودان) بإرسال أكثر من 50 حقيبة ضمّت 177 خبراً ناعماً.',
                    'en' => 'Launched by the Center on 1 August 2021 every weekend featuring cultural, social, and heritage packages from non-Mediterranean Arab members — surpassing 50 packages and 177 soft news items.',
                    'fr' => 'Lancée le 1er août 2021 pour diffuser chaque week-end des sujets culturels et patrimoniaux — plus de 50 paquets totalisant 177 sujets.',
                ]),
            ],
            [
                'key' => 'ernm-copeam',
                'title' => $this->tr($l, ['ar' => 'التبادل الجهوي المتوسطي (ERNM / COPEAM)', 'en' => 'Mediterranean Exchange (ERNM / COPEAM)', 'fr' => 'Échange régional méditerranéen (ERNM / COPEAM)']),
                'stat' => '39 Broadcasters',
                'description' => $this->tr($l, [
                    'ar' => 'مشاركة مباشرة عبر الجزائر والمغرب والأردن، مع نيابة المركز عن سورية وفلسطين ومصر ولبنان وليبيا وتونس، وتخصيص جائزة مالية سنوية مشتركة مع كوبيام لأفضل موضوع متبادل.',
                    'en' => 'Direct contributions from Algeria, Morocco, and Jordan alongside Center relays for Syria, Palestine, Egypt, Lebanon, Libya, and Tunisia, backed by the joint ASBU–COPEAM annual monetary prize.',
                    'fr' => 'Participation directe (Algérie, Maroc, Jordanie) et relais du Centre pour six membres arabes, avec un prix annuel conjoint COPEAM–ASBU.',
                ]),
            ],
            [
                'key' => 'asiavision-coop',
                'title' => $this->tr($l, ['ar' => 'التعاون مع الآسيافزيون (ABU)', 'en' => 'Asiavision (ABU) Dual Daily Exchange', 'fr' => 'Coopération Asiavision (ABU)']),
                'stat' => '124+ / yr',
                'description' => $this->tr($l, [
                    'ar' => 'استخراج عشرات الأخبار الآسيوية يومياً وإدراجها في حقيبتين يوميتين عبر MENOS+ لفائدة الهيئات العربية، مقابل ضخ 124 موضوعاً عربياً سنوياً لآسيا والمحيط الهادئ.',
                    'en' => 'Curating daily Asian news feeds into two MENOS+ packages for Arab stations while contributing 124+ Arab news stories annually to Asiavision members.',
                    'fr' => 'Extraction quotidienne de sujets asiatiques répartis en deux paquets sur MENOS+ et contribution annuelle de 124 sujets arabes.',
                ]),
            ],
            [
                'key' => 'euroradio-wrd',
                'title' => $this->tr($l, ['ar' => 'التبادل الإذاعي الدولي ويوم الإذاعة العالمي', 'en' => 'Euroradio Music Exchange & World Radio Day (13 Feb)', 'fr' => 'Euroradio & Journée mondiale de la radio (13 fév.)']),
                'stat' => '13 Feb / Monthly',
                'description' => $this->tr($l, [
                    'ar' => 'عضوية فاعلة في اللجنة الدولية لليوم العالمي للإذاعة (13 فبراير، اليونسكو) وإشراف شهري على تبادل المواد الموسيقية العربية وبرامج التراث الصوتي مع شبكة يوروراديو EBU وفق ضوابط الحقوق.',
                    'en' => 'Active participation in UNESCO’s World Radio Day (13 February) global broadcast and monthly coordination of rights-cleared Arabic music and musical heritage programs with EBU Euroradio.',
                    'fr' => 'Participation active au Comité de la Journée mondiale de la radio (13 février, UNESCO) et échanges musicaux mensuels certifiés avec EBU Euroradio.',
                ]),
            ],
        ];
    }

    /**
     * Live broadcast ticker headlines (breaking + ASBU news & KPIs strip).
     *
     * @return array{breaking: array<int, string>, headlines: array<int, string>}
     */
    public function newsTicker(string $l): array
    {
        return [
            'breaking' => $this->tr($l, [
                'ar' => [
                    'فلسطين: إصابة زوجين برصاص الاحتلال الاسرائيلي خلال اقتحام دوما جنوب نابلس.',
                    'فلسطين: مستعمرون يقطعون نحو 400 شجرة زيتون في سهل ترمسعيا شمال مدينة رام الله.',
                    'العراق: شؤون المخدرات تعلن تفكيك شبكات وضبط (3.5) كغم من الكريستال في بابل والبصرة.',
                ],
                'en' => [
                    'Palestine: Settlers uproot around 400 olive trees in Turmus Ayya plain north of Ramallah.',
                    'Palestine: Married couple injured by Israeli gunfire during a raid in Duma south of Nablus.',
                    'Iraq: Narcotics Directorate announces dismantling networks and seizing 3.5 kg of crystal in Babil & Basra.',
                ],
                'fr' => [
                    'Palestine : Des colons abattent près de 400 oliviers dans la plaine de Turmus Ayya au nord de Ramallah.',
                    'Palestine : Un couple blessé par des tirs lors d’une incursion à Duma au sud de Naplouse.',
                    'Irak : Démantèlement de réseaux et saisie de 3,5 kg de méthamphétamine à Babylone et Bassorah.',
                ],
            ]),
            'headlines' => $this->tr($l, [
                'ar' => [
                    'فلسطين: مستعمرون يقطعون نحو 400 شجرة زيتون في سهل ترمسعيا شمال مدينة رام الله',
                    'فلسطين: إصابة زوجين برصاص الاحتلال الاسرائيلي خلال اقتحام دوما جنوب نابلس',
                    'العراق: شؤون المخدرات تعلن تفكيك شبكات وضبط (3.5) كغم من الكريستال في بابل والبصرة',
                    'سلطنة عمان: وزير الخارجية الإيراني عباس عراقجي يقوم بزيارة عمل إلى سلطنة عُمان',
                    'السودان: منظمة اليونسكو تختتم ورشة لبناء قدرات الصحفيين السودانيين ببورتسودان',
                    'مؤشرات التبادل بالمركز: 14,113 خبراً متبادلاً · 600+ برنامج تلفزيوني (+200%) · 897 خبراً رياضياً · 8 ساعات ثنائيات يومياً عبر MENOS وASBU Cloud',
                ],
                'en' => [
                    'Palestine: Settlers cut nearly 400 olive trees in the Turmus Ayya plain north of Ramallah',
                    'Palestine: Married couple wounded by occupation forces during a raid in Duma, south of Nablus',
                    'Iraq: Narcotics Affairs dismantles smuggling networks and seizes 3.5 kg of crystal in Babil & Basra',
                    'Oman: Iranian Foreign Minister Abbas Araghchi pays an official working visit to the Sultanate of Oman',
                    'Sudan: UNESCO concludes a journalist capacity-building workshop in Port Sudan',
                    'ASBU Exchange Metrics: 14,113 annual news items · 600+ TV programs (+200%) · 897 sports feeds · 8h/day bilateral via MENOS & ASBU Cloud',
                ],
                'fr' => [
                    'Palestine : Près de 400 oliviers abattus dans la plaine de Turmus Ayya au nord de Ramallah',
                    'Palestine : Un couple blessé par balle lors d’une incursion à Duma au sud de Naplouse',
                    'Irak : Saisie de 3,5 kg de cristal et démantèlement de réseaux à Babylone et Bassorah',
                    'Oman : Visite de travail du ministre iranien des Affaires étrangères Abbas Araghchi au Sultanat d’Oman',
                    'Soudan : L’UNESCO clôture un atelier de renforcement des capacités journalistiques à Port-Soudan',
                    'Indicateurs ASBU : 14 113 sujets d’actualité · 600+ programmes TV (+200 %) · 897 sujets sportifs · 8h/jour bilatéral sur MENOS & Cloud',
                ],
            ]),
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
