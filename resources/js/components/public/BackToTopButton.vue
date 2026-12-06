<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { ArrowUp } from '@lucide/vue';
import { useLocale } from '@/composables/useLocale';

const { pick } = useLocale();

const visible = ref(false);
const progress = ref(0);

const circumference = 2 * Math.PI * 20;
const strokeOffset = computed(() => circumference - (progress.value / 100) * circumference);

const label = computed(() =>
    pick({
        ar: 'الصعود إلى الأعلى',
        en: 'Back to top',
        fr: 'Haut de page',
    }),
);

function handleScroll(): void {
    const scrollTop = window.scrollY || document.documentElement.scrollTop || 0;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    visible.value = scrollTop > 280;
    progress.value = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
}

function scrollToTop(): void {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

onMounted(() => {
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <Transition
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="translate-y-4 scale-75 opacity-0"
        enter-to-class="translate-y-0 scale-100 opacity-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="translate-y-0 scale-100 opacity-100"
        leave-to-class="translate-y-4 scale-75 opacity-0"
    >
        <button
            v-if="visible"
            type="button"
            :aria-label="label"
            :title="label"
            class="no-print group fixed bottom-24 start-4 z-40 flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-[#0F2744] via-[#1B365D] to-[#0F4C5C] text-white shadow-[0_12px_30px_-6px_rgba(11,22,38,0.55)] ring-2 ring-asbu-gold/60 backdrop-blur-xl transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_16px_36px_-6px_rgba(196,164,98,0.45)] active:scale-95 sm:start-6 xl:bottom-6"
            @click="scrollToTop"
        >
            <svg class="pointer-events-none absolute inset-0 h-full w-full -rotate-90" viewBox="0 0 48 48" aria-hidden="true">
                <circle
                    cx="24"
                    cy="24"
                    r="20"
                    fill="none"
                    stroke="rgba(255,255,255,0.16)"
                    stroke-width="2.5"
                />
                <circle
                    cx="24"
                    cy="24"
                    r="20"
                    fill="none"
                    stroke="#C4A462"
                    stroke-width="2.5"
                    stroke-linecap="round"
                    :stroke-dasharray="circumference"
                    :stroke-dashoffset="strokeOffset"
                />
            </svg>
            <ArrowUp class="relative z-10 h-5 w-5 text-asbu-gold transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:text-white" />
        </button>
    </Transition>
</template>
