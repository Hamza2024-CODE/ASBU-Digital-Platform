<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Handshake, Building2 } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import InteractiveCooperationMap from '@/components/interactive/InteractiveCooperationMap.vue';
import { useLocale } from '@/composables/useLocale';
import type { CooperationNode, InstitutionalProfile } from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
    nodes: CooperationNode[];
}>();

const { pick } = useLocale();
</script>

<template>
    <Head :title="pick({ ar: 'التعاون والشراكات العربية والدولية', en: 'Arab & International Cooperation', fr: 'Coopération arabe et internationale' })" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="profile.heroEyebrow"
            :title="pick({ ar: 'التعاون والشراكات العربية والدولية', en: 'Arab & International Cooperation & Partnerships', fr: 'Coopération et partenariats arabes et internationaux' })"
            :description="pick({ ar: 'خريطة التعاون الإعلامي التفاعلية وشبكة الهيئات العربية والاتحادات الدولية الشريكة.', en: 'Interactive Media Cooperation Map connecting Arab member broadcasters and partner international broadcasting unions.', fr: 'Carte interactive de coopération reliant les organismes membres arabes et les unions internationales partenaires.' })"
        />

        <div v-reveal class="mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 shadow-sm dark:border-slate-800">
            <img src="/images/editorial/cooperation-summit.webp" alt="ASBU International Cooperation" class="h-64 w-full object-cover sm:h-72" />
        </div>

        <InteractiveCooperationMap :nodes="nodes" />

        <div class="mt-12 grid gap-6 md:grid-cols-2">
            <div v-reveal="{ delay: 0 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Building2 class="mb-3 h-6 w-6 text-asbu-primary dark:text-asbu-gold" />
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'الهيئات الإذاعية والتلفزيونية العربية الأعضاء', en: 'Arab Member Broadcasters', fr: 'Organismes membres arabes' }) }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'يتفاعل المركز يومياً مع الهيئات الإذاعية والتلفزيونية الأعضاء في اتحاد إذاعات الدول العربية لتنظيم التبادل وتطوير القدرات المهنية والتقنية.', en: 'Daily operational and institutional coordination with ASBU member radio and television organizations.', fr: 'Coordination opérationnelle et institutionnelle quotidienne avec les organismes membres de l’ASBU.' }) }}
                </p>
            </div>

            <div v-reveal="{ delay: 90 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Handshake class="mb-3 h-6 w-6 text-asbu-gold" />
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'الاتحادات والمنظمات الدولية الشريكة', en: 'Partner International Unions', fr: 'Unions internationales partenaires' }) }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'يعمل المركز في إطار علاقات الاتحاد الدولية بالتعاون مع EBU وABU وAUB/UAR في تبادل الخبرات والمشاريع والمبادرات المشتركة.', en: 'Collaborating within ASBU’s international mandate alongside sister unions including EBU, ABU, and AUB/UAR.', fr: 'Collaboration dans le cadre des relations internationales de l’ASBU avec l’UER, l’ABU et l’UAR.' }) }}
                </p>
            </div>
        </div>
    </section>
</template>
