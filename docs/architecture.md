# الوثيقة الهندسية الشاملة — منصة المركز العربي لتبادل الأخبار والبرامج (ASBU Digital Platform)

> **المرجعية الحاكمة:** متوافقة مع «الوثيقة التوجيهية لتصميم وإنجاز الموقع الإلكتروني للمركز العربي لتبادل الأخبار والبرامج التابع لاتحاد إذاعات الدول العربية (ASBU)».

---

## 1. المبادئ المؤسسية وسياسة المحتوى والحقوق

1. **التبعية المؤسسية الثابتة:** يظهر اسم المركز دائماً مقترناً بعبارة **«تابع لاتحاد إذاعات الدول العربية (ASBU)»** (وبما يقابلها في الإنجليزية والفرنسية) في الترويسة والتذييل وكافة الصفحات الداخلية.
2. **المرجعية التصميمية:** استلهام أفضل ممارسات الاتحادات الإعلامية الدولية (**EBU**, **ABU**, **AUB/UAR**) بتجربة بصرية تفاعلية حديثة.
3. **اللغات الثلاث (الإصدار الأول):** **العربية (`ar` - RTL)** + **الإنجليزية (`en` - LTR)** + **الفرنسية (`fr` - LTR)**.
4. **سياسة حقوق النشر (المرحلة الأولى):** لا يُخصص الموقع العام لنشر أو بث المواد الإخبارية والبرامجية المتبادلة المحمية بحقوق الهيئات الأعضاء؛ ويقتصر النشر العام على الأخبار المؤسسية، التعريف بالخدمات والمنظومات (`ASBU Cloud`, `MENOS`)، الفعاليات، المؤشرات المعتمدة، والتقارير والصور المصرح بنشرها (`rights_status = 'cleared_public'` و`public_clearance_confirmed = true`).

---

## 2. متطلبات البيئة والتوافق (Runtime & Compatibility)

- **PHP:** يتطلب **Laravel 13** نسخة **PHP 8.3** كحد أدنى (`8.3–8.5`). الإضافات المطلوبة: `bcmath`, `ctype`, `curl`, `dom`, `exif`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `redis`, `xml`, `zip`.
- **Frontend Build:** `Node.js 22 LTS` + `npm`.
- **Database:** `MySQL 8.4 LTS` بترميز `utf8mb4` وترتيب `utf8mb4_0900_ai_ci` مع فهارس `FULLTEXT`.
- **Cache & Queues:** `Redis` للجلسات والكاش والطوابير ومحدد المعدل (`Rate Limiting`).

---

## 3. الهوية البصرية ونظام التصميم

| الشعار العربي الرسمي | الشعار الإنجليزي الرسمي |
| :---: | :---: |
| ![ASBU Arabic Official Logo](../logo-ar.png) | ![ASBU English Official Logo](../logo-eg.png) |

| الرمز الدلالي (`Token`) | القيمة (`Light Mode`) | القيمة (`Dark Mode`) | الاستخدام |
| :--- | :--- | :--- | :--- |
| `--asbu-primary` | `#174D83` | `#3B82C4` | اللون المؤسسي الرئيسي |
| `--asbu-secondary` | `#2877A8` | `#5DA4D6` | التمييز الإعلامي والتفاعلي |
| `--asbu-gold` | `#B89B62` | `#CBB17D` | اللمسات والشارات المؤسسية |
| `--asbu-bg` | `#F4F7FA` | `#0B1220` | الخلفية العامة |
| `--asbu-surface` | `#FFFFFF` | `#111C2D` | البطاقات والنماذج ولوحة الإدارة |
| `--asbu-text` | `#0F172A` | `#F1F5F9` | النصوص الأساسية (`WCAG AA+`) |

- **الخطوط:** `IBM Plex Sans Arabic` للعربية، و`IBM Plex Sans` / `Inter` للإنجليزية والفرنسية.
- **الاتجاه والتوطين:** تبديل تلقائي `dir="rtl"` / `dir="ltr"` مع خصائص منطقية (`ps-`, `pe-`, `ms-`, `me-`).
- **الوضع النهاري والليلي:** `system | light | dark` مع سكربت مبكر لمنع وميض التحميل (FOUC)، ودون رموز تعبيرية في الهوية الرسمية.

---

## 4. الأقسام الرسمية العشرة والعناصر الستة التفاعلية

### 4.1 الأقسام الرئيسية (`/{locale}` لـ `ar` و`en` و`fr`)
1. **الصفحة الرئيسية (`/{locale}`):** التعريف بالمركز وتبعيته لـ ASBU، نبذة عن دوره، أبرز الأخبار والأنشطة، لوحة مؤشرات مختارة، الخدمات ومجالات التعاون، وروابط سريعة.
2. **عن المركز (`/{locale}/about`):** النشأة والتطور (1980، مقر الجزائر 1987)، المهام، الرؤية والرسالة، مجالات العمل، ودوره في منظومة الاتحاد.
3. **التبادل الإخباري (`/{locale}/news-exchange`):** التبادل الإذاعي والتلفزيوني، آليات العمل، المنظومات، وشبكة الهيئات المشاركة.
4. **التبادل البرامجي والإنتاج المشترك (`/{locale}/program-exchange`):** تبادل البرامج، الإنتاج المشترك، والمشاريع المنجزة والجارية.
5. **الخدمات والمنظومات التقنية (`/{locale}/technical-services`):** `ASBU Cloud`، `MENOS`، التبادل الرقمي، وفضاء الابتكار والتطوير والذكاء الاصطناعي.
6. **التعاون والشراكات العربية والدولية (`/{locale}/cooperation`):** خريطة التعاون التفاعلية، الهيئات الأعضاء، الاتحادات الدولية (`EBU`, `ABU`, `AUB/UAR`)، الاتفاقيات، والزيارات.
7. **الأخبار والأنشطة والفعاليات (`/{locale}/news`, `/{locale}/events`):** أخبار المركز المؤسسية، الاجتماعات والوفود، الندوات، الرزنامة الإعلامية، ومعرض الصور المؤسسي.
8. **الإنجازات والإحصائيات (`/{locale}/achievements`):** لوحة مؤشرات المركز البصرية المحدثة دورياً من CMS.
9. **التقارير والمنشورات (`/{locale}/publications`):** التقارير السنوية، الوثائق التعريفية، والدراسات المصرح بنشرها (`PDF`).
10. **اتصل بالمركز (`/{locale}/contact`):** بيانات الاتصال الرسمية المعتمدة ونموذج الاستفسارات المهنية.

### 4.2 العناصر الستة للتميز والحيوية
1. خريطة التعاون الإعلامي التفاعلية.
2. لوحة مؤشرات المركز الإحصائية.
3. الرزنامة الإعلامية.
4. معرض الصور المؤسسي المصرح بنشرها.
5. فضاء الابتكار والتطوير والذكاء الاصطناعي.
6. فضاء الشراكات والاتفاقيات.

---

## 5. المعمارية التقنية (`Modular Monolith`)

```mermaid
flowchart TB
    PublicUser["الزائر / الباحث / الصحفي (AR / EN / FR)"] --> Nginx["Nginx + HTTPS + Security Headers + CDN"]
    AdminStaff["فريق المركز (/admin + MFA)"] --> Nginx

    subgraph App["Laravel 13 Modular Monolith + Inertia.js + Vue 3 (TS)"]
        Nginx --> PublicWeb["Public Portal Routes (/ar, /en, /fr, /sitemap.xml)"]
        Nginx --> AdminCMS["Isolated Admin CMS (/admin/* + RBAC + MFA + Audit)"]
        Nginx --> PublicAPI["Public / Push / Map Data API (/api/v1/*)"]

        PublicWeb --> Domain
        AdminCMS --> Domain
        PublicAPI --> Domain

        subgraph Domain["app/Domain"]
            News["News & Events (AR/EN/FR)"]
            ExchangeInfo["Exchange Services & Systems"]
            Cooperation["Partners, Map & Agreements"]
            Indicators["KPIs & Statistical Snapshots"]
            Innovation["Innovation & AI Projects"]
            Media["Media Library + Rights Clearance"]
            Pubs["Reports & Publications (PDF)"]
            Editorial["Workflow + Revisions + Comments"]
            Users["Users + 8 Roles + MFA"]
            Audit["Audit Logs + Analytics"]
        end
    end

    Domain --> MySQL[("MySQL 8.4 LTS (UTF8MB4 + FULLTEXT)")]
    Domain --> Redis[("Redis (Cache + Queues + Rate Limit)")]
    Redis --> Workers["Supervisor Workers (Image Optimization, WebPush, Sitemap)"]
    Media --> Storage["Object Storage (Public Cleared Disk / Private Protected Disk)"]
    PublicWeb --> PWA["Workbox PWA (Public Cached Articles Only — /admin Excluded)"]
```

---

## 6. مخطط قاعدة البيانات (`MySQL 8.4 LTS ERD`)

```mermaid
erDiagram
    users ||--o{ user_role : assigns
    roles ||--o{ user_role : has
    roles ||--o{ role_permission : grants
    permissions ||--o{ role_permission : belongs_to
    users ||--o| user_mfa_secrets : secures
    users ||--o{ audit_logs : logs

    categories ||--o{ category_translations : translates
    categories ||--o{ articles : categorizes
    articles ||--o{ article_translations : translates_ar_en_fr
    articles ||--o{ article_tag : tags
    tags ||--o{ tag_translations : translates
    articles ||--o{ article_media : attaches
    media ||--o{ article_media : used_in
    articles ||--o{ editorial_workflows : tracks
    articles ||--o{ article_revisions : versions
    articles ||--o{ editorial_comments : reviews

    media ||--o{ media_translations : translates
    media_collections ||--o{ media_collection_items : groups
    media ||--o{ media_collection_items : member

    partners ||--o{ partner_translations : translates
    partners ||--o{ cooperation_agreements : signs
    cooperation_agreements ||--o{ cooperation_agreement_translations : translates

    indicators ||--o{ indicator_translations : translates
    indicators ||--o{ indicator_snapshots : tracks_period

    innovation_projects ||--o{ innovation_project_translations : translates
    events ||--o{ event_translations : translates
    publications ||--o{ publication_translations : translates
    media ||--o{ publications : pdf_asset
    pages ||--o{ page_translations : translates
    menus ||--o{ menu_items : contains
    menu_items ||--o{ menu_item_translations : translates
```

---

## 7. سير العمل التحريري والصلاحيات (`RBAC`) والأمان و`PWA`

```mermaid
stateDiagram-v2
    [*] --> draft : "إنشاء مسودة"
    draft --> in_review : "إرسال للمراجعة والتحقق من الحقوق والترجمات"
    in_review --> changes_requested : "إرجاع للتعديل"
    changes_requested --> in_review : "إعادة الإرسال"
    in_review --> approved : "موافقة تحريرية + تأكيد التصريح بالحقوق"
    approved --> scheduled : "جدولة نشر"
    approved --> published : "نشر فوري"
    scheduled --> published : "نشر آلي"
    published --> archived : "أرشفة"
```

- **الأدوار الثمانية:** `super_admin`, `center_director`, `editorial_manager`, `chief_editor`, `content_reviewer`, `journalist`, `media_manager`, `technical_admin`.
- **الأمان:** حماية `/admin` بـ `auth + mfa.verified + Policies + noindex`، فحص الملفات بـ `finfo` وإزالة EXIF، عزل الملفات الخاصة في `private_media`، تطهير HTML، و`audit_logs`.
- **PWA:** تخزين الأصول والمقالات العامة المنشورة فقط، واستبعاد `/^\/(admin|login|logout|mfa|sanctum|api\/admin)/` بالكامل (`NetworkOnly`).

---

## 8. خطة التسليم المرحلية

1. **Phase 1:** الوثيقة الهندسية الشاملة ومخطط قاعدة البيانات (الحالية).
2. **Phase 2:** تجهيز بيئة التشغيل وتأسيس `Laravel 13 + Vue 3 + Inertia + TS` + **النماذج التفاعلية (Prototype & Mockups) باللغات الثلاث**.
3. **Phase 3:** تنفيذ `Migrations/Seeders` + `/admin` + `MFA` + `RBAC` + `audit_logs` + سياسات الحقوق.
4. **Phase 4:** مكتبة الوسائط الآمنة + الأخبار الثلاثية اللغة + خريطة الشركاء + لوحة المؤشرات.
5. **Phase 5:** الصفحات العشر الكاملة + العناصر الستة التفاعلية + البحث `Full-Text` + `SEO`.
6. **Phase 6:** `PWA` بعزل `/admin` + إحصاء الزيارات + اختبارات `Pest + Vitest + E2E`.
7. **Phase 7:** النشر والإنتاج (`Nginx + SSL + Backups`) + دليل الإدارة والتدريب والتسليم النهائي.
