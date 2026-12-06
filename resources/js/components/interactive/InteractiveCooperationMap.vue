<script setup lang="ts">
import { computed, ref } from 'vue';
import { Globe2, MapPin, Building2, Radio, Sparkles } from '@lucide/vue';
import { useLocale } from '@/composables/useLocale';
import type { CooperationNode } from '@/types/portal';

const props = defineProps<{
    nodes: CooperationNode[];
}>();

const { dict, pick } = useLocale();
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

function getNodeVisual(node: CooperationNode): { logo?: string; photo: string; badgeClass: string; borderClass: string } {
    const id = node.id.toLowerCase();
    if (id.includes('algiers') || node.isHeadquarters) {
        return {
            logo: '/images/brand/asbu-emblem.png',
            photo: '/images/official/asbu-center-hq.webp',
            badgeClass: 'bg-asbu-gold text-[#0B1626]',
            borderClass: 'from-asbu-gold via-amber-400 to-sky-400',
        };
    }
    if (id.includes('tunis')) {
        return {
            logo: '/images/brand/asbu-emblem.png',
            photo: '/images/official/asbu-union-hq.webp',
            badgeClass: 'bg-sky-500 text-white',
            borderClass: 'from-sky-400 via-[#395789] to-[#1B365D]',
        };
    }
    if (id.includes('ebu')) {
        return {
            logo: '/images/partners/ebu.png',
            photo: '/images/editorial/cooperation-summit.webp',
            badgeClass: 'bg-indigo-600 text-white',
            borderClass: 'from-indigo-500 via-sky-500 to-cyan-400',
        };
    }
    if (id.includes('abu')) {
        return {
            logo: '/images/partners/abu.png',
            photo: '/images/editorial/cooperation-summit.webp',
            badgeClass: 'bg-teal-600 text-white',
            borderClass: 'from-teal-500 via-emerald-400 to-sky-500',
        };
    }
    if (id.includes('aub')) {
        return {
            logo: '/images/partners/aub.png',
            photo: '/images/editorial/cooperation-summit.webp',
            badgeClass: 'bg-emerald-600 text-white',
            borderClass: 'from-emerald-500 via-teal-400 to-asbu-gold',
        };
    }

    return {
        logo: '/images/brand/asbu-emblem.png',
        photo: '/images/editorial/tech-menos-cloud.webp',
        badgeClass: node.region === 'arab' ? 'bg-asbu-primary text-white' : 'bg-teal-600 text-white',
        borderClass: node.region === 'arab' ? 'from-[#1B365D] via-sky-500 to-asbu-gold' : 'from-teal-500 via-indigo-500 to-sky-400',
    };
}
</script>

<template>
    <div class="asbu-glass relative overflow-hidden rounded-3xl p-5 sm:p-7">
        <!-- Subtle Animated Background Glows -->
        <div class="asbu-orb-float pointer-events-none -top-16 end-10 h-44 w-44 rounded-full bg-sky-400/15 blur-3xl absolute" aria-hidden="true"></div>
        <div class="asbu-orb-float pointer-events-none -bottom-16 start-10 h-44 w-44 rounded-full bg-asbu-gold/15 blur-3xl absolute" style="animation-delay: -3.5s" aria-hidden="true"></div>

        <!-- Header & Region Filters -->
        <div class="relative z-10 mb-6 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/70 pb-4 dark:border-white/10">
            <div class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#1B365D] to-[#0F4C5C] text-asbu-gold shadow-xs">
                    <Globe2 class="h-5 w-5" />
                </div>
                <div>
                    <span class="block text-sm font-extrabold text-slate-900 dark:text-white">
                        {{ dict.allRegions }}
                    </span>
                    <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                        {{ filteredNodes.length }} {{ pick({ ar: 'محطة وشريك نشط', en: 'Active Nodes & Unions', fr: 'Nœuds & Unions actives' }) }}
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    class="rounded-full px-4 py-1.5 text-xs font-bold transition"
                    :class="
                        regionFilter === 'all'
                            ? 'bg-gradient-to-r from-[#1B365D] to-[#0F4C5C] text-white shadow-md'
                            : 'border border-slate-200 bg-white/75 text-slate-700 hover:border-asbu-gold/60 dark:border-white/15 dark:bg-white/10 dark:text-slate-200'
                    "
                    @click="regionFilter = 'all'"
                >
                    {{ dict.allRegions }}
                </button>
                <button
                    type="button"
                    class="rounded-full px-4 py-1.5 text-xs font-bold transition"
                    :class="
                        regionFilter === 'arab'
                            ? 'bg-gradient-to-r from-[#1B365D] to-[#395789] text-white shadow-md'
                            : 'border border-slate-200 bg-white/75 text-slate-700 hover:border-asbu-gold/60 dark:border-white/15 dark:bg-white/10 dark:text-slate-200'
                    "
                    @click="regionFilter = 'arab'"
                >
                    {{ dict.arabRegion }}
                </button>
                <button
                    type="button"
                    class="rounded-full px-4 py-1.5 text-xs font-bold transition"
                    :class="
                        regionFilter === 'international'
                            ? 'bg-gradient-to-r from-[#0F4C5C] to-[#0D9488] text-white shadow-md'
                            : 'border border-slate-200 bg-white/75 text-slate-700 hover:border-asbu-gold/60 dark:border-white/15 dark:bg-white/10 dark:text-slate-200'
                    "
                    @click="regionFilter = 'international'"
                >
                    {{ dict.internationalRegion }}
                </button>
            </div>
        </div>

        <div class="relative z-10 grid gap-6 lg:grid-cols-12">
            <!-- Left/Start Interactive Node Cards Grid (Replaces SVG Polygons) -->
            <div class="grid gap-3.5 sm:grid-cols-2 lg:col-span-7">
                <button
                    v-for="node in filteredNodes"
                    :key="node.id"
                    type="button"
                    class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border p-4 text-start transition-all duration-300"
                    :class="
                        activeNode?.id === node.id
                            ? '-translate-y-0.5 border-asbu-gold bg-gradient-to-br from-white via-[#F0F7FF] to-[#FEF9EC] shadow-lg ring-2 ring-asbu-gold/30 dark:from-[#132440] dark:via-[#162B4D] dark:to-[#0F2F3B]'
                            : 'border-slate-200/80 bg-white/75 hover:-translate-y-1 hover:border-asbu-gold/60 hover:bg-white hover:shadow-md dark:border-white/10 dark:bg-slate-900/60 dark:hover:bg-slate-900'
                    "
                    @click="selectedId = node.id"
                >
                    <div
                        class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r transition-opacity"
                        :class="[getNodeVisual(node).borderClass, activeNode?.id === node.id ? 'opacity-100' : 'opacity-40 group-hover:opacity-90']"
                        aria-hidden="true"
                    ></div>

                    <div>
                        <div class="mb-3 flex items-center justify-between gap-2">
                            <div class="flex h-10 items-center rounded-xl bg-white px-2.5 py-1 shadow-xs ring-1 ring-slate-200/70">
                                <img
                                    v-if="getNodeVisual(node).logo"
                                    :src="getNodeVisual(node).logo"
                                    :alt="node.name"
                                    class="max-h-7 w-auto max-w-[92px] object-contain"
                                />
                                <Building2 v-else class="h-5 w-5 text-asbu-primary" />
                            </div>

                            <span
                                class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold"
                                :class="getNodeVisual(node).badgeClass"
                            >
                                <span v-if="activeNode?.id === node.id" class="h-1.5 w-1.5 animate-ping rounded-full bg-current opacity-75"></span>
                                {{
                                    node.isHeadquarters
                                        ? pick({ ar: 'المقر الرئيسي', en: 'HQ', fr: 'Siège' })
                                        : node.region === 'arab'
                                          ? pick({ ar: 'عربي', en: 'Arab', fr: 'Arabe' })
                                          : pick({ ar: 'دولي', en: 'Global', fr: 'Mondial' })
                                }}
                            </span>
                        </div>

                        <div class="text-sm font-extrabold leading-snug text-slate-900 dark:text-white">
                            {{ node.name }}
                        </div>
                        <div class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-300">
                            {{ node.role }}
                        </div>
                    </div>

                    <div class="mt-3 flex items-center gap-1.5 text-[11px] font-bold text-asbu-secondary dark:text-asbu-gold">
                        <Radio class="h-3.5 w-3.5" />
                        <span>{{ pick({ ar: 'ربط نشط · MENOS / Cloud', en: 'Active Link · MENOS / Cloud', fr: 'Liaison active · MENOS / Cloud' }) }}</span>
                    </div>
                </button>
            </div>

            <!-- Right/End Photographic Spotlight Details Card -->
            <div class="lg:col-span-5">
                <Transition name="asbu-phrase" mode="out-in">
                    <div
                        v-if="activeNode"
                        :key="activeNode.id"
                        class="relative flex h-full flex-col justify-between overflow-hidden rounded-2xl border border-white/25 bg-[#0B1626] text-white shadow-xl"
                    >
                        <img
                            :src="getNodeVisual(activeNode).photo"
                            :alt="activeNode.name"
                            class="absolute inset-0 h-full w-full object-cover opacity-35 transition-transform duration-700"
                        />
                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#07111E] via-[#0B1626]/80 to-[#0F4C5C]/55"
                            aria-hidden="true"
                        ></div>

                        <div class="relative z-10 p-6 sm:p-7">
                            <div class="mb-4 flex items-center justify-between gap-3">
                                <div class="flex h-12 items-center rounded-xl bg-white/95 px-3 py-1.5 shadow-md">
                                    <img
                                        v-if="getNodeVisual(activeNode).logo"
                                        :src="getNodeVisual(activeNode).logo"
                                        :alt="activeNode.name"
                                        class="max-h-9 w-auto max-w-[120px] object-contain"
                                    />
                                    <Building2 v-else class="h-6 w-6 text-asbu-primary" />
                                </div>
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-asbu-gold/50 bg-asbu-gold/15 px-3 py-1 text-xs font-bold text-amber-200 backdrop-blur-md">
                                    <Sparkles class="h-3.5 w-3.5 text-asbu-gold" />
                                    <span>{{ activeNode.region === 'arab' ? dict.arabRegion : dict.internationalRegion }}</span>
                                </span>
                            </div>

                            <div class="flex items-center gap-1.5 text-xs font-bold text-sky-300">
                                <MapPin class="h-4 w-4 text-asbu-gold" />
                                <span>{{ activeNode.role }}</span>
                            </div>

                            <h3 class="mt-2 text-xl font-extrabold leading-snug text-white">
                                {{ activeNode.name }}
                            </h3>

                            <div class="asbu-hero-bar-sheen my-3.5 h-1 w-20 rounded-full" aria-hidden="true"></div>

                            <p class="text-sm leading-relaxed text-slate-100/95">
                                {{ activeNode.details }}
                            </p>
                        </div>

                        <div class="relative z-10 border-t border-white/15 bg-black/30 px-6 py-3.5 backdrop-blur-md">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-200">
                                <span class="inline-flex items-center gap-2 font-bold text-emerald-300">
                                    <span class="relative flex h-2 w-2">
                                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                                    </span>
                                    MENOS · ASBU Cloud · DTV 24/7
                                </span>
                                <span class="text-[11px] text-slate-300">
                                    {{ pick({ ar: 'اضغط على أي بطاقة للاستعراض', en: 'Select any card to inspect', fr: 'Sélectionnez une carte' }) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </Transition>
            </div>
        </div>
    </div>
</template>
