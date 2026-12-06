<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CalendarDays } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import NewsCard from '@/components/public/NewsCard.vue';
import RightsPolicyBanner from '@/components/public/RightsPolicyBanner.vue';
import { useLocale } from '@/composables/useLocale';
import type { ArticleItem, InstitutionalProfile } from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
    articles: ArticleItem[];
    activeCategory: string;
}>();

const { pathFor, pick } = useLocale();

const categories = [
    { key: 'all', ar: 'الكل', en: 'All', fr: 'Tout' },
    { key: 'center-news', ar: 'أخبار المركز', en: 'Center News', fr: 'Actualités' },
    { key: 'technical-developments', ar: 'التطورات التقنية', en: 'Technical', fr: 'Technique' },
    { key: 'activities', ar: 'التعاون والأنشطة', en: 'Activities', fr: 'Activités' },
];
</script>

<template>
    <Head :title="pick({ ar: 'الأخبار والأنشطة والفعاليات', en: 'News, Activities & Events', fr: 'Actualités, activités et événements' })" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="profile.heroEyebrow"
            :title="pick({ ar: 'الأخبار المؤسسية والأنشطة', en: 'Institutional News & Activities', fr: 'Actualités et activités institutionnelles' })"
            :description="pick({ ar: 'تغطية أخبار المركز واجتماعاته ووفوده ومشاريعه التقنية والتعاونية.', en: 'Coverage of Center announcements, official meetings, delegations, and projects.', fr: 'Couverture des communiqués du Centre, réunions officielles, visites et projets.' })"
        >
            <template #actions>
                <Link
                    :href="pathFor('events')"
                    class="inline-flex items-center gap-2 rounded-xl bg-asbu-primary px-4 py-2 text-xs font-semibold text-white hover:bg-asbu-secondary"
                >
                    <CalendarDays class="h-4 w-4" />
                    <span>{{ pick({ ar: 'الرزنامة والمعرض المؤسسي', en: 'Media Calendar & Gallery', fr: 'Calendrier & Galerie' }) }}</span>
                </Link>
            </template>
        </SectionHeader>

        <div class="mb-6">
            <RightsPolicyBanner :notice="profile.rightsPolicyNotice" />
        </div>

        <div class="mb-8 flex flex-wrap gap-2">
            <Link
                v-for="cat in categories"
                :key="cat.key"
                :href="cat.key === 'all' ? pathFor('news') : `${pathFor('news')}?category=${cat.key}`"
                class="rounded-xl px-4 py-2 text-xs font-semibold transition"
                :class="
                    activeCategory === cat.key
                        ? 'bg-asbu-primary text-white'
                        : 'border border-slate-200 bg-white text-slate-700 hover:border-asbu-secondary dark:border-slate-800 dark:bg-asbu-surface-dark dark:text-slate-200'
                "
            >
                {{ pick(cat) }}
            </Link>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <NewsCard v-for="article in articles" :key="article.id" :article="article" />
        </div>
    </section>
</template>
