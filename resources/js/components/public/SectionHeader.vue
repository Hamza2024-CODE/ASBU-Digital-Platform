<script setup lang="ts">
defineProps<{
    eyebrow?: string;
    title: string;
    description?: string;
}>();
</script>

<template>
    <header class="group mb-7 border-b border-slate-200/90 pb-5 dark:border-slate-800">
        <div class="relative flex flex-col gap-4 ps-5 md:flex-row md:items-end md:justify-between">
            <!-- Cohesive ASBU Navy-Teal-Gold Vertical Accent Bar -->
            <div
                aria-hidden="true"
                class="absolute inset-y-0.5 start-0 w-1 rounded-full bg-gradient-to-b from-[#1B365D] via-[#0E7490] to-[#C4A462] transition-all duration-300 group-hover:w-1.5"
            ></div>

            <div class="max-w-3xl">
                <div
                    v-if="eyebrow"
                    class="mb-2 inline-flex items-center gap-2 rounded-lg border border-[#1B365D]/15 bg-[#1B365D]/[0.05] px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-[0.08em] text-[#1B365D] transition-colors group-hover:border-asbu-gold/50 dark:border-asbu-gold/30 dark:bg-asbu-gold/10 dark:text-asbu-gold"
                >
                    <span class="h-1.5 w-1.5 rotate-45 bg-asbu-gold transition-transform duration-300 group-hover:rotate-90" aria-hidden="true"></span>
                    <span>{{ eyebrow }}</span>
                </div>

                <h2 class="text-2xl font-extrabold tracking-tight text-[#11243E] transition-colors sm:text-3xl dark:text-white">
                    {{ title }}
                </h2>

                <div
                    aria-hidden="true"
                    class="mt-2.5 h-[3px] w-14 rounded-full bg-gradient-to-r from-[#C4A462] via-[#1B365D] to-[#0E7490] transition-all duration-500 group-hover:w-28"
                ></div>

                <p
                    v-if="description"
                    class="mt-2.5 max-w-2xl text-sm leading-relaxed text-slate-600 dark:text-slate-400"
                >
                    {{ description }}
                </p>
            </div>

            <div v-if="$slots.actions" class="shrink-0 transition-transform duration-300 hover:-translate-y-0.5">
                <slot name="actions" />
            </div>
        </div>
    </header>
</template>
