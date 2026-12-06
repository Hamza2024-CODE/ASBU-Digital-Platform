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
            navigation: {
                primary: NavItem[];
                sections: NavSection[];
                localeUrls: Record<LocaleCode, string>;
            };
            flash: {
                success: string | null;
                error: string | null;
            };
        };
    }
}
