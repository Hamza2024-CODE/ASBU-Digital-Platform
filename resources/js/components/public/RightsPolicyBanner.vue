<script setup lang="ts">
import { ShieldAlert } from '@lucide/vue';

defineProps<{
    notice: string;
}>();
</script>

<template>
    <div
        class="group relative flex items-center gap-3.5 overflow-hidden rounded-2xl border border-[#1B365D]/14 bg-gradient-to-l from-white via-[#F6F9FD] to-[#FDF9F0] p-4 text-sm text-slate-700 shadow-xs transition-all duration-300 hover:border-[#C4A462]/75 hover:shadow-md dark:border-slate-800 dark:from-[#0E1A2E] dark:to-[#13223A] dark:text-slate-200"
    >
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#1B365D]/10 text-[#1B365D] transition-all duration-300 group-hover:bg-[#1B365D] group-hover:text-white dark:bg-asbu-gold/15 dark:text-asbu-gold">
            <ShieldAlert class="h-5 w-5" />
        </span>
        <p class="leading-relaxed">{{ notice }}</p>
    </div>
</template>
