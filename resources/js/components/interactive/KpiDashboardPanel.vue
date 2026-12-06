<script setup lang="ts">
import { BarChart3, CheckCircle2, Newspaper, Radio, Sparkles, TrendingUp, Trophy, Tv } from '@lucide/vue';
import type { Component } from 'vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { useLocale } from '@/composables/useLocale';
import type { IndicatorMetric } from '@/types/portal';

const props = defineProps<{
    indicators: IndicatorMetric[];
}>();

const { dict, pick } = useLocale();

interface SiteTone {
    topLine: string;
    iconBox: string;
    numberText: string;
    barActive: string;
    barIdle: string;
    hoverBg: string;
}

const SITE_TONES: SiteTone[] = [
    {
        topLine: 'from-[#1B365D] to-[#395789]',
        iconBox: 'bg-[#1B365D]/10 text-[#1B365D] ring-1 ring-[#1B365D]/15 dark:bg-sky-500/15 dark:text-sky-300 dark:ring-sky-400/20',
        numberText: 'text-[#1B365D] dark:text-white',
        barActive: 'bg-[#1B365D] dark:bg-sky-400',
        barIdle: 'bg-[#1B365D]/20 group-hover:bg-[#1B365D]/40 dark:bg-sky-500/25',
        hoverBg: 'hover:bg-[#F3F7FD] dark:hover:bg-[#10213D]',
    },
    {
        topLine: 'from-[#0E7490] to-[#0D9488]',
        iconBox: 'bg-[#0E7490]/10 text-[#0E7490] ring-1 ring-[#0E7490]/20 dark:bg-teal-500/15 dark:text-teal-300 dark:ring-teal-400/20',
        numberText: 'text-[#0F5266] dark:text-teal-200',
        barActive: 'bg-[#0E7490] dark:bg-teal-400',
        barIdle: 'bg-[#0E7490]/20 group-hover:bg-[#0E7490]/40 dark:bg-teal-500/25',
        hoverBg: 'hover:bg-[#F2FAFC] dark:hover:bg-[#0D2332]',
    },
    {
        topLine: 'from-[#B48A3E] to-[#C4A462]',
        iconBox: 'bg-[#C4A462]/15 text-[#9A7228] ring-1 ring-[#C4A462]/30 dark:bg-amber-500/15 dark:text-asbu-gold dark:ring-amber-400/20',
        numberText: 'text-[#8A641E] dark:text-amber-200',
        barActive: 'bg-[#C4A462]',
        barIdle: 'bg-[#C4A462]/30 group-hover:bg-[#C4A462]/55',
        hoverBg: 'hover:bg-[#FDF9F0] dark:hover:bg-[#1C2029]',
    },
    {
        topLine: 'from-[#284B82] to-[#3B82F6]',
        iconBox: 'bg-[#395789]/12 text-[#284B82] ring-1 ring-[#395789]/20 dark:bg-blue-500/15 dark:text-blue-300 dark:ring-blue-400/20',
        numberText: 'text-[#244374] dark:text-sky-200',
        barActive: 'bg-[#284B82] dark:bg-blue-400',
        barIdle: 'bg-[#284B82]/20 group-hover:bg-[#284B82]/40 dark:bg-blue-500/25',
        hoverBg: 'hover:bg-[#F4F7FD] dark:hover:bg-[#10203B]',
    },
];

const ICON_BY_CODE: Record<string, Component> = {
    'news-exchanged-annual': Newspaper,
    'programs-exchanged-annual': Tv,
    'sports-news-exchanged': Trophy,
    'bilateral-daily-hours': Radio,
};

const FALLBACK_ICONS: Component[] = [Newspaper, Tv, Trophy, BarChart3];

function iconFor(code: string, index: number): Component {
    return ICON_BY_CODE[code] ?? FALLBACK_ICONS[index % FALLBACK_ICONS.length];
}

function buildBarHeights(series: number[]): number[] {
    const raw = series.length >= 2 ? series.slice(-7) : series.length === 1 ? [series[0], series[0]] : [38, 54, 70, 84, 100];
    const min = Math.min(...raw);
    const max = Math.max(...raw);
    const span = max - min;

    return raw.map((v) => {
        if (span === 0) return 65;
        return Math.max(24, Math.min(100, Math.round(24 + ((v - min) / span) * 76)));
    });
}

const ledgerRef = ref<HTMLElement | null>(null);
const activeIndex = ref<number | null>(null);
const animatedValues = ref<Record<string, string>>({});
let observer: IntersectionObserver | null = null;
let rafIds: number[] = [];

function formatLikeTemplate(template: string, currentNum: number): string {
    const useComma = template.includes(',');
    const rounded = Math.round(currentNum);
    return useComma ? rounded.toLocaleString('en-US') : String(rounded);
}

function startCountUpAnimation(): void {
    const reduced =
        typeof window !== 'undefined' &&
        window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    if (reduced || typeof window === 'undefined') return;

    props.indicators.forEach((item, idx) => {
        const match = item.value.match(/^([^\d]*)([\d,]+)(.*)$/);
        if (!match) return;
        const prefix = match[1];
        const rawDigits = match[2].replace(/,/g, '');
        const suffix = match[3];
        const target = Number(rawDigits);
        if (!Number.isFinite(target) || target <= 0) return;

        // Avoid counting years like 1980 from 0 — start near 65% for sleek roll-in.
        const startVal = target >= 1800 && target <= 2100 ? Math.max(target - 25, 0) : Math.round(target * 0.45);
        const duration = 750 + idx * 90;
        const t0 = performance.now();

        const step = (now: number) => {
            const p = Math.min(1, (now - t0) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            const val = startVal + (target - startVal) * eased;
            animatedValues.value[item.code] = `${prefix}${formatLikeTemplate(match[2], val)}${suffix}`;
            if (p < 1) {
                rafIds.push(requestAnimationFrame(step));
            } else {
                animatedValues.value[item.code] = item.value;
            }
        };

        rafIds.push(requestAnimationFrame(step));
    });
}

onMounted(() => {
    if (typeof IntersectionObserver === 'undefined' || !ledgerRef.value) return;
    observer = new IntersectionObserver(
        (entries) => {
            if (entries.some((e) => e.isIntersecting)) {
                startCountUpAnimation();
                observer?.disconnect();
            }
        },
        { threshold: 0.2 },
    );
    observer.observe(ledgerRef.value);
});

onBeforeUnmount(() => {
    observer?.disconnect();
    rafIds.forEach((id) => cancelAnimationFrame(id));
});

const entries = computed(() =>
    props.indicators.map((item, index) => ({
        item,
        index,
        serial: String(index + 1).padStart(2, '0'),
        tone: SITE_TONES[index % SITE_TONES.length],
        icon: iconFor(item.code, index),
        bars: buildBarHeights(item.trend),
        displayedValue: animatedValues.value[item.code] ?? item.value,
    })),
);

const activeLabelSummary = computed(() => {
    if (activeIndex.value === null) {
        return pick({
            ar: 'مؤشرات موثقة ومحدّثة عبر المنظومة المؤسسية',
            en: 'Verified Operational & Exchange Performance Metrics',
            fr: 'Indicateurs vérifiés des échanges institutionnels',
        });
    }
    const found = entries.value[activeIndex.value];
    return found ? `${found.serial} · ${found.item.label}` : '';
});
</script>

<template>
    <div
        ref="ledgerRef"
        class="overflow-hidden rounded-2xl border border-[#1B365D]/15 bg-white shadow-md shadow-[#1B365D]/[0.06] dark:border-slate-800 dark:bg-[#0B1628]"
    >
        <!-- Rich ASBU Navy Ledger Header Bar -->
        <div class="flex flex-wrap items-center justify-between gap-2 bg-gradient-to-r from-[#122645] via-[#1B365D] to-[#26497A] px-5 py-3 text-white">
            <div class="flex items-center gap-2.5 text-xs font-bold">
                <span class="inline-flex h-2 w-2 rounded-full bg-asbu-gold" aria-hidden="true"></span>
                <span class="transition-all duration-200">{{ activeLabelSummary }}</span>
            </div>
            <div dir="ltr" class="flex items-center gap-2 font-mono text-[10px] font-bold tracking-wider text-amber-200/90">
                <span>ASBU · LIVE LEDGER</span>
                <span class="rounded bg-white/10 px-2 py-0.5 text-white">{{ indicators.length }} KPI</span>
            </div>
        </div>

        <!-- Unified Interactive 4-Column Site-Toned Grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4">
            <article
                v-for="{ item, index, serial, tone, icon, bars, displayedValue } in entries"
                :key="item.code"
                v-reveal="{ delay: index * 85, variant: 'up' }"
                class="group relative flex flex-col justify-between border-b border-slate-200/90 p-6 transition-all duration-300 sm:border-e last:border-b-0 sm:[&:nth-child(2n)]:border-e-0 lg:[&:nth-child(2n)]:border-e lg:last:border-e-0 lg:border-b-0 dark:border-slate-800"
                :class="tone.hoverBg"
                @mouseenter="activeIndex = index"
                @mouseleave="activeIndex = null"
            >
                <!-- Animated Top Color Accent Strip -->
                <div
                    aria-hidden="true"
                    class="absolute inset-x-0 top-0 h-[3px] origin-left scale-x-75 bg-gradient-to-r opacity-75 transition-all duration-300 group-hover:scale-x-100 group-hover:opacity-100"
                    :class="tone.topLine"
                ></div>

                <div>
                    <!-- Index + Harmonious Icon + Status Label -->
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl transition-transform duration-300 group-hover:-rotate-3 group-hover:scale-105"
                                :class="tone.iconBox"
                            >
                                <component :is="icon" class="h-4.5 w-4.5" />
                            </span>
                            <span dir="ltr" class="font-mono text-[11px] font-bold text-slate-400">
                                {{ serial }}
                            </span>
                        </div>

                        <span
                            v-if="item.isSample"
                            class="inline-flex items-center gap-1 rounded-md border border-amber-200 bg-amber-50 px-2 py-0.5 text-[11px] font-bold text-amber-800 dark:border-amber-800/60 dark:bg-amber-950/50 dark:text-amber-200"
                        >
                            <Sparkles class="h-3 w-3" />
                            <span>{{ item.unit || dict.sampleBadge }}</span>
                        </span>
                        <span
                            v-else
                            class="inline-flex items-center gap-1 rounded-md border border-emerald-200/80 bg-emerald-50/70 px-2 py-0.5 text-[11px] font-bold text-emerald-800 dark:border-emerald-800/50 dark:bg-emerald-950/40 dark:text-emerald-300"
                        >
                            <CheckCircle2 class="h-3 w-3 text-emerald-600 dark:text-emerald-400" />
                            <span>{{ dict.verifiedBadge }}</span>
                        </span>
                    </div>

                    <!-- Primary Tabular Metric Figure -->
                    <div class="mt-4">
                        <span
                            dir="ltr"
                            class="inline-block text-3xl font-extrabold tracking-tight tabular-nums transition-transform duration-300 group-hover:scale-[1.03] sm:text-[2.15rem]"
                            :class="tone.numberText"
                        >
                            {{ displayedValue }}
                        </span>
                    </div>

                    <!-- Metric Title -->
                    <p class="mt-2 min-h-[2.6rem] text-sm font-semibold leading-relaxed text-slate-700 dark:text-slate-300">
                        {{ item.label }}
                    </p>
                </div>

                <!-- Baseline Reference & Animated Rising Column Bars -->
                <div class="mt-5 flex items-end justify-between gap-3 border-t border-slate-200/70 pt-3.5 dark:border-slate-800">
                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 dark:text-slate-400">
                        <TrendingUp v-if="!item.isSample && item.unit" class="h-3.5 w-3.5 text-asbu-gold" />
                        <span>{{ !item.isSample && item.unit ? item.unit : '—' }}</span>
                    </span>

                    <div class="flex h-8 items-end gap-1" aria-hidden="true">
                        <span
                            v-for="(pct, bIdx) in bars"
                            :key="`b-${bIdx}`"
                            class="asbu-bar-rise w-1.5 rounded-t-[2px] transition-all duration-300 group-hover:scale-y-110"
                            :class="bIdx === bars.length - 1 ? tone.barActive : tone.barIdle"
                            :style="{ height: `${pct}%`, animationDelay: `${index * 90 + bIdx * 55}ms` }"
                        ></span>
                    </div>
                </div>
            </article>
        </div>
    </div>
</template>

<style scoped>
.asbu-bar-rise {
    transform-origin: bottom;
    animation: asbuBarRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
}

@keyframes asbuBarRise {
    from {
        transform: scaleY(0.15);
        opacity: 0.25;
    }
    to {
        transform: scaleY(1);
        opacity: 1;
    }
}

@media (prefers-reduced-motion: reduce) {
    .asbu-bar-rise {
        animation: none;
    }
}
</style>

