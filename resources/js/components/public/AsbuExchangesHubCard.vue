<script setup lang="ts">
import { CalendarClock, ExternalLink, Globe, LayoutGrid, Radio, Satellite, Tv } from '@lucide/vue';
import type { Component } from 'vue';
import { ref } from 'vue';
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

const { pick } = useLocale();

interface ExchangeWebModule {
    key: string;
    codeTag: string;
    title: Record<LocaleCode, string>;
    subtitle: Record<LocaleCode, string>;
    icon: Component;
    accentBar: string;
    iconBg: string;
    badgeBg: string;
}

const EXCHANGE_MODULES: ExchangeWebModule[] = [
    {
        key: 'radio-tv-interface',
        codeTag: 'MENOS · LIVE',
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
        accentBar: 'from-cyan-400 to-blue-500',
        iconBg: 'bg-cyan-500/20 text-cyan-300 ring-cyan-400/30',
        badgeBg: 'bg-cyan-500/20 text-cyan-200 border-cyan-400/30',
    },
    {
        key: 'radio-usage-schedule',
        codeTag: 'AUDIO · SYNC',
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
        accentBar: 'from-emerald-400 to-teal-500',
        iconBg: 'bg-emerald-500/20 text-emerald-300 ring-emerald-400/30',
        badgeBg: 'bg-emerald-500/20 text-emerald-200 border-emerald-400/30',
    },
    {
        key: 'dtv-booking',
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
        accentBar: 'from-asbu-gold to-amber-400',
        iconBg: 'bg-amber-500/20 text-asbu-gold ring-amber-400/30',
        badgeBg: 'bg-amber-500/20 text-amber-200 border-amber-400/30',
    },
    {
        key: 'dtv-exchanges',
        codeTag: 'DVB-S2 · GRID',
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
        accentBar: 'from-violet-400 to-fuchsia-500',
        iconBg: 'bg-violet-500/20 text-violet-300 ring-violet-400/30',
        badgeBg: 'bg-violet-500/20 text-violet-200 border-violet-400/30',
    },
];

const pointerX = ref(50);
const pointerY = ref(50);
const isHovered = ref(false);

function onPointerMove(event: MouseEvent): void {
    const el = event.currentTarget as HTMLElement | null;
    if (!el) return;
    const rect = el.getBoundingClientRect();
    isHovered.value = true;
    pointerX.value = Math.max(0, Math.min(100, ((event.clientX - rect.left) / rect.width) * 100));
    pointerY.value = Math.max(0, Math.min(100, ((event.clientY - rect.top) / rect.height) * 100));
}

function onPointerLeave(): void {
    isHovered.value = false;
}
</script>

<template>
    <div
        class="relative overflow-hidden rounded-3xl border border-slate-700/80 bg-gradient-to-br from-[#091527] via-[#102646] to-[#0B1C34] p-6 text-white shadow-2xl sm:p-8"
        @mousemove="onPointerMove"
        @mouseleave="onPointerLeave"
    >
        <!-- Top animated spectrum bar -->
        <div
            aria-hidden="true"
            class="asbu-hub-shimmer pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-cyan-400 via-asbu-gold to-emerald-400"
        ></div>

        <!-- Ambient glowing mesh & grid -->
        <div
            aria-hidden="true"
            class="pointer-events-none absolute -top-24 end-10 h-64 w-64 rounded-full bg-cyan-500/18 blur-3xl"
        ></div>
        <div
            aria-hidden="true"
            class="pointer-events-none absolute -bottom-24 start-10 h-64 w-64 rounded-full bg-asbu-gold/18 blur-3xl"
        ></div>
        <div
            v-if="isHovered"
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 transition-opacity duration-300"
            :style="{
                background: `radial-gradient(360px circle at ${pointerX}% ${pointerY}%, rgba(56, 189, 248, 0.14), rgba(196, 164, 98, 0.1) 45%, transparent 72%)`,
            }"
        ></div>

        <!-- Header & External Official Portals -->
        <div class="relative z-10 flex flex-col justify-between gap-5 border-b border-white/10 pb-6 lg:flex-row lg:items-center">
            <div class="flex items-start gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white p-1.5 shadow-lg ring-2 ring-asbu-gold/70">
                    <img src="/images/brand/asbu-emblem.png" alt="ASBU" class="h-full w-full object-contain" />
                </div>
                <div>
                    <div class="mb-1.5 inline-flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/35 bg-emerald-500/15 px-2.5 py-0.5 text-[11px] font-bold text-emerald-200">
                            <span class="h-1.5 w-1.5 animate-ping rounded-full bg-emerald-400"></span>
                            MENOS · DTV · ASBU Cloud
                        </span>
                        <span class="text-[11px] font-semibold text-asbu-gold" dir="ltr">ASBU Exchanges on the WEB</span>
                    </div>

                    <h3 class="text-xl font-extrabold tracking-tight text-white sm:text-2xl">
                        {{
                            pick({
                                ar: 'منظومة التبادلات العربية الشاملة عبر الويب',
                                en: 'ASBU Online Global Exchange Applications',
                                fr: 'Applications Web des échanges ASBU',
                            })
                        }}
                    </h3>
                    <p v-if="!compact" class="mt-1 max-w-2xl text-xs leading-relaxed text-slate-300 sm:text-sm">
                        {{
                            pick({
                                ar: 'البوابة التشغيلية الرسمية لمتابعة التبادلات الإخبارية والبرامجية الإذاعية والتلفزيونية، جداول الاستخدام، وطلبات الحجز الرقمي DTV مباشرة.',
                                en: 'Direct gateway to ASBU’s live Radio & TV Exchanges dashboard, audio usage schedules, and DTV booking & planning applications.',
                                fr: 'Passerelle officielle vers les échanges Radio & TV, plannings audio et applications de réservation DTV.',
                            })
                        }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    :href="props.exchangesUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 rounded-2xl bg-asbu-gold px-5 py-3 text-xs font-extrabold text-asbu-dark shadow-lg shadow-asbu-gold/25 transition hover:-translate-y-0.5 hover:bg-[#d6b775] sm:text-sm"
                >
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
                    <ExternalLink class="h-3.5 w-3.5" />
                </a>

                <a
                    :href="props.facebookUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 rounded-2xl border border-blue-400/40 bg-blue-500/20 px-4 py-3 text-xs font-bold text-blue-100 backdrop-blur-md transition hover:-translate-y-0.5 hover:border-blue-300/70 hover:bg-blue-500/30 sm:text-sm"
                >
                    <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-blue-600 text-[11px] font-black text-white">f</span>
                    <span>
                        {{
                            pick({
                                ar: 'الصفحة الرسمية على فيسبوك',
                                en: 'Official Facebook Page',
                                fr: 'Page Facebook officielle',
                            })
                        }}
                    </span>
                    <ExternalLink class="h-3.5 w-3.5 opacity-80" />
                </a>
            </div>
        </div>

        <!-- 4 Core Web Applications Grid (matching the official Global Dashboard modules) -->
        <div class="relative z-10 mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <a
                v-for="mod in EXCHANGE_MODULES"
                :key="mod.key"
                :href="props.exchangesUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-white/15 bg-white/[0.06] p-4 backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:border-asbu-gold/60 hover:bg-white/[0.11] hover:shadow-xl"
            >
                <div
                    aria-hidden="true"
                    class="absolute inset-x-0 top-0 h-0.5 bg-gradient-to-r opacity-85"
                    :class="mod.accentBar"
                ></div>

                <div>
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span
                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl ring-1 transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-3"
                            :class="mod.iconBg"
                        >
                            <component :is="mod.icon" class="h-5 w-5" />
                        </span>
                        <span
                            dir="ltr"
                            class="rounded-full border px-2 py-0.5 font-mono text-[10px] font-bold"
                            :class="mod.badgeBg"
                        >
                            {{ mod.codeTag }}
                        </span>
                    </div>

                    <h4 class="text-sm font-extrabold leading-snug text-white group-hover:text-asbu-gold">
                        {{ pick(mod.title) }}
                    </h4>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-300">
                        {{ pick(mod.subtitle) }}
                    </p>
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-white/10 pt-2.5 text-[11px] font-bold text-slate-300 group-hover:text-white">
                    <span class="inline-flex items-center gap-1">
                        <LayoutGrid class="h-3.5 w-3.5 text-asbu-gold" />
                        <span>
                            {{
                                pick({
                                    ar: 'تشغيل التطبيق',
                                    en: 'Open Module',
                                    fr: 'Ouvrir',
                                })
                            }}
                        </span>
                    </span>
                    <ExternalLink class="h-3.5 w-3.5 text-asbu-gold transition-transform group-hover:translate-x-0.5" />
                </div>
            </a>
        </div>
    </div>
</template>

<style scoped>
.asbu-hub-shimmer {
    background-size: 200% 100%;
    animation: asbuHubShimmer 6s ease-in-out infinite;
}

@keyframes asbuHubShimmer {
    0%,
    100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .asbu-hub-shimmer {
        animation: none;
    }
}
</style>
