<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { ShieldCheck, X, ChevronLeft, ChevronRight, Image as ImageIcon } from '@lucide/vue';
import { useLocale } from '@/composables/useLocale';
import type { GalleryItem } from '@/types/portal';

const props = defineProps<{
    items: GalleryItem[];
}>();

const { dict } = useLocale();
const activeIndex = ref<number | null>(null);

const activeItem = computed(() => (activeIndex.value !== null ? props.items[activeIndex.value] ?? null : null));

function closeModal(): void {
    activeIndex.value = null;
}

function nextItem(): void {
    if (activeIndex.value === null) return;
    activeIndex.value = (activeIndex.value + 1) % props.items.length;
}

function prevItem(): void {
    if (activeIndex.value === null) return;
    activeIndex.value = (activeIndex.value - 1 + props.items.length) % props.items.length;
}

function onKeydown(e: KeyboardEvent): void {
    if (activeIndex.value === null) return;
    if (e.key === 'Escape') closeModal();
    if (e.key === 'ArrowRight') nextItem();
    if (e.key === 'ArrowLeft') prevItem();
}

onMounted(() => window.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => window.removeEventListener('keydown', onKeydown));
</script>

<template>
    <div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <button
                v-for="(item, idx) in items"
                :key="item.id"
                v-reveal="{ delay: idx * 90 }"
                type="button"
                class="group overflow-hidden rounded-2xl border border-slate-200 bg-white text-start shadow-xs transition duration-300 hover:-translate-y-1 hover:border-asbu-secondary hover:shadow-lg dark:border-slate-800 dark:bg-asbu-surface-dark"
                @click="activeIndex = idx"
            >
                <div class="relative h-48 overflow-hidden bg-slate-900">
                    <img :src="item.src" :alt="item.title" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                </div>
                <div class="p-4">
                    <div class="mb-2 flex items-center justify-between gap-2 text-xs">
                        <span class="inline-flex items-center gap-1 font-medium text-slate-500 dark:text-slate-400">
                            <ImageIcon class="h-3.5 w-3.5" />
                            {{ item.category }}
                        </span>
                        <span class="inline-flex items-center gap-1 text-emerald-700 dark:text-emerald-400">
                            <ShieldCheck class="h-3.5 w-3.5" />
                            {{ dict.rightsClearedBadge }}
                        </span>
                    </div>
                    <h3 class="text-sm font-bold leading-snug text-slate-900 dark:text-white">{{ item.title }}</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ item.caption }}</p>
                </div>
            </button>
        </div>

        <div
            v-if="activeItem"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/90 p-4 backdrop-blur-sm"
            role="dialog"
            aria-modal="true"
            @click.self="closeModal"
        >
            <div class="relative w-full max-w-4xl overflow-hidden rounded-2xl bg-white p-5 shadow-2xl dark:bg-asbu-surface-dark">
                <button
                    type="button"
                    class="absolute end-4 top-4 z-10 rounded-full bg-black/60 p-2 text-white hover:bg-black"
                    aria-label="Close"
                    @click="closeModal"
                >
                    <X class="h-5 w-5" />
                </button>

                <div class="overflow-hidden rounded-xl bg-slate-950">
                    <img :src="activeItem.src" :alt="activeItem.title" class="max-h-[70vh] w-full object-contain" />
                </div>

                <div class="mt-4 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ activeItem.title }}</h3>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ activeItem.caption }}</p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <button
                            type="button"
                            class="rounded-lg border border-slate-200 p-2 hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800"
                            aria-label="Previous"
                            @click="prevItem"
                        >
                            <ChevronLeft class="h-5 w-5" />
                        </button>
                        <button
                            type="button"
                            class="rounded-lg border border-slate-200 p-2 hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800"
                            aria-label="Next"
                            @click="nextItem"
                        >
                            <ChevronRight class="h-5 w-5" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
