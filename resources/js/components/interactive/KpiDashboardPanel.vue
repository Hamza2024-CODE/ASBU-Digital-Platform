<script setup lang="ts">
import { BarChart3, CheckCircle2, Sparkles } from '@lucide/vue';
import { useLocale } from '@/composables/useLocale';
import type { IndicatorMetric } from '@/types/portal';

defineProps<{
    indicators: IndicatorMetric[];
}>();

const { dict } = useLocale();

function barHeight(value: number, series: number[]): number {
    const max = Math.max(...series, 1);
    return Math.max(18, Math.round((value / max) * 100));
}
</script>

<template>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div
            v-for="item in indicators"
            :key="item.code"
            class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-asbu-secondary/50 dark:border-slate-800 dark:bg-asbu-surface-dark"
        >
            <div>
                <div class="mb-3 flex items-center justify-between gap-2">
                    <BarChart3 class="h-5 w-5 text-asbu-primary dark:text-sky-400" />
                    <span
                        v-if="item.isSample"
                        class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-800 dark:bg-amber-950/60 dark:text-amber-200"
                    >
                        <Sparkles class="h-3 w-3" />
                        {{ item.unit || dict.sampleBadge }}
                    </span>
                    <span
                        v-else
                        class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300"
                    >
                        <CheckCircle2 class="h-3 w-3" />
                        {{ dict.verifiedBadge }}
                    </span>
                </div>

                <div class="text-3xl font-bold tracking-tight text-asbu-primary dark:text-white">
                    {{ item.value }}
                </div>
                <p class="mt-1.5 text-sm leading-snug text-slate-600 dark:text-slate-300">
                    {{ item.label }}
                </p>
            </div>

            <div class="mt-5 flex h-12 items-end gap-1.5 border-t border-slate-100 pt-3 dark:border-slate-800" aria-hidden="true">
                <div
                    v-for="(point, idx) in item.trend"
                    :key="idx"
                    class="flex-1 rounded-t bg-asbu-secondary/75 transition-all dark:bg-sky-500/70"
                    :style="{ height: `${barHeight(point, item.trend)}%` }"
                ></div>
            </div>
        </div>
    </div>
</template>
