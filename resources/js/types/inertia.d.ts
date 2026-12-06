import type { BrandingProps, LocaleCode, LocaleMeta, NavItem, NavSection, TextDirection } from './portal';

export interface AuthUser {
    id: number;
    name: string;
    email: string;
    jobTitle?: string;
    mfaEnabled: boolean;
    roles: string[];
    roleLabels?: string[];
    permissions: string[];
}

export interface ThemeConfig {
    primaryColor: string;
    secondaryColor: string;
    goldColor: string;
    accentCyan: string;
    bgLight: string;
    bgDark: string;
    surfaceLight: string;
    surfaceDark: string;
    textLight: string;
    textDark: string;
    fontAr: string;
    fontEn: string;
    fontFr: string;
    logoAr: string;
    logoEn: string;
    emblem: string;
    favicon: string;
    pwaIcon: string;
    heroBgImage: string;
    footerBgImage: string;
    buttonRadius: string;
    cardRadius: string;
    borderStyle: string;
    defaultColorMode: string;
    headerStyle: string;
    footerStyle: string;
}

export interface ChatbotQuickPrompt {
    id: number;
    category: string;
    question: string;
    actionLabel: string | null;
    actionUrl: string | null;
}

export interface ChatbotPublicConfig {
    enabled: boolean;
    allowEscalation: boolean;
    showQuickPrompts: boolean;
    accentTone: 'navy_gold' | 'teal_cyan' | 'indigo_sky' | string;
    botName: string;
    welcome: string;
    offline: string;
    quickPrompts: ChatbotQuickPrompt[];
}

declare module '@inertiajs/core' {
    interface InertiaConfig {
        sharedPageProps: {
            auth: {
                user: AuthUser | null;
            };
            locale: {
                current: LocaleCode;
                dir: TextDirection;
                supported: LocaleMeta[];
            };
            branding: BrandingProps;
            theme?: ThemeConfig;
            siteSettings?: Record<string, Record<string, unknown>>;
            chatbotConfig?: ChatbotPublicConfig | null;
            customTranslations?: Record<string, string>;
            navigation: {
                primary: NavItem[];
                sections: NavSection[];
                localeUrls: Record<LocaleCode, string>;
            };
            flash: {
                success: string | null;
                error: string | null;
            };
            notifications?: {
                unreadCount: number;
                unreadAlerts: number;
                openInquiriesCount: number;
                unreadChatbotCount?: number;
                recent: Array<{
                    id: number;
                    type: string;
                    title: string;
                    severity: string;
                    isRead: boolean;
                    createdAt: string | null;
                }>;
            } | null;
        };
    }
}
