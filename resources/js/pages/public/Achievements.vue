<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Award, BarChart3 } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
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

    <PageHeroBanner
        accent="emerald"
        image="/images/official/asbu-center-hq.webp"
        :title="pick({ ar: 'لوحة الإنجازات ومؤشرات النشاط', en: 'Achievements & Activity Indicators', fr: 'Réalisations & Indicateurs d’activité' })"
        :description="pick({ ar: 'عرض بصري للمؤشرات الموثقة لأداء التبادل الإخباري والبرامجي والرياضي والتشغيل الثنائي عبر منظومات المركز.', en: 'Visual KPI panel capturing verified news, TV program, sports exchange volumes, and daily bilateral transmissions.', fr: 'Tableau de bord visuel des indicateurs vérifiés d’échange d’informations, de programmes, de sport et de liaisons bilatérales.' })"
    >
        <template #badge>
            <Award class="h-3.5 w-3.5 text-asbu-gold" />
            <span>{{ pick({ ar: 'مؤشرات الأداء المعتمدة', en: 'Verified Performance KPIs', fr: 'Indicateurs vérifiés' }) }}</span>
        </template>
        <template #actions>
            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/35 bg-emerald-500/20 px-4 py-2 text-xs font-bold text-emerald-100 backdrop-blur-md">
                <BarChart3 class="h-4 w-4 text-asbu-gold" />
                <span>MENOS · ASBU Cloud · DTV</span>
            </div>
        </template>
    </PageHeroBanner>

    <section class="mx-auto w-full px-4 py-10 sm:px-6 lg:px-10 xl:px-14">
        <div v-reveal>
            <KpiDashboardPanel :indicators="indicators" />
        </div>
    </section>
</template>
