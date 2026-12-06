<script setup lang="ts">
import { computed, ref } from 'vue';
import { Globe2, MapPin, Building2 } from '@lucide/vue';
import { useLocale } from '@/composables/useLocale';
import type { CooperationNode } from '@/types/portal';

const props = defineProps<{
    nodes: CooperationNode[];
}>();

const { dict } = useLocale();
const regionFilter = ref<'all' | 'arab' | 'international'>('all');
const selectedId = ref<string>(props.nodes[0]?.id ?? '');

const filteredNodes = computed(() => {
    if (regionFilter.value === 'all') {
        return props.nodes;
    }
    return props.nodes.filter((n) => n.region === regionFilter.value);
});

const activeNode = computed(
    () => filteredNodes.value.find((n) => n.id === selectedId.value) ?? filteredNodes.value[0] ?? null,
);
</script>

<template>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-asbu-surface-dark">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <Globe2 class="h-5 w-5 text-asbu-primary dark:text-sky-400" />
                <span class="text-sm font-semibold text-slate-900 dark:text-white">
                    {{ dict.allRegions }}
                </span>
            </div>
            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                    :class="
                        regionFilter === 'all'
                            ? 'bg-asbu-primary text-white'
                            : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'
                    "
                    @click="regionFilter = 'all'"
                >
                    {{ dict.allRegions }}
                </button>
                <button
                    type="button"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                    :class="
                        regionFilter === 'arab'
                            ? 'bg-asbu-primary text-white'
                            : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'
                    "
                    @click="regionFilter = 'arab'"
                >
                    {{ dict.arabRegion }}
                </button>
                <button
                    type="button"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                    :class="
                        regionFilter === 'international'
                            ? 'bg-asbu-primary text-white'
                            : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'
                    "
                    @click="regionFilter = 'international'"
                >
                    {{ dict.internationalRegion }}
                </button>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <div class="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-950 p-4 lg:col-span-7">
                <svg viewBox="0 0 100 72" class="h-64 w-full sm:h-80" role="img" aria-label="ASBU Cooperation Network Map">
                    <defs>
                        <radialGradient id="hubGlow" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.35" />
                            <stop offset="100%" stop-color="#0B1220" stop-opacity="0" />
                        </radialGradient>
                    </defs>

                    <rect width="100" height="72" fill="#0B1220" rx="4" />

                    <!-- Subtle world grid lines -->
                    <g stroke="#1E293B" stroke-width="0.25">
                        <line x1="0" y1="18" x2="100" y2="18" />
                        <line x1="0" y1="36" x2="100" y2="36" />
                        <line x1="0" y1="54" x2="100" y2="54" />
                        <line x1="25" y1="0" x2="25" y2="72" />
                        <line x1="50" y1="0" x2="50" y2="72" />
                        <line x1="75" y1="0" x2="75" y2="72" />
                    </g>

                    <!-- Stylized continental landmasses for regional context -->
                    <g fill="#162238" stroke="#284066" stroke-width="0.3">
                        <path d="M40,18 L58,14 L64,26 L56,34 L43,34 L38,26 Z" />
                        <path d="M36,37 L58,37 L63,46 L56,64 L44,64 L39,50 Z" />
                        <path d="M58,36 L74,34 L86,44 L80,58 L64,53 Z" />
                        <path d="M12,20 L30,18 L32,36 L16,38 Z" />
                    </g>

                    <circle cx="48" cy="44" r="14" fill="url(#hubGlow)" />

                    <!-- Connection arcs from Algiers Hub -->
                    <g stroke="#38BDF8" stroke-opacity="0.45" stroke-width="0.45" fill="none" stroke-dasharray="1.2 1.2">
                        <path
                            v-for="node in filteredNodes.filter((n) => !n.isHeadquarters)"
                            :key="`arc-${node.id}`"
                            :d="`M 48 44 Q ${(48 + node.x) / 2} ${Math.min(44, node.y) - 8} ${node.x} ${node.y}`"
                        />
                    </g>

                    <!-- Interactive Network Nodes -->
                    <g v-for="node in filteredNodes" :key="node.id" class="cursor-pointer" @click="selectedId = node.id">
                        <circle
                            v-if="activeNode?.id === node.id"
                            :cx="node.x"
                            :cy="node.y"
                            r="3.8"
                            fill="none"
                            stroke="#B89B62"
                            stroke-width="0.6"
                        />
                        <circle
                            :cx="node.x"
                            :cy="node.y"
                            :r="node.isHeadquarters ? 2.4 : 1.9"
                            :fill="node.isHeadquarters ? '#B89B62' : node.region === 'arab' ? '#38BDF8' : '#2877A8'"
                            stroke="#FFFFFF"
                            stroke-width="0.4"
                        />
                    </g>
                </svg>

                <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-slate-300">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-asbu-gold"></span>
                        ASBU Center HQ (Algiers)
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-sky-400"></span>
                        {{ dict.arabRegion }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-asbu-secondary"></span>
                        {{ dict.internationalRegion }}
                    </span>
                </div>
            </div>

            <div class="flex flex-col gap-3 lg:col-span-5">
                <div v-if="activeNode" class="rounded-xl border border-asbu-primary/20 bg-asbu-bg p-4 dark:border-sky-400/20 dark:bg-slate-900">
                    <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-asbu-secondary dark:text-sky-400">
                        <MapPin class="h-4 w-4" />
                        <span>{{ activeNode.role }}</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">
                        {{ activeNode.name }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                        {{ activeNode.details }}
                    </p>
                </div>

                <div class="grid max-h-56 gap-2 overflow-y-auto pe-1">
                    <button
                        v-for="node in filteredNodes"
                        :key="node.id"
                        type="button"
                        class="flex items-start gap-2.5 rounded-lg border p-3 text-start transition"
                        :class="
                            activeNode?.id === node.id
                                ? 'border-asbu-primary bg-asbu-primary/5 dark:border-sky-400 dark:bg-sky-950/40'
                                : 'border-slate-200 hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800/50'
                        "
                        @click="selectedId = node.id"
                    >
                        <Building2 class="mt-0.5 h-4 w-4 shrink-0 text-asbu-primary dark:text-sky-400" />
                        <div>
                            <div class="text-xs font-semibold text-slate-900 dark:text-white">{{ node.name }}</div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ node.role }}</div>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
