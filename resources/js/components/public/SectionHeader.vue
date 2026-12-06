<script setup lang="ts">
defineProps<{
    eyebrow?: string;
    title: string;
    description?: string;
}>();
</script>

<template>
    <header class="mb-7 border-b border-slate-200 pb-5 dark:border-slate-800">
        <div class="flex flex-col gap-4 border-s-[3px] border-asbu-gold ps-4 md:flex-row md:items-end md:justify-between">
            <div class="max-w-3xl">
                <p
                    v-if="eyebrow"
                    class="mb-1.5 text-[11px] font-bold uppercase tracking-[0.1em] text-[#8A6D32] dark:text-asbu-gold"
                >
                    {{ eyebrow }}
                </p>

                <h2 class="text-2xl font-extrabold tracking-tight text-[#11243E] sm:text-3xl dark:text-white">
                    {{ title }}
                </h2>

                <p
                    v-if="description"
                    class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600 dark:text-slate-400"
                >
                    {{ description }}
                </p>
            </div>

            <div v-if="$slots.actions" class="shrink-0">
                <slot name="actions" />
            </div>
        </div>
    </header>
</template>
