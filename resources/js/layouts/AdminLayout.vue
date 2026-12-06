<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowUpRight,
    BarChart3,
    Bell,
    Bot,
    CalendarDays,
    CheckCheck,
    CheckCircle2,
    FileText,
    Globe,
    Globe2,
    HardDriveDownload,
    Image,
    Languages,
    Layers,
    LayoutDashboard,
    ListTree,
    Lock,
    LogOut,
    Mail,
    Menu,
    Monitor,
    Moon,
    Palette,
    PanelLeftClose,
    PanelLeftOpen,
    ScrollText,
    SlidersHorizontal,
    Sun,
    UserCog,
    Users,
    Wrench,
    X,
} from '@lucide/vue';
import type { Component } from 'vue';
import { useAdminLocale } from '@/composables/useAdminLocale';
import { useDynamicTheme } from '@/composables/useDynamicTheme';
import { useTheme } from '@/composables/useTheme';
import type { LocaleCode } from '@/types/portal';

const SIDEBAR_STORAGE_KEY = 'asbu-admin-sidebar-collapsed';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const flashSuccess = computed(() => page.props.flash?.success);
const flashError = computed(() => page.props.flash?.error);
const notifSummary = computed(() => page.props.notifications);

interface AdminToast {
    id: number;
    tone: 'success' | 'error';
    title: string;
    message: string;
}

const toasts = ref<AdminToast[]>([]);
const notifDropdownOpen = ref(false);
let nextToastId = 1;

function pushToast(tone: 'success' | 'error', message: string): void {
    const id = nextToastId++;
    const title = tone === 'success' ? adminDict.value.ui.toastSuccessTitle : adminDict.value.ui.toastErrorTitle;
    toasts.value.push({ id, tone, title, message });
    window.setTimeout(() => {
        dismissToast(id);
    }, 5500);
}

function dismissToast(id: number): void {
    toasts.value = toasts.value.filter((t) => t.id !== id);
}

watch(
    () => [page.props.flash?.success, page.props.flash?.error, page.props.errors],
    ([succ, err, errs]) => {
        if (typeof succ === 'string' && succ.trim() !== '') {
            pushToast('success', succ);
        }
        if (typeof err === 'string' && err.trim() !== '') {
            pushToast('error', err);
        } else if (errs && typeof errs === 'object') {
            const firstErr = Object.values(errs)[0];
            if (typeof firstErr === 'string' && firstErr.trim() !== '') {
                pushToast('error', firstErr);
            }
        }
    },
    { immediate: true, deep: true },
);

const { current, dir, adminDict, pathFor, pick, switchAdminLocale } = useAdminLocale();
const { themeMode, cycleTheme } = useTheme();
useDynamicTheme();

const sidebarCollapsed = ref(false);
const mobileDrawerOpen = ref(false);

onMounted(() => {
    try {
        sidebarCollapsed.value = localStorage.getItem(SIDEBAR_STORAGE_KEY) === '1';
    } catch {
        sidebarCollapsed.value = false;
    }
});

function toggleSidebarCollapse(): void {
    sidebarCollapsed.value = !sidebarCollapsed.value;
    try {
        localStorage.setItem(SIDEBAR_STORAGE_KEY, sidebarCollapsed.value ? '1' : '0');
    } catch {
        // Ignore storage write errors in restricted contexts.
    }
}

function can(permission?: string): boolean {
    if (!permission) return true;
    const perms = user.value?.permissions ?? [];
    return perms.includes('*') || perms.includes(permission);
}

function isActive(prefix: string): boolean {
    const path = page.url.split('?')[0];
    if (prefix === '/admin') return path === '/admin';
    return path === prefix || path.startsWith(`${prefix}/`);
}

function cycleAdminLocale(): void {
    const order: LocaleCode[] = ['ar', 'en', 'fr'];
    const idx = order.indexOf(current.value);
    switchAdminLocale(order[(idx + 1) % order.length]);
}

interface AdminNavItem {
    key: string;
    href: string;
    label: string;
    icon: Component;
    permission?: string;
    tintClass: string;
}

interface AdminNavGroup {
    key: string;
    title: string;
    items: AdminNavItem[];
}

const navGroups = computed<AdminNavGroup[]>(() => {
    const d = adminDict.value;
    return [
        {
            key: 'dashboard',
            title: d.navGroups.dashboard,
            items: [
                {
                    key: 'dashboard',
                    href: '/admin',
                    label: d.nav.dashboard,
                    icon: LayoutDashboard,
                    tintClass: 'text-sky-600 dark:text-sky-300',
                },
            ],
        },
        {
            key: 'site',
            title: d.navGroups.site,
            items: [
                {
                    key: 'pages',
                    href: '/admin/pages',
                    label: d.nav.pages,
                    icon: Layers,
                    permission: 'pages.manage',
                    tintClass: 'text-blue-600 dark:text-blue-300',
                },
                {
                    key: 'menus',
                    href: '/admin/menus',
                    label: d.nav.menus,
                    icon: ListTree,
                    permission: 'menus.manage',
                    tintClass: 'text-cyan-600 dark:text-cyan-300',
                },
                {
                    key: 'theme',
                    href: '/admin/theme',
                    label: d.nav.theme,
                    icon: Palette,
                    permission: 'theme.manage',
                    tintClass: 'text-asbu-gold',
                },
                {
                    key: 'siteSettings',
                    href: '/admin/settings',
                    label: d.nav.siteSettings,
                    icon: SlidersHorizontal,
                    permission: 'settings.manage',
                    tintClass: 'text-indigo-600 dark:text-indigo-300',
                },
                {
                    key: 'translations',
                    href: '/admin/translations',
                    label: d.nav.translations,
                    icon: Languages,
                    permission: 'translations.manage',
                    tintClass: 'text-teal-600 dark:text-teal-300',
                },
            ],
        },
        {
            key: 'content',
            title: d.navGroups.content,
            items: [
                {
                    key: 'articles',
                    href: '/admin/articles',
                    label: d.nav.articles,
                    icon: FileText,
                    permission: 'articles.view',
                    tintClass: 'text-indigo-600 dark:text-indigo-300',
                },
                {
                    key: 'media',
                    href: '/admin/media',
                    label: d.nav.media,
                    icon: Image,
                    permission: 'media.view',
                    tintClass: 'text-emerald-600 dark:text-emerald-300',
                },
                {
                    key: 'events',
                    href: '/admin/events',
                    label: d.nav.events,
                    icon: CalendarDays,
                    permission: 'events.manage',
                    tintClass: 'text-amber-600 dark:text-amber-300',
                },
                {
                    key: 'indicators',
                    href: '/admin/indicators',
                    label: d.nav.indicators,
                    icon: BarChart3,
                    permission: 'indicators.manage',
                    tintClass: 'text-teal-600 dark:text-teal-300',
                },
                {
                    key: 'partners',
                    href: '/admin/partners',
                    label: d.nav.partners,
                    icon: Globe2,
                    permission: 'partners.manage',
                    tintClass: 'text-cyan-600 dark:text-cyan-300',
                },
                {
                    key: 'chatbot',
                    href: '/admin/chatbot',
                    label: d.nav.chatbot,
                    icon: Bot,
                    permission: 'chatbot.manage',
                    tintClass: 'text-cyan-600 dark:text-cyan-300',
                },
            ],
        },
        {
            key: 'system',
            title: d.navGroups.system,
            items: [
                {
                    key: 'users',
                    href: '/admin/users',
                    label: d.nav.users,
                    icon: Users,
                    permission: 'users.manage',
                    tintClass: 'text-violet-600 dark:text-violet-300',
                },
                {
                    key: 'security',
                    href: '/admin/security',
                    label: d.nav.security,
                    icon: Lock,
                    tintClass: 'text-rose-600 dark:text-rose-300',
                },
                {
                    key: 'audit',
                    href: '/admin/audit-logs',
                    label: d.nav.audit,
                    icon: ScrollText,
                    permission: 'audit.view',
                    tintClass: 'text-slate-600 dark:text-slate-300',
                },
                {
                    key: 'backups',
                    href: '/admin/backups',
                    label: d.nav.backups,
                    icon: HardDriveDownload,
                    permission: 'backups.manage',
                    tintClass: 'text-emerald-600 dark:text-emerald-300',
                },
                {
                    key: 'notifications',
                    href: '/admin/notifications',
                    label: d.nav.notifications,
                    icon: Bell,
                    tintClass: 'text-amber-600 dark:text-amber-300',
                },
                {
                    key: 'systemSettings',
                    href: '/admin/system',
                    label: d.nav.systemSettings,
                    icon: Wrench,
                    permission: 'settings.manage',
                    tintClass: 'text-slate-600 dark:text-slate-300',
                },
                {
                    key: 'profile',
                    href: '/admin/profile',
                    label: d.nav.profile,
                    icon: UserCog,
                    tintClass: 'text-asbu-gold',
                },
            ],
        },
    ]
        .map((group) => ({
            ...group,
            items: group.items.filter((item) => can(item.permission)),
        }))
        .filter((group) => group.items.length > 0);
});

const userInitials = computed(() => {
    const raw = user.value?.name?.trim() || 'A';
    const parts = raw.split(/\s+/).filter(Boolean);
    if (parts.length >= 2) {
        return `${parts[0][0]}${parts[1][0]}`.toUpperCase();
    }
    return raw.slice(0, 2).toUpperCase();
});

const compactBrand = computed(() =>
    pick({
        ar: 'مركز ASBU',
        en: 'ASBU CMS',
        fr: 'CMS ASBU',
    }),
);

const LOCALES: { code: LocaleCode; label: string }[] = [
    { code: 'ar', label: 'العربية' },
    { code: 'en', label: 'EN' },
    { code: 'fr', label: 'FR' },
];
</script>

<template>
    <div
        :dir="dir"
        class="flex min-h-screen w-full flex-col overflow-x-hidden bg-[#EEF2F7] text-slate-900 transition-colors duration-300 dark:bg-[#070E1A] dark:text-slate-100"
    >
        <!-- Ambient Mesh Gradient Atmosphere -->
        <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -top-40 start-[-10%] h-96 w-96 rounded-full bg-asbu-secondary/12 blur-3xl dark:bg-sky-500/10"></div>
            <div class="absolute bottom-0 end-[-10%] h-[28rem] w-[28rem] rounded-full bg-asbu-gold/14 blur-3xl dark:bg-asbu-gold/10"></div>
        </div>

        <!-- Full-Width Sticky Glassmorphic Command Header -->
        <header class="sticky top-0 z-40 w-full border-b border-slate-200/80 bg-white/88 backdrop-blur-xl dark:border-slate-800/80 dark:bg-[#0B1526]/88">
            <div class="flex w-full items-center justify-between gap-2 px-3 py-2.5 sm:px-5 lg:px-7">
                <!-- Start Brand + Collapse / Mobile Drawer Toggle -->
                <div class="flex min-w-0 items-center gap-2.5">
                    <button
                        type="button"
                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 transition hover:border-asbu-gold/60 hover:text-asbu-primary lg:hidden dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
                        :aria-label="adminDict.openMenu"
                        @click="mobileDrawerOpen = true"
                    >
                        <Menu class="h-4.5 w-4.5" />
                    </button>

                    <button
                        type="button"
                        class="hidden h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-asbu-gold/60 hover:text-asbu-primary lg:inline-flex dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300"
                        :title="sidebarCollapsed ? adminDict.expandSidebar : adminDict.collapseSidebar"
                        @click="toggleSidebarCollapse"
                    >
                        <PanelLeftOpen v-if="sidebarCollapsed" class="h-4 w-4" />
                        <PanelLeftClose v-else class="h-4 w-4" />
                    </button>

                    <Link href="/admin" class="flex min-w-0 items-center gap-2.5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white p-1 shadow-xs ring-1 ring-asbu-gold/50">
                            <img src="/images/brand/asbu-emblem.png" alt="ASBU" class="h-full w-full object-contain" />
                        </div>
                        <span class="truncate text-sm font-extrabold text-asbu-primary sm:hidden dark:text-white">
                            {{ compactBrand }}
                        </span>
                        <span class="hidden truncate text-sm font-extrabold text-asbu-primary sm:inline dark:text-white">
                            {{ adminDict.brandTitle }}
                        </span>
                    </Link>
                </div>

                <!-- End Controls: Compact on mobile, full segmented controls on desktop -->
                <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
                    <!-- Compact mobile locale cycler button (< sm) -->
                    <button
                        type="button"
                        class="inline-flex h-9 items-center gap-1 rounded-full border border-slate-200 bg-white px-2.5 text-[11px] font-extrabold text-asbu-primary shadow-2xs sm:hidden dark:border-slate-700 dark:bg-slate-900 dark:text-asbu-gold"
                        @click="cycleAdminLocale"
                    >
                        <Globe class="h-3.5 w-3.5 text-asbu-gold" />
                        <span class="uppercase">{{ current }}</span>
                    </button>

                    <!-- Desktop/Tablet Trilingual Locale Switcher (>= sm) -->
                    <div class="hidden items-center gap-1 rounded-full border border-slate-200 bg-slate-100/90 p-1 sm:inline-flex dark:border-slate-700 dark:bg-slate-900">
                        <Globe class="mx-1 h-3.5 w-3.5 text-slate-500 dark:text-slate-400" />
                        <button
                            v-for="loc in LOCALES"
                            :key="loc.code"
                            type="button"
                            class="rounded-full px-2.5 py-1 text-[11px] font-bold transition"
                            :class="
                                current === loc.code
                                    ? 'bg-asbu-gold text-asbu-dark shadow-2xs'
                                    : 'text-slate-600 hover:text-asbu-primary dark:text-slate-300 dark:hover:text-white'
                            "
                            @click="switchAdminLocale(loc.code)"
                        >
                            {{ loc.label }}
                        </button>
                    </div>

                    <!-- Theme Switcher (All screen sizes!) -->
                    <button
                        type="button"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 shadow-2xs transition hover:border-asbu-gold/60 sm:w-auto sm:gap-1.5 sm:px-3 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
                        :title="adminDict.themeLabels[themeMode]"
                        @click="cycleTheme"
                    >
                        <Sun v-if="themeMode === 'light'" class="h-3.5 w-3.5 text-amber-500" />
                        <Moon v-else-if="themeMode === 'dark'" class="h-3.5 w-3.5 text-sky-400" />
                        <Monitor v-else class="h-3.5 w-3.5 text-emerald-500" />
                    </button>

                    <!-- Messages & Notifications Bell Dropdown -->
                    <div class="relative">
                        <button
                            type="button"
                            class="relative inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 shadow-2xs transition hover:border-asbu-gold/70 hover:text-asbu-primary dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
                            :title="adminDict.ui.notificationsCenter"
                            @click="notifDropdownOpen = !notifDropdownOpen"
                        >
                            <Bell class="h-4 w-4" :class="(notifSummary?.unreadCount ?? 0) > 0 ? 'text-amber-500' : ''" />
                            <span
                                v-if="(notifSummary?.unreadCount ?? 0) > 0"
                                class="absolute -top-1 -end-1 inline-flex min-w-[18px] items-center justify-center rounded-full bg-rose-600 px-1 text-[10px] font-extrabold text-white ring-2 ring-white dark:ring-[#0B1526]"
                            >
                                {{ notifSummary?.unreadCount }}
                            </span>
                        </button>

                        <div
                            v-if="notifDropdownOpen"
                            class="absolute end-0 top-11 z-50 w-80 overflow-hidden rounded-3xl border border-slate-200 bg-white/95 shadow-2xl backdrop-blur-xl dark:border-slate-700 dark:bg-[#0D182A]/95"
                        >
                            <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/90 px-4 py-3 dark:border-slate-800 dark:bg-slate-900/70">
                                <span class="flex items-center gap-1.5 text-xs font-extrabold text-asbu-primary dark:text-white">
                                    <Bell class="h-3.5 w-3.5 text-asbu-gold" />
                                    <span>{{ adminDict.ui.notificationsCenter }}</span>
                                </span>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 rounded-lg px-2 py-1 text-[11px] font-bold text-sky-600 hover:bg-sky-50 dark:text-sky-300 dark:hover:bg-sky-950/60"
                                    @click="
                                        router.post('/admin/notifications/read-all');
                                        notifDropdownOpen = false;
                                    "
                                >
                                    <CheckCheck class="h-3 w-3" />
                                    <span>{{ adminDict.ui.markAllRead }}</span>
                                </button>
                            </div>

                            <div class="max-h-72 divide-y divide-slate-100 overflow-y-auto dark:divide-slate-800">
                                <Link
                                    v-if="(notifSummary?.openInquiriesCount ?? 0) > 0"
                                    href="/admin/notifications"
                                    class="flex items-center justify-between bg-amber-50/70 px-4 py-2.5 text-xs font-bold text-amber-800 hover:bg-amber-100/70 dark:bg-amber-950/40 dark:text-amber-200"
                                    @click="notifDropdownOpen = false"
                                >
                                    <span class="flex items-center gap-1.5">
                                        <Mail class="h-3.5 w-3.5" />
                                        <span>{{ adminDict.ui.openInquiries }}</span>
                                    </span>
                                    <span class="rounded-full bg-amber-500 px-2 py-0.5 text-[10px] font-extrabold text-white">
                                        {{ notifSummary?.openInquiriesCount }}
                                    </span>
                                </Link>

                                <Link
                                    v-if="(notifSummary?.unreadChatbotCount ?? 0) > 0"
                                    href="/admin/chatbot"
                                    class="flex items-center justify-between bg-cyan-50/80 px-4 py-2.5 text-xs font-bold text-cyan-900 hover:bg-cyan-100/80 dark:bg-cyan-950/40 dark:text-cyan-200"
                                    @click="notifDropdownOpen = false"
                                >
                                    <span class="flex items-center gap-1.5">
                                        <Bot class="h-3.5 w-3.5" />
                                        <span>{{ adminDict.nav.chatbot }}</span>
                                    </span>
                                    <span class="rounded-full bg-cyan-600 px-2 py-0.5 text-[10px] font-extrabold text-white">
                                        {{ notifSummary?.unreadChatbotCount }}
                                    </span>
                                </Link>

                                <div
                                    v-for="item in notifSummary?.recent ?? []"
                                    :key="item.id"
                                    class="flex items-start gap-2.5 px-4 py-3 text-xs transition hover:bg-slate-50 dark:hover:bg-slate-800/60"
                                >
                                    <span
                                        class="mt-1 h-2 w-2 shrink-0 rounded-full"
                                        :class="
                                            item.severity === 'urgent'
                                                ? 'bg-rose-500'
                                                : item.severity === 'warning'
                                                  ? 'bg-amber-500'
                                                  : item.severity === 'success'
                                                    ? 'bg-emerald-500'
                                                    : 'bg-sky-500'
                                        "
                                    ></span>
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate font-bold text-slate-800 dark:text-slate-100" :class="item.isRead ? 'opacity-70' : ''">
                                            {{ item.title }}
                                        </div>
                                        <div dir="ltr" class="mt-0.5 text-[10px] text-slate-400">{{ item.createdAt }}</div>
                                    </div>
                                </div>

                                <div v-if="(notifSummary?.recent?.length ?? 0) === 0 && (notifSummary?.openInquiriesCount ?? 0) === 0" class="px-4 py-6 text-center text-xs text-slate-500">
                                    {{ adminDict.ui.noAlerts }}
                                </div>
                            </div>

                            <div class="border-t border-slate-100 bg-slate-50/70 p-2.5 dark:border-slate-800 dark:bg-slate-900/50">
                                <Link
                                    href="/admin/notifications"
                                    class="flex w-full items-center justify-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-3 py-2 text-xs font-extrabold text-white shadow-xs"
                                    @click="notifDropdownOpen = false"
                                >
                                    <Mail class="h-3.5 w-3.5" />
                                    <span>{{ adminDict.ui.notificationsCenter }}</span>
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- User Profile Chip -->
                    <Link
                        v-if="user"
                        href="/admin/profile"
                        class="hidden items-center gap-2 rounded-full border px-2 py-1 text-xs transition md:inline-flex"
                        :class="
                            isActive('/admin/profile')
                                ? 'border-asbu-gold bg-asbu-gold/15 font-bold text-asbu-primary dark:text-amber-200'
                                : 'border-slate-200 bg-white/90 hover:border-asbu-gold/60 dark:border-slate-700 dark:bg-slate-900'
                        "
                    >
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-asbu-primary to-asbu-secondary text-[11px] font-extrabold text-white">
                            {{ userInitials }}
                        </span>
                        <span class="max-w-[140px] truncate font-bold text-slate-800 dark:text-slate-100">{{ user.name }}</span>
                    </Link>

                    <Link
                        :href="pathFor()"
                        class="inline-flex h-9 items-center gap-1 rounded-full border border-slate-200 bg-white px-2.5 text-xs font-bold text-asbu-primary transition hover:border-asbu-gold/60 sm:px-3 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100"
                        :title="adminDict.publicWebsite"
                    >
                        <span class="hidden sm:inline">{{ adminDict.publicWebsite }}</span>
                        <ArrowUpRight class="h-3.5 w-3.5 text-asbu-gold" />
                    </Link>

                    <Link
                        href="/admin/logout"
                        method="post"
                        as="button"
                        class="inline-flex h-9 items-center gap-1.5 rounded-full bg-rose-600 px-3 text-xs font-bold text-white shadow-xs transition hover:bg-rose-700 sm:px-3.5"
                        :title="adminDict.signOut"
                    >
                        <LogOut class="h-3.5 w-3.5" />
                        <span class="hidden md:inline">{{ adminDict.signOut }}</span>
                    </Link>
                </div>
            </div>
        </header>

        <!-- Full-Width Edge-to-Edge Main Workspace Shell -->
        <div class="relative z-10 flex w-full flex-1 gap-5 px-3 py-5 sm:px-5 lg:gap-6 lg:px-7">
            <!-- Collapsible Desktop Glass Sidebar -->
            <aside
                class="hidden shrink-0 transition-all duration-300 lg:block"
                :class="sidebarCollapsed ? 'w-20' : 'w-68 xl:w-72'"
            >
                <div class="sticky top-[4.4rem] flex max-h-[calc(100vh-5.5rem)] flex-col justify-between overflow-y-auto rounded-3xl border border-slate-200/80 bg-white/88 p-3 shadow-lg shadow-slate-900/5 backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                    <nav class="space-y-4">
                        <div v-for="group in navGroups" :key="group.key">
                            <div
                                v-if="!sidebarCollapsed"
                                class="mb-1.5 px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-500"
                            >
                                {{ group.title }}
                            </div>
                            <div class="space-y-1">
                                <Link
                                    v-for="item in group.items"
                                    :key="item.key"
                                    :href="item.href"
                                    :title="sidebarCollapsed ? item.label : undefined"
                                    class="group flex items-center gap-3 rounded-2xl px-3 py-2.5 text-xs font-bold transition-all"
                                    :class="[
                                        sidebarCollapsed ? 'justify-center px-2' : '',
                                        isActive(item.href)
                                            ? 'bg-gradient-to-r from-asbu-primary via-asbu-secondary to-cyan-600 text-white shadow-md shadow-asbu-primary/20'
                                            : 'text-slate-700 hover:bg-slate-100/90 dark:text-slate-200 dark:hover:bg-slate-800/80',
                                    ]"
                                >
                                    <span
                                        class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl transition-transform group-hover:scale-105"
                                        :class="isActive(item.href) ? 'bg-white/20 text-white' : `bg-slate-100 dark:bg-slate-800/80 ${item.tintClass}`"
                                    >
                                        <component :is="item.icon" class="h-4 w-4" />
                                    </span>
                                    <span v-if="!sidebarCollapsed" class="flex-1 truncate">{{ item.label }}</span>
                                    <span
                                        v-if="!sidebarCollapsed && item.key === 'chatbot' && (notifSummary?.unreadChatbotCount ?? 0) > 0"
                                        class="rounded-full bg-rose-500 px-1.5 py-0.5 text-[10px] font-extrabold text-white"
                                    >
                                        {{ notifSummary?.unreadChatbotCount }}
                                    </span>
                                </Link>
                            </div>
                        </div>
                    </nav>

                    <!-- Bottom Account Footer inside Sidebar -->
                    <div
                        v-if="user && !sidebarCollapsed"
                        class="mt-5 rounded-2xl border border-slate-200/80 bg-gradient-to-br from-slate-50 to-sky-50/60 p-3 dark:border-slate-800 dark:from-slate-900 dark:to-slate-900/60"
                    >
                        <Link href="/admin/profile" class="group flex items-center gap-2.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-asbu-primary to-asbu-gold text-xs font-extrabold text-white shadow-xs">
                                {{ userInitials }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-xs font-extrabold text-slate-900 group-hover:text-asbu-primary dark:text-white dark:group-hover:text-asbu-gold">
                                    {{ user.name }}
                                </div>
                                <div class="truncate text-[11px] font-medium text-slate-500 dark:text-slate-400">
                                    {{ user.email }}
                                </div>
                            </div>
                        </Link>
                    </div>
                </div>
            </aside>

            <!-- Main Content Column taking 100% available width -->
            <main class="w-full min-w-0 flex-1 pb-28 lg:pb-10">
                <!-- Localized Flash Feedback Alerts -->
                <div
                    v-if="flashSuccess"
                    class="mb-5 flex items-center gap-2.5 rounded-2xl border border-emerald-200 bg-emerald-50/90 px-4 py-3 text-xs font-bold text-emerald-800 shadow-xs backdrop-blur-md dark:border-emerald-800/70 dark:bg-emerald-950/70 dark:text-emerald-200"
                >
                    <CheckCircle2 class="h-4 w-4 shrink-0 text-emerald-600 dark:text-emerald-400" />
                    <span>{{ flashSuccess }}</span>
                </div>

                <div
                    v-if="flashError"
                    class="mb-5 flex items-center gap-2.5 rounded-2xl border border-rose-200 bg-rose-50/90 px-4 py-3 text-xs font-bold text-rose-800 shadow-xs backdrop-blur-md dark:border-rose-800/70 dark:bg-rose-950/70 dark:text-rose-200"
                >
                    <AlertCircle class="h-4 w-4 shrink-0 text-rose-600 dark:text-rose-400" />
                    <span>{{ flashError }}</span>
                </div>

                <slot />
            </main>
        </div>

        <!-- Animated Toast Notification Stack -->
        <div class="pointer-events-none fixed top-20 end-4 z-50 flex w-[calc(100vw-2rem)] max-w-sm flex-col gap-2.5">
            <TransitionGroup name="asbu-toast">
                <div
                    v-for="toast in toasts"
                    :key="toast.id"
                    class="pointer-events-auto flex items-start gap-3 overflow-hidden rounded-2xl border bg-white/95 p-3.5 shadow-2xl backdrop-blur-xl dark:bg-[#0D182A]/95"
                    :class="
                        toast.tone === 'success'
                            ? 'border-emerald-200 ring-1 ring-emerald-500/20 dark:border-emerald-800/70'
                            : 'border-rose-200 ring-1 ring-rose-500/20 dark:border-rose-800/70'
                    "
                >
                    <span
                        class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl"
                        :class="
                            toast.tone === 'success'
                                ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300'
                                : 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300'
                        "
                    >
                        <CheckCircle2 v-if="toast.tone === 'success'" class="h-4.5 w-4.5" />
                        <AlertCircle v-else class="h-4.5 w-4.5" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="text-xs font-extrabold" :class="toast.tone === 'success' ? 'text-emerald-800 dark:text-emerald-300' : 'text-rose-800 dark:text-rose-300'">
                            {{ toast.title }}
                        </div>
                        <p class="mt-0.5 text-xs leading-snug text-slate-700 dark:text-slate-200">{{ toast.message }}</p>
                    </div>
                    <button
                        type="button"
                        class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800"
                        @click="dismissToast(toast.id)"
                    >
                        <X class="h-3.5 w-3.5" />
                    </button>
                </div>
            </TransitionGroup>
        </div>

        <!-- Mobile Slide-Out Navigation Drawer -->
        <Transition name="asbu-drawer">
            <div v-if="mobileDrawerOpen" class="fixed inset-0 z-50 flex lg:hidden">
                <div class="fixed inset-0 bg-slate-950/65 backdrop-blur-sm" @click="mobileDrawerOpen = false"></div>

                <div class="relative z-10 flex h-full w-80 max-w-[88vw] flex-col justify-between overflow-y-auto bg-white p-4 shadow-2xl dark:bg-[#0D182A]">
                    <div>
                        <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3 dark:border-slate-800">
                            <div class="flex items-center gap-2.5">
                                <img src="/images/brand/asbu-emblem.png" alt="ASBU" class="h-9 w-9 rounded-xl bg-white p-1 ring-1 ring-asbu-gold/50" />
                                <span class="text-xs font-extrabold text-asbu-primary dark:text-white">{{ compactBrand }}</span>
                            </div>
                            <button
                                type="button"
                                class="rounded-xl p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800"
                                :aria-label="adminDict.closeMenu"
                                @click="mobileDrawerOpen = false"
                            >
                                <X class="h-5 w-5" />
                            </button>
                        </div>

                        <!-- Colorful Mobile Profile Card inside Drawer -->
                        <Link
                            v-if="user"
                            href="/admin/profile"
                            class="mb-4 flex items-center gap-3 rounded-2xl bg-gradient-to-br from-[#0B192E] via-[#152E52] to-[#0D213D] p-3.5 text-white shadow-md"
                            @click="mobileDrawerOpen = false"
                        >
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-asbu-gold text-sm font-extrabold text-asbu-dark">
                                {{ userInitials }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-sm font-extrabold">{{ user.name }}</div>
                                <div dir="ltr" class="truncate text-[11px] text-slate-300">{{ user.email }}</div>
                            </div>
                        </Link>

                        <!-- Mobile Locale & Theme Controls -->
                        <div class="mb-4 flex items-center justify-between gap-2 rounded-2xl bg-slate-100 p-2 dark:bg-slate-900">
                            <div class="flex items-center gap-1">
                                <button
                                    v-for="loc in LOCALES"
                                    :key="loc.code"
                                    type="button"
                                    class="rounded-full px-2.5 py-1 text-[11px] font-bold transition"
                                    :class="current === loc.code ? 'bg-asbu-gold text-asbu-dark shadow-2xs' : 'text-slate-600 dark:text-slate-300'"
                                    @click="switchAdminLocale(loc.code)"
                                >
                                    {{ loc.label }}
                                </button>
                            </div>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1 rounded-full bg-white px-2.5 py-1 text-[11px] font-bold text-slate-700 shadow-2xs dark:bg-slate-800 dark:text-slate-200"
                                @click="cycleTheme"
                            >
                                <Sun v-if="themeMode === 'light'" class="h-3.5 w-3.5 text-amber-500" />
                                <Moon v-else-if="themeMode === 'dark'" class="h-3.5 w-3.5 text-sky-400" />
                                <Monitor v-else class="h-3.5 w-3.5 text-emerald-500" />
                                <span>{{ adminDict.themeLabels[themeMode] }}</span>
                            </button>
                        </div>

                        <!-- Drawer Nav Items Grid -->
                        <nav class="space-y-4">
                            <div v-for="group in navGroups" :key="`mob-${group.key}`">
                                <div class="mb-1.5 px-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                                    {{ group.title }}
                                </div>
                                <div class="space-y-1.5">
                                    <Link
                                        v-for="item in group.items"
                                        :key="`mob-${item.key}`"
                                        :href="item.href"
                                        class="flex items-center gap-3 rounded-2xl px-3 py-2.5 text-xs font-bold transition"
                                        :class="
                                            isActive(item.href)
                                                ? 'bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white shadow-sm'
                                                : 'bg-slate-50 text-slate-700 hover:bg-slate-100 dark:bg-slate-900/70 dark:text-slate-200 dark:hover:bg-slate-800'
                                        "
                                        @click="mobileDrawerOpen = false"
                                    >
                                        <span
                                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl"
                                            :class="isActive(item.href) ? 'bg-white/20 text-white' : `bg-white shadow-2xs dark:bg-slate-800 ${item.tintClass}`"
                                        >
                                            <component :is="item.icon" class="h-4 w-4" />
                                        </span>
                                        <span class="truncate">{{ item.label }}</span>
                                    </Link>
                                </div>
                            </div>
                        </nav>
                    </div>

                    <div class="mt-6 border-t border-slate-100 pt-3 dark:border-slate-800">
                        <Link
                            href="/admin/logout"
                            method="post"
                            as="button"
                            class="flex w-full items-center justify-center gap-2 rounded-2xl bg-rose-600 px-4 py-3 text-xs font-bold text-white shadow-sm"
                        >
                            <LogOut class="h-4 w-4" />
                            <span>{{ adminDict.signOut }}</span>
                        </Link>
                    </div>
                </div>
            </div>
        </Transition>

        <!-- Floating Mobile Bottom Navigation Dock (< lg) -->
        <nav
            :aria-label="adminDict.menuLabel"
            class="fixed inset-x-3 bottom-3 z-40 rounded-3xl border border-white/70 bg-white/88 px-2 py-1.5 shadow-2xl shadow-slate-900/18 backdrop-blur-2xl lg:hidden dark:border-slate-700/80 dark:bg-[#0D182A]/92"
        >
            <div class="grid grid-cols-5 items-center gap-1">
                <Link
                    href="/admin"
                    class="flex min-h-[48px] flex-col items-center justify-center gap-0.5 rounded-2xl px-1 text-[10px] font-bold transition"
                    :class="
                        isActive('/admin')
                            ? 'bg-asbu-primary/12 text-asbu-primary dark:bg-asbu-gold/15 dark:text-asbu-gold'
                            : 'text-slate-500 hover:text-asbu-primary dark:text-slate-400'
                    "
                >
                    <LayoutDashboard class="h-4.5 w-4.5" />
                    <span class="truncate">{{ adminDict.dock.home }}</span>
                </Link>

                <Link
                    :href="can('articles.view') ? '/admin/articles' : '/admin/security'"
                    class="flex min-h-[48px] flex-col items-center justify-center gap-0.5 rounded-2xl px-1 text-[10px] font-bold transition"
                    :class="
                        isActive('/admin/articles')
                            ? 'bg-asbu-primary/12 text-asbu-primary dark:bg-asbu-gold/15 dark:text-asbu-gold'
                            : 'text-slate-500 hover:text-asbu-primary dark:text-slate-400'
                    "
                >
                    <FileText class="h-4.5 w-4.5" />
                    <span class="truncate">{{ adminDict.dock.articles }}</span>
                </Link>

                <!-- Center Elevated Drawer Menu FAB -->
                <button
                    type="button"
                    class="mx-auto -mt-5 flex h-13 w-13 flex-col items-center justify-center rounded-full bg-gradient-to-br from-asbu-primary via-asbu-secondary to-cyan-600 text-white shadow-lg shadow-asbu-primary/35 ring-4 ring-white transition active:scale-95 dark:ring-[#0D182A]"
                    :aria-label="adminDict.openMenu"
                    @click="mobileDrawerOpen = true"
                >
                    <Menu class="h-5 w-5" />
                </button>

                <Link
                    :href="can('media.view') ? '/admin/media' : '/admin/events'"
                    class="flex min-h-[48px] flex-col items-center justify-center gap-0.5 rounded-2xl px-1 text-[10px] font-bold transition"
                    :class="
                        isActive('/admin/media')
                            ? 'bg-asbu-primary/12 text-asbu-primary dark:bg-asbu-gold/15 dark:text-asbu-gold'
                            : 'text-slate-500 hover:text-asbu-primary dark:text-slate-400'
                    "
                >
                    <Image class="h-4.5 w-4.5" />
                    <span class="truncate">{{ adminDict.dock.media }}</span>
                </Link>

                <Link
                    href="/admin/profile"
                    class="flex min-h-[48px] flex-col items-center justify-center gap-0.5 rounded-2xl px-1 text-[10px] font-bold transition"
                    :class="
                        isActive('/admin/profile')
                            ? 'bg-asbu-primary/12 text-asbu-primary dark:bg-asbu-gold/15 dark:text-asbu-gold'
                            : 'text-slate-500 hover:text-asbu-primary dark:text-slate-400'
                    "
                >
                    <UserCog class="h-4.5 w-4.5" />
                    <span class="truncate">{{ adminDict.dock.profile }}</span>
                </Link>
            </div>
        </nav>
    </div>
</template>

<style scoped>
.asbu-drawer-enter-active,
.asbu-drawer-leave-active {
    transition: opacity 0.25s ease;
}

.asbu-drawer-enter-from,
.asbu-drawer-leave-to {
    opacity: 0;
}

.asbu-toast-enter-active,
.asbu-toast-leave-active {
    transition: all 0.25s ease;
}

.asbu-toast-enter-from,
.asbu-toast-leave-to {
    opacity: 0;
    transform: translateY(-10px) scale(0.96);
}
</style>
