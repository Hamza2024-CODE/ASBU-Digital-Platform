<script setup lang="ts">
defineProps<{
    eyebrow?: string;
    title: string;
    description?: string;
}>();
</script>

<template>
    <div class="mb-8 flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
        <div class="max-w-3xl">
            <p
                v-if="eyebrow"
                class="mb-2 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-asbu-secondary dark:text-sky-400"
            >
                <span class="h-1.5 w-5 rounded-full bg-asbu-gold"></span>
                <span>{{ eyebrow }}</span>
            </p>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-white">
                {{ title }}
            </h2>
            <p v-if="description" class="mt-2 text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-300">
                {{ description }}
            </p>
        </div>
        <div v-if="$slots.actions" class="shrink-0">
            <slot name="actions" />
        </div>
    </div>
</template>
