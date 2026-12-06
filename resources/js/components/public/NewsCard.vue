<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Calendar, Clock, ArrowRight, ArrowLeft, ShieldCheck } from '@lucide/vue';
import { useLocale } from '@/composables/useLocale';
import type { ArticleItem } from '@/types/portal';

defineProps<{
    article: ArticleItem;
}>();

const { dir, dict, pathFor } = useLocale();
</script>

<template>
    <article
        v-reveal
        class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs transition duration-300 hover:-translate-y-1 hover:border-asbu-secondary/50 hover:shadow-lg dark:border-slate-800 dark:bg-asbu-surface-dark"
    >
        <div class="relative h-52 overflow-hidden bg-slate-900">
            <img
                :src="article.image"
                :alt="article.title"
                loading="lazy"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/80 via-[#0B1626]/20 to-transparent"></div>
            <div class="absolute inset-x-4 top-3 flex flex-wrap items-center justify-between gap-2">
                <span class="rounded-full bg-[#0B1626]/85 px-3 py-1 text-xs font-bold text-white backdrop-blur">
                    {{ article.category }}
                </span>
                <span
                    v-if="article.isSample"
                    class="rounded-full border border-amber-300/60 bg-amber-50/95 px-2.5 py-0.5 text-[11px] font-semibold text-amber-900"
                >
                    {{ dict.sampleBadge }}
                </span>
            </div>
        </div>

        <div class="flex flex-1 flex-col p-5">
            <div class="mb-3 flex flex-wrap items-center gap-3 text-xs text-slate-500 dark:text-slate-400">
                <span class="inline-flex items-center gap-1">
                    <Calendar class="h-3.5 w-3.5" />
                    {{ article.publishedAt }}
                </span>
                <span class="inline-flex items-center gap-1">
                    <Clock class="h-3.5 w-3.5" />
                    {{ article.readingMinutes }}m
                </span>
                <span v-if="article.rightsCleared" class="inline-flex items-center gap-1 text-emerald-700 dark:text-emerald-400">
                    <ShieldCheck class="h-3.5 w-3.5" />
                    {{ dict.rightsClearedBadge }}
                </span>
            </div>

            <h3 class="mb-2 text-lg font-bold leading-snug text-slate-900 transition group-hover:text-asbu-secondary dark:text-white dark:group-hover:text-asbu-gold">
                <Link :href="pathFor(`news/${article.slug}`)" class="focus:outline-none">
                    {{ article.title }}
                </Link>
            </h3>

            <p class="mb-4 flex-1 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                {{ article.excerpt }}
            </p>

            <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-3 dark:border-slate-800">
                <div class="flex flex-wrap gap-1.5">
                    <span
                        v-for="tag in article.tags"
                        :key="tag"
                        class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300"
                    >
                        {{ tag }}
                    </span>
                </div>
                <Link
                    :href="pathFor(`news/${article.slug}`)"
                    class="inline-flex items-center gap-1 text-xs font-bold text-asbu-primary hover:text-asbu-secondary dark:text-sky-300"
                >
                    <span>{{ dict.readMore }}</span>
                    <ArrowLeft v-if="dir === 'rtl'" class="h-3.5 w-3.5" />
                    <ArrowRight v-else class="h-3.5 w-3.5" />
                </Link>
            </div>
        </div>
    </article>
</template>
