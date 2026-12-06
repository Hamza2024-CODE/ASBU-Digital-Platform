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
        <div v-reveal>
            <SectionHeader
                :eyebrow="profile.heroEyebrow"
                :title="pick({ ar: 'عن المركز العربي لتبادل الأخبار والبرامج', en: 'About the Arab News and Programs Exchange Center', fr: 'À propos du Centre Arabe d’Échange d’Informations et de Programmes' })"
                :description="profile.historySummary"
            />
        </div>

        <div v-reveal class="relative mb-8 overflow-hidden rounded-2xl border border-white/50 bg-slate-900 shadow-lg dark:border-white/10">
            <img
                :src="profile.hqImage || '/images/official/asbu-center-hq.webp'"
                :alt="profile.heroTitle"
                class="h-64 w-full object-cover object-center sm:h-96"
            />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/80 via-slate-950/30 to-transparent px-5 py-4 text-xs font-semibold text-white/90 sm:text-sm">
                {{ profile.contact.city }}
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div v-reveal="{ delay: 0 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <History class="mb-3 h-6 w-6 text-asbu-primary dark:text-asbu-gold" />
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'النشأة والتطور والارتباط باتحاد إذاعات الدول العربية', en: 'Origin, Evolution & ASBU Institutional Affiliation', fr: 'Genèse, évolution et affiliation à l’ASBU' }) }}
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.historySummary }}</p>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.mandateSummary }}</p>
            </div>

            <div v-reveal="{ delay: 80 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Landmark class="mb-3 h-6 w-6 text-asbu-primary dark:text-asbu-gold" />
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'الدور ضمن منظومة الاتحاد', en: 'Role Within the ASBU Ecosystem', fr: 'Rôle au sein du système ASBU' }) }}
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{
                        pick({
                            ar: 'يعمل المركز بدوائره الإدارية والتنسيقية والتقنية في مركز بوشاوي بالجزائر بوصفه ذراعاً تخصصياً تابعاً لاتحاد إذاعات الدول العربية لتنظيم التبادلات الإخبارية والبرامجية وتقديم المساندة التقنية للهيئات الأعضاء، وتمثيل جسر تفاعل مع الاتحادات السمعية البصرية العالمية.',
                            en: 'Operating from Bouchaoui Center in Algiers as a specialized center affiliated with ASBU, its administrative, coordination, and engineering desks manage daily audiovisual exchanges and bridge cooperation with international broadcasting unions.',
                            fr: 'Opérant depuis le Centre de Bouchaoui à Alger comme entité spécialisée affiliée à l’ASBU, le Centre coordonne les échanges audiovisuels quotidiens et assure la liaison avec les unions mondiales.',
                        })
                    }}
                </p>
            </div>

            <div v-reveal="{ delay: 140 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Compass class="mb-3 h-6 w-6 text-asbu-secondary dark:text-sky-300" />
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'الرؤية', en: 'Vision', fr: 'Vision' }) }}
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.vision }}</p>
            </div>

            <div v-reveal="{ delay: 200 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Target class="mb-3 h-6 w-6 text-asbu-gold" />
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'الرسالة والأهداف', en: 'Mission & Objectives', fr: 'Mission & Objectifs' }) }}
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.mission }}</p>
            </div>
        </div>

        <!-- Management / Director Card -->
        <div v-reveal="{ delay: 120 }" class="asbu-glass mt-8 rounded-2xl p-6 sm:p-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <img
                    :src="profile.director.image || '/images/official/center-director.webp'"
                    :alt="profile.director.name"
                    class="h-44 w-36 shrink-0 self-center rounded-2xl border-2 border-asbu-gold/50 object-cover object-top shadow-md sm:self-start"
                />
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-asbu-secondary dark:text-asbu-gold">{{ profile.director.title }}</div>
                    <h3 class="mt-1 text-xl font-extrabold text-slate-900 dark:text-white">{{ profile.director.name }}</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.director.bio }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
