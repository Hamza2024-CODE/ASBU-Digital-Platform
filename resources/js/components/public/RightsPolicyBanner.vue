<script setup lang="ts">
import { ShieldAlert } from '@lucide/vue';

defineProps<{
    notice: string;
}>();
</script>

<template>
    <div
        class="asbu-glass flex items-start gap-3 rounded-2xl p-4 text-sm text-slate-700 dark:text-slate-200"
    >
        <ShieldAlert class="mt-0.5 h-5 w-5 shrink-0 text-asbu-primary dark:text-sky-400" />
        <p class="leading-relaxed">{{ notice }}</p>
    </div>
</template>
