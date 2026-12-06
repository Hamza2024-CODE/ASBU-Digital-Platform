<script setup lang="ts">
import { ref } from 'vue';
import { Pause, Play, Radio } from '@lucide/vue';
import { useLocale } from '@/composables/useLocale';
import type { TickerFeed } from '@/types/portal';

defineProps<{
    ticker: TickerFeed;
}>();

const { dir, pick } = useLocale();
const isPaused = ref(false);
</script>

<template>
    <section
        id="asbu-ticker"
        aria-label="ASBU Live Exchange News Ticker"
        class="asbu-ticker-viewport relative z-20 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
    >
        <div class="overflow-hidden rounded-2xl border border-white/40 shadow-xl dark:border-white/15">
            <!-- Row 1: Crimson Breaking Band (عاجل) -->
            <div class="relative flex items-center bg-gradient-to-l from-[#881337] via-[#B91C1C] to-[#DC2626] text-white">
                <div class="z-10 flex shrink-0 items-center gap-2 bg-[#7F1D1D] px-3.5 py-2.5 shadow-md sm:px-4">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-white"></span>
                    </span>
                    <span class="rounded-md bg-white px-2 py-0.5 text-xs font-extrabold tracking-wide text-[#B91C1C]">
                        {{ pick({ ar: 'عاجل', en: 'URGENT', fr: 'URGENT' }) }}
                    </span>
                </div>

                <div class="flex-1 overflow-hidden py-2.5" dir="ltr">
                    <div
                        class="asbu-ticker-track-fast items-center"
                        :style="{ animationPlayState: isPaused ? 'paused' : 'running' }"
                    >
                        <div
                            v-for="loop in 2"
                            :key="`brk-loop-${loop}`"
                            class="flex shrink-0 items-center gap-8 pe-8"
                        >
                            <template v-for="(item, idx) in ticker.breaking" :key="`brk-${loop}-${idx}`">
                                <span
                                    :dir="dir"
                                    class="inline-flex items-center gap-2.5 whitespace-nowrap text-xs font-bold tracking-wide text-white sm:text-sm"
                                >
                                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                                    {{ item }}
                                </span>
                            </template>
                        </div>
                    </div>
                </div>

                <button
                    type="button"
                    class="z-10 hidden shrink-0 items-center gap-1 border-s border-white/15 bg-black/20 px-3 py-2.5 text-[11px] font-bold text-white/90 transition hover:bg-black/35 sm:inline-flex"
                    :title="pick({ ar: 'إيقاف / تشغيل الشريط', en: 'Pause / Play ticker', fr: 'Pause / Lecture' })"
                    @click="isPaused = !isPaused"
                >
                    <Play v-if="isPaused" class="h-3.5 w-3.5" />
                    <Pause v-else class="h-3.5 w-3.5" />
                </button>
            </div>

            <!-- Row 2: ASBU Diplomatic Navy Headlines & Metrics Ticker -->
            <div class="relative flex items-center border-t border-white/15 bg-gradient-to-l from-[#0B1626] via-[#1B365D] to-[#24477A] text-white">
                <div class="z-10 hidden shrink-0 items-center gap-2 bg-[#0B1626]/90 px-3.5 py-2.5 text-xs font-extrabold text-asbu-gold sm:flex sm:px-4">
                    <Radio class="h-4 w-4 text-asbu-gold" />
                    <span>{{ pick({ ar: 'نشرة التبادل', en: 'EXCHANGE FEED', fr: 'FIL D’ÉCHANGE' }) }}</span>
                </div>

                <div class="flex-1 overflow-hidden py-2.5" dir="ltr">
                    <div
                        class="asbu-ticker-track items-center"
                        :style="{ animationPlayState: isPaused ? 'paused' : 'running' }"
                    >
                        <div
                            v-for="loop in 2"
                            :key="`hdl-loop-${loop}`"
                            class="flex shrink-0 items-center gap-6 pe-6"
                        >
                            <template v-for="(item, idx) in ticker.headlines" :key="`hdl-${loop}-${idx}`">
                                <span
                                    :dir="dir"
                                    class="inline-flex items-center gap-3 whitespace-nowrap text-xs font-semibold text-slate-100 sm:text-sm"
                                >
                                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white p-0.5 shadow-xs">
                                        <img src="/images/brand/asbu-emblem.png" alt="ASBU" class="h-full w-full object-contain" />
                                    </span>
                                    <span>{{ item }}</span>
                                </span>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
