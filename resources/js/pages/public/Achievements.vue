<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import KpiDashboardPanel from '@/components/interactive/KpiDashboardPanel.vue';
import { useLocale } from '@/composables/useLocale';
import type { IndicatorMetric, InstitutionalProfile } from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
    indicators: IndicatorMetric[];
}>();

const { pick } = useLocale();
</script>

<template>
    <Head :title="pick({ ar: 'الإنجازات والإحصائيات', en: 'Achievements & Statistics', fr: 'Réalisations & Statistiques' })" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="profile.heroEyebrow"
            :title="pick({ ar: 'لوحة الإنجازات ومؤشرات النشاط', en: 'Achievements & Activity Indicators', fr: 'Réalisations & Indicateurs d’activité' })"
            :description="pick({ ar: 'عرض بصري للمؤشرات المعتمدة (الهيئات المساهمة، المواد المتبادلة، ساعات البث، ومؤشرات المنظومات) مع قابلية التحديث الدوري من لوحة التحكم.', en: 'Visual KPI panel covering contributing organizations, exchanged items, broadcast hours, and platform metrics, editable periodically through the CMS.', fr: 'Tableau de bord visuel des indicateurs approuvés (organismes contributeurs, volumes, heures, systèmes), modifiable périodiquement via le CMS.' })"
        />

        <KpiDashboardPanel :indicators="indicators" />
    </section>
</template>
