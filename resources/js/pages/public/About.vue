<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { History, Target, Compass, Landmark, Award, Video, CheckCircle2, Users } from '@lucide/vue';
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
        <div v-reveal="{ delay: 120 }" class="asbu-glass mt-10 rounded-2xl p-6 sm:p-8">
            <div class="flex flex-col gap-6 md:flex-row md:items-start">
                <div class="flex shrink-0 flex-col items-center gap-3">
                    <img
                        :src="profile.director.image || '/images/official/center-director.webp'"
                        :alt="profile.director.name"
                        class="h-52 w-44 rounded-2xl border-2 border-asbu-gold/50 object-cover object-top shadow-md"
                    />
                    <a
                        v-if="profile.youtubeChannel"
                        :href="profile.youtubeChannel"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-red-500/30 bg-red-600/10 px-3 py-1.5 text-xs font-bold text-red-700 transition hover:bg-red-600/20 dark:text-red-300"
                    >
                        <Video class="h-4 w-4" />
                        <span>{{ pick({ ar: 'قناة MENOS الرسمية', en: 'MENOS YouTube', fr: 'Chaîne YouTube' }) }}</span>
                    </a>
                </div>
                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-asbu-primary/10 px-3 py-1 text-xs font-bold text-asbu-primary dark:bg-asbu-gold/15 dark:text-asbu-gold">
                            {{ profile.director.title }}
                        </span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            {{ pick({ ar: 'مواليد', en: 'Born', fr: 'Né en' }) }} {{ profile.director.birthYear }}
                        </span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            {{ profile.director.degree }}
                        </span>
                    </div>
                    <h3 class="mt-3 text-2xl font-extrabold text-slate-900 dark:text-white">{{ profile.director.name }}</h3>
                    <div class="mt-1.5 flex flex-wrap gap-3 text-xs font-semibold text-asbu-secondary dark:text-asbu-gold">
                        <span>{{ profile.director.electedDate }}</span>
                        <span>·</span>
                        <span>{{ profile.director.assumptionDate }}</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.director.bio }}</p>

                    <div class="mt-5">
                        <h4 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            {{ pick({ ar: 'أبرز المحطات والمسؤوليات المهنية', en: 'Key Leadership & Career Milestones', fr: 'Parcours et responsabilités clés' }) }}
                        </h4>
                        <ul class="grid gap-2 sm:grid-cols-2">
                            <li
                                v-for="step in profile.director.careerMilestones"
                                :key="step"
                                class="flex items-start gap-2 rounded-xl bg-white/60 px-3 py-2 text-xs font-medium text-slate-700 dark:bg-slate-900/60 dark:text-slate-200"
                            >
                                <CheckCircle2 class="mt-0.5 h-3.5 w-3.5 shrink-0 text-asbu-primary dark:text-asbu-gold" />
                                <span>{{ step }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- What is ASBU Union (ما هو الاتحاد) -->
        <div v-reveal="{ delay: 140 }" class="asbu-glass mt-10 rounded-2xl p-6 sm:p-8">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-2xl border border-white/50 bg-slate-900 shadow-lg dark:border-white/10">
                        <img
                            :src="profile.union.headquartersImage"
                            :alt="profile.union.name"
                            class="h-80 w-full object-cover object-center sm:h-96"
                        />
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 rounded-full bg-asbu-gold/15 px-3 py-1 text-xs font-bold text-amber-800 dark:text-asbu-gold">
                        <Landmark class="h-3.5 w-3.5" />
                        <span>{{ profile.union.foundedLabel }}</span>
                    </div>
                    <h3 class="mt-3 text-2xl font-extrabold text-slate-900 dark:text-white">
                        {{ pick({ ar: 'ما هو اتحاد إذاعات الدول العربية (ASBU)؟', en: 'About the Arab States Broadcasting Union (ASBU)', fr: 'Qu’est-ce que l’ASBU ?' }) }}
                    </h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.union.summary }}</p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.union.sportsRightsNote }}</p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.union.menosSummary }}</p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span
                            v-for="award in profile.union.menosAwards"
                            :key="award"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-asbu-gold/40 bg-asbu-gold/10 px-3 py-1.5 text-xs font-bold text-amber-900 dark:text-amber-200"
                        >
                            <Award class="h-3.5 w-3.5 text-asbu-gold" />
                            <span>{{ award }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Union Membership Tiers -->
            <div class="mt-8 border-t border-slate-200/70 pt-6 dark:border-white/10">
                <h4 class="mb-4 flex items-center gap-2 text-sm font-extrabold text-slate-900 dark:text-white">
                    <Users class="h-4 w-4 text-asbu-primary dark:text-asbu-gold" />
                    <span>{{ pick({ ar: 'فئات العضوية في اتحاد إذاعات الدول العربية', en: 'ASBU Membership Categories', fr: 'Catégories de membres de l’ASBU' }) }}</span>
                </h4>
                <div class="grid gap-4 md:grid-cols-3">
                    <div
                        v-for="tier in profile.union.membershipTypes"
                        :key="tier.key"
                        class="rounded-2xl border border-slate-200/60 bg-white/60 p-4 dark:border-white/10 dark:bg-slate-900/60"
                    >
                        <h5 class="text-sm font-extrabold text-asbu-primary dark:text-asbu-gold">{{ tier.title }}</h5>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ tier.description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
