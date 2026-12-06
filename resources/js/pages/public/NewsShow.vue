<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Calendar, Clock, Printer, Share2, ShieldCheck } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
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

    <article class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="no-print mb-6 flex flex-wrap items-center justify-between gap-3">
            <Link
                :href="pathFor('news')"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-asbu-primary hover:text-asbu-secondary dark:text-sky-400"
            >
                <ArrowRight v-if="dir === 'rtl'" class="h-4 w-4" />
                <ArrowLeft v-else class="h-4 w-4" />
                <span>{{ dict.backToNews }}</span>
            </Link>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-asbu-surface-dark dark:text-slate-200"
                    @click="triggerPrint"
                >
                    <Printer class="h-4 w-4" />
                    <span>{{ dict.printArticle }}</span>
                </button>
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-asbu-surface-dark dark:text-slate-200"
                    @click="copyShareUrl"
                >
                    <Share2 class="h-4 w-4" />
                    <span>{{ copied ? dict.copiedLink : dict.shareArticle }}</span>
                </button>
            </div>
        </div>

        <header class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 dark:border-slate-800 dark:bg-asbu-surface-dark">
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

            <h1 class="text-2xl font-bold leading-snug text-slate-900 sm:text-3xl dark:text-white">
                {{ article.title }}
            </h1>

            <p class="mt-4 border-s-4 border-asbu-gold ps-4 text-base leading-relaxed text-slate-600 dark:text-slate-300">
                {{ article.excerpt }}
            </p>

            <div class="my-6 flex h-56 items-center justify-center rounded-xl bg-slate-50 p-8 dark:bg-white">
                <img :src="article.image" :alt="article.title" class="max-h-40 w-auto object-contain" />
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
            <h2 class="mb-5 text-xl font-bold text-slate-900 dark:text-white">
                {{ pick({ ar: 'أخبار وأنشطة ذات صلة', en: 'Related Institutional Updates', fr: 'Actualités associées' }) }}
            </h2>
            <div class="grid gap-6 md:grid-cols-2">
                <NewsCard v-for="item in related" :key="item.id" :article="item" />
            </div>
        </section>
    </article>
</template>
