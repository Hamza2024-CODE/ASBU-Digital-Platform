<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    Activity,
    ArrowUpRight,
    BarChart3,
    Bot,
    CalendarDays,
    Eye,
    FilePlus2,
    FileText,
    Globe2,
    HardDriveDownload,
    Image,
    Languages,
    Layers,
    ListTree,
    Lock,
    Mail,
    Palette,
    PieChart,
    ScrollText,
    ShieldCheck,
    SlidersHorizontal,
    UserCog,
    Users,
} from '@lucide/vue';
import type { Component } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    stats: {
        articles: { published: number; draft: number; inReview: number; scheduled: number };
        media: { total: number; clearedPublic: number; restricted: number };
        openInquiries: number;
        totalPageViews: number;
        auditLogsCount: number;
        chatbotNeedsAdmin?: number;
        chatbotActiveQa?: number;
        chatbotConversationsCount?: number;
        chatbotEnabled?: boolean;
    };
    recentWorkflows: Array<{
        id: number;
        articleTitle: string;
        fromStatus: string | null;
        toStatus: string;
        actorName: string | null;
        createdAt: string | null;
    }>;
    recentLogins: Array<{
        email: string;
        ip: string | null;
        succeeded: boolean;
        attemptedAt: string | null;
    }>;
}>();

const page = usePage();
const user = computed(() => page.props.auth?.user);
const { adminDict } = useAdminLocale();

function can(permission?: string): boolean {
    if (!permission) return true;
    const perms = user.value?.permissions ?? [];
    return perms.includes('*') || perms.includes(permission);
}

const totalArticles = computed(() => {
    const a = props.stats.articles;
    return Math.max(0, a.published + a.inReview + a.scheduled + a.draft);
});

const mediaComplianceRate = computed(() => {
    const total = props.stats.media.total;
    if (total <= 0) return 0;
    return Math.round((props.stats.media.clearedPublic / total) * 100);
});

interface DonutSegment {
    key: string;
    label: string;
    count: number;
    color: string;
    barClass: string;
    dashArray: string;
    dashOffset: number;
}

const donutSegments = computed<DonutSegment[]>(() => {
    const circumference = 2 * Math.PI * 38;
    const raw = [
        {
            key: 'published',
            label: adminDict.value.dashboard.statuses.published,
            count: props.stats.articles.published,
            color: '#10B981',
            barClass: 'bg-emerald-500',
        },
        {
            key: 'in_review',
            label: adminDict.value.dashboard.statuses.in_review,
            count: props.stats.articles.inReview,
            color: '#F59E0B',
            barClass: 'bg-amber-500',
        },
        {
            key: 'scheduled',
            label: adminDict.value.dashboard.statuses.scheduled,
            count: props.stats.articles.scheduled,
            color: '#06B6D4',
            barClass: 'bg-cyan-500',
        },
        {
            key: 'draft',
            label: adminDict.value.dashboard.statuses.draft,
            count: props.stats.articles.draft,
            color: '#6366F1',
            barClass: 'bg-indigo-500',
        },
    ];

    const sum = raw.reduce((acc, s) => acc + s.count, 0) || 1;
    let cumulative = 0;

    return raw.map((seg) => {
        const fraction = seg.count / sum;
        const arc = fraction * circumference;
        const offset = -cumulative;
        cumulative += arc;
        return {
            ...seg,
            dashArray: `${arc.toFixed(2)} ${circumference.toFixed(2)}`,
            dashOffset: Number(offset.toFixed(2)),
        };
    });
});

interface BoardShortcut {
    key: string;
    href: string;
    label: string;
    icon: Component;
    permission?: string;
    colorBg: string;
}

const boardShortcuts = computed<BoardShortcut[]>(() => {
    const d = adminDict.value.nav;
    return [
        { key: 'pages', href: '/admin/pages', label: d.pages, icon: Layers, permission: 'pages.manage', colorBg: 'from-blue-500/15 to-cyan-500/10 text-blue-600 border-blue-200/70 dark:text-blue-300 dark:border-blue-800/60' },
        { key: 'menus', href: '/admin/menus', label: d.menus, icon: ListTree, permission: 'menus.manage', colorBg: 'from-cyan-500/15 to-teal-500/10 text-cyan-600 border-cyan-200/70 dark:text-cyan-300 dark:border-cyan-800/60' },
        { key: 'theme', href: '/admin/theme', label: d.theme, icon: Palette, permission: 'theme.manage', colorBg: 'from-amber-400/20 to-yellow-500/10 text-amber-700 border-asbu-gold/50 dark:text-asbu-gold dark:border-asbu-gold/40' },
        { key: 'siteSettings', href: '/admin/settings', label: d.siteSettings, icon: SlidersHorizontal, permission: 'settings.manage', colorBg: 'from-indigo-500/15 to-purple-500/10 text-indigo-600 border-indigo-200/70 dark:text-indigo-300 dark:border-indigo-800/60' },
        { key: 'translations', href: '/admin/translations', label: d.translations, icon: Languages, permission: 'translations.manage', colorBg: 'from-teal-500/15 to-emerald-500/10 text-teal-600 border-teal-200/70 dark:text-teal-300 dark:border-teal-800/60' },
        { key: 'articles', href: '/admin/articles', label: d.articles, icon: FileText, permission: 'articles.view', colorBg: 'from-indigo-500/15 to-blue-500/10 text-indigo-600 border-indigo-200/70 dark:text-indigo-300 dark:border-indigo-800/60' },
        { key: 'media', href: '/admin/media', label: d.media, icon: Image, permission: 'media.view', colorBg: 'from-emerald-500/15 to-teal-500/10 text-emerald-600 border-emerald-200/70 dark:text-emerald-300 dark:border-emerald-800/60' },
        { key: 'indicators', href: '/admin/indicators', label: d.indicators, icon: BarChart3, permission: 'indicators.manage', colorBg: 'from-teal-500/15 to-cyan-500/10 text-teal-600 border-teal-200/70 dark:text-teal-300 dark:border-teal-800/60' },
        { key: 'partners', href: '/admin/partners', label: d.partners, icon: Globe2, permission: 'partners.manage', colorBg: 'from-sky-500/15 to-indigo-500/10 text-sky-600 border-sky-200/70 dark:text-sky-300 dark:border-sky-800/60' },
        { key: 'events', href: '/admin/events', label: d.events, icon: CalendarDays, permission: 'events.manage', colorBg: 'from-amber-500/15 to-orange-500/10 text-amber-600 border-amber-200/70 dark:text-amber-300 dark:border-amber-800/60' },
        { key: 'chatbot', href: '/admin/chatbot', label: d.chatbot, icon: Bot, permission: 'chatbot.manage', colorBg: 'from-cyan-500/20 to-sky-500/10 text-cyan-700 border-cyan-300/70 dark:text-cyan-300 dark:border-cyan-800/60' },
        { key: 'users', href: '/admin/users', label: d.users, icon: Users, permission: 'users.manage', colorBg: 'from-violet-500/15 to-purple-500/10 text-violet-600 border-violet-200/70 dark:text-violet-300 dark:border-violet-800/60' },
        { key: 'backups', href: '/admin/backups', label: d.backups, icon: HardDriveDownload, permission: 'backups.manage', colorBg: 'from-emerald-500/15 to-green-500/10 text-emerald-700 border-emerald-200/70 dark:text-emerald-300 dark:border-emerald-800/60' },
        { key: 'audit', href: '/admin/audit-logs', label: d.audit, icon: ScrollText, permission: 'audit.view', colorBg: 'from-slate-500/15 to-zinc-500/10 text-slate-700 border-slate-300/70 dark:text-slate-200 dark:border-slate-700' },
        { key: 'security', href: '/admin/security', label: d.security, icon: Lock, colorBg: 'from-rose-500/15 to-pink-500/10 text-rose-600 border-rose-200/70 dark:text-rose-300 dark:border-rose-800/60' },
        { key: 'profile', href: '/admin/profile', label: d.profile, icon: UserCog, colorBg: 'from-amber-400/20 to-yellow-500/10 text-amber-700 border-asbu-gold/50 dark:text-asbu-gold dark:border-asbu-gold/40' },
    ].filter((b) => can(b.permission));
});

const hoveredCard = ref<number | null>(null);
const pointerCoords = ref({ x: 50, y: 50 });

function onCardMove(e: MouseEvent, idx: number): void {
    const el = e.currentTarget as HTMLElement | null;
    if (!el) return;
    const rect = el.getBoundingClientRect();
    hoveredCard.value = idx;
    pointerCoords.value = {
        x: Math.max(0, Math.min(100, ((e.clientX - rect.left) / rect.width) * 100)),
        y: Math.max(0, Math.min(100, ((e.clientY - rect.top) / rect.height) * 100)),
    };
}

function statusPillClass(status: string): string {
    switch (status) {
        case 'published':
            return 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300';
        case 'approved':
            return 'bg-sky-500/15 text-sky-700 dark:text-sky-300';
        case 'in_review':
            return 'bg-amber-500/15 text-amber-700 dark:text-amber-300';
        case 'scheduled':
            return 'bg-cyan-500/15 text-cyan-700 dark:text-cyan-300';
        default:
            return 'bg-slate-500/15 text-slate-600 dark:text-slate-300';
    }
}
</script>

<template>
    <Head :title="adminDict.dashboard.headTitle" />

    <div class="space-y-6">
        <!-- Executive Welcome Hero Banner -->
        <section class="relative overflow-hidden rounded-3xl border border-slate-700/70 bg-gradient-to-br from-[#0A182D] via-[#142D52] to-[#0C2140] p-6 text-white shadow-xl sm:p-8">
            <div aria-hidden="true" class="pointer-events-none absolute -top-20 end-10 h-60 w-60 rounded-full bg-cyan-500/20 blur-3xl"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 start-8 h-60 w-60 rounded-full bg-asbu-gold/20 blur-3xl"></div>

            <div class="relative z-10 flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
                <div class="space-y-2">
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-3xl">
                        {{ adminDict.dashboard.welcomePrefix }} {{ user?.name }}
                    </h1>
                    <p class="max-w-2xl text-xs leading-relaxed text-slate-200/90 sm:text-sm">
                        {{ adminDict.dashboard.welcomeSubtitle }}
                    </p>
                </div>

                <!-- Quick Action CTA Chips responsive across mobile & desktop -->
                <div class="grid grid-cols-1 gap-2 sm:flex sm:flex-wrap sm:items-center sm:gap-2.5">
                    <Link
                        v-if="can('articles.create')"
                        href="/admin/articles/create"
                        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-asbu-gold px-4 py-2.5 text-xs font-extrabold text-asbu-dark shadow-lg shadow-asbu-gold/25 transition hover:-translate-y-0.5 hover:bg-[#d5b470]"
                    >
                        <FilePlus2 class="h-4 w-4" />
                        <span>{{ adminDict.dashboard.newArticle }}</span>
                    </Link>

                    <div class="grid grid-cols-2 gap-2 sm:contents">
                        <Link
                            v-if="can('media.view')"
                            href="/admin/media"
                            class="inline-flex items-center justify-center gap-1.5 rounded-2xl border border-white/20 bg-white/10 px-3 py-2.5 text-xs font-bold text-white backdrop-blur-md transition hover:-translate-y-0.5 hover:bg-white/20 sm:px-4"
                        >
                            <Image class="h-4 w-4 shrink-0 text-emerald-300" />
                            <span class="truncate">{{ adminDict.dashboard.uploadMedia }}</span>
                        </Link>

                        <Link
                            v-if="can('chatbot.manage')"
                            href="/admin/chatbot"
                            class="inline-flex items-center justify-center gap-1.5 rounded-2xl border border-cyan-400/35 bg-cyan-500/15 px-3 py-2.5 text-xs font-bold text-cyan-100 backdrop-blur-md transition hover:-translate-y-0.5 hover:bg-cyan-500/25 sm:px-4"
                        >
                            <Bot class="h-4 w-4 shrink-0 text-cyan-300" />
                            <span class="truncate">{{ adminDict.nav.chatbot }}</span>
                            <span
                                v-if="(stats.chatbotNeedsAdmin ?? 0) > 0"
                                class="rounded-full bg-rose-500 px-1.5 py-0.5 text-[10px] font-extrabold text-white"
                            >
                                {{ stats.chatbotNeedsAdmin }}
                            </span>
                        </Link>

                        <Link
                            href="/admin/profile"
                            class="inline-flex items-center justify-center gap-1.5 rounded-2xl border border-white/20 bg-white/10 px-3 py-2.5 text-xs font-bold text-white backdrop-blur-md transition hover:-translate-y-0.5 hover:bg-white/20 sm:px-4"
                        >
                            <UserCog class="h-4 w-4 shrink-0 text-asbu-gold" />
                            <span class="truncate">{{ adminDict.dashboard.editProfile }}</span>
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4 Gradient Glass KPI Cards (Crisp 2x2 Grid on Mobile, 4-col on Desktop) -->
        <section class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <!-- Published Articles -->
            <div
                class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white/90 p-4 shadow-sm backdrop-blur-xl transition-all duration-300 hover:-translate-y-1 hover:border-blue-400/60 hover:shadow-xl sm:rounded-3xl sm:p-5 dark:border-slate-800 dark:bg-[#0E1A2E]/90"
                @mousemove="onCardMove($event, 0)"
                @mouseleave="hoveredCard = null"
            >
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 via-indigo-500 to-cyan-400"></div>
                <div
                    v-if="hoveredCard === 0"
                    class="pointer-events-none absolute inset-0"
                    :style="{ background: `radial-gradient(220px circle at ${pointerCoords.x}% ${pointerCoords.y}%, rgba(59,130,246,0.14), transparent 70%)` }"
                ></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold leading-snug text-slate-600 sm:text-xs dark:text-slate-300">{{ adminDict.dashboard.kpiPublished }}</span>
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-blue-500/15 text-blue-600 sm:h-10 sm:w-10 sm:rounded-2xl dark:text-blue-300">
                            <FileText class="h-4 w-4 sm:h-5 sm:w-5" />
                        </span>
                    </div>
                    <div dir="ltr" class="mt-2.5 inline-block text-2xl font-extrabold text-asbu-primary sm:mt-3 sm:text-3xl dark:text-white">
                        {{ stats.articles.published }}
                    </div>
                    <div class="mt-2 flex flex-wrap gap-1.5 text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                        <span>{{ adminDict.dashboard.kpiDraft }}: {{ stats.articles.draft }}</span>
                        <span>·</span>
                        <span>{{ adminDict.dashboard.kpiReview }}: {{ stats.articles.inReview }}</span>
                        <span>·</span>
                        <span>{{ adminDict.dashboard.kpiScheduled }}: {{ stats.articles.scheduled }}</span>
                    </div>
                </div>
            </div>

            <!-- Cleared Media -->
            <div
                class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white/90 p-4 shadow-sm backdrop-blur-xl transition-all duration-300 hover:-translate-y-1 hover:border-emerald-400/60 hover:shadow-xl sm:rounded-3xl sm:p-5 dark:border-slate-800 dark:bg-[#0E1A2E]/90"
                @mousemove="onCardMove($event, 1)"
                @mouseleave="hoveredCard = null"
            >
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-400"></div>
                <div
                    v-if="hoveredCard === 1"
                    class="pointer-events-none absolute inset-0"
                    :style="{ background: `radial-gradient(220px circle at ${pointerCoords.x}% ${pointerCoords.y}%, rgba(16,185,129,0.14), transparent 70%)` }"
                ></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold leading-snug text-slate-600 sm:text-xs dark:text-slate-300">{{ adminDict.dashboard.kpiClearedMedia }}</span>
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-600 sm:h-10 sm:w-10 sm:rounded-2xl dark:text-emerald-300">
                            <ShieldCheck class="h-4 w-4 sm:h-5 sm:w-5" />
                        </span>
                    </div>
                    <div dir="ltr" class="mt-2.5 inline-block text-2xl font-extrabold text-asbu-primary sm:mt-3 sm:text-3xl dark:text-white">
                        {{ stats.media.clearedPublic }}
                    </div>
                    <div class="mt-2 text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                        {{ adminDict.dashboard.kpiTotalMedia }}: {{ stats.media.total }} · {{ adminDict.dashboard.kpiRestrictedMedia }}: {{ stats.media.restricted }}
                    </div>
                </div>
            </div>

            <!-- Page Views -->
            <div
                class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white/90 p-4 shadow-sm backdrop-blur-xl transition-all duration-300 hover:-translate-y-1 hover:border-cyan-400/60 hover:shadow-xl sm:rounded-3xl sm:p-5 dark:border-slate-800 dark:bg-[#0E1A2E]/90"
                @mousemove="onCardMove($event, 2)"
                @mouseleave="hoveredCard = null"
            >
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-cyan-500 to-sky-400"></div>
                <div
                    v-if="hoveredCard === 2"
                    class="pointer-events-none absolute inset-0"
                    :style="{ background: `radial-gradient(220px circle at ${pointerCoords.x}% ${pointerCoords.y}%, rgba(6,182,212,0.15), transparent 70%)` }"
                ></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold leading-snug text-slate-600 sm:text-xs dark:text-slate-300">{{ adminDict.dashboard.kpiPageViews }}</span>
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-cyan-500/15 text-cyan-600 sm:h-10 sm:w-10 sm:rounded-2xl dark:text-cyan-300">
                            <Eye class="h-4 w-4 sm:h-5 sm:w-5" />
                        </span>
                    </div>
                    <div dir="ltr" class="mt-2.5 inline-block text-2xl font-extrabold text-asbu-primary sm:mt-3 sm:text-3xl dark:text-white">
                        {{ stats.totalPageViews }}
                    </div>
                    <div class="mt-2 text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                        {{ adminDict.dashboard.kpiViewsSubtitle }}
                    </div>
                </div>
            </div>

            <!-- Open Inquiries & Audit Events -->
            <div
                class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white/90 p-4 shadow-sm backdrop-blur-xl transition-all duration-300 hover:-translate-y-1 hover:border-asbu-gold/70 hover:shadow-xl sm:rounded-3xl sm:p-5 dark:border-slate-800 dark:bg-[#0E1A2E]/90"
                @mousemove="onCardMove($event, 3)"
                @mouseleave="hoveredCard = null"
            >
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-500 via-asbu-gold to-orange-400"></div>
                <div
                    v-if="hoveredCard === 3"
                    class="pointer-events-none absolute inset-0"
                    :style="{ background: `radial-gradient(220px circle at ${pointerCoords.x}% ${pointerCoords.y}%, rgba(196,164,98,0.18), transparent 70%)` }"
                ></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold leading-snug text-slate-600 sm:text-xs dark:text-slate-300">{{ adminDict.dashboard.kpiOpenInquiries }}</span>
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-amber-500/15 text-amber-600 sm:h-10 sm:w-10 sm:rounded-2xl dark:text-asbu-gold">
                            <Mail class="h-4 w-4 sm:h-5 sm:w-5" />
                        </span>
                    </div>
                    <div dir="ltr" class="mt-2.5 inline-block text-2xl font-extrabold text-asbu-primary sm:mt-3 sm:text-3xl dark:text-white">
                        {{ stats.openInquiries }}
                    </div>
                    <div class="mt-2 flex flex-wrap items-center gap-1.5 text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                        <span>{{ adminDict.dashboard.kpiAuditEvents }}: {{ stats.auditLogsCount }}</span>
                        <span v-if="stats.chatbotActiveQa !== undefined">·</span>
                        <Link
                            v-if="can('chatbot.manage') && stats.chatbotActiveQa !== undefined"
                            href="/admin/chatbot"
                            class="font-bold text-cyan-700 hover:underline dark:text-cyan-300"
                        >
                            {{ adminDict.nav.chatbot }} ({{ stats.chatbotNeedsAdmin ?? 0 }})
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Analytics Visualization + Boards Directory Split -->
        <section class="grid gap-6 lg:grid-cols-12">
            <!-- SVG Editorial Pipeline Donut & Media Compliance Gauge -->
            <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl lg:col-span-5 dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="flex items-center gap-2 text-sm font-extrabold text-asbu-primary dark:text-white">
                            <PieChart class="h-4.5 w-4.5 text-asbu-gold" />
                            <span>{{ adminDict.dashboard.pipelineTitle }}</span>
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                            {{ adminDict.dashboard.pipelineSubtitle }}
                        </p>
                    </div>
                </div>

                <div class="mt-4 flex flex-col items-center gap-6 sm:flex-row">
                    <!-- Donut Chart -->
                    <div class="relative flex h-32 w-32 shrink-0 items-center justify-center">
                        <svg viewBox="0 0 100 100" class="h-full w-full -rotate-90">
                            <circle cx="50" cy="50" r="38" fill="none" stroke="currentColor" stroke-width="11" class="text-slate-100 dark:text-slate-800" />
                            <circle
                                v-for="seg in donutSegments"
                                :key="seg.key"
                                cx="50"
                                cy="50"
                                r="38"
                                fill="none"
                                :stroke="seg.color"
                                stroke-width="11"
                                stroke-linecap="round"
                                :stroke-dasharray="seg.dashArray"
                                :stroke-dashoffset="seg.dashOffset"
                            />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span dir="ltr" class="text-2xl font-extrabold text-asbu-primary dark:text-white">{{ totalArticles }}</span>
                        </div>
                    </div>

                    <!-- Stage Bars Legend -->
                    <div class="w-full flex-1 space-y-2.5">
                        <div v-for="seg in donutSegments" :key="`bar-${seg.key}`">
                            <div class="mb-1 flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-700 dark:text-slate-200">{{ seg.label }}</span>
                                <span dir="ltr" class="font-extrabold text-slate-900 dark:text-white">{{ seg.count }}</span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                <div
                                    class="h-full rounded-full transition-all duration-700"
                                    :class="seg.barClass"
                                    :style="{ width: `${totalArticles > 0 ? Math.max(6, Math.round((seg.count / totalArticles) * 100)) : 0}%` }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Media Clearance Compliance Bar -->
                <div class="mt-6 rounded-2xl border border-emerald-200/70 bg-emerald-50/70 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/35">
                    <div class="mb-1.5 flex items-center justify-between text-xs font-bold">
                        <span class="text-emerald-900 dark:text-emerald-200">{{ adminDict.dashboard.mediaComplianceTitle }}</span>
                        <span dir="ltr" class="text-emerald-700 dark:text-emerald-300">{{ mediaComplianceRate }}%</span>
                    </div>
                    <div class="h-2.5 overflow-hidden rounded-full bg-emerald-200/70 dark:bg-emerald-900/60">
                        <div
                            class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-400 transition-all duration-700"
                            :style="{ width: `${mediaComplianceRate}%` }"
                        ></div>
                    </div>
                    <div class="mt-1.5 text-[11px] font-medium text-emerald-800/80 dark:text-emerald-300/80">
                        {{ adminDict.dashboard.mediaComplianceLabel }}
                    </div>
                </div>
            </div>

            <!-- Quick Launch Grid to All CMS Boards -->
            <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl lg:col-span-7 dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-asbu-primary dark:text-white">
                        {{ adminDict.dashboard.boardsTitle }}
                    </h2>
                    <Link
                        href="/admin/security"
                        class="text-xs font-bold text-asbu-secondary hover:underline dark:text-asbu-gold"
                    >
                        {{ adminDict.dashboard.configureMfa }}
                    </Link>
                </div>

                <div class="grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-3">
                    <Link
                        v-for="board in boardShortcuts"
                        :key="board.key"
                        :href="board.href"
                        class="group flex items-center justify-between gap-2 rounded-2xl border bg-gradient-to-br p-3 transition-all hover:-translate-y-0.5 hover:shadow-md sm:p-3.5"
                        :class="board.colorBg"
                    >
                        <div class="flex min-w-0 items-center gap-2 sm:gap-2.5">
                            <component :is="board.icon" class="h-4.5 w-4.5 shrink-0 transition-transform group-hover:scale-110 sm:h-5 sm:w-5" />
                            <span class="truncate text-[11px] font-extrabold text-slate-900 sm:text-xs dark:text-white">
                                {{ board.label }}
                            </span>
                        </div>
                        <ArrowUpRight class="hidden h-4 w-4 shrink-0 opacity-60 transition-transform group-hover:opacity-100 sm:block" />
                    </Link>
                </div>
            </div>
        </section>

        <!-- Recent Editorial Transitions & Recent Admin Logins -->
        <section class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3 dark:border-slate-800">
                    <div class="flex items-center gap-2 text-sm font-extrabold text-asbu-primary dark:text-white">
                        <Activity class="h-4.5 w-4.5 text-asbu-secondary dark:text-asbu-gold" />
                        <span>{{ adminDict.dashboard.recentWorkflowsTitle }}</span>
                    </div>
                </div>

                <div v-if="recentWorkflows.length === 0" class="py-6 text-center text-xs text-slate-500">
                    {{ adminDict.dashboard.recentWorkflowsEmpty }}
                </div>

                <div v-else class="space-y-3 text-xs">
                    <div
                        v-for="wf in recentWorkflows"
                        :key="wf.id"
                        class="flex items-start justify-between gap-3 rounded-2xl border border-slate-100 bg-slate-50/70 p-3 dark:border-slate-800 dark:bg-slate-900/50"
                    >
                        <div class="min-w-0 space-y-1">
                            <div class="truncate font-bold text-slate-900 dark:text-white">{{ wf.articleTitle }}</div>
                            <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-slate-500 dark:text-slate-400">
                                <span class="font-semibold">{{ wf.actorName || 'CMS' }}</span>
                                <span>·</span>
                                <span>{{ adminDict.dashboard.statuses[wf.fromStatus || 'new'] || wf.fromStatus || adminDict.dashboard.statuses.new }}</span>
                                <span>→</span>
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold" :class="statusPillClass(wf.toStatus)">
                                    {{ adminDict.dashboard.statuses[wf.toStatus] || wf.toStatus }}
                                </span>
                            </div>
                        </div>
                        <span class="shrink-0 text-[11px] font-medium text-slate-400">{{ wf.createdAt }}</span>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3 dark:border-slate-800">
                    <div class="flex items-center gap-2 text-sm font-extrabold text-asbu-primary dark:text-white">
                        <ShieldCheck class="h-4.5 w-4.5 text-emerald-600 dark:text-emerald-400" />
                        <span>{{ adminDict.dashboard.recentLoginsTitle }}</span>
                    </div>
                </div>

                <div v-if="recentLogins.length === 0" class="py-6 text-center text-xs text-slate-500">
                    {{ adminDict.dashboard.recentLoginsEmpty }}
                </div>

                <div v-else class="space-y-3 text-xs">
                    <div
                        v-for="(login, i) in recentLogins"
                        :key="i"
                        class="flex items-center justify-between gap-2 rounded-2xl border border-slate-100 bg-slate-50/70 p-3 dark:border-slate-800 dark:bg-slate-900/50"
                    >
                        <div class="min-w-0">
                            <div dir="ltr" class="truncate font-bold text-slate-900 dark:text-white">{{ login.email }}</div>
                            <div dir="ltr" class="mt-0.5 font-mono text-[11px] text-slate-500 dark:text-slate-400">
                                {{ login.ip }} · {{ login.attemptedAt }}
                            </div>
                        </div>
                        <span
                            class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-bold"
                            :class="
                                login.succeeded
                                    ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300'
                                    : 'bg-rose-500/15 text-rose-700 dark:text-rose-300'
                            "
                        >
                            {{ login.succeeded ? adminDict.dashboard.statusOk : adminDict.dashboard.statusDenied }}
                        </span>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
