<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Calendar, Clock, Printer, Share2, ShieldCheck } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import NewsCard from '@/components/public/NewsCard.vue';
import { useLocale } from '@/composables/useLocale';
import type { ArticleItem, InstitutionalProfile } from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
    article: ArticleItem;
    related: ArticleItem[];
}>();

const { dir, dict, pathFor, pick } = useLocale();
const copied = ref(false);

function triggerPrint(): void {
    if (typeof window !== 'undefined') {
        window.print();
    }
}

async function copyShareUrl(): Promise<void> {
    if (typeof navigator !== 'undefined' && navigator.clipboard) {
        await navigator.clipboard.writeText(window.location.href);
        copied.value = true;
        setTimeout(() => (copied.value = false), 2500);
    }
}
</script>

<template>
    <Head :title="article.title" />

    <PageHeroBanner
        accent="navy"
        :image="article.image || '/images/editorial/hero-broadcast-hub.webp'"
        :title="article.title"
        :description="article.excerpt"
    >
        <template #badge>
            <span>{{ article.category }} · {{ article.publishedAt }}</span>
        </template>
    </PageHeroBanner>

    <article class="mx-auto w-full px-4 py-10 sm:px-6 lg:px-10 xl:px-14">
        <div class="no-print mb-6 flex flex-wrap items-center justify-between gap-3">
            <Link
                :href="pathFor('news')"
                class="asbu-glass inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-bold text-asbu-primary hover:text-asbu-secondary dark:text-sky-300"
            >
                <ArrowRight v-if="dir === 'rtl'" class="h-4 w-4" />
                <ArrowLeft v-else class="h-4 w-4" />
                <span>{{ dict.backToNews }}</span>
            </Link>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    class="asbu-glass inline-flex items-center gap-1.5 rounded-full px-3.5 py-2 text-xs font-semibold text-slate-700 hover:border-asbu-gold/60 dark:text-slate-200"
                    @click="triggerPrint"
                >
                    <Printer class="h-4 w-4" />
                    <span>{{ dict.printArticle }}</span>
                </button>
                <button
                    type="button"
                    class="asbu-glass inline-flex items-center gap-1.5 rounded-full px-3.5 py-2 text-xs font-semibold text-slate-700 hover:border-asbu-gold/60 dark:text-slate-200"
                    @click="copyShareUrl"
                >
                    <Share2 class="h-4 w-4" />
                    <span>{{ copied ? dict.copiedLink : dict.shareArticle }}</span>
                </button>
            </div>
        </div>

        <header v-reveal class="asbu-glass rounded-2xl p-6 sm:p-8">
            <div class="mb-4 flex flex-wrap items-center gap-3 text-xs">
                <span class="rounded-full bg-asbu-primary px-3 py-1 font-semibold text-white">{{ article.category }}</span>
                <span class="inline-flex items-center gap-1 text-slate-500 dark:text-slate-400">
                    <Calendar class="h-3.5 w-3.5" />
                    {{ article.publishedAt }}
                </span>
                <span class="inline-flex items-center gap-1 text-slate-500 dark:text-slate-400">
                    <Clock class="h-3.5 w-3.5" />
                    {{ article.readingMinutes }}m
                </span>
                <span v-if="article.rightsCleared" class="inline-flex items-center gap-1 text-emerald-700 dark:text-emerald-400">
                    <ShieldCheck class="h-3.5 w-3.5" />
                    {{ dict.rightsClearedBadge }}
                </span>
            </div>

            <div class="my-6 overflow-hidden rounded-2xl bg-slate-900 shadow-lg">
                <img :src="article.image" :alt="article.title" class="max-h-96 w-full object-cover" />
            </div>

            <div class="space-y-4 text-base leading-relaxed text-slate-700 dark:text-slate-200">
                <p v-for="(paragraph, idx) in article.body" :key="idx">{{ paragraph }}</p>
            </div>

            <div class="mt-8 flex flex-wrap gap-2 border-t border-slate-100 pt-5 dark:border-slate-800">
                <span
                    v-for="tag in article.tags"
                    :key="tag"
                    class="rounded-md bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-200"
                >
                    #{{ tag }}
                </span>
            </div>
        </header>

        <section v-if="related.length > 0" class="no-print mt-12">
            <SectionHeader
                :eyebrow="pick({ ar: 'قراءات مقترحة', en: 'Recommended', fr: 'À lire aussi' })"
                :title="pick({ ar: 'أخبار وأنشطة ذات صلة', en: 'Related Institutional Updates', fr: 'Actualités associées' })"
            />
            <div class="grid gap-6 md:grid-cols-2">
                <NewsCard v-for="item in related" :key="item.id" :article="item" />
            </div>
        </section>
    </article>
</template>
