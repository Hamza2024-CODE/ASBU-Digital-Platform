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
    FileDown,
    Building2,
} from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import NewsCard from '@/components/public/NewsCard.vue';
import RightsPolicyBanner from '@/components/public/RightsPolicyBanner.vue';
import KpiDashboardPanel from '@/components/interactive/KpiDashboardPanel.vue';
import InteractiveCooperationMap from '@/components/interactive/InteractiveCooperationMap.vue';
import MediaCalendarWidget from '@/components/interactive/MediaCalendarWidget.vue';
import PhotoGalleryLightbox from '@/components/interactive/PhotoGalleryLightbox.vue';
import { useLocale } from '@/composables/useLocale';
import type {
    ArticleItem,
    CooperationNode,
    EventItem,
    GalleryItem,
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
    gallery: GalleryItem[];
}>();

const { dir, dict, pathFor, pick } = useLocale();
</script>

<template>
    <Head :title="profile.heroTitle" />

    <!-- Cinematic Photographic Hero Showcase -->
    <section class="relative overflow-hidden bg-[#0A1320] text-white">
        <img
            src="/images/editorial/hero-broadcast-hub.webp"
            :alt="profile.heroTitle"
            class="absolute inset-0 h-full w-full object-cover object-center opacity-50 transition-transform duration-1000"
        />
        <div
            class="absolute inset-0 bg-gradient-to-t from-[#0A1320] via-[#0B1626]/75 to-[#0B1626]/55"
            aria-hidden="true"
        ></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-12 lg:px-8">
            <div v-reveal class="lg:col-span-8">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-asbu-gold/50 bg-[#0B1626]/70 px-4 py-1.5 text-xs font-bold text-amber-200 backdrop-blur-md">
                    <span class="h-2 w-2 rounded-full bg-asbu-gold"></span>
                    <span>{{ profile.heroEyebrow }}</span>
                </div>

                <h1 class="text-3xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-[52px]">
                    {{ profile.heroTitle }}
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-200 sm:text-lg">
                    {{ profile.heroSubtitle }}
                </p>

                <div class="mt-8 flex flex-wrap gap-3.5">
                    <Link
                        :href="pathFor('technical-services')"
                        class="inline-flex items-center gap-2 rounded-xl bg-asbu-gold px-6 py-3 text-sm font-extrabold text-[#0B1626] shadow-md transition hover:bg-amber-200"
                    >
                        <span>{{ dict.explorePlatform }}</span>
                        <ArrowLeft v-if="dir === 'rtl'" class="h-4 w-4" />
                        <ArrowRight v-else class="h-4 w-4" />
                    </Link>

                    <Link
                        :href="pathFor('about')"
                        class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-6 py-3 text-sm font-bold text-white backdrop-blur transition hover:bg-white/20"
                    >
                        <Building2 class="h-4 w-4" />
                        <span>{{ pick({ ar: 'التعريف بالمركز', en: 'About the Center', fr: 'À propos du Centre' }) }}</span>
                    </Link>
                </div>
            </div>

            <!-- Institutional Facts Glass Card -->
            <div v-reveal="{ delay: 140, variant: 'scale' }" class="lg:col-span-4">
                <div class="asbu-glass-hero rounded-2xl p-6">
                    <div class="mb-4 flex items-center gap-3.5 border-b border-white/15 pb-4">
                        <img src="/images/brand/asbu-emblem.png" alt="ASBU" class="h-14 w-14 rounded-xl bg-white p-1.5" />
                        <div>
                            <div class="text-xs font-bold text-asbu-gold">{{ profile.contact.parentUnion }}</div>
                            <div class="text-sm font-bold text-white">{{ profile.contact.city }}</div>
                        </div>
                    </div>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-300">{{ dict.foundedIn }}</dt>
                            <dd class="font-extrabold text-white">{{ profile.foundedYear }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-300">{{ dict.algiersSince }}</dt>
                            <dd class="font-extrabold text-white">1987</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-300">{{ pick({ ar: 'المنظومات', en: 'Core Systems', fr: 'Systèmes clés' }) }}</dt>
                            <dd class="font-bold text-asbu-gold">MENOS · ASBU Cloud · DTV</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Institutional Pillars with Editorial Photography -->
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <Link
                v-reveal="{ delay: 0 }"
                :href="pathFor('news-exchange')"
                class="asbu-glass group overflow-hidden rounded-2xl transition duration-300 hover:-translate-y-1.5 hover:border-asbu-gold/60 hover:shadow-xl"
            >
                <div class="relative h-36 overflow-hidden">
                    <img src="/images/editorial/hero-broadcast-hub.webp" alt="News Exchange" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/80 via-[#0B1626]/20 to-transparent"></div>
                    <Radio class="absolute bottom-3 start-4 h-6 w-6 text-asbu-gold" />
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-slate-900 group-hover:text-asbu-secondary dark:text-white">
                        {{ pick({ ar: 'التبادل الإخباري', en: 'News Exchange', fr: 'Échange d’Informations' }) }}
                    </h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                        {{ pick({ ar: 'تنسيق التبادلات اليومية الإذاعية والتلفزيونية مع الهيئات الأعضاء.', en: 'Daily radio & television news exchange workflows across member stations.', fr: 'Coordination quotidienne des échanges radio et TV entre organismes membres.' }) }}
                    </p>
                </div>
            </Link>

            <Link
                v-reveal="{ delay: 90 }"
                :href="pathFor('program-exchange')"
                class="asbu-glass group overflow-hidden rounded-2xl transition duration-300 hover:-translate-y-1.5 hover:border-asbu-gold/60 hover:shadow-xl"
            >
                <div class="relative h-36 overflow-hidden">
                    <img src="/images/editorial/program-studio.webp" alt="Program Exchange" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/80 via-[#0B1626]/20 to-transparent"></div>
                    <Tv class="absolute bottom-3 start-4 h-6 w-6 text-asbu-gold" />
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-slate-900 group-hover:text-asbu-secondary dark:text-white">
                        {{ pick({ ar: 'التبادل البرامجي والإنتاج', en: 'Program Exchange', fr: 'Échange de Programmes' }) }}
                    </h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                        {{ pick({ ar: 'تبادل البرامج والتعاون الإنتاجي المشترك والمشاريع المنجزة.', en: 'Co-production initiatives, program exchanges, and joint broadcasting projects.', fr: 'Échanges de programmes, coproduction et initiatives audiovisuelles conjointes.' }) }}
                    </p>
                </div>
            </Link>

            <Link
                v-reveal="{ delay: 180 }"
                :href="pathFor('technical-services')"
                class="asbu-glass group overflow-hidden rounded-2xl transition duration-300 hover:-translate-y-1.5 hover:border-asbu-gold/60 hover:shadow-xl"
            >
                <div class="relative h-36 overflow-hidden">
                    <img src="/images/editorial/tech-menos-cloud.webp" alt="ASBU Cloud and MENOS" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/80 via-[#0B1626]/20 to-transparent"></div>
                    <Cloud class="absolute bottom-3 start-4 h-6 w-6 text-asbu-gold" />
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-slate-900 group-hover:text-asbu-secondary dark:text-white">
                        ASBU Cloud & MENOS
                    </h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                        {{ pick({ ar: 'البنية التقنية السحابية والساتلية والحلول الرقمية للتعاون الإعلامي.', en: '24/7 satellite, ASBU Cloud, and DTV digital exchange engineering.', fr: 'Infrastructure satellitaire, ASBU Cloud et plateforme numérique DTV 24/7.' }) }}
                    </p>
                </div>
            </Link>

            <Link
                v-reveal="{ delay: 270 }"
                :href="pathFor('cooperation')"
                class="asbu-glass group overflow-hidden rounded-2xl transition duration-300 hover:-translate-y-1.5 hover:border-asbu-gold/60 hover:shadow-xl"
            >
                <div class="relative h-36 overflow-hidden">
                    <img src="/images/editorial/cooperation-summit.webp" alt="Arab and Global Cooperation" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/80 via-[#0B1626]/20 to-transparent"></div>
                    <Satellite class="absolute bottom-3 start-4 h-6 w-6 text-asbu-gold" />
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-slate-900 group-hover:text-asbu-secondary dark:text-white">
                        {{ pick({ ar: 'التعاون العربي والدولي', en: 'Arab & Global Cooperation', fr: 'Coopération Arabe & Mondiale' }) }}
                    </h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                        {{ pick({ ar: 'شبكة الهيئات الأعضاء والشراكات مع EBU وABU وAUB.', en: 'Member network and international union partnerships (EBU, ABU, AUB).', fr: 'Réseau des membres et partenariats avec UER, ABU et UAR.' }) }}
                    </p>
                </div>
            </Link>
        </div>

        <div v-reveal="{ delay: 100 }" class="mt-7">
            <RightsPolicyBanner :notice="profile.rightsPolicyNotice" />
        </div>
    </section>

    <!-- Featured News & Institutional Activities -->
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div v-reveal>
            <SectionHeader
                :eyebrow="pick({ ar: 'الأخبار والأنشطة', en: 'News & Activities', fr: 'Actualités & Activités' })"
                :title="pick({ ar: 'مستجدات المركز العربي لتبادل الأخبار والبرامج', en: 'Latest Institutional News & Updates', fr: 'Dernières actualités institutionnelles' })"
            >
                <template #actions>
                    <Link
                        :href="pathFor('news')"
                        class="inline-flex items-center gap-1 text-sm font-bold text-asbu-primary hover:text-asbu-secondary dark:text-sky-300"
                    >
                        <span>{{ dict.viewAll }}</span>
                        <ArrowLeft v-if="dir === 'rtl'" class="h-4 w-4" />
                        <ArrowRight v-else class="h-4 w-4" />
                    </Link>
                </template>
            </SectionHeader>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <NewsCard v-for="article in articles" :key="article.id" :article="article" />
        </div>
    </section>

    <!-- Center KPIs & Indicators Strip -->
    <section class="border-y border-white/50 bg-white/30 py-14 backdrop-blur-sm dark:border-white/10 dark:bg-white/[0.02]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div v-reveal>
                <SectionHeader
                    :eyebrow="pick({ ar: 'لوحة مؤشرات المركز', en: 'Center Indicators', fr: 'Tableau d’indicateurs' })"
                    :title="pick({ ar: 'الإنجازات والمؤشرات المؤسسية', en: 'Institutional Milestones & KPIs', fr: 'Réalisations & Indicateurs' })"
                    :description="pick({ ar: 'تُحدّث هذه المؤشرات دورياً عبر لوحة إدارة المحتوى بعد الاعتماد الرسمي.', en: 'Periodically updated via the CMS dashboard upon official Center verification.', fr: 'Mis à jour périodiquement via le CMS après validation officielle.' })"
                >
                    <template #actions>
                        <Link :href="pathFor('achievements')" class="text-sm font-bold text-asbu-primary dark:text-sky-300">
                            {{ dict.viewAll }}
                        </Link>
                    </template>
                </SectionHeader>
            </div>

            <KpiDashboardPanel :indicators="indicators" />
        </div>
    </section>

    <!-- Interactive Media Cooperation Map -->
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div v-reveal>
            <SectionHeader
                :eyebrow="pick({ ar: 'خريطة التعاون الإعلامي', en: 'Cooperation Map', fr: 'Carte de coopération' })"
                :title="pick({ ar: 'شبكة التفاعل العربية والدولية', en: 'Arab & International Broadcasting Network', fr: 'Réseau de coopération audiovisuelle' })"
            />
        </div>
        <div v-reveal="{ delay: 100 }">
            <InteractiveCooperationMap :nodes="nodes" />
        </div>
    </section>

    <!-- Institutional Photo Gallery Showcase -->
    <section class="border-y border-white/50 bg-white/30 py-14 backdrop-blur-sm dark:border-white/10 dark:bg-white/[0.02]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div v-reveal>
                <SectionHeader
                    :eyebrow="pick({ ar: 'معرض الصور المؤسسي', en: 'Institutional Photo Gallery', fr: 'Galerie photo institutionnelle' })"
                    :title="pick({ ar: 'ألبوم البنية التحريرية والمنظومات التقنية', en: 'Inside Our Operations & Partner Summits', fr: 'En images : opérations et coopération' })"
                >
                    <template #actions>
                        <Link :href="pathFor('events')" class="text-sm font-bold text-asbu-primary dark:text-sky-300">
                            {{ dict.viewAll }}
                        </Link>
                    </template>
                </SectionHeader>
            </div>
            <PhotoGalleryLightbox :items="gallery" />
        </div>
    </section>

    <!-- Media Calendar & Publications Split -->
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div v-reveal>
            <SectionHeader
                :eyebrow="pick({ ar: 'الرزنامة الإعلامية', en: 'Media Calendar', fr: 'Calendrier médiatique' })"
                :title="pick({ ar: 'الفعاليات والاجتماعات والورشات', en: 'Meetings, Workshops & Activities', fr: 'Réunions, ateliers et activités' })"
            >
                <template #actions>
                    <Link :href="pathFor('events')" class="text-sm font-bold text-asbu-primary dark:text-sky-300">
                        {{ dict.viewAll }}
                    </Link>
                </template>
            </SectionHeader>
        </div>
        <div v-reveal="{ delay: 90 }">
            <MediaCalendarWidget :events="events" />
        </div>

        <div v-reveal class="mt-14">
            <SectionHeader
                :eyebrow="pick({ ar: 'الأرشيف الرقمي', en: 'Digital Publications', fr: 'Archives & Publications' })"
                :title="pick({ ar: 'التقارير والمنشورات المصرح بنشرها', en: 'Cleared Reports & Publications', fr: 'Rapports et publications autorisées' })"
            >
                <template #actions>
                    <Link :href="pathFor('publications')" class="text-sm font-bold text-asbu-primary dark:text-sky-300">
                        {{ dict.viewAll }}
                    </Link>
                </template>
            </SectionHeader>
            <div class="grid gap-4 md:grid-cols-2">
                <div
                    v-for="(pub, pIdx) in publications"
                    :key="pub.id"
                    v-reveal="{ delay: pIdx * 100 }"
                    class="asbu-glass flex items-start gap-4 rounded-2xl p-5 transition hover:-translate-y-1 hover:border-asbu-gold/60 hover:shadow-lg"
                >
                    <div class="rounded-xl bg-asbu-primary/10 p-3 text-asbu-primary dark:bg-sky-900/40 dark:text-asbu-gold">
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
                        <div v-if="pub.downloadUrl" class="mt-3">
                            <a
                                :href="pub.downloadUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-asbu-primary hover:underline dark:text-asbu-gold"
                            >
                                <FileDown class="h-3.5 w-3.5" />
                                <span>{{ pick({ ar: 'تحميل PDF', en: 'Download PDF', fr: 'Télécharger PDF' }) }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
