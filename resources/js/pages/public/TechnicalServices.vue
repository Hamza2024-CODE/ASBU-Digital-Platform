<script setup lang="ts">
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import { Cpu, CheckCircle2, Sparkles, AppWindow, FileDown, ExternalLink, Satellite } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import AsbuExchangesHubCard from '@/components/public/AsbuExchangesHubCard.vue';
import { useLocale } from '@/composables/useLocale';
import type {
    EngineeringDivisionItem,
    InnovationProjectItem,
    InstitutionalProfile,
    PublicationItem,
    TechnicalAppItem,
    TechnicalSystemItem,
} from '@/types/portal';

defineOptions({ layout: PublicLayout });

const props = defineProps<{
    profile: InstitutionalProfile;
    systems: TechnicalSystemItem[];
    technicalApps: TechnicalAppItem[];
    engineeringDivisions: EngineeringDivisionItem[];
    technicalDocs: PublicationItem[];
    innovation: InnovationProjectItem[];
}>();

const { pick } = useLocale();
const activeTab = ref(props.systems[0]?.code ?? 'asbu-cloud');
</script>

<template>
    <Head :title="pick({ ar: 'الخدمات والمنظومات التقنية', en: 'Technical Services & Systems', fr: 'Services & Systèmes Techniques' })" />

    <PageHeroBanner
        accent="teal"
        image="/images/editorial/tech-menos-cloud.webp"
        :title="pick({ ar: 'القسم التقني والهندسة والمنظومات', en: 'Engineering Department & Broadcast Systems', fr: 'Département Technique & Systèmes' })"
        :description="pick({ ar: 'البنية التكنولوجية وتطبيقات الحجز والتشغيل والمساندة التقنية التي تؤمّن التبادل الإخباري والبرامجي على مدار الساعة.', en: 'Core engineering platforms, booking applications, satellite networks, and 24/7 NOC support infrastructure.', fr: 'Infrastructures techniques, applications de réservation et centre d’exploitation 24/7.' })"
    >
        <template #badge>
            <Satellite class="h-3.5 w-3.5 text-asbu-gold" />
            <span>MENOS · ASBU Cloud · DVB-S2 (6 Channels)</span>
        </template>
    </PageHeroBanner>

    <section class="mx-auto w-full px-4 py-10 sm:px-6 lg:px-10 xl:px-14">

        <div v-reveal class="mb-12">
            <AsbuExchangesHubCard
                :exchanges-url="profile.exchangesWebUrl"
                :facebook-url="profile.facebookUrl"
            />
        </div>

        <!-- Operational Web Applications (ASBU Exchanges, Radio Usage Schedule, DTV Booking & Planning, Support) -->
        <div class="mb-12">
            <h3 class="mb-4 flex items-center gap-2 text-lg font-extrabold text-slate-900 dark:text-white">
                <AppWindow class="h-5 w-5 text-asbu-primary dark:text-asbu-gold" />
                <span>{{ pick({ ar: 'التطبيقات التشغيلية للقسم التقني', en: 'Core Operational Applications', fr: 'Applications opérationnelles clés' }) }}</span>
            </h3>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="(app, idx) in technicalApps"
                    :key="app.key"
                    v-reveal="{ delay: idx * 70 }"
                    class="asbu-glass flex flex-col justify-between rounded-2xl p-5 transition hover:-translate-y-1 hover:border-asbu-gold/60"
                >
                    <div>
                        <div class="text-xs font-bold text-asbu-secondary dark:text-asbu-gold">{{ app.subtitle }}</div>
                        <h4 class="mt-1 text-base font-extrabold text-slate-900 dark:text-white" dir="ltr">{{ app.name }}</h4>
                        <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ app.description }}</p>
                    </div>
                    <div v-if="app.url" class="mt-3 pt-2">
                        <a
                            :href="app.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 text-xs font-bold text-asbu-primary hover:underline dark:text-asbu-gold"
                            dir="ltr"
                        >
                            <span>{{ app.url }}</span>
                            <ExternalLink class="h-3.5 w-3.5" />
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Interactive Systems Switcher -->
        <div class="mb-6 flex flex-wrap gap-2">
            <button
                v-for="sys in systems"
                :key="sys.code"
                type="button"
                class="rounded-xl px-4 py-2.5 text-sm font-bold transition"
                :class="
                    activeTab === sys.code
                        ? 'bg-asbu-primary text-white shadow-sm'
                        : 'border border-slate-200 bg-white text-slate-700 hover:border-asbu-secondary dark:border-slate-800 dark:bg-asbu-surface-dark dark:text-slate-200'
                "
                @click="activeTab = sys.code"
            >
                {{ sys.name }}
            </button>
        </div>

        <div
            v-for="sys in systems"
            v-show="activeTab === sys.code"
            :key="`panel-${sys.code}`"
            v-reveal
            class="asbu-glass rounded-2xl p-6 sm:p-8"
        >
            <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-asbu-primary/10 px-3 py-1 text-xs font-semibold text-asbu-primary dark:bg-sky-900/40 dark:text-sky-300">
                <Cpu class="h-4 w-4" />
                <span>{{ sys.tag }}</span>
            </div>
            <h3 class="text-2xl font-bold text-slate-900 dark:text-white">{{ sys.name }}</h3>
            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-300">
                {{ sys.summary }}
            </p>
            <ul class="mt-6 grid gap-3 sm:grid-cols-3">
                <li
                    v-for="cap in sys.capabilities"
                    :key="cap"
                    class="flex items-start gap-2 rounded-xl bg-slate-50 p-4 text-sm text-slate-700 dark:bg-slate-900 dark:text-slate-200"
                >
                    <CheckCircle2 class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600 dark:text-emerald-400" />
                    <span>{{ cap }}</span>
                </li>
            </ul>
        </div>

        <!-- Detailed 6 Engineering Divisions (NOC, MENOS Virtual, DVB-S2, ASBU-CLOUD, MENOS+, Support) -->
        <div class="mt-14">
            <SectionHeader
                :eyebrow="pick({ ar: 'الهندسة والتشغيل', en: 'Engineering Architecture', fr: 'Ingénierie & Exploitation' })"
                :title="pick({ ar: 'مركز التشغيل NOC والشبكات الساتلية والسحابية والدعم الفني', en: 'NOC / MCR, Satellite Channels, ASBU-CLOUD, MENOS+ & Support', fr: 'NOC / MCR, Canaux satellitaires, ASBU-CLOUD, MENOS+ & Support' })"
            />
            <div class="grid gap-6 md:grid-cols-2">
                <div
                    v-for="(div, idx) in engineeringDivisions"
                    :key="div.key"
                    v-reveal="{ delay: idx * 70 }"
                    class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60"
                >
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <Satellite class="h-5 w-5 text-asbu-primary dark:text-asbu-gold" />
                        <a
                            v-if="div.linkUrl"
                            :href="div.linkUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 rounded-full bg-asbu-gold/15 px-3 py-1 text-xs font-bold text-amber-800 hover:bg-asbu-gold/25 dark:text-asbu-gold"
                            dir="ltr"
                        >
                            <span>{{ div.linkLabel }}</span>
                            <ExternalLink class="h-3 w-3" />
                        </a>
                    </div>
                    <h4 class="text-lg font-extrabold text-slate-900 dark:text-white">{{ div.title }}</h4>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ div.summary }}</p>
                    <ul class="mt-4 space-y-2">
                        <li
                            v-for="item in div.highlights"
                            :key="item"
                            class="flex items-start gap-2 text-xs text-slate-700 dark:text-slate-200"
                        >
                            <CheckCircle2 class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600 dark:text-emerald-400" />
                            <span>{{ item }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Downloadable Official Engineering Documents -->
        <div v-if="technicalDocs.length > 0" class="mt-14">
            <SectionHeader
                :eyebrow="pick({ ar: 'وثائق العمل والتقارير الهندسية', en: 'Engineering Working Documents', fr: 'Documents & rapports techniques' })"
                :title="pick({ ar: 'الوثائق والتقارير التقنية المعتمدة (PDF)', en: 'Official Technical Specifications & Recommendations (PDF)', fr: 'Spécifications et recommandations techniques officielles (PDF)' })"
            />
            <div class="grid gap-5 md:grid-cols-2">
                <div
                    v-for="doc in technicalDocs"
                    :key="doc.id"
                    v-reveal
                    class="asbu-glass flex flex-col justify-between gap-4 rounded-2xl p-6"
                >
                    <div>
                        <span class="rounded bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            {{ doc.year }} · PDF
                        </span>
                        <h4 class="mt-2 text-base font-extrabold text-slate-900 dark:text-white">{{ doc.title }}</h4>
                        <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-300">{{ doc.summary }}</p>
                    </div>
                    <div v-if="doc.downloadUrl">
                        <a
                            :href="doc.downloadUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl bg-asbu-primary px-4 py-2 text-xs font-bold text-white transition hover:bg-asbu-secondary"
                        >
                            <FileDown class="h-4 w-4" />
                            <span>{{ pick({ ar: 'تحميل / استعراض الوثيقة PDF', en: 'Download / View PDF', fr: 'Télécharger / Consulter le PDF' }) }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Innovation & Development Space (Section 7.5 of Guiding Document) -->
        <div class="mt-14">
            <SectionHeader
                :eyebrow="pick({ ar: 'فضاء الابتكار والتطوير', en: 'Innovation & Development Space', fr: 'Espace Innovation & Développement' })"
                :title="pick({ ar: 'المشاريع الرقمية وتطبيقات الذكاء الاصطناعي في التبادل الإعلامي', en: 'Digital Projects & AI Directions in Media Exchange', fr: 'Projets numériques et IA dans l’échange médiatique' })"
            />

            <div class="grid gap-5 md:grid-cols-3">
                <div
                    v-for="(item, idx) in innovation"
                    :key="item.slug"
                    v-reveal="{ delay: idx * 90 }"
                    class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60"
                >
                    <div class="mb-3 inline-flex items-center gap-1.5 rounded-full bg-asbu-gold/15 px-3 py-1 text-xs font-semibold text-amber-800 dark:text-amber-300">
                        <Sparkles class="h-3.5 w-3.5" />
                        <span>{{ item.status }}</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ item.title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ item.description }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
