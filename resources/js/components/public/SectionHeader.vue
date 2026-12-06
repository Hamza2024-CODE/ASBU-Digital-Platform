<script setup lang="ts">
import { ref } from 'vue';

defineProps<{
    eyebrow?: string;
    title: string;
    description?: string;
}>();

const cardRef = ref<HTMLElement | null>(null);
const pointerX = ref(240);
const pointerY = ref(48);
const isHovered = ref(false);

function onMouseMove(event: MouseEvent): void {
    const el = cardRef.value;
    if (!el) return;
    const rect = el.getBoundingClientRect();
    pointerX.value = event.clientX - rect.left;
    pointerY.value = event.clientY - rect.top;
}
</script>

<template>
    <header
        ref="cardRef"
        class="group relative mb-8 overflow-hidden rounded-2xl border border-[#1B365D]/14 bg-white px-5 py-5 shadow-sm shadow-[#1B365D]/[0.05] transition-all duration-300 hover:-translate-y-0.5 hover:border-[#C4A462]/75 hover:shadow-xl sm:px-7 sm:py-6 dark:border-slate-800 dark:bg-[#0D1A2E]"
        @mouseenter="isHovered = true"
        @mouseleave="isHovered = false"
        @mousemove="onMouseMove"
    >
        <!-- Sliding Top Brand Gradient Accent Bar -->
        <div
            aria-hidden="true"
            class="absolute inset-x-0 top-0 h-[3px] origin-start scale-x-[0.28] bg-gradient-to-r from-[#1B365D] via-[#0E7490] to-[#C4A462] transition-transform duration-500 group-hover:scale-x-100"
        ></div>

        <!-- Mouse-Tracking Subtle Navy & Gold Surface Sheen -->
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 transition-opacity duration-300"
            :class="isHovered ? 'opacity-100' : 'opacity-0'"
            :style="{
                background: `radial-gradient(380px circle at ${pointerX}px ${pointerY}px, rgba(27, 54, 93, 0.065), rgba(196, 164, 98, 0.11) 42%, transparent 74%)`,
            }"
        ></div>

        <!-- Subtle Gradient Wash on Card Hover -->
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 bg-gradient-to-l from-[#1B365D]/[0.025] via-transparent to-[#C4A462]/[0.055] opacity-0 transition-opacity duration-300 group-hover:opacity-100 dark:from-sky-500/[0.04] dark:to-amber-500/[0.06]"
        ></div>

        <div class="relative z-10 flex flex-col gap-4 ps-4 md:flex-row md:items-center md:justify-between">
            <!-- Vertical Animated Accent Stripe -->
            <div
                aria-hidden="true"
                class="absolute inset-y-0.5 start-0 w-1 rounded-full bg-gradient-to-b from-[#1B365D] via-[#0E7490] to-[#C4A462] transition-all duration-300 group-hover:w-1.5"
            ></div>

            <div class="max-w-3xl">
                <div
                    v-if="eyebrow"
                    class="mb-2 inline-flex items-center gap-2 rounded-lg border border-[#1B365D]/15 bg-[#1B365D]/[0.06] px-3 py-1 text-[11px] font-extrabold uppercase tracking-[0.08em] text-[#1B365D] transition-all duration-300 group-hover:border-[#1B365D] group-hover:bg-[#1B365D] group-hover:text-white dark:border-asbu-gold/30 dark:bg-asbu-gold/10 dark:text-asbu-gold dark:group-hover:bg-asbu-gold dark:group-hover:text-[#0B1626]"
                >
                    <span
                        aria-hidden="true"
                        class="h-1.5 w-1.5 rotate-45 bg-asbu-gold transition-transform duration-300 group-hover:rotate-90"
                    ></span>
                    <span>{{ eyebrow }}</span>
                </div>

                <h2 class="text-2xl font-extrabold tracking-tight text-[#11243E] transition-colors duration-300 group-hover:text-[#1B365D] sm:text-3xl dark:text-white dark:group-hover:text-asbu-gold">
                    {{ title }}
                </h2>

                <div
                    aria-hidden="true"
                    class="mt-2.5 h-[3px] w-14 rounded-full bg-gradient-to-r from-[#C4A462] via-[#1B365D] to-[#0E7490] transition-all duration-500 group-hover:w-28"
                ></div>

                <p
                    v-if="description"
                    class="mt-2.5 max-w-2xl text-sm leading-relaxed text-slate-600 dark:text-slate-300"
                >
                    {{ description }}
                </p>
            </div>

            <div
                v-if="$slots.actions"
                class="inline-flex shrink-0 items-center self-start rounded-xl border border-[#1B365D]/15 bg-[#F4F7FC] px-4 py-2.5 text-xs font-extrabold text-[#1B365D] shadow-2xs transition-all duration-300 group-hover:border-[#1B365D] group-hover:bg-gradient-to-r group-hover:from-[#1B365D] group-hover:to-[#2B4C7E] group-hover:text-white group-hover:shadow-md md:self-center dark:border-slate-700 dark:bg-slate-800/80 dark:text-asbu-gold dark:group-hover:border-asbu-gold"
            >
                <slot name="actions" />
            </div>
        </div>
    </header>
</template>
