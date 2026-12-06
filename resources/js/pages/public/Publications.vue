<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import { FileText, ShieldCheck, Search, FileDown } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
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

const filteredPublications = computed(() => {
    const q = filterText.value.trim().toLowerCase();
    if (!q) return props.publications;
    return props.publications.filter(
        (p) => p.title.toLowerCase().includes(q) || p.summary.toLowerCase().includes(q),
    );
});
</script>

<template>
    <Head :title="pick({ ar: 'التقارير والمنشورات', en: 'Reports & Publications', fr: 'Rapports & Publications' })" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="profile.heroEyebrow"
            :title="pick({ ar: 'مكتبة التقارير والمنشورات والأرشيف', en: 'Reports, Publications & Digital Archive', fr: 'Rapports, publications et archives numériques' })"
            :description="pick({ ar: 'التقارير السنوية والدورية والوثائق التعريفية والدراسات التي يملك المركز صلاحية نشرها.', en: 'Annual and periodic reports, informational brochures, and studies authorized for public dissemination.', fr: 'Rapports annuels et périodiques, documents institutionnels et études autorisées à la diffusion.' })"
        />

        <div class="mb-6">
            <RightsPolicyBanner :notice="profile.rightsPolicyNotice" />
        </div>

        <div class="relative mb-6 max-w-md">
            <Search class="pointer-events-none absolute start-3 top-2.5 h-4 w-4 text-slate-400" />
            <input
                v-model="filterText"
                type="search"
                :placeholder="pick({ ar: 'تصفية التقارير والمنشورات...', en: 'Filter reports & publications...', fr: 'Filtrer les publications...' })"
                class="w-full rounded-xl border border-slate-300 bg-white py-2 pe-4 ps-9 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-asbu-surface-dark"
            />
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div
                v-for="(pub, idx) in filteredPublications"
                :key="pub.id"
                v-reveal="{ delay: idx * 80 }"
                class="asbu-glass flex items-start gap-4 rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60"
            >
                <div class="rounded-xl bg-asbu-primary/10 p-3 text-asbu-primary dark:bg-sky-900/40 dark:text-sky-300">
                    <FileText class="h-6 w-6" />
                </div>
                <div class="flex-1">
                    <div class="mb-2 flex flex-wrap items-center gap-2 text-xs">
                        <span class="rounded bg-slate-100 px-2.5 py-0.5 font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            {{ pub.year }} · {{ pub.type.toUpperCase() }}
                        </span>
                        <span v-if="pub.rightsCleared" class="inline-flex items-center gap-1 text-emerald-700 dark:text-emerald-400">
                            <ShieldCheck class="h-3.5 w-3.5" />
                            {{ dict.rightsClearedBadge }}
                        </span>
                        <span v-if="pub.isSample" class="rounded bg-amber-50 px-2 py-0.5 text-amber-800 dark:bg-amber-950/60 dark:text-amber-200">
                            {{ dict.sampleBadge }}
                        </span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ pub.title }}</h3>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ pub.summary }}</p>
                    <div v-if="pub.downloadUrl" class="mt-4">
                        <a
                            :href="pub.downloadUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl bg-asbu-primary px-4 py-2 text-xs font-bold text-white transition hover:bg-asbu-secondary"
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
