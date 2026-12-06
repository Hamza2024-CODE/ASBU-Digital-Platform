<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    Radio,
    Tv,
    Cloud,
    Satellite,
    ArrowLeft,
    ArrowRight,
    FileText,
    Building2,
} from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import NewsCard from '@/components/public/NewsCard.vue';
import RightsPolicyBanner from '@/components/public/RightsPolicyBanner.vue';
import KpiDashboardPanel from '@/components/interactive/KpiDashboardPanel.vue';
import InteractiveCooperationMap from '@/components/interactive/InteractiveCooperationMap.vue';
import MediaCalendarWidget from '@/components/interactive/MediaCalendarWidget.vue';
import { useLocale } from '@/composables/useLocale';
import type {
    ArticleItem,
    CooperationNode,
    EventItem,
    IndicatorMetric,
    InstitutionalProfile,
    PublicationItem,
    TechnicalSystemItem,
} from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
    articles: ArticleItem[];
    indicators: IndicatorMetric[];
    systems: TechnicalSystemItem[];
    nodes: CooperationNode[];
    events: EventItem[];
    publications: PublicationItem[];
}>();

const { dir, dict, pathFor, pick } = useLocale();
</script>

<template>
    <Head :title="profile.heroTitle" />

    <!-- Hero Showcase -->
    <section class="relative overflow-hidden bg-gradient-to-br from-asbu-primary via-[#133D69] to-slate-950 text-white">
        <div class="absolute inset-0 opacity-15" aria-hidden="true">
            <div class="h-full w-full bg-[radial-gradient(#38BDF8_1px,transparent_1px)] [background-size:24px_24px]"></div>
        </div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-8">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-asbu-gold/40 bg-white/10 px-3.5 py-1 text-xs font-semibold text-amber-200 backdrop-blur">
                    <span class="h-2 w-2 rounded-full bg-asbu-gold"></span>
                    <span>{{ profile.heroEyebrow }}</span>
                </div>

                <h1 class="text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-5xl">
                    {{ profile.heroTitle }}
                </h1>

                <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-200 sm:text-lg">
                    {{ profile.heroSubtitle }}
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <Link
                        :href="pathFor('technical-services')"
                        class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-asbu-primary shadow-sm transition hover:bg-slate-100"
                    >
                        <span>{{ dict.explorePlatform }}</span>
                        <ArrowLeft v-if="dir === 'rtl'" class="h-4 w-4" />
                        <ArrowRight v-else class="h-4 w-4" />
                    </Link>

                    <Link
                        :href="pathFor('about')"
                        class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20"
                    >
                        <Building2 class="h-4 w-4" />
                        <span>{{ pick({ ar: 'التعريف بالمركز', en: 'About the Center', fr: 'À propos du Centre' }) }}</span>
                    </Link>
                </div>
            </div>

            <!-- Institutional Facts Card -->
            <div class="lg:col-span-4">
                <div class="rounded-2xl border border-white/15 bg-white/10 p-6 backdrop-blur-md">
                    <div class="mb-4 flex items-center gap-3 border-b border-white/15 pb-4">
                        <img src="/images/brand/asbu-emblem.png" alt="ASBU" class="h-14 w-14 rounded-xl bg-white p-1.5" />
                        <div>
                            <div class="text-xs font-semibold text-asbu-gold">{{ profile.contact.parentUnion }}</div>
                            <div class="text-sm font-bold">{{ profile.contact.city }}</div>
                        </div>
                    </div>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-300">{{ dict.foundedIn }}</dt>
                            <dd class="font-bold text-white">{{ profile.foundedYear }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-300">{{ dict.algiersSince }}</dt>
                            <dd class="font-bold text-white">1987</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-300">{{ pick({ ar: 'المنظومات', en: 'Core Systems', fr: 'Systèmes clés' }) }}</dt>
                            <dd class="font-bold text-sky-300">MENOS · ASBU Cloud · DTV</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Institutional Pillars -->
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <Link
                :href="pathFor('news-exchange')"
                class="group rounded-xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-asbu-primary dark:border-slate-800 dark:bg-asbu-surface-dark"
            >
                <Radio class="mb-3 h-6 w-6 text-asbu-primary dark:text-sky-400" />
                <h3 class="font-bold text-slate-900 group-hover:text-asbu-primary dark:text-white">
                    {{ pick({ ar: 'التبادل الإخباري', en: 'News Exchange', fr: 'Échange d’Informations' }) }}
                </h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'تنسيق التبادلات اليومية الإذاعية والتلفزيونية مع الهيئات الأعضاء.', en: 'Daily radio & television news exchange workflows across member stations.', fr: 'Coordination quotidienne des échanges radio et TV entre organismes membres.' }) }}
                </p>
            </Link>

            <Link
                :href="pathFor('program-exchange')"
                class="group rounded-xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-asbu-primary dark:border-slate-800 dark:bg-asbu-surface-dark"
            >
                <Tv class="mb-3 h-6 w-6 text-asbu-primary dark:text-sky-400" />
                <h3 class="font-bold text-slate-900 group-hover:text-asbu-primary dark:text-white">
                    {{ pick({ ar: 'التبادل البرامجي والإنتاج', en: 'Program Exchange', fr: 'Échange de Programmes' }) }}
                </h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'تبادل البرامج والتعاون الإنتاجي المشترك والمشاريع المنجزة.', en: 'Co-production initiatives, program exchanges, and joint broadcasting projects.', fr: 'Échanges de programmes, coproduction et initiatives audiovisuelles conjointes.' }) }}
                </p>
            </Link>

            <Link
                :href="pathFor('technical-services')"
                class="group rounded-xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-asbu-primary dark:border-slate-800 dark:bg-asbu-surface-dark"
            >
                <Cloud class="mb-3 h-6 w-6 text-asbu-primary dark:text-sky-400" />
                <h3 class="font-bold text-slate-900 group-hover:text-asbu-primary dark:text-white">
                    ASBU Cloud & MENOS
                </h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'البنية التقنية السحابية والساتلية والحلول الرقمية للتعاون الإعلامي.', en: '24/7 satellite, ASBU Cloud, and DTV digital exchange engineering.', fr: 'Infrastructure satellitaire, ASBU Cloud et plateforme numérique DTV 24/7.' }) }}
                </p>
            </Link>

            <Link
                :href="pathFor('cooperation')"
                class="group rounded-xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-asbu-primary dark:border-slate-800 dark:bg-asbu-surface-dark"
            >
                <Satellite class="mb-3 h-6 w-6 text-asbu-primary dark:text-sky-400" />
                <h3 class="font-bold text-slate-900 group-hover:text-asbu-primary dark:text-white">
                    {{ pick({ ar: 'التعاون العربي والدولي', en: 'Arab & Global Cooperation', fr: 'Coopération Arabe & Mondiale' }) }}
                </h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'شبكة الهيئات الأعضاء والشراكات مع EBU وABU وAUB.', en: 'Member network and international union partnerships (EBU, ABU, AUB).', fr: 'Réseau des membres et partenariats avec UER, ABU et UAR.' }) }}
                </p>
            </Link>
        </div>

        <div class="mt-6">
            <RightsPolicyBanner :notice="profile.rightsPolicyNotice" />
        </div>
    </section>

    <!-- Featured News & Institutional Activities -->
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="pick({ ar: 'الأخبار والأنشطة', en: 'News & Activities', fr: 'Actualités & Activités' })"
            :title="pick({ ar: 'مستجدات المركز العربي لتبادل الأخبار والبرامج', en: 'Latest Institutional News & Updates', fr: 'Dernières actualités institutionnelles' })"
        >
            <template #actions>
                <Link
                    :href="pathFor('news')"
                    class="inline-flex items-center gap-1 text-sm font-semibold text-asbu-primary hover:text-asbu-secondary dark:text-sky-400"
                >
                    <span>{{ dict.viewAll }}</span>
                    <ArrowLeft v-if="dir === 'rtl'" class="h-4 w-4" />
                    <ArrowRight v-else class="h-4 w-4" />
                </Link>
            </template>
        </SectionHeader>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <NewsCard v-for="article in articles" :key="article.id" :article="article" />
        </div>
    </section>

    <!-- Center KPIs & Indicators Strip -->
    <section class="border-y border-slate-200/80 bg-white py-12 dark:border-slate-800 dark:bg-slate-900/40">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <SectionHeader
                :eyebrow="pick({ ar: 'لوحة مؤشرات المركز', en: 'Center Indicators', fr: 'Tableau d’indicateurs' })"
                :title="pick({ ar: 'الإنجازات والمؤشرات المؤسسية', en: 'Institutional Milestones & KPIs', fr: 'Réalisations & Indicateurs' })"
                :description="pick({ ar: 'تُحدّث هذه المؤشرات دورياً عبر لوحة إدارة المحتوى بعد الاعتماد الرسمي.', en: 'Periodically updated via the CMS dashboard upon official Center verification.', fr: 'Mis à jour périodiquement via le CMS après validation officielle.' })"
            >
                <template #actions>
                    <Link :href="pathFor('achievements')" class="text-sm font-semibold text-asbu-primary dark:text-sky-400">
                        {{ dict.viewAll }}
                    </Link>
                </template>
            </SectionHeader>

            <KpiDashboardPanel :indicators="indicators" />
        </div>
    </section>

    <!-- Interactive Media Cooperation Map -->
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="pick({ ar: 'خريطة التعاون الإعلامي', en: 'Cooperation Map', fr: 'Carte de coopération' })"
            :title="pick({ ar: 'شبكة التفاعل العربية والدولية', en: 'Arab & International Broadcasting Network', fr: 'Réseau de coopération audiovisuelle' })"
        />
        <InteractiveCooperationMap :nodes="nodes" />
    </section>

    <!-- Media Calendar & Publications Split -->
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="pick({ ar: 'الرزنامة الإعلامية', en: 'Media Calendar', fr: 'Calendrier médiatique' })"
            :title="pick({ ar: 'الفعاليات والاجتماعات والورشات', en: 'Meetings, Workshops & Activities', fr: 'Réunions, ateliers et activités' })"
        >
            <template #actions>
                <Link :href="pathFor('events')" class="text-sm font-semibold text-asbu-primary dark:text-sky-400">
                    {{ dict.viewAll }}
                </Link>
            </template>
        </SectionHeader>
        <MediaCalendarWidget :events="events" />

        <div class="mt-12">
            <SectionHeader
                :eyebrow="pick({ ar: 'الأرشيف الرقمي', en: 'Digital Publications', fr: 'Archives & Publications' })"
                :title="pick({ ar: 'التقارير والمنشورات المصرح بنشرها', en: 'Cleared Reports & Publications', fr: 'Rapports et publications autorisées' })"
            >
                <template #actions>
                    <Link :href="pathFor('publications')" class="text-sm font-semibold text-asbu-primary dark:text-sky-400">
                        {{ dict.viewAll }}
                    </Link>
                </template>
            </SectionHeader>
            <div class="grid gap-4 md:grid-cols-2">
                <div
                    v-for="pub in publications"
                    :key="pub.id"
                    class="flex items-start gap-4 rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-asbu-surface-dark"
                >
                    <div class="rounded-lg bg-asbu-primary/10 p-3 text-asbu-primary dark:bg-sky-900/40 dark:text-sky-300">
                        <FileText class="h-6 w-6" />
                    </div>
                    <div class="flex-1">
                        <div class="mb-1 flex items-center gap-2 text-xs text-slate-500">
                            <span>{{ pub.year }}</span>
                            <span v-if="pub.isSample" class="rounded bg-amber-50 px-2 py-0.5 text-amber-800 dark:bg-amber-950/60 dark:text-amber-200">
                                {{ dict.sampleBadge }}
                            </span>
                        </div>
                        <h3 class="font-bold text-slate-900 dark:text-white">{{ pub.title }}</h3>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ pub.summary }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
