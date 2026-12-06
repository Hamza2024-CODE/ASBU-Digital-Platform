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
        arWhite?: string;
        enWhite?: string;
        emblemWhite?: string;
    };
}

export interface ContactDepartment {
    key: string;
    title: string;
    location: string;
    phones: string[];
    email: string;
}

export interface UnionMembershipTier {
    key: string;
    title: string;
    description: string;
}

export interface UnionOverview {
    name: string;
    foundedLabel: string;
    headquartersImage: string;
    summary: string;
    sportsRightsNote: string;
    menosSummary: string;
    menosAwards: string[];
    membershipTypes: UnionMembershipTier[];
}

export interface TeamMember {
    name: string;
    role: string;
}

export interface OperationalTeams {
    tv: {
        description: string;
        serviceHours: string;
        schedule: string;
        phones: string[];
        email: string;
        members: TeamMember[];
    };
    radio: {
        description: string;
        summary: string;
        phones: string[];
        email: string;
        members: TeamMember[];
    };
}

export interface InstitutionalProfile {
    foundedYear: number;
    algiersHqYear: string;
    hqImage?: string;
    youtubeChannel?: string;
    exchangesWebUrl?: string;
    facebookUrl?: string;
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
        birthYear: number;
        degree: string;
        electedDate: string;
        assumptionDate: string;
        bio: string;
        careerMilestones: string[];
    };
    union: UnionOverview;
    operationalTeams: OperationalTeams;
    contact: {
        phones: string[];
        email: string;
        city: string;
        parentUnion: string;
        departments: ContactDepartment[];
    };
}

export interface TechnicalAppItem {
    key: string;
    name: string;
    subtitle: string;
    url?: string;
    description: string;
}

export interface EngineeringDivisionItem {
    key: string;
    title: string;
    summary: string;
    highlights: string[];
    linkLabel?: string;
    linkUrl?: string;
}

export interface PartnerProfileItem {
    code: string;
    name: string;
    shortName: string;
    founded: string;
    logo: string;
    url?: string;
    description: string;
    highlights: string[];
}

export interface InternationalCoopItem {
    key: string;
    title: string;
    stat?: string;
    description: string;
}

export interface TickerFeed {
    breaking: string[];
    headlines: string[];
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
    logo?: string | null;
    websiteUrl?: string | null;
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
    image?: string;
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
    image?: string;
    downloadUrl?: string | null;
}
