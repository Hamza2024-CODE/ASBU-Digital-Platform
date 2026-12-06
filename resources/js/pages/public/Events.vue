<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { CalendarDays, Images } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import MediaCalendarWidget from '@/components/interactive/MediaCalendarWidget.vue';
import PhotoGalleryLightbox from '@/components/interactive/PhotoGalleryLightbox.vue';
import { useLocale } from '@/composables/useLocale';
import type { EventItem, GalleryItem, InstitutionalProfile } from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
    events: EventItem[];
    gallery: GalleryItem[];
}>();

const { pick } = useLocale();
</script>

<template>
    <Head :title="pick({ ar: 'الرزنامة الإعلامية ومعرض الصور', en: 'Media Calendar & Photo Gallery', fr: 'Calendrier médiatique & Galerie' })" />

    <PageHeroBanner
        accent="gold"
        image="/images/editorial/cooperation-summit.webp"
        :title="pick({ ar: 'الرزنامة الإعلامية والفعاليات', en: 'Media Calendar & Events', fr: 'Calendrier médiatique & Événements' })"
        :description="pick({ ar: 'الاجتماعات التنسيقية، الورشات التقنية، واللقاءات المهنية القادمة والسابقة، إلى جانب المعرض المؤسسي.', en: 'Upcoming and past coordination meetings, technical workshops, partnership forums, and the institutional visual gallery.', fr: 'Réunions de coordination, ateliers techniques, forums passés et à venir, et galerie institutionnelle.' })"
    >
        <template #badge>
            <CalendarDays class="h-3.5 w-3.5 text-asbu-gold" />
            <span>{{ pick({ ar: 'الأنشطة والصور الرسمية', en: 'Activities & Gallery', fr: 'Activités & Galerie' }) }}</span>
        </template>
        <template #actions>
            <div class="flex flex-wrap gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/10 px-4 py-1.5 text-xs font-bold backdrop-blur-md">
                    <CalendarDays class="h-3.5 w-3.5 text-asbu-gold" />
                    {{ events.length }} {{ pick({ ar: 'فعالية موثقة', en: 'Events', fr: 'Événements' }) }}
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/10 px-4 py-1.5 text-xs font-bold backdrop-blur-md">
                    <Images class="h-3.5 w-3.5 text-amber-200" />
                    {{ gallery.length }} {{ pick({ ar: 'صورة مصرح بنشرها', en: 'Cleared Photos', fr: 'Photos autorisées' }) }}
                </span>
            </div>
        </template>
    </PageHeroBanner>

    <section class="mx-auto w-full px-4 py-10 sm:px-6 lg:px-10 xl:px-14">
        <div v-reveal>
            <MediaCalendarWidget :events="events" />
        </div>

        <div class="mt-14">
            <div v-reveal>
                <SectionHeader
                    :eyebrow="pick({ ar: 'معرض الصور المؤسسي', en: 'Institutional Photo Gallery', fr: 'Galerie institutionnelle' })"
                    :title="pick({ ar: 'الأصول والصور المصرح بنشرها للجمهور', en: 'Publicly Cleared Institutional Visuals', fr: 'Visuels institutionnels autorisés' })"
                />
            </div>
            <PhotoGalleryLightbox :items="gallery" />
        </div>
    </section>
</template>
