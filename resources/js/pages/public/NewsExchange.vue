<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Radio, Tv, ShieldCheck, Users, Clock, Mail, Phone } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
import RightsPolicyBanner from '@/components/public/RightsPolicyBanner.vue';
import AsbuExchangesHubCard from '@/components/public/AsbuExchangesHubCard.vue';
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

    <PageHeroBanner
        accent="crimson"
        image="/images/editorial/tech-menos-cloud.webp"
        :title="pick({ ar: 'منظومة التبادل الإخباري الإذاعي والتلفزيوني', en: 'Radio & Television News Exchange Services', fr: 'Services d’échange d’informations radio et TV' })"
        :description="profile.mandateSummary"
    >
        <template #badge>
            <Radio class="h-3.5 w-3.5 text-amber-200" />
            <span>{{ profile.operationalTeams.tv.serviceHours }}</span>
        </template>
    </PageHeroBanner>

    <section class="mx-auto w-full px-4 py-10 sm:px-6 lg:px-10 xl:px-14">

        <div v-reveal="{ delay: 80 }" class="mb-8">
            <RightsPolicyBanner :notice="profile.rightsPolicyNotice" />
        </div>

        <div v-reveal="{ delay: 110 }" class="mb-10">
            <AsbuExchangesHubCard
                :exchanges-url="profile.exchangesWebUrl"
                :facebook-url="profile.facebookUrl"
            />
        </div>

        <!-- Operational Metrics Summary Strip -->
        <div class="mb-8 grid gap-4 sm:grid-cols-3">
            <div v-reveal class="asbu-glass rounded-2xl p-5">
                <div class="text-xs font-bold text-asbu-secondary dark:text-asbu-gold">
                    {{ pick({ ar: 'التبادل الإخباري السنوي (MENOS & Cloud)', en: 'Annual News Exchanges', fr: 'Échanges d’actualités annuels' }) }}
                </div>
                <div class="mt-1 text-3xl font-extrabold text-slate-900 dark:text-white">14,113</div>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'خبراً متبادلاً خلال دورة عام 2022 ضمن التدفق الإخباري الحر.', en: 'News items circulated across political, economic, security & cultural feeds.', fr: 'Sujets échangés sur MENOS et ASBU Cloud en 2022.' }) }}
                </p>
            </div>
            <div v-reveal="{ delay: 70 }" class="asbu-glass rounded-2xl p-5">
                <div class="text-xs font-bold text-asbu-secondary dark:text-asbu-gold">
                    {{ pick({ ar: 'التبادلات الرياضية المتنوعة', en: 'Annual Sports News Feeds', fr: 'Échanges sportifs annuels' }) }}
                </div>
                <div class="mt-1 text-3xl font-extrabold text-slate-900 dark:text-white">897</div>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'مقابل 467 خبراً في العام السابق، إلى جانب البطولات الإقليمية والآسيوية والإفريقية.', en: 'Nearly double the prior year’s 467 items across multi-sport events.', fr: 'Presque le double des 467 sujets de l’année précédente.' }) }}
                </p>
            </div>
            <div v-reveal="{ delay: 140 }" class="asbu-glass rounded-2xl p-5">
                <div class="text-xs font-bold text-asbu-secondary dark:text-asbu-gold">
                    {{ pick({ ar: 'حركة الثنائيات اليومية', en: 'Daily Bilateral Transmissions', fr: 'Liaisons bilatérales quotidiennes' }) }}
                </div>
                <div class="mt-1 text-3xl font-extrabold text-slate-900 dark:text-white">8h / day</div>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'بمعدل 8 ساعات يومياً عبر MENOS وASBU DTV وMENOS Cloud.', en: 'Daily bilateral satellite and cloud transmissions at preferential member rates.', fr: 'Moyenne quotidienne de 8h sur MENOS, ASBU DTV et MENOS Cloud.' }) }}
                </p>
            </div>
        </div>

        <!-- Radio & TV Services Grid -->
        <div class="grid gap-6 md:grid-cols-2">
            <div v-reveal class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Radio class="mb-3 h-6 w-6 text-asbu-primary dark:text-asbu-gold" />
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'التبادلات الإذاعية والتعاون الصوتي', en: 'Radio News & Program Exchange', fr: 'Échanges radiophoniques' }) }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.operationalTeams.radio.description }}</p>
                <div class="mt-3 text-xs font-semibold text-asbu-secondary dark:text-asbu-gold">{{ profile.operationalTeams.radio.summary }}</div>
            </div>

            <div v-reveal="{ delay: 90 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Tv class="mb-3 h-6 w-6 text-asbu-primary dark:text-asbu-gold" />
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'التبادلات التلفزيونية (SD / HD)', en: 'Television News Exchange (SD / HD)', fr: 'Échange d’informations TV (SD / HD)' }) }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ profile.operationalTeams.tv.description }}</p>
                <div class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 dark:text-emerald-400">
                    <Clock class="h-3.5 w-3.5" />
                    <span>{{ profile.operationalTeams.tv.serviceHours }}</span>
                </div>
            </div>
        </div>

        <!-- Operational Coordination Teams -->
        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            <!-- TV Coordination Team (8 members) -->
            <div v-reveal class="asbu-glass rounded-2xl p-6 lg:col-span-2">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/70 pb-3 dark:border-white/10">
                    <h4 class="flex items-center gap-2 text-base font-extrabold text-slate-900 dark:text-white">
                        <Users class="h-5 w-5 text-asbu-primary dark:text-asbu-gold" />
                        <span>{{ pick({ ar: 'فريق تنسيق التبادلات التلفزيونية', en: 'Television Exchange Coordination Team', fr: 'Équipe de coordination des échanges TV' }) }}</span>
                    </h4>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ profile.operationalTeams.tv.schedule }}</span>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div
                        v-for="member in profile.operationalTeams.tv.members"
                        :key="member.name"
                        class="rounded-xl bg-white/60 px-3.5 py-2.5 dark:bg-slate-900/60"
                    >
                        <div class="text-sm font-bold text-slate-900 dark:text-white">{{ member.name }}</div>
                        <div class="text-xs text-slate-600 dark:text-slate-400">{{ member.role }}</div>
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap gap-4 border-t border-slate-200/70 pt-3 text-xs text-slate-700 dark:border-white/10 dark:text-slate-300">
                    <span v-for="ph in profile.operationalTeams.tv.phones" :key="ph" class="inline-flex items-center gap-1" dir="ltr">
                        <Phone class="h-3.5 w-3.5 text-asbu-gold" />
                        {{ ph }}
                    </span>
                    <a :href="`mailto:${profile.operationalTeams.tv.email}`" class="inline-flex items-center gap-1 font-bold text-asbu-primary dark:text-asbu-gold">
                        <Mail class="h-3.5 w-3.5" />
                        {{ profile.operationalTeams.tv.email }}
                    </a>
                </div>
            </div>

            <!-- Radio Coordination Team -->
            <div v-reveal="{ delay: 90 }" class="asbu-glass rounded-2xl p-6">
                <h4 class="mb-4 flex items-center gap-2 border-b border-slate-200/70 pb-3 text-base font-extrabold text-slate-900 dark:text-white dark:border-white/10">
                    <Radio class="h-5 w-5 text-asbu-gold" />
                    <span>{{ pick({ ar: 'فريق التبادلات الإذاعية', en: 'Radio Exchange Team', fr: 'Équipe des échanges radio' }) }}</span>
                </h4>
                <div class="space-y-3">
                    <div
                        v-for="member in profile.operationalTeams.radio.members"
                        :key="member.name"
                        class="rounded-xl bg-white/60 px-3.5 py-2.5 dark:bg-slate-900/60"
                    >
                        <div class="text-sm font-bold text-slate-900 dark:text-white">{{ member.name }}</div>
                        <div class="text-xs text-slate-600 dark:text-slate-400">{{ member.role }}</div>
                    </div>
                </div>
                <div class="mt-4 space-y-2 border-t border-slate-200/70 pt-3 text-xs text-slate-700 dark:border-white/10 dark:text-slate-300">
                    <div v-for="ph in profile.operationalTeams.radio.phones" :key="ph" class="flex items-center gap-1.5" dir="ltr">
                        <Phone class="h-3.5 w-3.5 text-asbu-gold" />
                        <span>{{ ph }}</span>
                    </div>
                    <a :href="`mailto:${profile.operationalTeams.radio.email}`" class="flex items-center gap-1.5 font-bold text-asbu-primary dark:text-asbu-gold">
                        <Mail class="h-3.5 w-3.5" />
                        <span>{{ profile.operationalTeams.radio.email }}</span>
                    </a>
                </div>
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
