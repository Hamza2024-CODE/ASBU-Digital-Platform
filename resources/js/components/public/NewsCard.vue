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
        class="group relative flex flex-col overflow-hidden rounded-2xl border border-[#1B365D]/12 bg-white shadow-sm shadow-[#1B365D]/[0.04] transition-all duration-300 hover:-translate-y-1.5 hover:border-[#C4A462]/75 hover:shadow-xl dark:border-slate-800 dark:bg-[#0D1A2E]"
    >
        <!-- Sliding Top Brand Line -->
        <div
            aria-hidden="true"
            class="absolute inset-x-0 top-0 z-10 h-[3px] origin-start scale-x-0 bg-gradient-to-r from-[#1B365D] via-[#0E7490] to-[#C4A462] transition-transform duration-300 group-hover:scale-x-100"
        ></div>

        <div class="relative h-52 overflow-hidden bg-slate-900">
            <img
                :src="article.image"
                :alt="article.title"
                loading="lazy"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/85 via-[#0B1626]/20 to-transparent"></div>
            <div class="absolute inset-x-4 top-3 flex flex-wrap items-center justify-between gap-2">
                <span class="rounded-lg border border-white/15 bg-[#0B1626]/85 px-3 py-1 text-xs font-bold text-white backdrop-blur transition-colors duration-300 group-hover:border-asbu-gold/60 group-hover:text-asbu-gold">
                    {{ article.category }}
                </span>
                <span
                    v-if="article.isSample"
                    class="rounded-lg border border-amber-300/60 bg-amber-50/95 px-2.5 py-0.5 text-[11px] font-semibold text-amber-900"
                >
                    {{ dict.sampleBadge }}
                </span>
            </div>
        </div>

        <div class="flex flex-1 flex-col p-5 transition-colors duration-300 group-hover:bg-[#F9FBFF] dark:group-hover:bg-[#10203A]">
            <div class="mb-3 flex flex-wrap items-center gap-3 text-xs text-slate-500 dark:text-slate-400">
                <span class="inline-flex items-center gap-1">
                    <Calendar class="h-3.5 w-3.5 text-[#0E7490] dark:text-sky-400" />
                    {{ article.publishedAt }}
                </span>
                <span class="inline-flex items-center gap-1">
                    <Clock class="h-3.5 w-3.5 text-asbu-gold" />
                    {{ article.readingMinutes }}m
                </span>
                <span v-if="article.rightsCleared" class="inline-flex items-center gap-1 text-emerald-700 dark:text-emerald-400">
                    <ShieldCheck class="h-3.5 w-3.5" />
                    {{ dict.rightsClearedBadge }}
                </span>
            </div>

            <h3 class="mb-2 text-lg font-extrabold leading-snug text-[#11243E] transition-colors group-hover:text-[#1B365D] dark:text-white dark:group-hover:text-asbu-gold">
                <Link :href="pathFor(`news/${article.slug}`)" class="focus:outline-none">
                    {{ article.title }}
                </Link>
            </h3>

            <p class="mb-4 flex-1 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                {{ article.excerpt }}
            </p>

            <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-3.5 dark:border-slate-800">
                <div class="flex flex-wrap gap-1.5">
                    <span
                        v-for="tag in article.tags"
                        :key="tag"
                        class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700 transition-colors group-hover:bg-[#1B365D]/10 group-hover:text-[#1B365D] dark:bg-slate-800 dark:text-slate-300"
                    >
                        {{ tag }}
                    </span>
                </div>
                <Link
                    :href="pathFor(`news/${article.slug}`)"
                    class="inline-flex items-center gap-1 rounded-lg bg-[#F4F7FC] px-2.5 py-1 text-xs font-extrabold text-[#1B365D] transition-all duration-300 group-hover:bg-[#1B365D] group-hover:text-white dark:bg-slate-800 dark:text-asbu-gold"
                >
                    <span>{{ dict.readMore }}</span>
                    <ArrowLeft v-if="dir === 'rtl'" class="h-3.5 w-3.5 transition-transform group-hover:-translate-x-0.5" />
                    <ArrowRight v-else class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
                </Link>
            </div>
        </div>
    </article>
</template>
