<script setup lang="ts">
import { BarChart3, CheckCircle2, Newspaper, Radio, Trophy, Tv } from '@lucide/vue';
import type { Component } from 'vue';
import { computed } from 'vue';
import { useLocale } from '@/composables/useLocale';
import type { IndicatorMetric } from '@/types/portal';

const props = defineProps<{
    indicators: IndicatorMetric[];
}>();

const { dict, pick } = useLocale();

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
    const raw = series.length >= 2 ? series.slice(-7) : series.length === 1 ? [series[0], series[0]] : [35, 52, 68, 84, 100];
    const min = Math.min(...raw);
    const max = Math.max(...raw);
    const span = max - min;

    return raw.map((v) => {
        if (span === 0) return 60;
        return Math.max(22, Math.min(100, Math.round(24 + ((v - min) / span) * 76)));
    });
}

const entries = computed(() =>
    props.indicators.map((item, index) => ({
        item,
        index,
        serial: String(index + 1).padStart(2, '0'),
        icon: iconFor(item.code, index),
        bars: buildBarHeights(item.trend),
    })),
);
</script>

<template>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-[#0B1525]">
        <!-- Subtle Institutional Ledger Top Bar -->
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-[#F7F9FC] px-5 py-2.5 text-[11px] font-bold text-slate-500 dark:border-slate-800 dark:bg-[#0F1E34] dark:text-slate-400">
            <span class="uppercase tracking-wider">
                {{ pick({ ar: 'سجل المؤشرات والبيانات الرسمية — مركز ASBU', en: 'ASBU Official Statistical Ledger', fr: 'Registre statistique officiel — ASBU' }) }}
            </span>
            <span dir="ltr" class="font-mono text-[10px] text-slate-400">REF · {{ indicators.length }} METRICS</span>
        </div>

        <!-- Unified 4-Column Architectural Rule Grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4">
            <article
                v-for="{ item, index, serial, icon, bars } in entries"
                :key="item.code"
                v-reveal="{ delay: index * 70, variant: 'fade' }"
                class="group flex flex-col justify-between border-b border-slate-200 p-6 transition-colors duration-200 hover:bg-[#F8FAFC] sm:border-e last:border-b-0 sm:[&:nth-child(2n)]:border-e-0 lg:[&:nth-child(2n)]:border-e lg:last:border-e-0 lg:border-b-0 dark:border-slate-800 dark:hover:bg-white/[0.02]"
            >
                <div>
                    <!-- Index + Verification Status Line -->
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 text-slate-400 dark:text-slate-500">
                            <span dir="ltr" class="font-mono text-[11px] font-bold">{{ serial }}</span>
                            <span class="h-3 w-px bg-slate-200 dark:bg-slate-700" aria-hidden="true"></span>
                            <component :is="icon" class="h-4 w-4 text-[#1B365D] dark:text-asbu-gold" />
                        </div>

                        <span
                            v-if="item.isSample"
                            class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-700 dark:text-amber-300"
                        >
                            {{ item.unit || dict.sampleBadge }}
                        </span>
                        <span
                            v-else
                            class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-600 dark:text-slate-300"
                        >
                            <CheckCircle2 class="h-3.5 w-3.5 text-emerald-700 dark:text-emerald-400" />
                            <span>{{ dict.verifiedBadge }}</span>
                        </span>
                    </div>

                    <!-- Primary Tabular Numeral -->
                    <div class="mt-4">
                        <span
                            dir="ltr"
                            class="inline-block text-3xl font-extrabold tracking-tight text-[#11243E] tabular-nums sm:text-[2.15rem] dark:text-white"
                        >
                            {{ item.value }}
                        </span>
                    </div>

                    <!-- Metric Description -->
                    <p class="mt-2 min-h-[2.5rem] text-sm font-medium leading-relaxed text-slate-700 dark:text-slate-300">
                        {{ item.label }}
                    </p>
                </div>

                <!-- Calm Editorial Step Bar Chart & Unit Reference -->
                <div class="mt-5 flex items-end justify-between gap-3 border-t border-slate-100 pt-3.5 dark:border-slate-800/80">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">
                        {{ !item.isSample && item.unit ? item.unit : '—' }}
                    </span>

                    <div class="flex h-7 items-end gap-1" aria-hidden="true">
                        <span
                            v-for="(pct, bIdx) in bars"
                            :key="`b-${bIdx}`"
                            class="w-1.5 rounded-t-[2px] transition-all duration-200"
                            :class="
                                bIdx === bars.length - 1
                                    ? 'bg-asbu-gold'
                                    : 'bg-[#1B365D]/25 group-hover:bg-[#1B365D]/45 dark:bg-slate-600 dark:group-hover:bg-slate-400'
                            "
                            :style="{ height: `${pct}%` }"
                        ></span>
                    </div>
                </div>
            </article>
        </div>
    </div>
</template>
