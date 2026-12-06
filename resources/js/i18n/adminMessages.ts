import type { LocaleCode } from '@/types/portal';

export interface AdminDictionary {
    brandTitle: string;
    brandSubtitle: string;
    isolatedBadge: string;
    publicWebsite: string;
    signOut: string;
    collapseSidebar: string;
    expandSidebar: string;
    openMenu: string;
    closeMenu: string;
    menuLabel: string;
    themeLabels: { light: string; dark: string; system: string };
    navGroups: {
        dashboard: string;
        site: string;
        content: string;
        system: string;
    };
    nav: {
        dashboard: string;
        pages: string;
        menus: string;
        theme: string;
        siteSettings: string;
        translations: string;
        articles: string;
        media: string;
        events: string;
        indicators: string;
        partners: string;
        chatbot: string;
        users: string;
        security: string;
        audit: string;
        backups: string;
        notifications: string;
        systemSettings: string;
        profile: string;
    };
    ui: {
        cardsView: string;
        tableView: string;
        edit: string;
        save: string;
        delete: string;
        send: string;
        notificationsCenter: string;
        markAllRead: string;
        openInquiries: string;
        noAlerts: string;
        toastSuccessTitle: string;
        toastErrorTitle: string;
    };
    dock: {
        home: string;
        articles: string;
        menu: string;
        media: string;
        profile: string;
    };
    dashboard: {
        headTitle: string;
        welcomePrefix: string;
        welcomeSubtitle: string;
        mfaActive: string;
        mfaPending: string;
        quickActionsTitle: string;
        boardsTitle: string;
        newArticle: string;
        uploadMedia: string;
        configureMfa: string;
        editProfile: string;
        kpiPublished: string;
        kpiDraft: string;
        kpiReview: string;
        kpiScheduled: string;
        kpiClearedMedia: string;
        kpiTotalMedia: string;
        kpiRestrictedMedia: string;
        kpiPageViews: string;
        kpiViewsSubtitle: string;
        kpiOpenInquiries: string;
        kpiAuditEvents: string;
        pipelineTitle: string;
        pipelineSubtitle: string;
        mediaComplianceTitle: string;
        mediaComplianceLabel: string;
        recentWorkflowsTitle: string;
        recentWorkflowsEmpty: string;
        recentLoginsTitle: string;
        recentLoginsEmpty: string;
        statusOk: string;
        statusDenied: string;
        statuses: Record<string, string>;
    };
    profile: {
        headTitle: string;
        heading: string;
        subtitle: string;
        personalInfoTitle: string;
        personalInfoDesc: string;
        fullName: string;
        email: string;
        jobTitleAr: string;
        jobTitleEn: string;
        jobTitleFr: string;
        saveInfo: string;
        savingInfo: string;
        passwordTitle: string;
        passwordDesc: string;
        currentPassword: string;
        newPassword: string;
        confirmPassword: string;
        passwordHint: string;
        savePassword: string;
        savingPassword: string;
        accountOverviewTitle: string;
        assignedRoles: string;
        permissionsLabel: string;
        mfaStatusLabel: string;
        mfaEnabledText: string;
        mfaDisabledText: string;
        manageSecurity: string;
        lastLoginLabel: string;
        lastPasswordChangeLabel: string;
        neverLabel: string;
    };
    modules: {
        articlesTitle: string;
        articlesHeading: string;
        articleNewHeading: string;
        articleEditHeading: string;
        editorialWorkflowHeading: string;
        mediaTitle: string;
        mediaHeading: string;
        indicatorsTitle: string;
        indicatorsHeading: string;
        partnersTitle: string;
        partnersHeading: string;
        partnersListHeading: string;
        eventsTitle: string;
        eventsAddHeading: string;
        eventsListHeading: string;
        inquiriesHeading: string;
        usersTitle: string;
        usersCreateHeading: string;
        auditTitle: string;
        auditHeading: string;
        securityTitle: string;
        securityRecoveryHeading: string;
        securityLoginsHeading: string;
    };
}

export const adminMessages: Record<LocaleCode, AdminDictionary> = {
    ar: {
        brandTitle: 'منظومة إدارة مركز ASBU',
        brandSubtitle: 'لوحة التحكم التحريرية والمؤسسية',
        isolatedBadge: 'بيئة معزولة · Noindex',
        publicWebsite: 'الموقع العام',
        signOut: 'تسجيل الخروج',
        collapseSidebar: 'طي القائمة الجانبية',
        expandSidebar: 'توسيع القائمة الجانبية',
        openMenu: 'فتح القائمة',
        closeMenu: 'إغلاق القائمة',
        menuLabel: 'القائمة',
        themeLabels: { light: 'نهاري', dark: 'ليلي', system: 'حسب النظام' },
        navGroups: {
            dashboard: 'القيادة',
            site: 'إدارة الموقع',
            content: 'إدارة المحتوى',
            system: 'إدارة النظام والأمان',
        },
        nav: {
            dashboard: 'لوحة القيادة الرئيسية',
            pages: 'الصفحات وبناء الموقع',
            menus: 'القوائم والتنقل',
            theme: 'المظهر والألوان والهوية',
            siteSettings: 'إعدادات الموقع العامة',
            translations: 'اللغات والترجمات',
            articles: 'الأخبار والتحرير',
            media: 'مكتبة الوسائط والملفات',
            events: 'الفعاليات والتقارير',
            indicators: 'المؤشرات والإحصائيات',
            partners: 'الشركاء والتعاون',
            chatbot: 'الشات بوت والمساعد الآلي',
            users: 'المستخدمون والصلاحيات',
            security: 'الأمان والتحقق الثنائي',
            audit: 'سجل التدقيق والتغييرات',
            backups: 'النسخ الاحتياطي والاستعادة',
            notifications: 'الرسائل والإشعارات',
            systemSettings: 'إعدادات النظام',
            profile: 'الملف الشخصي',
        },
        ui: {
            cardsView: 'بطاقات',
            tableView: 'جدول',
            edit: 'تعديل',
            save: 'حفظ',
            delete: 'حذف',
            send: 'إرسال',
            notificationsCenter: 'مركز الرسائل والإشعارات',
            markAllRead: 'تحديد الكل كمقروء',
            openInquiries: 'رسائل الزوار المفتوحة',
            noAlerts: 'لا توجد إشعارات جديدة حالياً.',
            toastSuccessTitle: 'تمت العملية بنجاح',
            toastErrorTitle: 'تعذّر إتمام العملية',
        },
        dock: {
            home: 'الرئيسية',
            articles: 'الأخبار',
            menu: 'القائمة',
            media: 'الوسائط',
            profile: 'حسابي',
        },
        dashboard: {
            headTitle: 'لوحة التحكم الرئيسية — مركز ASBU',
            welcomePrefix: 'مرحباً بك،',
            welcomeSubtitle: 'مركز القيادة الرقمي لإدارة الأخبار ثلاثية اللغات، حقوق الوسائط، المؤشرات المؤسسية، والأمن.',
            mfaActive: 'التحقق الثنائي مفعّل',
            mfaPending: 'ينصح بتفعيل التحقق الثنائي',
            quickActionsTitle: 'إجراءات سريعة',
            boardsTitle: 'لوحات المنظومة المتخصصة',
            newArticle: 'خبر ثلاثي اللغات جديد',
            uploadMedia: 'رفع وسائط وتوثيق الحقوق',
            configureMfa: 'إعدادات الأمان وMFA',
            editProfile: 'تحديث الملف الشخصي',
            kpiPublished: 'الأخبار المنشورة',
            kpiDraft: 'مسودات',
            kpiReview: 'قيد المراجعة',
            kpiScheduled: 'مجدولة',
            kpiClearedMedia: 'الوسائط الموثقة الحقوق',
            kpiTotalMedia: 'الإجمالي',
            kpiRestrictedMedia: 'مقيدة',
            kpiPageViews: 'زيارات البوابة المسجلة',
            kpiViewsSubtitle: 'عداد يومي يراعي الخصوصية',
            kpiOpenInquiries: 'المراسلات المفتوحة',
            kpiAuditEvents: 'أحداث سجل التدقيق',
            pipelineTitle: 'توزيع مسار العمل التحريري',
            pipelineSubtitle: 'متابعة لحظية لحالة المقالات عبر جميع المراحل',
            mediaComplianceTitle: 'نسبة جاهزية ونشر الوسائط',
            mediaComplianceLabel: 'محتوى مصرح بنشره للعامة',
            recentWorkflowsTitle: 'آخر التحويلات التحريرية',
            recentWorkflowsEmpty: 'لا توجد تحويلات تحريرية مسجلة حالياً.',
            recentLoginsTitle: 'آخر عمليات تسجيل الدخول',
            recentLoginsEmpty: 'لا توجد محاولات دخول مسجلة حالياً.',
            statusOk: 'ناجح',
            statusDenied: 'مرفوض',
            statuses: {
                new: 'جديد',
                draft: 'مسودة',
                in_review: 'قيد المراجعة',
                approved: 'معتمد',
                scheduled: 'مجدول',
                published: 'منشور',
                archived: 'مؤرشف',
            },
        },
        profile: {
            headTitle: 'الملف الشخصي — لوحة إدارة مركز ASBU',
            heading: 'الملف الشخصي وإعدادات الحساب',
            subtitle: 'تحديث المعلومات الشخصية والمسمى الوظيفي وتغيير كلمة المرور الخاصة بحسابك المؤسسي.',
            personalInfoTitle: 'المعلومات الشخصية والوظيفية',
            personalInfoDesc: 'تظهر هذه البيانات في التوقيعات التحريرية وسجلات الاعتماد داخل النظام.',
            fullName: 'الاسم الكامل',
            email: 'البريد الإلكتروني',
            jobTitleAr: 'المسمى الوظيفي (بالعربية)',
            jobTitleEn: 'المسمى الوظيفي (بالإنجليزية)',
            jobTitleFr: 'المسمى الوظيفي (بالفرنسية)',
            saveInfo: 'حفظ المعلومات الشخصية',
            savingInfo: 'جارٍ الحفظ...',
            passwordTitle: 'تغيير كلمة المرور',
            passwordDesc: 'استخدم كلمة مرور قوية لا تقل عن 10 أحرف للحفاظ على أمان حساب الإدارة.',
            currentPassword: 'كلمة المرور الحالية',
            newPassword: 'كلمة المرور الجديدة',
            confirmPassword: 'تأكيد كلمة المرور الجديدة',
            passwordHint: 'الحد الأدنى 10 أحرف مع تنوع الأحرف الكبيرة والصغيرة والأرقام والرموز.',
            savePassword: 'تحديث كلمة المرور',
            savingPassword: 'جارٍ التحديث...',
            accountOverviewTitle: 'ملخص الحساب والصلاحيات',
            assignedRoles: 'الأدوار المسندة',
            permissionsLabel: 'إجمالي الصلاحيات الفعلية',
            mfaStatusLabel: 'حالة التحقق الثنائي (TOTP)',
            mfaEnabledText: 'الحساب محمي بالمصادقة الثنائية',
            mfaDisabledText: 'المصادقة الثنائية غير مفعلة',
            manageSecurity: 'إدارة MFA والجلسات',
            lastLoginLabel: 'آخر تسجيل دخول',
            lastPasswordChangeLabel: 'آخر تغيير لكلمة المرور',
            neverLabel: 'غير متوفر',
        },
        modules: {
            articlesTitle: 'إدارة الأخبار والتحرير — مركز ASBU',
            articlesHeading: 'إدارة الأخبار والمحتوى التحريري',
            articleNewHeading: 'تحرير مقال جديد ثلاثي اللغات',
            articleEditHeading: 'تعديل المقال',
            editorialWorkflowHeading: 'مسار الاعتماد والجدولة التحريرية',
            mediaTitle: 'مكتبة الوسائط والحقوق — مركز ASBU',
            mediaHeading: 'رفع وتوثيق الوسائط والحقوق المؤسسية',
            indicatorsTitle: 'المؤشرات والإحصائيات — مركز ASBU',
            indicatorsHeading: 'إدارة المؤشرات والإنجازات الإحصائية',
            partnersTitle: 'الشركاء وخريطة التعاون — مركز ASBU',
            partnersHeading: 'إضافة شريك أو هيئة بث عضو',
            partnersListHeading: 'الشبكة المسجلة في خريطة التعاون',
            eventsTitle: 'الفعاليات والتقارير والبريد — مركز ASBU',
            eventsAddHeading: 'إضافة فعالية في الرزنامة الإعلامية',
            eventsListHeading: 'قائمة الفعاليات',
            inquiriesHeading: 'الرسائل والاستفسارات الواردة',
            usersTitle: 'المستخدمون وصلاحيات RBAC — مركز ASBU',
            usersCreateHeading: 'إنشاء حساب موظف جديد (RBAC)',
            auditTitle: 'سجل التدقيق الأمني — مركز ASBU',
            auditHeading: 'سجل التدقيق الأمني والتحريري غير القابل للتعديل',
            securityTitle: 'الأمان والتحقق الثنائي MFA — مركز ASBU',
            securityRecoveryHeading: 'احفظ رموز الاسترداد الاحتياطية',
            securityLoginsHeading: 'آخر محاولات الدخول المسجلة',
        },
    },
    en: {
        brandTitle: 'ASBU Digital Platform — CMS Admin',
        brandSubtitle: 'Editorial & Institutional Control Center',
        isolatedBadge: 'Isolated Plane · Noindex',
        publicWebsite: 'Public Portal',
        signOut: 'Sign Out',
        collapseSidebar: 'Collapse sidebar',
        expandSidebar: 'Expand sidebar',
        openMenu: 'Open Menu',
        closeMenu: 'Close Menu',
        menuLabel: 'Menu',
        themeLabels: { light: 'Light', dark: 'Dark', system: 'System' },
        navGroups: {
            dashboard: 'Overview',
            site: 'Site Management',
            content: 'Content Management',
            system: 'System & Security',
        },
        nav: {
            dashboard: 'Main Dashboard',
            pages: 'Pages & Site Builder',
            menus: 'Menus & Navigation',
            theme: 'Theme, Colors & Identity',
            siteSettings: 'General Site Settings',
            translations: 'Languages & Translations',
            articles: 'News & Editorial',
            media: 'Media & Asset Library',
            events: 'Events & Publications',
            indicators: 'KPIs & Statistics',
            partners: 'Partners & Cooperation',
            chatbot: 'Chatbot & AI Desk',
            users: 'Users & RBAC',
            security: 'Security & TOTP MFA',
            audit: 'Audit & Change Logs',
            backups: 'Backup & Restore',
            notifications: 'Messages & Alerts',
            systemSettings: 'System Settings',
            profile: 'My Profile',
        },
        ui: {
            cardsView: 'Cards',
            tableView: 'Table',
            edit: 'Edit',
            save: 'Save',
            delete: 'Delete',
            send: 'Send',
            notificationsCenter: 'Messages & Alerts Center',
            markAllRead: 'Mark All Read',
            openInquiries: 'Open Inquiries',
            noAlerts: 'No new alerts right now.',
            toastSuccessTitle: 'Completed Successfully',
            toastErrorTitle: 'Action Notice',
        },
        dock: {
            home: 'Dashboard',
            articles: 'Articles',
            menu: 'Menu',
            media: 'Media',
            profile: 'Profile',
        },
        dashboard: {
            headTitle: 'CMS Dashboard — ASBU Digital Platform',
            welcomePrefix: 'Welcome back,',
            welcomeSubtitle: 'Command center for trilingual news publishing, cleared media rights, institutional KPIs, and security.',
            mfaActive: 'TOTP MFA Active',
            mfaPending: 'Enable MFA Recommended',
            quickActionsTitle: 'Quick Actions',
            boardsTitle: 'Specialized CMS Modules',
            newArticle: 'New Trilingual Article',
            uploadMedia: 'Upload & Verify Media',
            configureMfa: 'MFA & Security',
            editProfile: 'Edit My Profile',
            kpiPublished: 'Published Articles',
            kpiDraft: 'Draft',
            kpiReview: 'Review',
            kpiScheduled: 'Scheduled',
            kpiClearedMedia: 'Cleared Media Assets',
            kpiTotalMedia: 'Total',
            kpiRestrictedMedia: 'Restricted',
            kpiPageViews: 'Tracked Page Views',
            kpiViewsSubtitle: 'Privacy-first daily counter',
            kpiOpenInquiries: 'Open Inquiries',
            kpiAuditEvents: 'Audit Events',
            pipelineTitle: 'Editorial Workflow Distribution',
            pipelineSubtitle: 'Real-time overview across publishing stages',
            mediaComplianceTitle: 'Media Rights Clearance Rate',
            mediaComplianceLabel: 'Cleared for public distribution',
            recentWorkflowsTitle: 'Recent Editorial Transitions',
            recentWorkflowsEmpty: 'No workflow transitions recorded yet.',
            recentLoginsTitle: 'Recent Admin Logins',
            recentLoginsEmpty: 'No recent login attempts recorded.',
            statusOk: 'OK',
            statusDenied: 'Denied',
            statuses: {
                new: 'New',
                draft: 'Draft',
                in_review: 'In Review',
                approved: 'Approved',
                scheduled: 'Scheduled',
                published: 'Published',
                archived: 'Archived',
            },
        },
        profile: {
            headTitle: 'My Profile — ASBU Center CMS',
            heading: 'My Profile & Account Security',
            subtitle: 'Update your personal profile, multilingual job titles, and administrative password.',
            personalInfoTitle: 'Personal & Role Information',
            personalInfoDesc: 'Displayed across editorial signatures and approval records.',
            fullName: 'Full Name',
            email: 'Email Address',
            jobTitleAr: 'Job Title (Arabic)',
            jobTitleEn: 'Job Title (English)',
            jobTitleFr: 'Job Title (French)',
            saveInfo: 'Save Personal Info',
            savingInfo: 'Saving...',
            passwordTitle: 'Change Password',
            passwordDesc: 'Use a strong password of at least 10 characters to keep your account secure.',
            currentPassword: 'Current Password',
            newPassword: 'New Password',
            confirmPassword: 'Confirm New Password',
            passwordHint: 'Minimum 10 characters mixing upper/lowercase letters, digits, and symbols.',
            savePassword: 'Update Password',
            savingPassword: 'Updating...',
            accountOverviewTitle: 'Account & RBAC Overview',
            assignedRoles: 'Assigned Roles',
            permissionsLabel: 'Active Permissions',
            mfaStatusLabel: 'Two-Factor Authentication (TOTP)',
            mfaEnabledText: 'Protected by TOTP Multi-Factor Auth',
            mfaDisabledText: 'Two-Factor Auth is currently disabled',
            manageSecurity: 'Manage MFA & Sessions',
            lastLoginLabel: 'Last Sign In',
            lastPasswordChangeLabel: 'Last Password Update',
            neverLabel: 'Never',
        },
        modules: {
            articlesTitle: 'Articles CMS — ASBU Admin',
            articlesHeading: 'News & Editorial Management',
            articleNewHeading: 'Create New Trilingual Article',
            articleEditHeading: 'Edit Article',
            editorialWorkflowHeading: 'Editorial Workflow & Scheduling',
            mediaTitle: 'Media & Rights Library — ASBU Admin',
            mediaHeading: 'Secure Media Upload & Clearance',
            indicatorsTitle: 'KPIs & Statistics — ASBU Admin',
            indicatorsHeading: 'Achievements & Statistical Indicators',
            partnersTitle: 'Partners & Map — ASBU Admin',
            partnersHeading: 'Add Cooperation Partner / Broadcaster Node',
            partnersListHeading: 'Registered Cooperation Map Nodes',
            eventsTitle: 'Events, Reports & Inbox — ASBU Admin',
            eventsAddHeading: 'Add Calendar Event',
            eventsListHeading: 'Calendar Events',
            inquiriesHeading: 'Contact Inquiries',
            usersTitle: 'Users & RBAC — ASBU Admin',
            usersCreateHeading: 'Create Staff Account (RBAC)',
            auditTitle: 'Audit Logs — ASBU Admin',
            auditHeading: 'Immutable Security & Editorial Audit Log',
            securityTitle: 'Security & MFA — ASBU Admin',
            securityRecoveryHeading: 'Save Your Single-Use Recovery Codes',
            securityLoginsHeading: 'Recent Login Activity',
        },
    },
    fr: {
        brandTitle: 'Plateforme Numérique ASBU — CMS',
        brandSubtitle: 'Centre de pilotage éditorial et institutionnel',
        isolatedBadge: 'Espace isolé · Noindex',
        publicWebsite: 'Portail public',
        signOut: 'Déconnexion',
        collapseSidebar: 'Réduire la barre',
        expandSidebar: 'Déployer la barre',
        openMenu: 'Ouvrir le menu',
        closeMenu: 'Fermer le menu',
        menuLabel: 'Menu',
        themeLabels: { light: 'Clair', dark: 'Sombre', system: 'Système' },
        navGroups: {
            dashboard: 'Pilotage',
            site: 'Gestion du site',
            content: 'Gestion du contenu',
            system: 'Système & Sécurité',
        },
        nav: {
            dashboard: 'Tableau de bord',
            pages: 'Pages & Constructeur',
            menus: 'Menus & Navigation',
            theme: 'Thème, Couleurs & Identité',
            siteSettings: 'Paramètres généraux',
            translations: 'Langues & Traductions',
            articles: 'Actualités & Rédaction',
            media: 'Médiathèque & Fichiers',
            events: 'Événements & Rapports',
            indicators: 'Indicateurs & Stats',
            partners: 'Partenaires & Coopération',
            chatbot: 'Chatbot & Assistant',
            users: 'Utilisateurs & RBAC',
            security: 'Sécurité & MFA',
            audit: 'Journaux d’audit',
            backups: 'Sauvegarde & Restauration',
            notifications: 'Messages & Alertes',
            systemSettings: 'Paramètres système',
            profile: 'Mon profil',
        },
        ui: {
            cardsView: 'Cartes',
            tableView: 'Tableau',
            edit: 'Modifier',
            save: 'Enregistrer',
            delete: 'Supprimer',
            send: 'Envoyer',
            notificationsCenter: 'Centre de messages et alertes',
            markAllRead: 'Tout marquer comme lu',
            openInquiries: 'Demandes ouvertes',
            noAlerts: 'Aucune nouvelle alerte.',
            toastSuccessTitle: 'Opération réussie',
            toastErrorTitle: 'Avertissement',
        },
        dock: {
            home: 'Accueil',
            articles: 'Articles',
            menu: 'Menu',
            media: 'Médias',
            profile: 'Profil',
        },
        dashboard: {
            headTitle: 'Tableau de bord CMS — ASBU',
            welcomePrefix: 'Bienvenue,',
            welcomeSubtitle: 'Espace de pilotage pour l’édition trilingue, les droits médias, les indicateurs et la sécurité.',
            mfaActive: 'MFA TOTP actif',
            mfaPending: 'Activation MFA recommandée',
            quickActionsTitle: 'Actions rapides',
            boardsTitle: 'Modules spécialisés du CMS',
            newArticle: 'Nouvel article trilingue',
            uploadMedia: 'Importer et valider un média',
            configureMfa: 'MFA & Sécurité',
            editProfile: 'Modifier mon profil',
            kpiPublished: 'Articles publiés',
            kpiDraft: 'Brouillons',
            kpiReview: 'En révision',
            kpiScheduled: 'Planifiés',
            kpiClearedMedia: 'Médias autorisés',
            kpiTotalMedia: 'Total',
            kpiRestrictedMedia: 'Restreints',
            kpiPageViews: 'Pages vues suivies',
            kpiViewsSubtitle: 'Compteur quotidien confidentiel',
            kpiOpenInquiries: 'Demandes ouvertes',
            kpiAuditEvents: 'Événements d’audit',
            pipelineTitle: 'Répartition du flux éditorial',
            pipelineSubtitle: 'Suivi en temps réel des étapes de publication',
            mediaComplianceTitle: 'Taux de conformité des médias',
            mediaComplianceLabel: 'Validés pour diffusion publique',
            recentWorkflowsTitle: 'Transitions éditoriales récentes',
            recentWorkflowsEmpty: 'Aucune transition éditoriale enregistrée.',
            recentLoginsTitle: 'Connexions récentes',
            recentLoginsEmpty: 'Aucune tentative de connexion récente.',
            statusOk: 'Succès',
            statusDenied: 'Refusé',
            statuses: {
                new: 'Nouveau',
                draft: 'Brouillon',
                in_review: 'En révision',
                approved: 'Approuvé',
                scheduled: 'Planifié',
                published: 'Publié',
                archived: 'Archivé',
            },
        },
        profile: {
            headTitle: 'Mon profil — CMS ASBU',
            heading: 'Mon profil et sécurité du compte',
            subtitle: 'Mettez à jour vos informations personnelles, intitulés de poste et mot de passe.',
            personalInfoTitle: 'Informations personnelles',
            personalInfoDesc: 'Affichées dans les signatures éditoriales et les journaux d’approbation.',
            fullName: 'Nom complet',
            email: 'Adresse e-mail',
            jobTitleAr: 'Intitulé du poste (Arabe)',
            jobTitleEn: 'Intitulé du poste (Anglais)',
            jobTitleFr: 'Intitulé du poste (Français)',
            saveInfo: 'Enregistrer les informations',
            savingInfo: 'Enregistrement...',
            passwordTitle: 'Changer le mot de passe',
            passwordDesc: 'Utilisez un mot de passe robuste d’au moins 10 caractères pour sécuriser votre compte.',
            currentPassword: 'Mot de passe actuel',
            newPassword: 'Nouveau mot de passe',
            confirmPassword: 'Confirmer le nouveau mot de passe',
            passwordHint: 'Minimum 10 caractères avec majuscules, minuscules, chiffres et symboles.',
            savePassword: 'Mettre à jour le mot de passe',
            savingPassword: 'Mise à jour...',
            accountOverviewTitle: 'Synthèse du compte et RBAC',
            assignedRoles: 'Rôles attribués',
            permissionsLabel: 'Permissions actives',
            mfaStatusLabel: 'Authentification MFA (TOTP)',
            mfaEnabledText: 'Compte protégé par double facteur',
            mfaDisabledText: 'Double facteur actuellement désactivé',
            manageSecurity: 'Gérer MFA & sessions',
            lastLoginLabel: 'Dernière connexion',
            lastPasswordChangeLabel: 'Dernière modification du mot de passe',
            neverLabel: 'Jamais',
        },
        modules: {
            articlesTitle: 'Articles CMS — ASBU',
            articlesHeading: 'Gestion des actualités et de la rédaction',
            articleNewHeading: 'Nouvel article trilingue',
            articleEditHeading: 'Modifier l’article',
            editorialWorkflowHeading: 'Flux éditorial et planification',
            mediaTitle: 'Médiathèque & Droits — ASBU',
            mediaHeading: 'Téléversement sécurisé et validation des droits',
            indicatorsTitle: 'Indicateurs & Statistiques — ASBU',
            indicatorsHeading: 'Indicateurs de performance et réalisations',
            partnersTitle: 'Partenaires & Carte — ASBU',
            partnersHeading: 'Ajouter un partenaire ou diffuseur membre',
            partnersListHeading: 'Nœuds enregistrés sur la carte',
            eventsTitle: 'Événements, Rapports & Courrier — ASBU',
            eventsAddHeading: 'Ajouter un événement au calendrier',
            eventsListHeading: 'Événements du calendrier',
            inquiriesHeading: 'Demandes de contact',
            usersTitle: 'Utilisateurs & RBAC — ASBU',
            usersCreateHeading: 'Créer un compte collaborateur (RBAC)',
            auditTitle: 'Journaux d’audit — ASBU',
            auditHeading: 'Journal d’audit immuable de sécurité et d’édition',
            securityTitle: 'Sécurité & MFA — ASBU',
            securityRecoveryHeading: 'Enregistrez vos codes de récupération',
            securityLoginsHeading: 'Activité de connexion récente',
        },
    },
};
