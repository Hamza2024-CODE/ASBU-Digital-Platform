<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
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
    Search,
    Newspaper,
    Trophy,
    Globe,
} from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import NewsCard from '@/components/public/NewsCard.vue';
import RightsPolicyBanner from '@/components/public/RightsPolicyBanner.vue';
import AsbuNewsTicker from '@/components/public/AsbuNewsTicker.vue';
import AsbuExchangesHubCard from '@/components/public/AsbuExchangesHubCard.vue';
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
    TickerFeed,
} from '@/types/portal';

defineOptions({ layout: PublicLayout });

const props = defineProps<{
    profile: InstitutionalProfile;
    ticker: TickerFeed;
    articles: ArticleItem[];
    indicators: IndicatorMetric[];
    systems: TechnicalSystemItem[];
    nodes: CooperationNode[];
    events: EventItem[];
    publications: PublicationItem[];
    gallery: GalleryItem[];
}>();

const { dir, dict, pathFor, pick } = useLocale();
const heroSearch = ref('');
const quickRibbonMode = ref<'stats' | 'services'>('stats');
const activeHeroPhraseIndex = ref(0);
let phraseTimer: ReturnType<typeof setInterval> | null = null;

const heroPhrases = computed(() => [
    props.profile.heroSubtitle,
    pick({
        ar: 'تجاوز التبادل السنوي 14,113 خبراً وأكثر من 600 برنامج تلفزيوني (+200%) و897 خبراً رياضياً عبر شبكاتنا الرقمية.',
        en: 'Over 14,113 annual news exchanges, 600+ TV programs (+200%), and 897 sports feeds delivered seamlessly.',
        fr: 'Plus de 14 113 sujets échangés, 600+ programmes TV (+200 %) et 897 sujets sportifs chaque année.',
    }),
    pick({
        ar: 'شراكة فاعلة مع عرب سات والأوروفزيون والآسيافزيون واتحاد الإذاعات الإفريقية وكوبيام من مقر المركز ببوشاوي، الجزائر.',
        en: 'Bridging Arab broadcasters with Arabsat, EBU, ABU, AUB, and COPEAM from Bouchaoui Center in Algiers.',
        fr: 'Partenariat actif avec Arabsat, UER, ABU, UAR et COPEAM depuis le Centre de Bouchaoui à Alger.',
    }),
]);

onMounted(() => {
    phraseTimer = setInterval(() => {
        activeHeroPhraseIndex.value = (activeHeroPhraseIndex.value + 1) % heroPhrases.value.length;
    }, 4800);
});

onBeforeUnmount(() => {
    if (phraseTimer) clearInterval(phraseTimer);
});

function submitHeroSearch(): void {
    const q = heroSearch.value.trim();
    router.get(pathFor('search'), q ? { q } : {});
}
</script>

<template>
    <Head :title="profile.heroTitle" />

    <!-- Full-Bleed Atmospheric Hero with Overlay Navbar Space, Centered Search & Organic Wave -->
    <section class="relative flex min-h-[580px] flex-col justify-center overflow-hidden bg-[#07111E] text-white sm:min-h-[650px]">
        <img
            src="/images/editorial/hero-broadcast-hub.webp"
            :alt="profile.heroTitle"
            class="absolute inset-0 h-full w-full object-cover object-center opacity-60 transition-transform duration-1000"
        />
        <div
            class="absolute inset-0 bg-gradient-to-b from-[#07111E]/75 via-[#0B1626]/45 to-[#07111E]/75 rtl:bg-gradient-to-l rtl:from-[#07111E]/88 rtl:via-[#0B1626]/65 rtl:to-[#07111E]/30 ltr:bg-gradient-to-r ltr:from-[#07111E]/88 ltr:via-[#0B1626]/65 ltr:to-[#07111E]/30"
            aria-hidden="true"
        ></div>

        <!-- Right-Aligned (Start) Animated Headline, Dynamic Rotating Tagline & Search Input -->
        <div class="relative z-10 mx-auto w-full px-4 pb-32 pt-40 sm:px-6 sm:pb-40 sm:pt-48 lg:px-10 xl:px-14">
            <div class="max-w-3xl text-start">
                <h1
                    class="asbu-hero-animate text-3xl font-extrabold leading-tight tracking-tight text-white drop-shadow-md sm:text-5xl lg:text-[54px]"
                    style="animation-delay: 80ms"
                >
                    {{ profile.heroTitle }}
                </h1>

                <!-- Animated Shimmer Accent Line -->
                <div
                    class="asbu-hero-animate asbu-hero-bar-sheen mt-4 h-1.5 w-32 rounded-full"
                    style="animation-delay: 160ms"
                    aria-hidden="true"
                ></div>

                <!-- Animated Transitioning Subtitle Carousel -->
                <div class="asbu-hero-animate mt-4 min-h-[3.5rem]" style="animation-delay: 240ms">
                    <Transition name="asbu-phrase" mode="out-in">
                        <p
                            :key="activeHeroPhraseIndex"
                            class="text-sm leading-relaxed text-slate-100/95 sm:text-base"
                        >
                            {{ heroPhrases[activeHeroPhraseIndex] }}
                        </p>
                    </Transition>

                    <div class="mt-3 flex items-center gap-1.5">
                        <button
                            v-for="(_, idx) in heroPhrases"
                            :key="`phrase-dot-${idx}`"
                            type="button"
                            class="h-1.5 rounded-full transition-all duration-300"
                            :class="activeHeroPhraseIndex === idx ? 'w-7 bg-asbu-gold' : 'w-2.5 bg-white/35 hover:bg-white/60'"
                            :aria-label="`Phrase ${idx + 1}`"
                            @click="activeHeroPhraseIndex = idx"
                        />
                    </div>
                </div>

                <!-- Translucent Pill Search Box Aligned on the Right (Start) -->
                <form
                    class="asbu-hero-animate mt-6 max-w-md"
                    style="animation-delay: 320ms"
                    @submit.prevent="submitHeroSearch"
                >
                    <div class="relative flex items-center">
                        <input
                            v-model="heroSearch"
                            type="search"
                            :placeholder="pick({ ar: 'عمّ تبحث؟ أخبار، خدمات، وثائق، شركاء...', en: 'What are you looking for?', fr: 'Que recherchez-vous ?' })"
                            class="w-full rounded-full border border-white/45 bg-white/20 py-3 pe-12 ps-6 text-sm text-white placeholder:text-white/85 shadow-2xl backdrop-blur-md transition focus:border-asbu-gold focus:bg-white/30 focus:outline-none"
                        />
                        <button
                            type="submit"
                            :aria-label="dict.searchButton"
                            class="absolute end-1.5 flex h-9 w-9 items-center justify-center rounded-full bg-white/20 text-white transition hover:bg-asbu-gold hover:text-[#0B1626]"
                        >
                            <Search class="h-4 w-4" />
                        </button>
                    </div>
                </form>

                <!-- Action Buttons Aligned on the Right (Start) -->
                <div
                    class="asbu-hero-animate mt-5 flex flex-wrap items-center justify-start gap-3"
                    style="animation-delay: 400ms"
                >
                    <Link
                        :href="pathFor('technical-services')"
                        class="inline-flex items-center gap-1.5 rounded-full bg-asbu-gold/95 px-5 py-2 text-xs font-extrabold text-[#0B1626] shadow-md transition hover:bg-amber-200"
                    >
                        <span>{{ dict.explorePlatform }}</span>
                        <ArrowLeft v-if="dir === 'rtl'" class="h-3.5 w-3.5" />
                        <ArrowRight v-else class="h-3.5 w-3.5" />
                    </Link>
                    <Link
                        :href="pathFor('about')"
                        class="inline-flex items-center gap-1.5 rounded-full border border-white/35 bg-white/10 px-5 py-2 text-xs font-bold text-white backdrop-blur-md transition hover:bg-white/20"
                    >
                        <Building2 class="h-3.5 w-3.5" />
                        <span>{{ pick({ ar: 'التعريف بالمركز والاتحاد', en: 'About Center & ASBU', fr: 'Le Centre & l’ASBU' }) }}</span>
                    </Link>
                </div>
            </div>
        </div>

        <!-- Signature Asymmetric Multi-Curve Organic Wave & Secondary Fine SVG Line -->
        <div class="pointer-events-none absolute inset-x-0 -bottom-px z-10 w-full overflow-hidden leading-none">
            <svg
                viewBox="0 0 1440 160"
                preserveAspectRatio="none"
                class="h-24 w-full sm:h-32 lg:h-36"
                aria-hidden="true"
            >
                <path
                    d="M0,98 C180,148 340,18 540,76 C735,134 950,14 1175,68 C1315,102 1392,82 1440,58"
                    fill="none"
                    stroke="rgba(255,255,255,0.68)"
                    stroke-width="2.2"
                />
                <path
                    d="M0,130 C215,154 375,44 590,86 C815,130 980,28 1220,74 C1335,96 1398,112 1440,104 L1440,160 L0,160 Z"
                    class="fill-white dark:fill-[#0D1829]"
                />
            </svg>
        </div>
    </section>

    <!-- Organic Circular Access Icons & Quick Stats Strip (Seamless White/Dark Surface with Wave) -->
    <section class="relative z-20 w-full bg-white pb-8 pt-2 dark:bg-[#0D1829]">
        <div class="mx-auto flex w-full flex-col items-center justify-between gap-6 px-4 sm:px-6 lg:flex-row lg:px-10 xl:px-14">
            <!-- Stacked Organic Filter Pills (Like JE SUIS... / JE VEUX...) -->
            <div class="flex flex-wrap justify-center gap-2.5 lg:flex-col">
                <button
                    type="button"
                    class="rounded-full px-5 py-2 text-xs font-extrabold tracking-wide shadow-sm transition"
                    :class="
                        quickRibbonMode === 'stats'
                            ? 'bg-[#0B3B49] text-white dark:bg-asbu-gold dark:text-[#0B1626]'
                            : 'asbu-glass text-asbu-primary dark:text-slate-200'
                    "
                    @click="quickRibbonMode = 'stats'"
                >
                    {{ pick({ ar: 'إحصائيات المركز...', en: 'CENTER STATS...', fr: 'CHIFFRES CLÉS...' }) }}
                </button>
                <button
                    type="button"
                    class="rounded-full px-5 py-2 text-xs font-extrabold tracking-wide shadow-sm transition"
                    :class="
                        quickRibbonMode === 'services'
                            ? 'bg-[#0B3B49] text-white dark:bg-asbu-gold dark:text-[#0B1626]'
                            : 'bg-[#7DD3FC]/35 text-[#0F4C5C] hover:bg-[#7DD3FC]/55 dark:bg-white/10 dark:text-sky-200'
                    "
                    @click="quickRibbonMode = 'services'"
                >
                    {{ pick({ ar: 'خدمات التبادل...', en: 'I WANT TO EXPLORE...', fr: 'DÉCOUVRIR...' }) }}
                </button>
            </div>

            <!-- 5 Structured Institutional Metrics / Service Links with Smooth Color & Motion -->
            <div class="grid flex-1 grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-5">
                <Link
                    :href="pathFor('news-exchange')"
                    class="group flex flex-col items-center rounded-2xl p-2 text-center transition duration-300 hover:-translate-y-1 hover:bg-[#F5F8FD] dark:hover:bg-white/[0.04]"
                >
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-[#1B365D] to-[#395789] text-white shadow-sm ring-2 ring-[#1B365D]/15 transition duration-300 group-hover:scale-105 group-hover:ring-asbu-gold">
                        <Newspaper class="h-6 w-6 text-amber-200" />
                    </div>
                    <Transition name="asbu-phrase" mode="out-in">
                        <span :key="quickRibbonMode" class="mt-2.5 text-xs font-extrabold text-[#11243E] dark:text-white">
                            {{ quickRibbonMode === 'stats' ? '14,113' : pick({ ar: 'التبادل الإخباري', en: 'News Exchange', fr: 'Échange Info' }) }}
                        </span>
                    </Transition>
                    <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-400">
                        {{ quickRibbonMode === 'stats' ? pick({ ar: 'خبر متبادل سنوياً', en: 'Annual News Items', fr: 'Sujets annuels' }) : pick({ ar: 'حقائب وأخبار 24/7', en: '3 Daily Bags', fr: '3 paquets/jour' }) }}
                    </span>
                </Link>

                <Link
                    :href="pathFor('program-exchange')"
                    class="group flex flex-col items-center rounded-2xl p-2 text-center transition duration-300 hover:-translate-y-1 hover:bg-[#F2FAFC] dark:hover:bg-white/[0.04]"
                >
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-[#0E7490] to-[#0D9488] text-white shadow-sm ring-2 ring-[#0E7490]/15 transition duration-300 group-hover:scale-105 group-hover:ring-asbu-gold">
                        <Tv class="h-6 w-6 text-amber-100" />
                    </div>
                    <Transition name="asbu-phrase" mode="out-in">
                        <span :key="quickRibbonMode" class="mt-2.5 text-xs font-extrabold text-[#11243E] dark:text-white">
                            {{ quickRibbonMode === 'stats' ? '600+' : pick({ ar: 'التبادل البرامجي', en: 'Programs', fr: 'Programmes' }) }}
                        </span>
                    </Transition>
                    <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-400">
                        {{ quickRibbonMode === 'stats' ? pick({ ar: 'برنامج (+200%)', en: 'Programs (+200%)', fr: 'Émissions (+200%)' }) : pick({ ar: 'إنتاج وتبادل مشترك', en: 'Co-Production', fr: 'Coproduction' }) }}
                    </span>
                </Link>

                <Link
                    :href="pathFor('news-exchange')"
                    class="group flex flex-col items-center rounded-2xl p-2 text-center transition duration-300 hover:-translate-y-1 hover:bg-[#FDF9F0] dark:hover:bg-white/[0.04]"
                >
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-[#B48A3E] to-[#C4A462] text-[#0B1626] shadow-sm ring-2 ring-[#C4A462]/25 transition duration-300 group-hover:scale-105 group-hover:ring-[#1B365D]">
                        <Trophy class="h-6 w-6" />
                    </div>
                    <Transition name="asbu-phrase" mode="out-in">
                        <span :key="quickRibbonMode" class="mt-2.5 text-xs font-extrabold text-[#11243E] dark:text-white">
                            {{ quickRibbonMode === 'stats' ? '897' : pick({ ar: 'الرياضة المباشرة', en: 'Sports Feeds', fr: 'Échanges Sport' }) }}
                        </span>
                    </Transition>
                    <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-400">
                        {{ quickRibbonMode === 'stats' ? pick({ ar: 'خبراً رياضياً', en: 'Sports Reports', fr: 'Sujets sportifs' }) : pick({ ar: 'أحداث ومنافسات', en: 'Regional & Global', fr: 'Compétitions' }) }}
                    </span>
                </Link>

                <Link
                    :href="pathFor('technical-services')"
                    class="group flex flex-col items-center rounded-2xl p-2 text-center transition duration-300 hover:-translate-y-1 hover:bg-[#F5F8FD] dark:hover:bg-white/[0.04]"
                >
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-[#284B82] to-[#3B82F6] text-white shadow-sm ring-2 ring-[#284B82]/15 transition duration-300 group-hover:scale-105 group-hover:ring-asbu-gold">
                        <Cloud class="h-6 w-6 text-sky-100" />
                    </div>
                    <Transition name="asbu-phrase" mode="out-in">
                        <span :key="quickRibbonMode" class="mt-2.5 text-xs font-extrabold text-[#11243E] dark:text-white">
                            {{ quickRibbonMode === 'stats' ? '8h · 24/7' : 'MENOS & Cloud' }}
                        </span>
                    </Transition>
                    <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-400">
                        {{ quickRibbonMode === 'stats' ? pick({ ar: 'ثنائيات يومية وNOC', en: 'Daily Bilateral & NOC', fr: 'Bilatéral & NOC' }) : pick({ ar: 'ساتل وسحابة DTV', en: 'Satellite & DTV', fr: 'Satellite & DTV' }) }}
                    </span>
                </Link>

                <Link
                    :href="pathFor('cooperation')"
                    class="group col-span-2 flex flex-col items-center rounded-2xl p-2 text-center transition duration-300 hover:-translate-y-1 hover:bg-[#F5F8FD] sm:col-span-1 dark:hover:bg-white/[0.04]"
                >
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-[#0F4C5C] to-[#1B365D] text-white shadow-sm ring-2 ring-[#0F4C5C]/20 transition duration-300 group-hover:scale-105 group-hover:ring-asbu-gold">
                        <Globe class="h-6 w-6 text-amber-200" />
                    </div>
                    <Transition name="asbu-phrase" mode="out-in">
                        <span :key="quickRibbonMode" class="mt-2.5 text-xs font-extrabold text-[#11243E] dark:text-white">
                            {{ quickRibbonMode === 'stats' ? '5+' : pick({ ar: 'التعاون الدولي', en: 'Global Unions', fr: 'Coopération' }) }}
                        </span>
                    </Transition>
                    <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-400">
                        Arabsat · EBU · ABU · AUB · COPEAM
                    </span>
                </Link>
            </div>
        </div>
    </section>

    <!-- Full-Width Edge-to-Edge Dual Breaking & Exchange News Ticker -->
    <AsbuNewsTicker :ticker="ticker" />

    <!-- Core Institutional Pillars with Editorial Photography -->
    <section class="mx-auto w-full px-4 py-12 sm:px-6 lg:px-10 xl:px-14">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <Link
                v-reveal="{ delay: 0 }"
                :href="pathFor('news-exchange')"
                class="group relative overflow-hidden rounded-2xl border border-[#1B365D]/12 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-[#C4A462] hover:shadow-xl dark:border-slate-800 dark:bg-[#0B1525]"
            >
                <div aria-hidden="true" class="absolute inset-x-0 top-0 z-10 h-[3px] origin-start scale-x-0 bg-gradient-to-r from-[#1B365D] to-[#395789] transition-transform duration-300 group-hover:scale-x-100"></div>
                <div class="relative h-36 overflow-hidden">
                    <img src="/images/editorial/hero-broadcast-hub.webp" alt="News Exchange" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/85 via-[#0B1626]/20 to-transparent"></div>
                    <Radio class="absolute bottom-3 start-4 h-6 w-6 text-asbu-gold transition-transform duration-300 group-hover:scale-110" />
                </div>
                <div class="p-4 transition-colors group-hover:bg-[#F7FAFF] dark:group-hover:bg-[#10203A]">
                    <h3 class="font-bold text-[#11243E] transition-colors group-hover:text-[#1B365D] dark:text-white dark:group-hover:text-asbu-gold">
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
                class="group relative overflow-hidden rounded-2xl border border-[#1B365D]/12 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-[#0E7490] hover:shadow-xl dark:border-slate-800 dark:bg-[#0B1525]"
            >
                <div aria-hidden="true" class="absolute inset-x-0 top-0 z-10 h-[3px] origin-start scale-x-0 bg-gradient-to-r from-[#0E7490] to-[#0D9488] transition-transform duration-300 group-hover:scale-x-100"></div>
                <div class="relative h-36 overflow-hidden">
                    <img src="/images/editorial/program-studio.webp" alt="Program Exchange" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/85 via-[#0B1626]/20 to-transparent"></div>
                    <Tv class="absolute bottom-3 start-4 h-6 w-6 text-asbu-gold transition-transform duration-300 group-hover:scale-110" />
                </div>
                <div class="p-4 transition-colors group-hover:bg-[#F2FAFC] dark:group-hover:bg-[#0D2332]">
                    <h3 class="font-bold text-[#11243E] transition-colors group-hover:text-[#0E7490] dark:text-white dark:group-hover:text-teal-300">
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
                class="group relative overflow-hidden rounded-2xl border border-[#1B365D]/12 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-[#C4A462] hover:shadow-xl dark:border-slate-800 dark:bg-[#0B1525]"
            >
                <div aria-hidden="true" class="absolute inset-x-0 top-0 z-10 h-[3px] origin-start scale-x-0 bg-gradient-to-r from-[#B48A3E] to-[#C4A462] transition-transform duration-300 group-hover:scale-x-100"></div>
                <div class="relative h-36 overflow-hidden">
                    <img src="/images/editorial/tech-menos-cloud.webp" alt="ASBU Cloud and MENOS" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/85 via-[#0B1626]/20 to-transparent"></div>
                    <Cloud class="absolute bottom-3 start-4 h-6 w-6 text-asbu-gold transition-transform duration-300 group-hover:scale-110" />
                </div>
                <div class="p-4 transition-colors group-hover:bg-[#FDF9F0] dark:group-hover:bg-[#19202B]">
                    <h3 class="font-bold text-[#11243E] transition-colors group-hover:text-[#9A7228] dark:text-white dark:group-hover:text-asbu-gold">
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
                class="group relative overflow-hidden rounded-2xl border border-[#1B365D]/12 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-[#284B82] hover:shadow-xl dark:border-slate-800 dark:bg-[#0B1525]"
            >
                <div aria-hidden="true" class="absolute inset-x-0 top-0 z-10 h-[3px] origin-start scale-x-0 bg-gradient-to-r from-[#284B82] to-[#3B82F6] transition-transform duration-300 group-hover:scale-x-100"></div>
                <div class="relative h-36 overflow-hidden">
                    <img src="/images/editorial/cooperation-summit.webp" alt="Arab and Global Cooperation" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/85 via-[#0B1626]/20 to-transparent"></div>
                    <Satellite class="absolute bottom-3 start-4 h-6 w-6 text-asbu-gold transition-transform duration-300 group-hover:scale-110" />
                </div>
                <div class="p-4 transition-colors group-hover:bg-[#F4F7FD] dark:group-hover:bg-[#10203B]">
                    <h3 class="font-bold text-[#11243E] transition-colors group-hover:text-[#284B82] dark:text-white dark:group-hover:text-sky-300">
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
    <section class="mx-auto w-full px-4 py-10 sm:px-6 lg:px-10 xl:px-14">
        <div v-reveal>
            <SectionHeader
                :eyebrow="pick({ ar: 'الأخبار والأنشطة', en: 'News & Activities', fr: 'Actualités & Activités' })"
                :title="pick({ ar: 'مستجدات المركز العربي لتبادل الأخبار والبرامج', en: 'Latest Institutional News & Updates', fr: 'Dernières actualités institutionnelles' })"
            >
                <template #actions>
                    <Link
                        :href="pathFor('news')"
                        class="inline-flex items-center gap-1.5"
                    >
                        <span>{{ dict.viewAll }}</span>
                        <ArrowLeft v-if="dir === 'rtl'" class="h-3.5 w-3.5" />
                        <ArrowRight v-else class="h-3.5 w-3.5" />
                    </Link>
                </template>
            </SectionHeader>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <NewsCard v-for="article in articles" :key="article.id" :article="article" />
        </div>
    </section>

    <!-- Center KPIs & Indicators Strip -->
    <section class="border-y border-slate-200 bg-[#F4F7FB] py-14 dark:border-slate-800 dark:bg-[#091322]">
        <div class="mx-auto w-full px-4 sm:px-6 lg:px-10 xl:px-14">
            <div v-reveal>
                <SectionHeader
                    :eyebrow="pick({ ar: 'لوحة مؤشرات المركز', en: 'Center Indicators', fr: 'Tableau d’indicateurs' })"
                    :title="pick({ ar: 'الإنجازات والمؤشرات المؤسسية', en: 'Institutional Milestones & KPIs', fr: 'Réalisations & Indicateurs' })"
                    :description="pick({ ar: 'تُحدّث هذه المؤشرات دورياً عبر لوحة إدارة المحتوى بعد الاعتماد الرسمي.', en: 'Periodically updated via the CMS dashboard upon official Center verification.', fr: 'Mis à jour périodiquement via le CMS après validation officielle.' })"
                >
                    <template #actions>
                        <Link :href="pathFor('achievements')" class="inline-flex items-center gap-1.5">
                            <span>{{ dict.viewAll }}</span>
                            <ArrowLeft v-if="dir === 'rtl'" class="h-3.5 w-3.5" />
                            <ArrowRight v-else class="h-3.5 w-3.5" />
                        </Link>
                    </template>
                </SectionHeader>
            </div>

            <KpiDashboardPanel :indicators="indicators" />

            <div v-reveal="{ delay: 110 }" class="mt-10">
                <AsbuExchangesHubCard
                    :exchanges-url="profile.exchangesWebUrl"
                    :facebook-url="profile.facebookUrl"
                />
            </div>
        </div>
    </section>

    <!-- Interactive Media Cooperation Map -->
    <section class="mx-auto w-full px-4 py-14 sm:px-6 lg:px-10 xl:px-14">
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
    <section class="border-y border-slate-200 bg-[#F4F7FB] py-14 dark:border-slate-800 dark:bg-[#091322]">
        <div class="mx-auto w-full px-4 sm:px-6 lg:px-10 xl:px-14">
            <div v-reveal>
                <SectionHeader
                    :eyebrow="pick({ ar: 'معرض الصور المؤسسي', en: 'Institutional Photo Gallery', fr: 'Galerie photo institutionnelle' })"
                    :title="pick({ ar: 'ألبوم البنية التحريرية والمنظومات التقنية', en: 'Inside Our Operations & Partner Summits', fr: 'En images : opérations et coopération' })"
                >
                    <template #actions>
                        <Link :href="pathFor('events')" class="inline-flex items-center gap-1.5">
                            <span>{{ dict.viewAll }}</span>
                            <ArrowLeft v-if="dir === 'rtl'" class="h-3.5 w-3.5" />
                            <ArrowRight v-else class="h-3.5 w-3.5" />
                        </Link>
                    </template>
                </SectionHeader>
            </div>
            <PhotoGalleryLightbox :items="gallery" />
        </div>
    </section>

    <!-- Media Calendar & Publications Split -->
    <section class="mx-auto w-full px-4 py-12 sm:px-6 lg:px-10 xl:px-14">
        <div v-reveal>
            <SectionHeader
                :eyebrow="pick({ ar: 'الرزنامة الإعلامية', en: 'Media Calendar', fr: 'Calendrier médiatique' })"
                :title="pick({ ar: 'الفعاليات والاجتماعات والورشات', en: 'Meetings, Workshops & Activities', fr: 'Réunions, ateliers et activités' })"
            >
                <template #actions>
                    <Link :href="pathFor('events')" class="inline-flex items-center gap-1.5">
                        <span>{{ dict.viewAll }}</span>
                        <ArrowLeft v-if="dir === 'rtl'" class="h-3.5 w-3.5" />
                        <ArrowRight v-else class="h-3.5 w-3.5" />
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
                    <Link :href="pathFor('publications')" class="inline-flex items-center gap-1.5">
                        <span>{{ dict.viewAll }}</span>
                        <ArrowLeft v-if="dir === 'rtl'" class="h-3.5 w-3.5" />
                        <ArrowRight v-else class="h-3.5 w-3.5" />
                    </Link>
                </template>
            </SectionHeader>
            <div class="grid gap-5 md:grid-cols-2">
                <article
                    v-for="(pub, pIdx) in publications"
                    :key="pub.id"
                    v-reveal="{ delay: pIdx * 100 }"
                    class="group relative flex flex-col overflow-hidden rounded-2xl border border-[#1B365D]/14 bg-white shadow-xs transition-all duration-300 hover:-translate-y-1 hover:border-asbu-gold hover:shadow-xl sm:flex-row dark:border-slate-800 dark:bg-[#0B1525]"
                >
                    <div
                        aria-hidden="true"
                        class="absolute inset-x-0 top-0 z-10 h-[3px] origin-start scale-x-50 bg-gradient-to-r from-[#1B365D] via-[#0E7490] to-[#C4A462] transition-transform duration-300 group-hover:scale-x-100"
                    ></div>

                    <!-- Publication Cover Visual Thumbnail -->
                    <div class="relative h-44 w-full shrink-0 overflow-hidden bg-slate-900 sm:h-auto sm:w-44">
                        <img
                            :src="pub.image || '/images/official/asbu-center-hq.webp'"
                            :alt="pub.title"
                            loading="lazy"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/80 via-[#0B1626]/20 to-transparent"></div>
                        <span
                            dir="ltr"
                            class="absolute bottom-3 start-3 inline-flex items-center gap-1 rounded-lg bg-[#0B1626]/85 px-2.5 py-1 font-mono text-[11px] font-bold text-asbu-gold backdrop-blur"
                        >
                            <FileText class="h-3.5 w-3.5" />
                            {{ pub.year }} · {{ pub.type.toUpperCase() }}
                        </span>
                    </div>

                    <div class="flex flex-1 flex-col justify-between p-5 transition-colors group-hover:bg-[#F9FBFF] dark:group-hover:bg-[#10203A]">
                        <div>
                            <div v-if="pub.isSample" class="mb-1.5">
                                <span class="rounded bg-amber-50 px-2 py-0.5 text-[11px] font-bold text-amber-800 dark:bg-amber-950/60 dark:text-amber-200">
                                    {{ dict.sampleBadge }}
                                </span>
                            </div>
                            <h3 class="text-base font-extrabold leading-snug text-[#11243E] transition-colors group-hover:text-[#1B365D] dark:text-white dark:group-hover:text-asbu-gold">
                                {{ pub.title }}
                            </h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ pub.summary }}</p>
                        </div>

                        <div v-if="pub.downloadUrl" class="mt-4 border-t border-slate-100 pt-3 dark:border-slate-800">
                            <a
                                :href="pub.downloadUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-[#F4F7FC] px-3.5 py-1.5 text-xs font-extrabold text-[#1B365D] transition-all duration-300 group-hover:bg-[#1B365D] group-hover:text-white dark:bg-slate-800 dark:text-asbu-gold"
                            >
                                <FileDown class="h-3.5 w-3.5" />
                                <span>{{ pick({ ar: 'تحميل PDF', en: 'Download PDF', fr: 'Télécharger PDF' }) }}</span>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>
