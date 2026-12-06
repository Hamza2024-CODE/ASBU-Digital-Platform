import type { LocaleCode } from '@/types/portal';

export interface UiDictionary {
    skipToContent: string;
    searchPlaceholder: string;
    searchButton: string;
    adminPortal: string;
    sitemap: string;
    themeLight: string;
    themeDark: string;
    themeSystem: string;
    readMore: string;
    backToNews: string;
    printArticle: string;
    shareArticle: string;
    copiedLink: string;
    sampleBadge: string;
    verifiedBadge: string;
    rightsClearedBadge: string;
    allRegions: string;
    arabRegion: string;
    internationalRegion: string;
    upcomingEvents: string;
    pastEvents: string;
    allEvents: string;
    explorePlatform: string;
    viewAll: string;
    foundedIn: string;
    algiersSince: string;
    contactSend: string;
    contactSending: string;
    prototypeNotice: string;
}

export const uiMessages: Record<LocaleCode, UiDictionary> = {
    ar: {
        skipToContent: 'الانتقال إلى المحتوى الرئيسي',
        searchPlaceholder: 'ابحث في الأخبار والمنشورات والفعاليات...',
        searchButton: 'بحث',
        adminPortal: 'لوحة الإدارة CMS',
        sitemap: 'خريطة الموقع',
        themeLight: 'الوضع النهاري',
        themeDark: 'الوضع الليلي',
        themeSystem: 'حسب النظام',
        readMore: 'قراءة التفاصيل',
        backToNews: 'العودة إلى الأخبار والأنشطة',
        printArticle: 'طباعة',
        shareArticle: 'نسخ رابط المشاركة',
        copiedLink: 'تم نسخ الرابط',
        sampleBadge: 'نموذج عرض (CMS)',
        verifiedBadge: 'بيان موثق',
        rightsClearedBadge: 'مصرح بنشره للجمهور',
        allRegions: 'الشبكة الكاملة',
        arabRegion: 'الهيئات العربية الأعضاء',
        internationalRegion: 'الاتحادات الدولية الشريكة',
        upcomingEvents: 'الفعاليات القادمة',
        pastEvents: 'الأنشطة السابقة',
        allEvents: 'الكل',
        explorePlatform: 'استكشاف الخدمات والمنظومات',
        viewAll: 'عرض الكل',
        foundedIn: 'تأسس عام',
        algiersSince: 'مقره بالجزائر منذ',
        contactSend: 'إرسال المراسلة المهنية',
        contactSending: 'جاري الإرسال...',
        prototypeNotice: 'نموذج أولي تفاعلي (Phase 2) — مصمم للمراجعة والاعتماد قبل تعميق قاعدة البيانات',
    },
    en: {
        skipToContent: 'Skip to main content',
        searchPlaceholder: 'Search news, publications, and events...',
        searchButton: 'Search',
        adminPortal: 'CMS Admin Portal',
        sitemap: 'Sitemap',
        themeLight: 'Light mode',
        themeDark: 'Dark mode',
        themeSystem: 'System theme',
        readMore: 'Read details',
        backToNews: 'Back to News & Activities',
        printArticle: 'Print',
        shareArticle: 'Copy share link',
        copiedLink: 'Link copied',
        sampleBadge: 'CMS Prototype Item',
        verifiedBadge: 'Verified Fact',
        rightsClearedBadge: 'Publicly Cleared',
        allRegions: 'Full Network',
        arabRegion: 'Arab Member Broadcasters',
        internationalRegion: 'International Partner Unions',
        upcomingEvents: 'Upcoming Events',
        pastEvents: 'Past Activities',
        allEvents: 'All',
        explorePlatform: 'Explore Systems & Services',
        viewAll: 'View all',
        foundedIn: 'Established',
        algiersSince: 'Algiers HQ since',
        contactSend: 'Send Official Inquiry',
        contactSending: 'Sending...',
        prototypeNotice: 'Interactive Phase 2 Prototype — Built for management review prior to full CMS backend wiring',
    },
    fr: {
        skipToContent: 'Aller au contenu principal',
        searchPlaceholder: 'Rechercher actualités, publications et événements...',
        searchButton: 'Rechercher',
        adminPortal: 'Portail Admin CMS',
        sitemap: 'Plan du site',
        themeLight: 'Mode clair',
        themeDark: 'Mode sombre',
        themeSystem: 'Thème système',
        readMore: 'Lire la suite',
        backToNews: 'Retour aux actualités',
        printArticle: 'Imprimer',
        shareArticle: 'Copier le lien',
        copiedLink: 'Lien copié',
        sampleBadge: 'Modèle CMS',
        verifiedBadge: 'Donnée vérifiée',
        rightsClearedBadge: 'Diffusion autorisée',
        allRegions: 'Réseau complet',
        arabRegion: 'Organismes membres arabes',
        internationalRegion: 'Unions internationales partenaires',
        upcomingEvents: 'Événements à venir',
        pastEvents: 'Activités passées',
        allEvents: 'Tout',
        explorePlatform: 'Explorer les systèmes',
        viewAll: 'Tout voir',
        foundedIn: 'Créé en',
        algiersSince: 'Siège à Alger depuis',
        contactSend: 'Envoyer la demande officielle',
        contactSending: 'Envoi en cours...',
        prototypeNotice: 'Prototype interactif (Phase 2) — Conçu pour validation institutionnelle avant finalisation du backend',
    },
};
