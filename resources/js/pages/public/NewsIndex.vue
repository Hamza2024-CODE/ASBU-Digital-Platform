<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CalendarDays, Newspaper } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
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

    <PageHeroBanner
        accent="navy"
        image="/images/editorial/hero-broadcast-hub.webp"
        :title="pick({ ar: 'الأخبار المؤسسية والأنشطة', en: 'Institutional News & Activities', fr: 'Actualités et activités institutionnelles' })"
        :description="pick({ ar: 'تغطية أخبار المركز واجتماعاته ووفوده ومشاريعه التقنية والتعاونية.', en: 'Coverage of Center announcements, official meetings, delegations, and projects.', fr: 'Couverture des communiqués du Centre, réunions officielles, visites et projets.' })"
    >
        <template #badge>
            <Newspaper class="h-3.5 w-3.5 text-asbu-gold" />
            <span>{{ articles.length }} {{ pick({ ar: 'مادة إخبارية مصرح بنشرها', en: 'Cleared Articles', fr: 'Articles autorisés' }) }}</span>
        </template>
        <template #actions>
            <Link
                :href="pathFor('events')"
                class="inline-flex items-center gap-2 rounded-full bg-asbu-gold px-5 py-2.5 text-xs font-extrabold text-[#0B1626] shadow-md transition hover:bg-amber-200"
            >
                <CalendarDays class="h-4 w-4" />
                <span>{{ pick({ ar: 'الرزنامة والمعرض المؤسسي', en: 'Media Calendar & Gallery', fr: 'Calendrier & Galerie' }) }}</span>
            </Link>
        </template>
    </PageHeroBanner>

    <section class="mx-auto w-full px-4 py-10 sm:px-6 lg:px-10 xl:px-14">
        <div v-reveal class="mb-6">
            <RightsPolicyBanner :notice="profile.rightsPolicyNotice" />
        </div>

        <div class="mb-8 flex flex-wrap gap-2">
            <Link
                v-for="cat in categories"
                :key="cat.key"
                :href="cat.key === 'all' ? pathFor('news') : `${pathFor('news')}?category=${cat.key}`"
                class="rounded-full px-4 py-2 text-xs font-bold transition"
                :class="
                    activeCategory === cat.key
                        ? 'bg-gradient-to-r from-[#1B365D] to-[#395789] text-white shadow-md'
                        : 'asbu-glass text-slate-700 hover:border-asbu-gold/60 hover:text-asbu-primary dark:text-slate-200'
                "
            >
                {{ pick(cat) }}
            </Link>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div v-for="(article, idx) in articles" :key="article.id" v-reveal="{ delay: idx * 70 }">
                <NewsCard :article="article" />
            </div>
        </div>
    </section>
</template>
