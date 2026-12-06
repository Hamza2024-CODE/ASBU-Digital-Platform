<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/layouts/PublicLayout.vue';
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

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="profile.heroEyebrow"
            :title="pick({ ar: 'الرزنامة الإعلامية والفعاليات', en: 'Media Calendar & Events', fr: 'Calendrier médiatique & Événements' })"
            :description="pick({ ar: 'الاجتماعات التنسيقية، الورشات التقنية، واللقاءات المهنية القادمة والسابقة.', en: 'Upcoming and past coordination meetings, technical workshops, and partnership forums.', fr: 'Réunions de coordination, ateliers techniques et forums passés et à venir.' })"
        />

        <MediaCalendarWidget :events="events" />

        <div class="mt-14">
            <SectionHeader
                :eyebrow="pick({ ar: 'معرض الصور المؤسسي', en: 'Institutional Photo Gallery', fr: 'Galerie institutionnelle' })"
                :title="pick({ ar: 'الأصول والصور المصرح بنشرها للجمهور', en: 'Publicly Cleared Institutional Visuals', fr: 'Visuels institutionnels autorisés' })"
            />
            <PhotoGalleryLightbox :items="gallery" />
        </div>
    </section>
</template>
