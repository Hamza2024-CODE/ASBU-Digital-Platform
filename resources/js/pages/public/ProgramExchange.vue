<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Film, Users2, Layers } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import RightsPolicyBanner from '@/components/public/RightsPolicyBanner.vue';
import { useLocale } from '@/composables/useLocale';
import type { InstitutionalProfile } from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
}>();

const { pick } = useLocale();
</script>

<template>
    <Head :title="pick({ ar: 'التبادل البرامجي والإنتاج المشترك', en: 'Program Exchange & Co-Production', fr: 'Échange de programmes et coproduction' })" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="profile.heroEyebrow"
            :title="pick({ ar: 'التبادل البرامجي والإنتاج المشترك', en: 'Program Exchange & Co-Production', fr: 'Échange de programmes et coproduction' })"
            :description="pick({ ar: 'تنسيق تبادل البرامج الثقافية والوثائقية والرياضية والتربوية ومشاريع الإنتاج المشترك بين الهيئات العربية الأعضاء.', en: 'Coordinating cultural, documentary, and thematic program exchanges alongside joint production initiatives across ASBU members.', fr: 'Coordination des échanges de programmes thématiques et des projets de coproduction entre organismes membres.' })"
        />

        <div v-reveal class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 shadow-sm dark:border-slate-800">
            <img src="/images/editorial/program-studio.webp" alt="ASBU Program Studio" class="h-64 w-full object-cover sm:h-72" />
        </div>

        <div v-reveal="{ delay: 80 }" class="mb-8">
            <RightsPolicyBanner :notice="profile.rightsPolicyNotice" />
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div v-reveal="{ delay: 0 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Film class="mb-3 h-6 w-6 text-asbu-primary dark:text-asbu-gold" />
                <h3 class="font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'مجالات تبادل البرامج', en: 'Program Exchange Domains', fr: 'Domaines d’échange' }) }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'توفير منصة تنسيق موحدة لتبادل البرامج الإذاعية والتلفزيونية العربية وفق اللوائح المعتمدة لدى الاتحاد.', en: 'Structured coordination for circulating member radio and TV programs under ASBU regulations.', fr: 'Coordination structurée des échanges de programmes radio et TV selon les règlements de l’ASBU.' }) }}
                </p>
            </div>

            <div v-reveal="{ delay: 80 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Users2 class="mb-3 h-6 w-6 text-asbu-primary dark:text-asbu-gold" />
                <h3 class="font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'التعاون الإنتاجي المشترك', en: 'Co-Production Cooperation', fr: 'Coopération en coproduction' }) }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'تيسير الشراكات الإنتاجية بين الهيئات الأعضاء لإنجاز سلاسل وبرامج عربية مشتركة ذات جودة مهنية عالية.', en: 'Facilitating multi-broadcaster co-production projects across member media organizations.', fr: 'Facilitation de projets de coproduction conjoints entre les organismes membres.' }) }}
                </p>
            </div>

            <div v-reveal="{ delay: 160 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Layers class="mb-3 h-6 w-6 text-asbu-gold" />
                <h3 class="font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'المشاريع المنجزة والجارية', en: 'Completed & Active Initiatives', fr: 'Projets réalisés et en cours' }) }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'توثيق نتائج المبادرات البرامجية المشتركة والتقارير الدورية المصرح بنشرها عبر وحدة المنشورات.', en: 'Documenting approved co-production milestones and publicly cleared project reports.', fr: 'Documentation des résultats des initiatives conjointes et des rapports autorisés.' }) }}
                </p>
            </div>
        </div>
    </section>
</template>
