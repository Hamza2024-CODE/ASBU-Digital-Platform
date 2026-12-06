<script setup lang="ts">
import { ArrowUpLeft, ArrowUpRight, CalendarClock, Globe, Radio, Satellite, Tv } from '@lucide/vue';
import type { Component } from 'vue';
import { computed, ref } from 'vue';
import { useLocale } from '@/composables/useLocale';
import type { LocaleCode } from '@/types/portal';

const props = withDefaults(
    defineProps<{
        exchangesUrl?: string;
        facebookUrl?: string;
        compact?: boolean;
    }>(),
    {
        exchangesUrl: 'https://www.asbucenter.org/apps/asbu_exchanges/index.html',
        facebookUrl: 'https://www.facebook.com/asbucenter.net/',
        compact: false,
    },
);

const { dir, pick } = useLocale();

interface ExchangeWebModule {
    key: string;
    serial: string;
    codeTag: string;
    telemetry: Record<LocaleCode, string>;
    title: Record<LocaleCode, string>;
    subtitle: Record<LocaleCode, string>;
    icon: Component;
    topBarClass: string;
    iconBoxClass: string;
}

const EXCHANGE_MODULES: ExchangeWebModule[] = [
    {
        key: 'radio-tv-interface',
        serial: '01',
        codeTag: 'MENOS · TV & RADIO',
        telemetry: {
            ar: 'البث الساتلي والسحابي الفوري · متصل 24/7',
            en: 'Live Satellite & Cloud Ingest · Connected 24/7',
            fr: 'Flux satellitaire & cloud en direct · 24/7',
        },
        title: {
            ar: 'واجهة التبادلات الإذاعية والتلفزيونية',
            en: 'Radio & TV Exchanges Interface',
            fr: 'Interface Échanges Radio & TV',
        },
        subtitle: {
            ar: 'بث مباشر وتبادل ملفات عبر المحطة المركزية والسحابة',
            en: 'Live feeds, SNG uplinks & central file ingest',
            fr: 'Flux directs, liaisons SNG et archivage central',
        },
        icon: Tv,
        topBarClass: 'from-[#1B365D] to-[#395789]',
        iconBoxClass: 'bg-[#1B365D]/10 text-[#1B365D] group-hover:bg-[#1B365D] group-hover:text-white dark:bg-sky-500/15 dark:text-sky-300',
    },
    {
        key: 'radio-usage-schedule',
        serial: '02',
        codeTag: 'AUDIO · DAILY SCHEDULE',
        telemetry: {
            ar: 'مزامنة الحصص الإذاعية اليومية · جدول محدّث',
            en: 'Daily Radio Bulletins & Audio Sync · Active',
            fr: 'Grille quotidienne des échanges audio · Actif',
        },
        title: {
            ar: 'جدول الاستخدام للمواد الإذاعية',
            en: 'Radio Material Usage Schedule',
            fr: 'Calendrier d’utilisation Radio',
        },
        subtitle: {
            ar: 'تنظيم وتوقيت الحصص الصوتية والتبادلات الإذاعية اليومية',
            en: 'Daily audio exchanges, bulletins & slot bookings',
            fr: 'Planification quotidienne des bulletins et échanges audio',
        },
        icon: Radio,
        topBarClass: 'from-[#0E7490] to-[#0D9488]',
        iconBoxClass: 'bg-[#0E7490]/10 text-[#0E7490] group-hover:bg-[#0E7490] group-hover:text-white dark:bg-teal-500/15 dark:text-teal-300',
    },
    {
        key: 'dtv-booking',
        serial: '03',
        codeTag: 'DTV · BOOKING',
        telemetry: {
            ar: 'نظام حجز الترددات والأحزاب الفضائية الرقمية',
            en: 'Digital TV Uplink & Coverage Booking Engine',
            fr: 'Réservation des canaux DTV & couverture orbitale',
        },
        title: {
            ar: 'DTV Booking Request Web App',
            en: 'DTV Booking Request Web App',
            fr: 'DTV Booking Request Web App',
        },
        subtitle: {
            ar: 'تقديم وطلب حجوزات القنوات الرقمية وتحديد التغطية المدارية',
            en: 'Digital TV satellite slot requests & coverage allocation',
            fr: 'Demandes de réservation DTV et couverture satellitaire',
        },
        icon: Satellite,
        topBarClass: 'from-[#B48A3E] to-[#C4A462]',
        iconBoxClass: 'bg-[#C4A462]/15 text-[#9A7228] group-hover:bg-[#C4A462] group-hover:text-[#0B1626] dark:bg-amber-500/15 dark:text-asbu-gold',
    },
    {
        key: 'dtv-exchanges',
        serial: '04',
        codeTag: 'DVB-S2 · SATELLITE GRID',
        telemetry: {
            ar: 'تشغيل 6 قنوات DVB-S2 عبر عرب سات ويوتلسات',
            en: '6 DVB-S2 Channels across Arabsat & Eutelsat',
            fr: '6 canaux DVB-S2 sur Arabsat & Eutelsat',
        },
        title: {
            ar: 'DTV Exchanges Web App',
            en: 'DTV Exchanges Web App',
            fr: 'DTV Exchanges Web App',
        },
        subtitle: {
            ar: 'مخطط وجدولة التبادلات التلفزيونية على قنوات عرب سات ويوتلسات',
            en: 'Multi-channel TV exchange grid across Arabsat & Eutelsat',
            fr: 'Grille multi-canaux TV sur Arabsat et Eutelsat',
        },
        icon: CalendarClock,
        topBarClass: 'from-[#284B82] to-[#3B82F6]',
        iconBoxClass: 'bg-[#395789]/12 text-[#284B82] group-hover:bg-[#284B82] group-hover:text-white dark:bg-blue-500/15 dark:text-blue-300',
    },
];

const hoveredIndex = ref<number | null>(null);

const activeTelemetryText = computed(() => {
    const idx = hoveredIndex.value ?? 0;
    const mod = EXCHANGE_MODULES[idx];
    return `${mod.serial} · ${pick(mod.telemetry)}`;
});
</script>

<template>
    <section class="overflow-hidden rounded-2xl border border-[#1B365D]/15 bg-white shadow-lg shadow-[#1B365D]/8 dark:border-slate-800 dark:bg-[#0B1628]">
        <div class="grid lg:grid-cols-12">
            <!-- Start Anchor Column: Rich ASBU Navy Broadcast Console -->
            <div class="relative flex flex-col justify-between overflow-hidden bg-gradient-to-br from-[#0D213E] via-[#1B365D] to-[#123A58] p-7 text-white sm:p-9 lg:col-span-5">
                <!-- Crisp Top Gold Institutional Rail -->
                <div
                    aria-hidden="true"
                    class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#C4A462] via-[#E5C989] to-[#0E7490]"
                ></div>

                <div>
                    <div class="flex items-center justify-between gap-3 border-b border-white/15 pb-5">
                        <div class="flex items-center gap-3.5">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-asbu-gold/60 bg-white/10 p-1.5 backdrop-blur-xs">
                                <img src="/images/brand/asbu-emblem-white.png" alt="ASBU" class="h-full w-full object-contain" />
                            </div>
                            <div>
                                <div dir="ltr" class="text-[11px] font-bold uppercase tracking-[0.12em] text-asbu-gold">
                                    ASBU EXCHANGES ON THE WEB
                                </div>
                                <div dir="ltr" class="mt-0.5 font-mono text-[11px] text-slate-300">
                                    MENOS · DTV · ASBU Cloud
                                </div>
                            </div>
                        </div>

                        <!-- Live Signal Equalizer Indicator -->
                        <div class="flex items-end gap-0.5 rounded-md border border-white/15 bg-white/10 px-2 py-1.5" aria-hidden="true">
                            <span class="asbu-eq-1 h-3 w-0.5 rounded-full bg-emerald-400"></span>
                            <span class="asbu-eq-2 h-2 w-0.5 rounded-full bg-asbu-gold"></span>
                            <span class="asbu-eq-3 h-3.5 w-0.5 rounded-full bg-emerald-400"></span>
                            <span class="asbu-eq-4 h-2.5 w-0.5 rounded-full bg-sky-300"></span>
                        </div>
                    </div>

                    <h3 class="mt-6 text-xl font-extrabold leading-snug tracking-tight text-white sm:text-2xl">
                        {{
                            pick({
                                ar: 'منظومة التبادلات العربية الشاملة عبر الويب',
                                en: 'ASBU Online Global Exchange Applications',
                                fr: 'Applications Web des échanges ASBU',
                            })
                        }}
                    </h3>

                    <p v-if="!compact" class="mt-3 text-sm leading-relaxed text-slate-200/90">
                        {{
                            pick({
                                ar: 'البوابة التشغيلية الرسمية لمتابعة التبادلات الإخبارية والبرامجية الإذاعية والتلفزيونية، جداول الاستخدام، وطلبات الحجز الرقمي DTV مباشرة.',
                                en: 'Direct gateway to ASBU’s live Radio & TV Exchanges dashboard, audio usage schedules, and DTV booking & planning applications.',
                                fr: 'Passerelle officielle vers les échanges Radio & TV, plannings audio et applications de réservation DTV.',
                            })
                        }}
                    </p>
                </div>

                <div class="mt-8 flex flex-col gap-2.5 sm:flex-row lg:flex-col">
                    <a
                        :href="props.exchangesUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group inline-flex items-center justify-between gap-2 rounded-xl bg-gradient-to-r from-[#C4A462] to-[#D8BA78] px-5 py-3 text-xs font-extrabold text-[#0B1626] shadow-md transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl sm:text-sm"
                    >
                        <span class="inline-flex items-center gap-2">
                            <Globe class="h-4 w-4 transition-transform duration-300 group-hover:rotate-12" />
                            <span>
                                {{
                                    pick({
                                        ar: 'الدخول إلى منصة التبادل الإلكتروني',
                                        en: 'Launch ASBU Exchanges Web',
                                        fr: 'Ouvrir ASBU Exchanges Web',
                                    })
                                }}
                            </span>
                        </span>
                        <ArrowUpLeft v-if="dir === 'rtl'" class="h-4 w-4 transition-transform group-hover:-translate-x-0.5 group-hover:-translate-y-0.5" />
                        <ArrowUpRight v-else class="h-4 w-4 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                    </a>

                    <a
                        :href="props.facebookUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-between gap-2 rounded-xl border border-white/25 bg-white/[0.06] px-4 py-2.5 text-xs font-bold text-slate-100 transition hover:border-asbu-gold/70 hover:bg-white/[0.12]"
                    >
                        <span>
                            {{
                                pick({
                                    ar: 'الصفحة الرسمية على فيسبوك',
                                    en: 'Official Facebook Page',
                                    fr: 'Page Facebook officielle',
                                })
                            }}
                        </span>
                        <ArrowUpLeft v-if="dir === 'rtl'" class="h-3.5 w-3.5 text-asbu-gold" />
                        <ArrowUpRight v-else class="h-3.5 w-3.5 text-asbu-gold" />
                    </a>
                </div>
            </div>

            <!-- End Column: Dynamic Site-Colored 2x2 Broadcast Suite -->
            <div class="flex flex-col bg-white lg:col-span-7 dark:bg-[#0D1A2E]">
                <!-- Live Telemetry Readout Bar -->
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-[#F4F7FC] px-6 py-3 text-[11px] font-bold dark:border-slate-800 dark:bg-[#0A1424]">
                    <span class="text-[#1B365D] transition-all duration-200 dark:text-asbu-gold">
                        {{ activeTelemetryText }}
                    </span>
                    <span dir="ltr" class="font-mono text-[10px] text-emerald-700 dark:text-emerald-400">
                        ONLINE · 4 MODULES
                    </span>
                </div>

                <div class="grid flex-1 sm:grid-cols-2">
                    <a
                        v-for="(mod, idx) in EXCHANGE_MODULES"
                        :key="mod.key"
                        :href="props.exchangesUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group relative flex flex-col justify-between border-b border-slate-200 p-6 transition-all duration-300 hover:bg-[#F8FAFE] sm:border-e sm:[&:nth-child(2n)]:border-e-0 sm:[&:nth-last-child(-n+2)]:border-b-0 last:border-b-0 dark:border-slate-800 dark:hover:bg-[#11223E]"
                        @mouseenter="hoveredIndex = idx"
                        @focus="hoveredIndex = idx"
                        @mouseleave="hoveredIndex = null"
                    >
                        <!-- Animated Sliding Brand Top Line on Hover -->
                        <div
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] origin-left scale-x-0 bg-gradient-to-r transition-transform duration-300 group-hover:scale-x-100"
                            :class="mod.topBarClass"
                        ></div>

                        <div>
                            <div class="mb-3.5 flex items-center justify-between gap-2">
                                <span
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl transition-all duration-300 group-hover:-rotate-3 group-hover:scale-110"
                                    :class="mod.iconBoxClass"
                                >
                                    <component :is="mod.icon" class="h-5 w-5" />
                                </span>
                                <span dir="ltr" class="font-mono text-[10px] font-bold tracking-wider text-slate-400 group-hover:text-[#1B365D] dark:group-hover:text-asbu-gold">
                                    {{ mod.serial }} · {{ mod.codeTag }}
                                </span>
                            </div>

                            <h4 class="text-sm font-extrabold leading-snug text-[#11243E] transition-colors group-hover:text-[#1B365D] dark:text-white dark:group-hover:text-asbu-gold">
                                {{ pick(mod.title) }}
                            </h4>

                            <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                                {{ pick(mod.subtitle) }}
                            </p>
                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3 text-xs font-extrabold text-[#1B365D] dark:border-slate-800/80 dark:text-slate-300">
                            <span class="group-hover:text-asbu-secondary dark:group-hover:text-asbu-gold">
                                {{
                                    pick({
                                        ar: 'تشغيل التطبيق',
                                        en: 'Open Module',
                                        fr: 'Ouvrir',
                                    })
                                }}
                            </span>
                            <ArrowUpLeft v-if="dir === 'rtl'" class="h-3.5 w-3.5 text-slate-400 transition-transform duration-300 group-hover:-translate-x-1 group-hover:text-asbu-gold" />
                            <ArrowUpRight v-else class="h-3.5 w-3.5 text-slate-400 transition-transform duration-300 group-hover:translate-x-1 group-hover:text-asbu-gold" />
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.asbu-eq-1,
.asbu-eq-2,
.asbu-eq-3,
.asbu-eq-4 {
    transform-origin: bottom;
    animation: asbuEqPulse 1.3s ease-in-out infinite alternate;
}

.asbu-eq-2 {
    animation-delay: 0.25s;
}

.asbu-eq-3 {
    animation-delay: 0.5s;
}

.asbu-eq-4 {
    animation-delay: 0.15s;
}

@keyframes asbuEqPulse {
    from {
        transform: scaleY(0.35);
    }
    to {
        transform: scaleY(1);
    }
}

@media (prefers-reduced-motion: reduce) {
    .asbu-eq-1,
    .asbu-eq-2,
    .asbu-eq-3,
    .asbu-eq-4 {
        animation: none;
    }
}
</style>
