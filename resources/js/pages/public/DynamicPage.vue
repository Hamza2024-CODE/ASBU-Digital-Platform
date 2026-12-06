<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Layers, Sparkles } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import KpiDashboardPanel from '@/components/interactive/KpiDashboardPanel.vue';
import AsbuExchangesHubCard from '@/components/public/AsbuExchangesHubCard.vue';
import { useLocale } from '@/composables/useLocale';
import type { IndicatorMetric, LocaleCode } from '@/types/portal';

defineOptions({ layout: PublicLayout });

interface SectionBlock {
    id: string;
    type: 'hero_banner' | 'rich_text' | 'kpi_grid' | 'cards_grid' | 'exchanges_hub' | 'cta_banner';
    title_ar?: string;
    title_en?: string;
    title_fr?: string;
    subtitle_ar?: string;
    subtitle_en?: string;
    subtitle_fr?: string;
    cta_url?: string;
}

defineProps<{
    pageData: {
        id: number;
        code: string;
        templateKey: string;
        status: string;
        isPreview: boolean;
        heroImage: string;
        title: string;
        summary: string;
        contentHtml: string;
        sections: SectionBlock[];
    };
    indicators: IndicatorMetric[];
}>();

const { current, pick } = useLocale();

function secTitle(sec: SectionBlock, loc: LocaleCode): string {
    return (loc === 'en' ? sec.title_en : loc === 'fr' ? sec.title_fr : sec.title_ar) || sec.title_ar || sec.title_en || '';
}

function secSubtitle(sec: SectionBlock, loc: LocaleCode): string {
    return (loc === 'en' ? sec.subtitle_en : loc === 'fr' ? sec.subtitle_fr : sec.subtitle_ar) || sec.subtitle_ar || sec.subtitle_en || '';
}
</script>

<template>
    <Head :title="pageData.title" />

    <div
        v-if="pageData.isPreview"
        class="bg-amber-400 px-4 py-2 text-center text-xs font-extrabold text-slate-950"
    >
        {{ pick({ ar: 'وضع المعاينة الإدارية قبل النشر', en: 'CMS Draft Preview Mode', fr: 'Mode prévisualisation CMS' }) }}
    </div>

    <PageHeroBanner
        accent="navy"
        :image="pageData.heroImage"
        :title="pageData.title"
        :description="pageData.summary"
    >
        <template #badge>
            <Layers class="h-3.5 w-3.5 text-asbu-gold" />
            <span>{{ pageData.code }}</span>
        </template>
    </PageHeroBanner>

    <section class="mx-auto w-full space-y-10 px-4 py-12 sm:px-6 lg:px-10 xl:px-14">
        <!-- Main rich HTML body -->
        <article
            v-if="pageData.contentHtml"
            class="asbu-glass prose prose-slate max-w-none rounded-3xl p-6 sm:p-10 dark:prose-invert"
            v-html="pageData.contentHtml"
        ></article>

        <!-- Dynamic Visual Sections built inside CMS PageBuilder -->
        <template v-for="sec in pageData.sections" :key="sec.id">
            <div v-if="sec.type === 'hero_banner'" class="asbu-glass relative overflow-hidden rounded-3xl p-8">
                <div class="inline-flex items-center gap-1.5 rounded-full bg-asbu-gold/15 px-3 py-1 text-xs font-bold text-amber-800 dark:text-amber-200">
                    <Sparkles class="h-3.5 w-3.5" />
                    <span>{{ secTitle(sec, current) }}</span>
                </div>
                <p class="mt-3 text-base font-medium leading-relaxed text-slate-700 dark:text-slate-200">
                    {{ secSubtitle(sec, current) }}
                </p>
            </div>

            <div v-else-if="sec.type === 'rich_text' || sec.type === 'cards_grid'" class="asbu-glass rounded-3xl p-7">
                <h2 class="text-xl font-extrabold text-asbu-primary dark:text-white">{{ secTitle(sec, current) }}</h2>
                <p class="mt-2.5 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ secSubtitle(sec, current) }}</p>
            </div>

            <div v-else-if="sec.type === 'kpi_grid'" class="space-y-4">
                <SectionHeader :title="secTitle(sec, current)" />
                <KpiDashboardPanel :indicators="indicators" />
            </div>

            <div v-else-if="sec.type === 'exchanges_hub'" class="space-y-4">
                <AsbuExchangesHubCard />
            </div>

            <div
                v-else-if="sec.type === 'cta_banner'"
                class="flex flex-wrap items-center justify-between gap-4 rounded-3xl bg-gradient-to-r from-asbu-primary via-asbu-secondary to-cyan-600 p-7 text-white shadow-xl"
            >
                <div>
                    <h2 class="text-xl font-extrabold">{{ secTitle(sec, current) }}</h2>
                    <p class="mt-1 text-xs text-slate-200 sm:text-sm">{{ secSubtitle(sec, current) }}</p>
                </div>
                <Link
                    :href="sec.cta_url || `/${current}/contact`"
                    class="inline-flex items-center gap-2 rounded-2xl bg-asbu-gold px-5 py-3 text-xs font-extrabold text-asbu-dark shadow-md"
                >
                    <span>{{ pick({ ar: 'تواصل معنا', en: 'Contact Us', fr: 'Contactez-nous' }) }}</span>
                    <ArrowRight class="h-4 w-4" />
                </Link>
            </div>
        </template>
    </section>
</template>
