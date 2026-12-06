<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { History, Target, Compass, Landmark } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import { useLocale } from '@/composables/useLocale';
import type { InstitutionalProfile } from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
}>();

const { pick } = useLocale();
</script>

<template>
    <Head :title="pick({ ar: 'عن المركز', en: 'About the Center', fr: 'À propos du Centre' })" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="profile.heroEyebrow"
            :title="pick({ ar: 'عن المركز العربي لتبادل الأخبار والبرامج', en: 'About the Arab News and Programs Exchange Center', fr: 'À propos du Centre Arabe d’Échange d’Informations et de Programmes' })"
            :description="profile.historySummary"
        />

        <div v-reveal class="mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 shadow-sm dark:border-slate-800">
            <img src="/images/editorial/hero-broadcast-hub.webp" alt="ASBU Center" class="h-64 w-full object-cover sm:h-80" />
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <History class="mb-3 h-6 w-6 text-asbu-primary dark:text-sky-400" />
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'النشأة والتطور والارتباط باتحاد إذاعات الدول العربية', en: 'Origin, Evolution & ASBU Institutional Affiliation', fr: 'Genèse, évolution et affiliation à l’ASBU' }) }}
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.historySummary }}</p>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.mandateSummary }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <Landmark class="mb-3 h-6 w-6 text-asbu-primary dark:text-sky-400" />
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'الدور ضمن منظومة الاتحاد', en: 'Role Within the ASBU Ecosystem', fr: 'Rôle au sein du système ASBU' }) }}
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{
                        pick({
                            ar: 'يعمل المركز بوصفه ذراعاً تخصصياً تابعاً لاتحاد إذاعات الدول العربية لتنظيم التبادلات الإخبارية والبرامجية وتقديم المساندة التقنية والتنسيقية للهيئات الأعضاء، وتمثيل جسر تفاعل مع الاتحادات السمعية البصرية العالمية.',
                            en: 'Operating as a specialized center affiliated with ASBU, the Center coordinates daily audiovisual exchanges, provides technical support to member broadcasters, and bridges cooperation with international broadcasting unions.',
                            fr: 'Agissant comme centre spécialisé affilié à l’ASBU, le Centre coordonne les échanges audiovisuels quotidiens, appuie techniquement les organismes membres et assure la liaison avec les unions mondiales.',
                        })
                    }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <Compass class="mb-3 h-6 w-6 text-asbu-secondary dark:text-sky-400" />
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'الرؤية', en: 'Vision', fr: 'Vision' }) }}
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.vision }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <Target class="mb-3 h-6 w-6 text-asbu-gold" />
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'الرسالة والأهداف', en: 'Mission & Objectives', fr: 'Mission & Objectifs' }) }}
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.mission }}</p>
            </div>
        </div>
    </section>
</template>
