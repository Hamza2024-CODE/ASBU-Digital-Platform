export type LocaleCode = 'ar' | 'en' | 'fr';

export type TextDirection = 'rtl' | 'ltr';

export type ThemeMode = 'system' | 'light' | 'dark';

export interface LocaleMeta {
    code: LocaleCode;
    dir: TextDirection;
    label: string;
    native: string;
    centerName: string;
    affiliation: string;
    fullTitle: string;
    logoPath: string;
}

export interface NavItem {
    key: string;
    label: string;
    href: string;
}

export interface NavSection {
    key: string;
    title: string;
    items: NavItem[];
}

export interface BrandingProps {
    centerName: string;
    affiliation: string;
    fullTitle: string;
    logoPath: string;
    emblemPath: string;
    logos: {
        ar: string;
        en: string;
        emblem: string;
    };
}

export interface ContactDepartment {
    key: string;
    title: string;
    location: string;
    phones: string[];
    email: string;
}

export interface InstitutionalProfile {
    foundedYear: number;
    algiersHqYear: string;
    hqImage?: string;
    heroEyebrow: string;
    heroTitle: string;
    heroSubtitle: string;
    historySummary: string;
    mandateSummary: string;
    vision: string;
    mission: string;
    rightsPolicyNotice: string;
    director: {
        name: string;
        title: string;
        image?: string;
        bio: string;
    };
    contact: {
        phones: string[];
        email: string;
        city: string;
        parentUnion: string;
        departments: ContactDepartment[];
    };
}

export interface TechnicalSystemItem {
    code: string;
    name: string;
    tag: string;
    summary: string;
    capabilities: string[];
}

export interface InnovationProjectItem {
    slug: string;
    status: string;
    title: string;
    description: string;
}

export interface ArticleItem {
    id: number;
    slug: string;
    categoryKey: string;
    category: string;
    publishedAt: string;
    readingMinutes: number;
    isFeatured: boolean;
    isSample: boolean;
    rightsCleared: boolean;
    title: string;
    excerpt: string;
    body: string[];
    image: string;
    tags: string[];
}

export interface CooperationNode {
    id: string;
    region: 'arab' | 'international';
    x: number;
    y: number;
    isHeadquarters: boolean;
    name: string;
    role: string;
    details: string;
}

export interface IndicatorMetric {
    code: string;
    value: string;
    unit: string;
    isSample: boolean;
    label: string;
    trend: number[];
}

export interface EventItem {
    slug: string;
    status: 'upcoming' | 'past';
    isSample: boolean;
    date: string;
    location: string;
    type: string;
    title: string;
}

export interface GalleryItem {
    id: number;
    category: string;
    rightsStatus: 'cleared_public' | 'internal_only' | 'member_restricted';
    src: string;
    title: string;
    caption: string;
}

export interface PublicationItem {
    id: number;
    type: string;
    year: string;
    isSample: boolean;
    rightsCleared: boolean;
    title: string;
    summary: string;
}
