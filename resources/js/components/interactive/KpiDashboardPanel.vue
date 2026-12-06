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
            v-for="(item, index) in indicators"
            :key="item.code"
            v-reveal="{ delay: index * 100, variant: 'scale' }"
            class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition duration-300 hover:-translate-y-1 hover:border-asbu-secondary/60 hover:shadow-md dark:border-slate-800 dark:bg-asbu-surface-dark"
        >
            <div>
                <div class="mb-3 flex items-center justify-between gap-2">
                    <BarChart3 class="h-5 w-5 text-asbu-secondary dark:text-asbu-gold" />
                    <span
                        v-if="item.isSample"
                        class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800 dark:bg-amber-950/60 dark:text-amber-200"
                    >
                        <Sparkles class="h-3 w-3" />
                        {{ item.unit || dict.sampleBadge }}
                    </span>
                    <span
                        v-else
                        class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300"
                    >
                        <CheckCircle2 class="h-3 w-3" />
                        {{ dict.verifiedBadge }}
                    </span>
                </div>

                <div class="text-3xl font-extrabold tracking-tight text-asbu-primary dark:text-white">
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
                    class="flex-1 rounded-t bg-gradient-to-t from-asbu-primary to-asbu-secondary transition-all duration-700 dark:from-asbu-secondary dark:to-asbu-gold"
                    :style="{ height: `${barHeight(point, item.trend)}%` }"
                ></div>
            </div>
        </div>
    </div>
</template>
