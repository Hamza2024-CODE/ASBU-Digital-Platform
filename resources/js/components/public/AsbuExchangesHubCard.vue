<script setup lang="ts">
import { ArrowUpLeft, ArrowUpRight, CalendarClock, Globe, Radio, Satellite, Tv } from '@lucide/vue';
import type { Component } from 'vue';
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
    title: Record<LocaleCode, string>;
    subtitle: Record<LocaleCode, string>;
    icon: Component;
}

const EXCHANGE_MODULES: ExchangeWebModule[] = [
    {
        key: 'radio-tv-interface',
        serial: '01',
        codeTag: 'MENOS · TV & RADIO',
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
    },
    {
        key: 'radio-usage-schedule',
        serial: '02',
        codeTag: 'AUDIO · DAILY SCHEDULE',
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
    },
    {
        key: 'dtv-booking',
        serial: '03',
        codeTag: 'DTV · BOOKING',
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
    },
    {
        key: 'dtv-exchanges',
        serial: '04',
        codeTag: 'DVB-S2 · SATELLITE GRID',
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
    },
];
</script>

<template>
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-[#0B1525]">
        <div class="grid lg:grid-cols-12">
            <!-- Start Anchor Column: Official Mandate & Direct Access -->
            <div class="flex flex-col justify-between bg-[#102542] p-7 text-white sm:p-9 lg:col-span-5">
                <div>
                    <div class="flex items-center gap-3.5 border-b border-white/15 pb-5">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg border border-asbu-gold/60 bg-white p-1.5">
                            <img src="/images/brand/asbu-emblem.png" alt="ASBU" class="h-full w-full object-contain" />
                        </div>
                        <div>
                            <div dir="ltr" class="text-[11px] font-bold uppercase tracking-[0.14em] text-asbu-gold">
                                ASBU EXCHANGES ON THE WEB
                            </div>
                            <div dir="ltr" class="mt-0.5 font-mono text-[11px] text-slate-300">
                                MENOS · DTV · ASBU Cloud
                            </div>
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

                    <p v-if="!compact" class="mt-3 text-sm leading-relaxed text-slate-300">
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
                        class="inline-flex items-center justify-between gap-2 rounded-lg bg-asbu-gold px-5 py-3 text-xs font-extrabold text-[#0B1626] transition hover:bg-[#d3b474] sm:text-sm"
                    >
                        <span class="inline-flex items-center gap-2">
                            <Globe class="h-4 w-4" />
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
                        <ArrowUpLeft v-if="dir === 'rtl'" class="h-4 w-4" />
                        <ArrowUpRight v-else class="h-4 w-4" />
                    </a>

                    <a
                        :href="props.facebookUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-between gap-2 rounded-lg border border-white/20 px-4 py-2.5 text-xs font-bold text-slate-200 transition hover:border-asbu-gold/70 hover:bg-white/[0.04] hover:text-white"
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
                        <ArrowUpLeft v-if="dir === 'rtl'" class="h-3.5 w-3.5 text-slate-400" />
                        <ArrowUpRight v-else class="h-3.5 w-3.5 text-slate-400" />
                    </a>
                </div>
            </div>

            <!-- End Column: Clean 2x2 Architectural Broadcast Applications Grid -->
            <div class="flex flex-col bg-white lg:col-span-7 dark:bg-[#0D1A2E]">
                <div class="flex items-center justify-between border-b border-slate-200 bg-[#F7F9FC] px-6 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-[#0A1424] dark:text-slate-400">
                    <span>
                        {{ pick({ ar: 'التطبيقات التشغيلية المباشرة', en: 'Operational Web Applications', fr: 'Applications opérationnelles' }) }}
                    </span>
                    <span dir="ltr" class="font-mono text-[10px]">4 ACTIVE SYSTEMS</span>
                </div>

                <div class="grid flex-1 sm:grid-cols-2">
                    <a
                        v-for="mod in EXCHANGE_MODULES"
                        :key="mod.key"
                        :href="props.exchangesUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex flex-col justify-between border-b border-slate-200 p-6 transition-colors duration-200 hover:bg-[#F8FAFC] sm:border-e sm:[&:nth-child(2n)]:border-e-0 sm:[&:nth-last-child(-n+2)]:border-b-0 last:border-b-0 dark:border-slate-800 dark:hover:bg-white/[0.02]"
                    >
                        <div>
                            <div class="mb-3 flex items-center justify-between gap-2">
                                <span dir="ltr" class="font-mono text-[10px] font-bold tracking-wider text-slate-400">
                                    {{ mod.serial }} · {{ mod.codeTag }}
                                </span>
                                <component
                                    :is="mod.icon"
                                    class="h-4.5 w-4.5 text-[#1B365D] transition-colors group-hover:text-asbu-gold dark:text-slate-300"
                                />
                            </div>

                            <h4 class="text-sm font-extrabold leading-snug text-[#11243E] transition-colors group-hover:text-[#1B365D] dark:text-white dark:group-hover:text-asbu-gold">
                                {{ pick(mod.title) }}
                            </h4>

                            <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                                {{ pick(mod.subtitle) }}
                            </p>
                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3 text-xs font-bold text-[#1B365D] dark:border-slate-800/80 dark:text-slate-300">
                            <span>
                                {{
                                    pick({
                                        ar: 'تشغيل التطبيق',
                                        en: 'Open Module',
                                        fr: 'Ouvrir',
                                    })
                                }}
                            </span>
                            <ArrowUpLeft v-if="dir === 'rtl'" class="h-3.5 w-3.5 text-slate-400 transition group-hover:text-asbu-gold" />
                            <ArrowUpRight v-else class="h-3.5 w-3.5 text-slate-400 transition group-hover:text-asbu-gold" />
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>
