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

    <section class="mx-auto w-full px-4 py-10 sm:px-6 lg:px-10 xl:px-14">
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

        <div class="grid gap-6 md:grid-cols-2">
            <article
                v-for="(pub, idx) in filteredPublications"
                :key="pub.id"
                v-reveal="{ delay: idx * 80 }"
                class="group relative flex flex-col overflow-hidden rounded-2xl border border-[#1B365D]/14 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-asbu-gold hover:shadow-xl sm:flex-row dark:border-slate-800 dark:bg-[#0D1A2E]"
            >
                <div
                    class="absolute inset-x-0 top-0 z-10 h-[3px] origin-start scale-x-50 bg-gradient-to-r from-[#1B365D] via-[#0E7490] to-[#C4A462] transition-transform duration-300 group-hover:scale-x-100"
                    aria-hidden="true"
                ></div>

                <div class="relative h-48 w-full shrink-0 overflow-hidden bg-slate-900 sm:h-auto sm:w-44">
                    <img
                        :src="pub.image || '/images/official/asbu-center-hq.webp'"
                        :alt="pub.title"
                        loading="lazy"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1626]/80 via-[#0B1626]/20 to-transparent"></div>
                    <span class="absolute bottom-3 start-3 inline-flex items-center gap-1 rounded-lg bg-[#0B1626]/85 px-2.5 py-1 font-mono text-[11px] font-bold text-asbu-gold backdrop-blur">
                        <FileText class="h-3.5 w-3.5" />
                        {{ pub.year }} · {{ pub.type.toUpperCase() }}
                    </span>
                </div>

                <div class="flex flex-1 flex-col justify-between p-5 transition-colors group-hover:bg-[#F9FBFF] dark:group-hover:bg-[#10203A]">
                    <div>
                        <div class="mb-2 flex flex-wrap items-center gap-2 text-xs">
                            <span v-if="pub.rightsCleared" class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2.5 py-0.5 font-semibold text-emerald-700 dark:text-emerald-400">
                                <ShieldCheck class="h-3.5 w-3.5" />
                                {{ dict.rightsClearedBadge }}
                            </span>
                            <span v-if="pub.isSample" class="rounded-full bg-amber-50 px-2 py-0.5 text-amber-800 dark:bg-amber-950/60 dark:text-amber-200">
                                {{ dict.sampleBadge }}
                            </span>
                        </div>
                        <h3 class="text-base font-extrabold text-[#11243E] transition-colors group-hover:text-[#1B365D] dark:text-white dark:group-hover:text-asbu-gold">{{ pub.title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ pub.summary }}</p>
                    </div>
                    <div v-if="pub.downloadUrl" class="mt-4 border-t border-slate-100 pt-3 dark:border-slate-800">
                        <a
                            :href="pub.downloadUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#1B365D] to-[#0E7490] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:brightness-110"
                        >
                            <FileDown class="h-4 w-4" />
                            <span>{{ pick({ ar: 'تحميل / قراءة الوثيقة PDF', en: 'Download / View PDF', fr: 'Télécharger / Lire le PDF' }) }}</span>
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </section>
</template>
