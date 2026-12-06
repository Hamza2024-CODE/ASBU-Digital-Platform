<script setup lang="ts">
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Search, FileText, CalendarDays } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import NewsCard from '@/components/public/NewsCard.vue';
import { useLocale } from '@/composables/useLocale';
import type { ArticleItem, EventItem, PublicationItem } from '@/types/portal';

defineOptions({ layout: PublicLayout });

const props = defineProps<{
    query: string;
    articles: ArticleItem[];
    publications: PublicationItem[];
    events: EventItem[];
}>();

const { dict, pathFor, pick } = useLocale();
const q = ref(props.query);

function submit(): void {
    router.get(pathFor('search'), q.value.trim() ? { q: q.value.trim() } : {});
}
</script>

<template>
    <Head :title="pick({ ar: 'البحث في المنصة', en: 'Platform Search', fr: 'Recherche' })" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="pick({ ar: 'محرك البحث الداخلي', en: 'Portal Search', fr: 'Recherche interne' })"
            :title="pick({ ar: 'البحث في الأخبار والمنشورات والفعاليات', en: 'Search Institutional News, Reports & Events', fr: 'Rechercher dans les actualités, rapports et événements' })"
        />

        <form class="mb-10 flex max-w-2xl gap-2" @submit.prevent="submit">
            <div class="relative flex-1">
                <Search class="pointer-events-none absolute start-3.5 top-3 h-4 w-4 text-slate-400" />
                <input
                    v-model="q"
                    type="search"
                    :placeholder="dict.searchPlaceholder"
                    class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pe-4 ps-10 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-asbu-surface-dark"
                />
            </div>
            <button type="submit" class="rounded-xl bg-asbu-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-asbu-secondary">
                {{ dict.searchButton }}
            </button>
        </form>

        <div class="space-y-10">
            <div>
                <h3 class="mb-4 text-lg font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'الأخبار والأنشطة', en: 'News & Activities', fr: 'Actualités' }) }} ({{ articles.length }})
                </h3>
                <div v-if="articles.length" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <NewsCard v-for="article in articles" :key="article.id" :article="article" />
                </div>
            </div>

            <div v-if="publications.length">
                <h3 class="mb-4 text-lg font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'التقارير والمنشورات', en: 'Publications', fr: 'Publications' }) }} ({{ publications.length }})
                </h3>
                <div class="grid gap-4 md:grid-cols-2">
                    <div
                        v-for="pub in publications"
                        :key="pub.id"
                        class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-asbu-surface-dark"
                    >
                        <FileText class="mt-0.5 h-5 w-5 text-asbu-primary dark:text-sky-400" />
                        <div>
                            <div class="font-bold text-slate-900 dark:text-white">{{ pub.title }}</div>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">{{ pub.summary }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="events.length">
                <h3 class="mb-4 text-lg font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'الفعاليات', en: 'Events', fr: 'Événements' }) }} ({{ events.length }})
                </h3>
                <div class="grid gap-4 md:grid-cols-2">
                    <div
                        v-for="ev in events"
                        :key="ev.slug"
                        class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-asbu-surface-dark"
                    >
                        <CalendarDays class="mt-0.5 h-5 w-5 text-asbu-primary dark:text-sky-400" />
                        <div>
                            <div class="font-bold text-slate-900 dark:text-white">{{ ev.title }}</div>
                            <div class="mt-1 text-xs text-slate-500">{{ ev.date }} · {{ ev.location }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
