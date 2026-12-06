<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import { FileText, ShieldCheck, Search, FileDown, BookOpen } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
import RightsPolicyBanner from '@/components/public/RightsPolicyBanner.vue';
import { useLocale } from '@/composables/useLocale';
import type { InstitutionalProfile, PublicationItem } from '@/types/portal';

defineOptions({ layout: PublicLayout });

const props = defineProps<{
    profile: InstitutionalProfile;
    publications: PublicationItem[];
}>();

const { dict, pick } = useLocale();
const filterText = ref('');
const selectedType = ref<'all' | 'pdf' | 'report' | 'study' | 'charter'>('all');

const filteredPublications = computed(() => {
    const q = filterText.value.trim().toLowerCase();
    return props.publications.filter((p) => {
        if (selectedType.value === 'pdf' && !p.downloadUrl) return false;
        if (selectedType.value !== 'all' && selectedType.value !== 'pdf' && p.type !== selectedType.value) return false;
        if (!q) return true;
        return p.title.toLowerCase().includes(q) || p.summary.toLowerCase().includes(q);
    });
});
</script>

<template>
    <Head :title="pick({ ar: 'التقارير والمنشورات', en: 'Reports & Publications', fr: 'Rapports & Publications' })" />

    <PageHeroBanner
        accent="teal"
        image="/images/editorial/program-studio.webp"
        :title="pick({ ar: 'مكتبة التقارير والمنشورات والأرشيف', en: 'Reports, Publications & Digital Archive', fr: 'Rapports, publications et archives numériques' })"
        :description="pick({ ar: 'التقارير الهندسية والإذاعية والمواثيق المعتمدة والدراسات التي يملك المركز صلاحية نشرها وتحميلها.', en: 'Official engineering reports, radio exchange charters, guidelines, and downloadable PDF studies authorized for dissemination.', fr: 'Rapports d’ingénierie, chartes des échanges radio, guides et études PDF autorisées à la diffusion.' })"
    >
        <template #badge>
            <BookOpen class="h-3.5 w-3.5 text-asbu-gold" />
            <span>{{ publications.length }} {{ pick({ ar: 'وثيقة ومنشور', en: 'Publications', fr: 'Publications' }) }}</span>
        </template>
    </PageHeroBanner>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div v-reveal class="mb-6">
            <RightsPolicyBanner :notice="profile.rightsPolicyNotice" />
        </div>

        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap gap-2">
                <button
                    v-for="tab in [
                        { key: 'all', label: pick({ ar: 'الكل', en: 'All', fr: 'Tout' }) },
                        { key: 'pdf', label: pick({ ar: 'PDF قابل للتحميل', en: 'Downloadable PDF', fr: 'PDF téléchargeables' }) },
                        { key: 'report', label: pick({ ar: 'تقارير', en: 'Reports', fr: 'Rapports' }) },
                        { key: 'study', label: pick({ ar: 'دراسات وأدلة', en: 'Studies & Guides', fr: 'Études & Guides' }) },
                        { key: 'charter', label: pick({ ar: 'مواثيق', en: 'Charters', fr: 'Chartes' }) },
                    ]"
                    :key="tab.key"
                    type="button"
                    class="rounded-full px-4 py-2 text-xs font-bold transition"
                    :class="
                        selectedType === tab.key
                            ? 'bg-gradient-to-r from-[#0F4C5C] to-[#1B365D] text-white shadow-md'
                            : 'asbu-glass text-slate-700 hover:border-asbu-gold/60 dark:text-slate-200'
                    "
                    @click="selectedType = tab.key as typeof selectedType"
                >
                    {{ tab.label }}
                </button>
            </div>

            <div class="relative w-full sm:max-w-xs">
                <Search class="pointer-events-none absolute start-3.5 top-2.5 h-4 w-4 text-slate-400" />
                <input
                    v-model="filterText"
                    type="search"
                    :placeholder="pick({ ar: 'تصفية التقارير والمنشورات...', en: 'Filter reports & publications...', fr: 'Filtrer les publications...' })"
                    class="asbu-glass w-full rounded-full py-2 pe-4 ps-10 text-sm focus:border-asbu-primary focus:outline-none"
                />
            </div>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div
                v-for="(pub, idx) in filteredPublications"
                :key="pub.id"
                v-reveal="{ delay: idx * 80 }"
                class="asbu-glass group relative flex items-start gap-4 overflow-hidden rounded-2xl p-6 transition duration-300 hover:-translate-y-1 hover:border-asbu-gold/70 hover:shadow-xl"
            >
                <div
                    class="absolute inset-x-0 top-0 h-1"
                    :class="pub.downloadUrl ? 'bg-gradient-to-r from-emerald-500 to-teal-500' : 'bg-gradient-to-r from-[#1B365D] to-[#C4A462]'"
                    aria-hidden="true"
                ></div>

                <div
                    class="rounded-xl p-3 shadow-xs transition group-hover:scale-105"
                    :class="pub.downloadUrl ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-asbu-primary/10 text-asbu-primary dark:bg-sky-900/40 dark:text-sky-300'"
                >
                    <FileText class="h-6 w-6" />
                </div>
                <div class="flex-1">
                    <div class="mb-2 flex flex-wrap items-center gap-2 text-xs">
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            {{ pub.year }} · {{ pub.type.toUpperCase() }}
                        </span>
                        <span v-if="pub.rightsCleared" class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2.5 py-0.5 font-semibold text-emerald-700 dark:text-emerald-400">
                            <ShieldCheck class="h-3.5 w-3.5" />
                            {{ dict.rightsClearedBadge }}
                        </span>
                        <span v-if="pub.isSample" class="rounded-full bg-amber-50 px-2 py-0.5 text-amber-800 dark:bg-amber-950/60 dark:text-amber-200">
                            {{ dict.sampleBadge }}
                        </span>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">{{ pub.title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ pub.summary }}</p>
                    <div v-if="pub.downloadUrl" class="mt-4">
                        <a
                            :href="pub.downloadUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#1B365D] to-[#0F4C5C] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:brightness-110"
                        >
                            <FileDown class="h-4 w-4" />
                            <span>{{ pick({ ar: 'تحميل / قراءة الوثيقة PDF', en: 'Download / View PDF', fr: 'Télécharger / Lire le PDF' }) }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
