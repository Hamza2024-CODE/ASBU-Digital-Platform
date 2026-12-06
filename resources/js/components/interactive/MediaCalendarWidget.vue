<script setup lang="ts">
import { computed, ref } from 'vue';
import { CalendarDays, MapPin, Tag } from '@lucide/vue';
import { useLocale } from '@/composables/useLocale';
import type { EventItem } from '@/types/portal';

const props = defineProps<{
    events: EventItem[];
}>();

const { dict } = useLocale();
const filter = ref<'all' | 'upcoming' | 'past'>('all');

const visibleEvents = computed(() => {
    if (filter.value === 'all') {
        return props.events;
    }
    return props.events.filter((e) => e.status === filter.value);
});
</script>

<template>
    <div class="rounded-2xl border border-[#1B365D]/14 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-[#0D1A2E]">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4 dark:border-slate-800">
            <div class="flex items-center gap-2.5 text-sm font-extrabold text-[#11243E] dark:text-white">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B365D]/10 text-[#1B365D] dark:bg-asbu-gold/15 dark:text-asbu-gold">
                    <CalendarDays class="h-4.5 w-4.5" />
                </span>
                <span>{{ dict.upcomingEvents }} / {{ dict.pastEvents }}</span>
            </div>

            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    class="rounded-xl px-3.5 py-1.5 text-xs font-bold transition"
                    :class="filter === 'all' ? 'bg-gradient-to-r from-[#1B365D] to-[#2B4C7E] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'"
                    @click="filter = 'all'"
                >
                    {{ dict.allEvents }}
                </button>
                <button
                    type="button"
                    class="rounded-xl px-3.5 py-1.5 text-xs font-bold transition"
                    :class="filter === 'upcoming' ? 'bg-gradient-to-r from-[#0E7490] to-[#0D9488] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'"
                    @click="filter = 'upcoming'"
                >
                    {{ dict.upcomingEvents }}
                </button>
                <button
                    type="button"
                    class="rounded-xl px-3.5 py-1.5 text-xs font-bold transition"
                    :class="filter === 'past' ? 'bg-gradient-to-r from-[#1B365D] to-[#395789] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'"
                    @click="filter = 'past'"
                >
                    {{ dict.pastEvents }}
                </button>
            </div>
        </div>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            <article
                v-for="ev in visibleEvents"
                :key="ev.slug"
                class="group relative flex flex-col overflow-hidden rounded-2xl border border-[#1B365D]/12 bg-white shadow-xs transition-all duration-300 hover:-translate-y-1.5 hover:border-[#C4A462]/80 hover:shadow-xl dark:border-slate-800 dark:bg-[#0B1525]"
            >
                <!-- Sliding Top Color Rule -->
                <div
                    aria-hidden="true"
                    class="absolute inset-x-0 top-0 z-10 h-[3px] origin-start scale-x-0 transition-transform duration-300 group-hover:scale-x-100"
                    :class="ev.status === 'upcoming' ? 'bg-gradient-to-r from-[#0E7490] to-emerald-500' : 'bg-gradient-to-r from-[#1B365D] to-[#C4A462]'"
                ></div>

                <!-- Visual Event Cover Photo -->
                <div class="relative h-40 overflow-hidden bg-slate-900">
                    <img
                        :src="ev.image || '/images/editorial/cooperation-summit.webp'"
                        :alt="ev.title"
                        loading="lazy"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/85 via-[#0B1626]/20 to-transparent"></div>

                    <div class="absolute inset-x-3 top-3 flex items-center justify-between gap-2 text-[11px]">
                        <span
                            dir="ltr"
                            class="rounded-lg border border-white/15 bg-[#0B1626]/85 px-2.5 py-0.5 font-mono font-bold text-white backdrop-blur"
                        >
                            {{ ev.date }}
                        </span>
                        <span
                            class="rounded-lg px-2.5 py-0.5 font-bold shadow-xs"
                            :class="
                                ev.status === 'upcoming'
                                    ? 'bg-emerald-600/95 text-white'
                                    : 'bg-slate-900/80 text-slate-200 backdrop-blur'
                            "
                        >
                            {{ ev.status === 'upcoming' ? dict.upcomingEvents : dict.pastEvents }}
                        </span>
                    </div>
                </div>

                <div class="flex flex-1 flex-col justify-between p-4 transition-colors group-hover:bg-[#F8FAFE] dark:group-hover:bg-[#10203A]">
                    <h3 class="text-sm font-extrabold leading-snug text-[#11243E] transition-colors group-hover:text-[#1B365D] sm:text-base dark:text-white dark:group-hover:text-asbu-gold">
                        {{ ev.title }}
                    </h3>

                    <div class="mt-4 flex flex-wrap gap-3 border-t border-slate-100 pt-3 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
                        <span class="inline-flex items-center gap-1">
                            <MapPin class="h-3.5 w-3.5 text-[#0E7490] dark:text-sky-400" />
                            <span>{{ ev.location }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <Tag class="h-3.5 w-3.5 text-asbu-gold" />
                            <span>{{ ev.type }}</span>
                        </span>
                    </div>
                </div>
            </article>
        </div>
    </div>
</template>
