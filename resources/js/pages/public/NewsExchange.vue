<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Radio, Tv, ShieldCheck } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import RightsPolicyBanner from '@/components/public/RightsPolicyBanner.vue';
import { useLocale } from '@/composables/useLocale';
import type { InstitutionalProfile, TechnicalSystemItem } from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
    systems: TechnicalSystemItem[];
}>();

const { pick } = useLocale();
</script>

<template>
    <Head :title="pick({ ar: 'التبادل الإخباري', en: 'News Exchange', fr: 'Échange d’Informations' })" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="profile.heroEyebrow"
            :title="pick({ ar: 'منظومة التبادل الإخباري الإذاعي والتلفزيوني', en: 'Radio & Television News Exchange Services', fr: 'Services d’échange d’informations radio et TV' })"
            :description="profile.mandateSummary"
        />

        <div v-reveal class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 shadow-sm dark:border-slate-800">
            <img src="/images/editorial/tech-menos-cloud.webp" alt="ASBU News Exchange" class="h-64 w-full object-cover sm:h-72" />
        </div>

        <div v-reveal="{ delay: 80 }" class="mb-8">
            <RightsPolicyBanner :notice="profile.rightsPolicyNotice" />
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div v-reveal class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Radio class="mb-3 h-6 w-6 text-asbu-primary dark:text-asbu-gold" />
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'التبادل الإخباري الإذاعي', en: 'Radio News Exchange', fr: 'Échange d’informations radio' }) }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'تنظيم التبادلات الإذاعية اليومية والتغطيات الصوتية المشتركة بين الإذاعات العربية الأعضاء (coord.radio@asbumenos.net) عبر شبكة المينوس والويب.', en: 'Coordinating daily radio news contributions and shared audio coverage among member Arab radio stations (coord.radio@asbumenos.net).', fr: 'Coordination quotidienne des contributions radio et couvertures sonores partagées (coord.radio@asbumenos.net).' }) }}
                </p>
            </div>

            <div v-reveal="{ delay: 90 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Tv class="mb-3 h-6 w-6 text-asbu-primary dark:text-asbu-gold" />
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'التبادل الإخباري التلفزيوني (SD / HD)', en: 'Television News Exchange (SD / HD)', fr: 'Échange d’informations TV (SD / HD)' }) }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'إدامة التبادلات التلفزيونية اليومية عبر قنوات HDTV على عرب سات ويوتلسات وشبكة MENOS، مع نظام الحجوزات (bookings@asbucenter.dz) والتنسيق التلفزيوني (coord@asbucenter.dz).', en: 'Sustaining 24/7 SD and HD television exchanges on Arabsat/Eutelsat, MENOS, and ASBU Cloud with DTV Booking (bookings@asbucenter.dz) and TV coordination (coord@asbucenter.dz).', fr: 'Échanges TV 24/7 sur Arabsat/Eutelsat, MENOS et ASBU Cloud avec réservations DTV (bookings@asbucenter.dz) et coordination TV (coord@asbucenter.dz).' }) }}
                </p>
            </div>
        </div>

        <div class="mt-8 grid gap-5 md:grid-cols-3">
            <div
                v-for="(sys, idx) in systems"
                :key="sys.code"
                v-reveal="{ delay: idx * 80 }"
                class="asbu-glass rounded-2xl p-5 transition hover:-translate-y-1 hover:border-asbu-gold/60"
            >
                <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-asbu-secondary dark:text-sky-400">
                    <ShieldCheck class="h-4 w-4" />
                    <span>{{ sys.tag }}</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-white">{{ sys.name }}</h4>
                <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ sys.summary }}</p>
            </div>
        </div>
    </section>
</template>
