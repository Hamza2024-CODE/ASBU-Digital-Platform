<script setup lang="ts">
import { ref } from 'vue';

defineProps<{
    eyebrow?: string;
    title: string;
    description?: string;
}>();

const containerRef = ref<HTMLElement | null>(null);
const pointerX = ref(240);
const pointerY = ref(48);
const isHovered = ref(false);

function onMouseMove(event: MouseEvent): void {
    const el = containerRef.value;
    if (!el) return;
    const rect = el.getBoundingClientRect();
    pointerX.value = event.clientX - rect.left;
    pointerY.value = event.clientY - rect.top;
}
</script>

<template>
    <div
        ref="containerRef"
        class="group relative mb-8 overflow-hidden rounded-2xl border border-white/80 bg-gradient-to-l from-white/90 via-[#EEF6FF]/85 to-[#FEF8E8]/85 p-5 shadow-md backdrop-blur-xl transition-all duration-500 hover:-translate-y-0.5 hover:border-asbu-gold/70 hover:shadow-xl sm:p-7 dark:border-white/15 dark:from-[#0E1C33]/90 dark:via-[#14294A]/85 dark:to-[#0F323E]/85"
        @mouseenter="isHovered = true"
        @mouseleave="isHovered = false"
        @mousemove="onMouseMove"
    >
        <!-- Animated Shimmer Accent Strip Along Top Edge -->
        <div
            class="asbu-hero-bar-sheen pointer-events-none absolute inset-x-0 top-0 h-1 opacity-90"
            aria-hidden="true"
        ></div>

        <!-- Ambient Floating Color Orbs (Always Gently Moving) -->
        <div
            class="asbu-orb-float pointer-events-none absolute -top-12 end-8 h-36 w-36 rounded-full bg-sky-400/20 blur-2xl transition-opacity duration-500 dark:bg-sky-500/20"
            aria-hidden="true"
        ></div>
        <div
            class="asbu-orb-float pointer-events-none absolute -bottom-12 start-12 h-32 w-32 rounded-full bg-asbu-gold/25 blur-2xl transition-opacity duration-500"
            style="animation-delay: -3.2s"
            aria-hidden="true"
        ></div>

        <!-- Interactive Pointer-Tracking Multi-Color Aurora Spotlight -->
        <div
            class="pointer-events-none absolute inset-0 transition-opacity duration-300"
            :class="isHovered ? 'opacity-100' : 'opacity-0'"
            :style="{
                background: `radial-gradient(420px circle at ${pointerX}px ${pointerY}px, rgba(14, 165, 233, 0.24), rgba(196, 164, 98, 0.20), rgba(13, 148, 136, 0.12), transparent 72%)`,
            }"
            aria-hidden="true"
        ></div>

        <!-- Start Vertical Accent Glow Bar -->
        <div
            class="pointer-events-none absolute inset-y-4 start-0 w-1 rounded-e-full bg-gradient-to-b from-asbu-gold via-[#0EA5E9] to-[#1B365D] opacity-85 transition-all duration-300 group-hover:inset-y-2 group-hover:w-1.5"
            aria-hidden="true"
        ></div>

        <div class="relative z-10 flex flex-col gap-4 ps-3 md:flex-row md:items-center md:justify-between">
            <div class="max-w-3xl">
                <div
                    v-if="eyebrow"
                    class="mb-2.5 inline-flex items-center gap-2 rounded-full border border-asbu-primary/15 bg-white/80 px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-asbu-primary shadow-2xs transition group-hover:border-asbu-gold/60 dark:border-white/15 dark:bg-white/10 dark:text-amber-200"
                >
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-asbu-gold opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-asbu-gold"></span>
                    </span>
                    <span>{{ eyebrow }}</span>
                </div>

                <h2 class="bg-gradient-to-l from-[#0B1626] via-[#1B365D] to-[#0F4C5C] bg-clip-text text-2xl font-extrabold tracking-tight text-transparent transition-all duration-300 sm:text-3xl dark:from-white dark:via-sky-100 dark:to-asbu-gold">
                    {{ title }}
                </h2>

                <div
                    class="mt-2.5 h-0.5 w-14 rounded-full bg-gradient-to-r from-asbu-gold to-sky-500 transition-all duration-500 group-hover:w-28"
                    aria-hidden="true"
                ></div>

                <p v-if="description" class="mt-2.5 text-sm leading-relaxed text-slate-700 sm:text-base dark:text-slate-200/90">
                    {{ description }}
                </p>
            </div>

            <div
                v-if="$slots.actions"
                class="shrink-0 rounded-full border border-asbu-primary/15 bg-white/85 px-4 py-2 shadow-xs backdrop-blur transition-all duration-300 group-hover:border-asbu-gold/70 group-hover:bg-white group-hover:shadow-md dark:border-white/15 dark:bg-white/10 dark:group-hover:bg-white/20"
            >
                <slot name="actions" />
            </div>
        </div>
    </div>
</template>
