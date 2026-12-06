<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Copy, ExternalLink, Eye, Layers, Plus, RotateCcw, Search, Trash2 } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    pages: Array<{
        id: number;
        code: string;
        sectionKey: string;
        status: string;
        templateKey: string;
        isPublished: boolean;
        isHome: boolean;
        sortOrder: number;
        revisionsCount: number;
        deletedAt: string | null;
        heroUrl: string | null;
        translations: Record<'ar' | 'en' | 'fr', { title: string; slug: string; sectionsCount: number }>;
    }>;
    showingTrashed: boolean;
    trashedCount: number;
}>();

const { adminDict, current, pick } = useAdminLocale();
const query = ref('');

const filteredPages = computed(() => {
    const q = query.value.trim().toLowerCase();
    if (!q) return props.pages;
    return props.pages.filter(
        (p) =>
            p.code.toLowerCase().includes(q) ||
            p.translations.ar.title.toLowerCase().includes(q) ||
            p.translations.en.title.toLowerCase().includes(q) ||
            p.translations.fr.title.toLowerCase().includes(q),
    );
});

function statusClass(status: string): string {
    if (status === 'published') return 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300';
    if (status === 'in_review') return 'bg-amber-500/15 text-amber-700 dark:text-amber-300';
    if (status === 'approved') return 'bg-cyan-500/15 text-cyan-700 dark:text-cyan-300';
    return 'bg-slate-500/15 text-slate-600 dark:text-slate-300';
}

function previewHref(p: (typeof props.pages)[number]): string {
    const slug = p.translations[current.value]?.slug || p.translations.ar.slug;
    if (p.isHome) return `/${current.value}`;
    return `/${current.value}/p/${slug}?preview=1`;
}

function moveToTrash(id: number): void {
    if (!confirm(pick({ ar: 'هل تريد نقل هذه الصفحة إلى سلة المحذوفات؟', en: 'Move this page to trash?', fr: 'Déplacer cette page vers la corbeille ?' }))) {
        return;
    }
    router.delete(`/admin/pages/${id}`);
}
</script>

<template>
    <Head :title="adminDict.nav.pages" />

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="flex items-center gap-2 text-xl font-extrabold text-asbu-primary dark:text-white">
                    <Layers class="h-5 w-5 text-asbu-gold" />
                    <span>{{ adminDict.nav.pages }}</span>
                </h1>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    {{ pick({ ar: 'إنشاء وتعديل وترتيب أقسام الصفحات وإدارتها بصرياً مع المعاينة والإصدارات.', en: 'Create, edit, structure sections visually, preview, publish, and restore page revisions.', fr: 'Créer, modifier, structurer les sections, prévisualiser et restaurer les versions.' }) }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <Link
                    :href="showingTrashed ? '/admin/pages' : '/admin/pages?trashed=1'"
                    class="inline-flex items-center gap-1.5 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:border-asbu-gold dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
                >
                    <Trash2 class="h-3.5 w-3.5 text-rose-500" />
                    <span>
                        {{ showingTrashed ? pick({ ar: 'الصفحات النشطة', en: 'Active Pages', fr: 'Pages actives' }) : `${pick({ ar: 'سلة المحذوفات', en: 'Trash', fr: 'Corbeille' })} (${trashedCount})` }}
                    </span>
                </Link>

                <Link
                    href="/admin/pages/create"
                    class="inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-4 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:-translate-y-0.5"
                >
                    <Plus class="h-4 w-4" />
                    <span>{{ pick({ ar: 'إنشاء صفحة جديدة', en: 'New Page', fr: 'Nouvelle page' }) }}</span>
                </Link>
            </div>
        </div>

        <div class="relative max-w-md">
            <Search class="pointer-events-none absolute top-1/2 start-3.5 h-4 w-4 -translate-y-1/2 text-slate-400" />
            <input
                v-model="query"
                type="search"
                :placeholder="pick({ ar: 'ابحث عن صفحة...', en: 'Search pages...', fr: 'Rechercher une page...' })"
                class="w-full rounded-2xl border border-slate-200 bg-white py-2.5 ps-10 pe-4 text-xs font-medium dark:border-slate-800 dark:bg-slate-900"
            />
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <div
                v-for="p in filteredPages"
                :key="p.id"
                class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white/90 p-5 shadow-sm backdrop-blur-xl transition hover:-translate-y-0.5 hover:border-asbu-gold/60 dark:border-slate-800 dark:bg-[#0E1A2E]/90"
            >
                <div>
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold" :class="statusClass(p.status)">
                            {{ adminDict.dashboard.statuses[p.status] || p.status }}
                        </span>
                        <span class="font-mono text-[11px] text-slate-400">{{ p.translations.ar.sectionsCount }} {{ pick({ ar: 'أقسام', en: 'blocks', fr: 'blocs' }) }} · v{{ p.revisionsCount }}</span>
                    </div>

                    <h2 class="text-base font-extrabold text-asbu-primary dark:text-white">
                        {{ p.translations[current]?.title || p.translations.ar.title }}
                    </h2>
                    <div dir="ltr" class="mt-1 font-mono text-[11px] text-slate-500">
                        /{{ current }}/p/{{ p.translations[current]?.slug || p.translations.ar.slug }}
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4 text-xs dark:border-slate-800">
                    <template v-if="!showingTrashed">
                        <Link
                            :href="`/admin/pages/${p.id}/edit`"
                            class="inline-flex items-center gap-1 rounded-xl bg-asbu-primary px-3 py-1.5 font-bold text-white hover:bg-asbu-secondary"
                        >
                            <span>{{ pick({ ar: 'بناء وتحرير', en: 'Build / Edit', fr: 'Éditer' }) }}</span>
                        </Link>
                        <a
                            :href="previewHref(p)"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-bold text-slate-700 hover:border-asbu-gold dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                        >
                            <Eye class="h-3.5 w-3.5" />
                            <ExternalLink class="h-3 w-3" />
                        </a>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-bold text-slate-700 hover:border-asbu-gold dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                            :title="pick({ ar: 'نسخ الصفحة', en: 'Duplicate', fr: 'Dupliquer' })"
                            @click="router.post(`/admin/pages/${p.id}/duplicate`)"
                        >
                            <Copy class="h-3.5 w-3.5" />
                        </button>
                        <button
                            v-if="!p.isHome"
                            type="button"
                            class="ms-auto rounded-xl bg-rose-50 p-1.5 text-rose-600 hover:bg-rose-100 dark:bg-rose-950/40"
                            @click="moveToTrash(p.id)"
                        >
                            <Trash2 class="h-3.5 w-3.5" />
                        </button>
                    </template>
                    <template v-else>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-1.5 font-bold text-white"
                            @click="router.post(`/admin/pages/${p.id}/restore`)"
                        >
                            <RotateCcw class="h-3.5 w-3.5" />
                            <span>{{ pick({ ar: 'استعادة من السلة', en: 'Restore', fr: 'Restaurer' }) }}</span>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>
