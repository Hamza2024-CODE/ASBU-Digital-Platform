<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        title: string;
        description?: string;
        image?: string;
        accent?: 'navy' | 'teal' | 'gold' | 'emerald' | 'crimson';
    }>(),
    {
        description: '',
        image: '/images/editorial/hero-broadcast-hub.webp',
        accent: 'navy',
    },
);

const gradientClass = computed(() => {
    switch (props.accent) {
        case 'teal':
            return 'from-[#07111E]/90 via-[#0F4C5C]/70 to-[#0B1626]/45';
        case 'gold':
            return 'from-[#0B1626]/92 via-[#1B365D]/70 to-[#92400E]/45';
        case 'emerald':
            return 'from-[#07111E]/90 via-[#064E3B]/65 to-[#1B365D]/50';
        case 'crimson':
            return 'from-[#07111E]/92 via-[#7F1D1D]/55 to-[#1B365D]/60';
        default:
            return 'from-[#07111E]/90 via-[#1B365D]/70 to-[#0F4C5C]/45';
    }
});
</script>

<template>
    <section class="relative overflow-hidden bg-[#07111E] text-white">
        <img
            :src="image"
            :alt="title"
            class="absolute inset-0 h-full w-full object-cover object-center opacity-50 transition-transform duration-1000"
        />

        <div
            class="pointer-events-none absolute inset-0 rtl:bg-gradient-to-l ltr:bg-gradient-to-r"
            :class="gradientClass"
            aria-hidden="true"
        ></div>

        <!-- Subtle Animated Ambient Glow Orbs -->
        <div
            class="pointer-events-none absolute -top-16 end-12 h-56 w-56 rounded-full bg-asbu-gold/20 blur-3xl animate-pulse"
            aria-hidden="true"
        ></div>
        <div
            class="pointer-events-none absolute bottom-6 start-10 h-44 w-44 rounded-full bg-sky-400/15 blur-3xl"
            aria-hidden="true"
        ></div>

        <div class="relative z-10 mx-auto w-full px-4 pb-20 pt-12 sm:px-6 sm:pb-24 sm:pt-16 lg:px-10 xl:px-14">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-4xl text-start">
                    <div v-if="$slots.badge" class="asbu-hero-animate mb-3 inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-3.5 py-1 text-xs font-bold text-amber-200 backdrop-blur-md">
                        <slot name="badge" />
                    </div>

                    <h1
                        class="asbu-hero-animate text-2xl font-extrabold leading-tight tracking-tight text-white drop-shadow sm:text-4xl lg:text-[42px]"
                        style="animation-delay: 60ms"
                    >
                        {{ title }}
                    </h1>

                    <div
                        class="asbu-hero-animate asbu-hero-bar-sheen mt-3.5 h-1.5 w-24 rounded-full"
                        style="animation-delay: 130ms"
                        aria-hidden="true"
                    ></div>

                    <p
                        v-if="description"
                        class="asbu-hero-animate mt-4 max-w-2xl text-sm leading-relaxed text-slate-100/95 sm:text-base"
                        style="animation-delay: 200ms"
                    >
                        {{ description }}
                    </p>

                    <div v-if="$slots.default" class="asbu-hero-animate mt-6" style="animation-delay: 260ms">
                        <slot />
                    </div>
                </div>

                <div v-if="$slots.actions" class="asbu-hero-animate shrink-0" style="animation-delay: 240ms">
                    <slot name="actions" />
                </div>
            </div>
        </div>

        <!-- Seamless Organic Wave Transition to Canvas -->
        <div class="pointer-events-none absolute inset-x-0 -bottom-px z-10 w-full overflow-hidden leading-none">
            <svg viewBox="0 0 1440 100" preserveAspectRatio="none" class="h-10 w-full sm:h-14" aria-hidden="true">
                <path
                    d="M0,48 C240,92 480,10 740,52 C1000,94 1240,18 1440,52"
                    fill="none"
                    stroke="rgba(255,255,255,0.45)"
                    stroke-width="1.8"
                />
                <path
                    d="M0,74 C280,102 520,24 780,60 C1040,96 1260,36 1440,66 L1440,100 L0,100 Z"
                    class="fill-[#eef2f7] dark:fill-[#0a1320]"
                />
            </svg>
        </div>
    </section>
</template>
