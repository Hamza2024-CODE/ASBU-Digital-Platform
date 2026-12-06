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
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-asbu-surface-dark">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-sm font-semibold text-slate-900 dark:text-white">
                <CalendarDays class="h-5 w-5 text-asbu-primary dark:text-sky-400" />
                <span>{{ dict.upcomingEvents }} / {{ dict.pastEvents }}</span>
            </div>
            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                    :class="filter === 'all' ? 'bg-asbu-primary text-white' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300'"
                    @click="filter = 'all'"
                >
                    {{ dict.allEvents }}
                </button>
                <button
                    type="button"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                    :class="filter === 'upcoming' ? 'bg-asbu-primary text-white' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300'"
                    @click="filter = 'upcoming'"
                >
                    {{ dict.upcomingEvents }}
                </button>
                <button
                    type="button"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                    :class="filter === 'past' ? 'bg-asbu-primary text-white' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300'"
                    @click="filter = 'past'"
                >
                    {{ dict.pastEvents }}
                </button>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div
                v-for="ev in visibleEvents"
                :key="ev.slug"
                class="flex flex-col justify-between rounded-xl border border-slate-200 p-4 transition hover:border-asbu-secondary/60 dark:border-slate-800 dark:bg-slate-900/50"
            >
                <div>
                    <div class="mb-2 flex items-center justify-between gap-2 text-xs">
                        <span class="rounded bg-asbu-primary/10 px-2.5 py-0.5 font-semibold text-asbu-primary dark:bg-sky-900/40 dark:text-sky-300">
                            {{ ev.date }}
                        </span>
                        <span
                            class="rounded-full px-2 py-0.5 text-[11px] font-medium"
                            :class="
                                ev.status === 'upcoming'
                                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                    : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400'
                            "
                        >
                            {{ ev.status === 'upcoming' ? dict.upcomingEvents : dict.pastEvents }}
                        </span>
                    </div>

                    <h3 class="text-base font-bold leading-snug text-slate-900 dark:text-white">
                        {{ ev.title }}
                    </h3>
                </div>

                <div class="mt-4 flex flex-wrap gap-3 border-t border-slate-100 pt-3 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
                    <span class="inline-flex items-center gap-1">
                        <MapPin class="h-3.5 w-3.5" />
                        {{ ev.location }}
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <Tag class="h-3.5 w-3.5" />
                        {{ ev.type }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>
