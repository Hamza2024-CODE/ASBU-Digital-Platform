<script setup lang="ts">
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Search, FileText, CalendarDays, FileDown, Sparkles } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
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

function submit(term?: string): void {
    const keyword = (term ?? q.value).trim();
    q.value = keyword;
    router.get(pathFor('search'), keyword ? { q: keyword } : {});
}
</script>

<template>
    <Head :title="pick({ ar: 'البحث في المنصة', en: 'Platform Search', fr: 'Recherche' })" />

    <PageHeroBanner
        accent="navy"
        image="/images/editorial/tech-menos-cloud.webp"
        :title="pick({ ar: 'البحث في الأخبار والمنشورات والفعاليات', en: 'Search Institutional News, Reports & Events', fr: 'Rechercher dans les actualités, rapports et événements' })"
    >
        <template #badge>
            <Search class="h-3.5 w-3.5 text-asbu-gold" />
            <span>{{ pick({ ar: 'محرك البحث الداخلي للمركز', en: 'ASBU Portal Search', fr: 'Recherche interne' }) }}</span>
        </template>

        <form class="flex max-w-2xl flex-col gap-3 sm:flex-row" @submit.prevent="submit()">
            <div class="relative flex-1">
                <Search class="pointer-events-none absolute start-4 top-3.5 h-4 w-4 text-white/75" />
                <input
                    v-model="q"
                    type="search"
                    :placeholder="dict.searchPlaceholder"
                    class="w-full rounded-full border border-white/40 bg-white/15 py-3 pe-5 ps-11 text-sm text-white placeholder:text-white/80 backdrop-blur-md focus:border-asbu-gold focus:bg-white/25 focus:outline-none"
                />
            </div>
            <button
                type="submit"
                class="rounded-full bg-asbu-gold px-6 py-3 text-xs font-extrabold text-[#0B1626] shadow-lg transition hover:bg-amber-200"
            >
                {{ dict.searchButton }}
            </button>
        </form>

        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
            <span class="inline-flex items-center gap-1 text-slate-300">
                <Sparkles class="h-3.5 w-3.5 text-asbu-gold" />
                {{ pick({ ar: 'كلمات مقترحة:', en: 'Quick topics:', fr: 'Sujets rapides :' }) }}
            </span>
            <button
                v-for="tag in ['MENOS', 'ASBU Cloud', 'EBU', 'Arabsat', '14,113']"
                :key="tag"
                type="button"
                class="rounded-full border border-white/25 bg-white/10 px-3 py-1 font-semibold text-white transition hover:bg-asbu-gold hover:text-[#0B1626]"
                @click="submit(tag)"
            >
                {{ tag }}
            </button>
        </div>
    </PageHeroBanner>

    <section class="mx-auto w-full px-4 py-10 sm:px-6 lg:px-10 xl:px-14">
        <div class="space-y-10">
            <div v-if="articles.length">
                <h3 class="mb-4 text-lg font-extrabold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'الأخبار والأنشطة', en: 'News & Activities', fr: 'Actualités' }) }} ({{ articles.length }})
                </h3>
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div v-for="(article, idx) in articles" :key="article.id" v-reveal="{ delay: idx * 70 }">
                        <NewsCard :article="article" />
                    </div>
                </div>
            </div>

            <div v-if="publications.length">
                <h3 class="mb-4 text-lg font-extrabold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'التقارير والمنشورات', en: 'Publications', fr: 'Publications' }) }} ({{ publications.length }})
                </h3>
                <div class="grid gap-4 md:grid-cols-2">
                    <div
                        v-for="(pub, idx) in publications"
                        :key="pub.id"
                        v-reveal="{ delay: idx * 70 }"
                        class="asbu-glass flex items-start justify-between gap-4 rounded-2xl p-5 transition hover:-translate-y-1 hover:border-asbu-gold/60"
                    >
                        <div class="flex items-start gap-3">
                            <div class="rounded-xl bg-asbu-primary/10 p-2.5 text-asbu-primary dark:bg-sky-900/40 dark:text-asbu-gold">
                                <FileText class="h-5 w-5" />
                            </div>
                            <div>
                                <div class="font-bold text-slate-900 dark:text-white">{{ pub.title }}</div>
                                <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">{{ pub.summary }}</p>
                            </div>
                        </div>
                        <a
                            v-if="pub.downloadUrl"
                            :href="pub.downloadUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="shrink-0 rounded-full bg-asbu-primary p-2 text-white hover:bg-asbu-secondary"
                        >
                            <FileDown class="h-4 w-4" />
                        </a>
                    </div>
                </div>
            </div>

            <div v-if="events.length">
                <h3 class="mb-4 text-lg font-extrabold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'الفعاليات', en: 'Events', fr: 'Événements' }) }} ({{ events.length }})
                </h3>
                <div class="grid gap-4 md:grid-cols-2">
                    <div
                        v-for="(ev, idx) in events"
                        :key="ev.slug"
                        v-reveal="{ delay: idx * 70 }"
                        class="asbu-glass flex items-start gap-3 rounded-2xl p-5 transition hover:-translate-y-1 hover:border-asbu-gold/60"
                    >
                        <div class="rounded-xl bg-asbu-gold/15 p-2.5 text-amber-800 dark:text-asbu-gold">
                            <CalendarDays class="h-5 w-5" />
                        </div>
                        <div>
                            <div class="font-bold text-slate-900 dark:text-white">{{ ev.title }}</div>
                            <div class="mt-1 text-xs text-slate-500">{{ ev.date }} · {{ ev.location }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="!articles.length && !publications.length && !events.length" v-reveal class="asbu-glass rounded-2xl p-10 text-center">
                <Search class="mx-auto mb-3 h-10 w-10 text-asbu-primary/60 dark:text-asbu-gold" />
                <p class="text-sm font-bold text-slate-700 dark:text-slate-200">
                    {{ pick({ ar: 'لم يُعثر على نتائج مطابقة — جرّب إحدى الكلمات المقترحة أعلاه.', en: 'No matching results found — try one of the quick topics above.', fr: 'Aucun résultat — essayez l’un des sujets suggérés.' }) }}
                </p>
            </div>
        </div>
    </section>
</template>
