<script setup lang="ts">
import { computed } from 'vue';
import { LayoutGrid, Table2 } from '@lucide/vue';
import type { Component } from 'vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

export type HeaderAccent = 'navy' | 'gold' | 'emerald' | 'sky' | 'amber' | 'rose' | 'indigo' | 'teal';

const props = withDefaults(
    defineProps<{
        title: string;
        subtitle?: string;
        icon: Component;
        accent?: HeaderAccent;
        badge?: string;
        stats?: Array<{
            label: string;
            value: string | number;
            tone?: 'navy' | 'gold' | 'emerald' | 'amber' | 'rose' | 'sky' | 'teal';
        }>;
        viewMode?: 'cards' | 'table';
    }>(),
    {
        subtitle: '',
        accent: 'navy',
        badge: '',
        stats: () => [],
        viewMode: undefined,
    },
);

const emit = defineEmits<{
    (e: 'update:viewMode', mode: 'cards' | 'table'): void;
}>();

const { adminDict } = useAdminLocale();

const iconGradient = computed(() => {
    switch (props.accent) {
        case 'gold':
            return 'from-amber-500 to-asbu-gold text-slate-950 ring-amber-400/40';
        case 'emerald':
            return 'from-emerald-600 to-teal-500 text-white ring-emerald-400/40';
        case 'sky':
            return 'from-sky-600 to-cyan-500 text-white ring-sky-400/40';
        case 'amber':
            return 'from-amber-600 to-orange-500 text-white ring-amber-400/40';
        case 'rose':
            return 'from-rose-600 to-pink-500 text-white ring-rose-400/40';
        case 'indigo':
            return 'from-indigo-600 to-blue-600 text-white ring-indigo-400/40';
        case 'teal':
            return 'from-teal-600 to-cyan-600 text-white ring-teal-400/40';
        default:
            return 'from-asbu-primary to-asbu-secondary text-white ring-asbu-gold/45';
    }
});

function statClasses(tone?: string): string {
    switch (tone) {
        case 'gold':
            return 'border-amber-200 bg-amber-50/90 text-amber-800 dark:border-amber-800/60 dark:bg-amber-950/50 dark:text-amber-300';
        case 'emerald':
            return 'border-emerald-200 bg-emerald-50/90 text-emerald-800 dark:border-emerald-800/60 dark:bg-emerald-950/50 dark:text-emerald-300';
        case 'amber':
            return 'border-orange-200 bg-orange-50/90 text-orange-800 dark:border-orange-800/60 dark:bg-orange-950/50 dark:text-orange-300';
        case 'rose':
            return 'border-rose-200 bg-rose-50/90 text-rose-800 dark:border-rose-800/60 dark:bg-rose-950/50 dark:text-rose-300';
        case 'sky':
            return 'border-sky-200 bg-sky-50/90 text-sky-800 dark:border-sky-800/60 dark:bg-sky-950/50 dark:text-sky-300';
        case 'teal':
            return 'border-teal-200 bg-teal-50/90 text-teal-800 dark:border-teal-800/60 dark:bg-teal-950/50 dark:text-teal-300';
        default:
            return 'border-slate-200 bg-slate-100/80 text-asbu-primary dark:border-slate-700 dark:bg-slate-800/80 dark:text-sky-300';
    }
}
</script>

<template>
    <section
        class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-md shadow-slate-900/5 backdrop-blur-xl sm:p-6 dark:border-slate-800 dark:bg-[#0E1A2E]/95"
    >
        <!-- Decorative Top Gradient Hairline -->
        <div
            aria-hidden="true"
            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-asbu-primary via-asbu-gold to-cyan-500"
        ></div>

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-start gap-3.5 sm:items-center">
                <div
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br shadow-md ring-2 sm:h-14 sm:w-14"
                    :class="iconGradient"
                >
                    <component :is="icon" class="h-6 w-6 sm:h-7 sm:w-7" />
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-lg font-extrabold tracking-tight text-asbu-primary sm:text-xl dark:text-white">
                            {{ title }}
                        </h1>
                        <span
                            v-if="badge"
                            class="inline-flex items-center rounded-full border border-asbu-gold/40 bg-asbu-gold/15 px-2.5 py-0.5 text-[11px] font-extrabold text-amber-800 dark:text-amber-300"
                        >
                            {{ badge }}
                        </span>
                    </div>
                    <p v-if="subtitle" class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                        {{ subtitle }}
                    </p>

                    <div v-if="stats && stats.length > 0" class="mt-3 flex flex-wrap gap-2">
                        <span
                            v-for="(st, idx) in stats"
                            :key="idx"
                            class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-1 text-[11px] font-bold"
                            :class="statClasses(st.tone)"
                        >
                            <span class="opacity-80">{{ st.label }}:</span>
                            <span class="font-extrabold">{{ st.value }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 lg:justify-end">
                <!-- Cards / Table View Toggle -->
                <div
                    v-if="viewMode"
                    class="inline-flex items-center gap-1 rounded-2xl border border-slate-200 bg-slate-100/90 p-1 dark:border-slate-700 dark:bg-slate-900"
                >
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-extrabold transition"
                        :class="
                            viewMode === 'cards'
                                ? 'bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white shadow-xs'
                                : 'text-slate-600 hover:text-asbu-primary dark:text-slate-300 dark:hover:text-white'
                        "
                        @click="emit('update:viewMode', 'cards')"
                    >
                        <LayoutGrid class="h-3.5 w-3.5" />
                        <span>{{ adminDict.ui.cardsView }}</span>
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-extrabold transition"
                        :class="
                            viewMode === 'table'
                                ? 'bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white shadow-xs'
                                : 'text-slate-600 hover:text-asbu-primary dark:text-slate-300 dark:hover:text-white'
                        "
                        @click="emit('update:viewMode', 'table')"
                    >
                        <Table2 class="h-3.5 w-3.5" />
                        <span>{{ adminDict.ui.tableView }}</span>
                    </button>
                </div>

                <slot name="actions" />
            </div>
        </div>
    </section>
</template>
