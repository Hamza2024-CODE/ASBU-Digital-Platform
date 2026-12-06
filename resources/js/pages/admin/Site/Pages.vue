<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Copy, ExternalLink, Eye, Layers, Pencil, Plus, RotateCcw, Search, Trash2 } from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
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
const viewMode = ref<'cards' | 'table'>('cards');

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

const publishedCount = computed(() => props.pages.filter((p) => p.status === 'published').length);

function statusClass(status: string): string {
    if (status === 'published') return 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300';
    if (status === 'in_review') return 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300';
    if (status === 'approved') return 'bg-cyan-100 text-cyan-800 dark:bg-cyan-950/60 dark:text-cyan-300';
    return 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300';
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
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="Layers"
            accent="sky"
            :title="adminDict.nav.pages"
            :subtitle="pick({ ar: 'إنشاء وتعديل وترتيب أقسام الصفحات وإدارتها بصرياً مع المعاينة والإصدارات.', en: 'Create, edit, structure sections visually, preview, publish, and restore page revisions.', fr: 'Créer, modifier, structurer les sections, prévisualiser et restaurer les versions.' })"
            :stats="[
                { label: pick({ ar: 'إجمالي الصفحات', en: 'Total Pages', fr: 'Pages' }), value: pages.length, tone: 'navy' },
                { label: pick({ ar: 'منشورة', en: 'Published', fr: 'Publiées' }), value: publishedCount, tone: 'emerald' },
                { label: pick({ ar: 'سلة المحذوفات', en: 'Trash', fr: 'Corbeille' }), value: trashedCount, tone: trashedCount > 0 ? 'rose' : 'sky' },
            ]"
        >
            <template #actions>
                <Link
                    :href="showingTrashed ? '/admin/pages' : '/admin/pages?trashed=1'"
                    class="inline-flex items-center gap-1.5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-extrabold text-rose-700 transition hover:bg-rose-100 dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-300"
                >
                    <Trash2 class="h-3.5 w-3.5" />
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
            </template>
        </AdminPageHeader>

        <!-- Search Bar Card -->
        <div class="rounded-2xl border border-slate-200/80 bg-white/95 p-3 shadow-xs dark:border-slate-800 dark:bg-[#0E1A2E]/95">
            <div class="relative max-w-md">
                <Search class="pointer-events-none absolute top-1/2 start-3.5 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input
                    v-model="query"
                    type="search"
                    :placeholder="pick({ ar: 'ابحث عن صفحة...', en: 'Search pages...', fr: 'Rechercher une page...' })"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2 ps-10 pe-4 text-xs font-medium dark:border-slate-700 dark:bg-slate-900"
                />
            </div>
        </div>

        <!-- CARDS VIEW -->
        <div v-if="viewMode === 'cards'" class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <div
                v-for="p in filteredPages"
                :key="p.id"
                class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm backdrop-blur-xl transition hover:-translate-y-0.5 hover:border-asbu-gold/60 dark:border-slate-800 dark:bg-[#0E1A2E]/95"
            >
                <div>
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-extrabold" :class="statusClass(p.status)">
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
                            class="inline-flex items-center gap-1.5 rounded-xl border border-amber-200 bg-amber-50 px-3 py-1.5 font-extrabold text-amber-800 transition hover:bg-amber-500 hover:text-white dark:border-amber-800 dark:bg-amber-950/50 dark:text-amber-300"
                        >
                            <Pencil class="h-3.5 w-3.5" />
                            <span>{{ adminDict.ui.edit }}</span>
                        </Link>
                        <a
                            :href="previewHref(p)"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 rounded-xl border border-sky-200 bg-sky-50 px-2.5 py-1.5 font-bold text-sky-700 hover:bg-sky-600 hover:text-white dark:border-sky-800 dark:bg-sky-950/50 dark:text-sky-300"
                        >
                            <Eye class="h-3.5 w-3.5" />
                            <ExternalLink class="h-3 w-3" />
                        </a>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 rounded-xl border border-indigo-200 bg-indigo-50 px-2.5 py-1.5 font-bold text-indigo-700 hover:bg-indigo-600 hover:text-white dark:border-indigo-800 dark:bg-indigo-950/50 dark:text-indigo-300"
                            :title="pick({ ar: 'نسخ الصفحة', en: 'Duplicate', fr: 'Dupliquer' })"
                            @click="router.post(`/admin/pages/${p.id}/duplicate`)"
                        >
                            <Copy class="h-3.5 w-3.5" />
                        </button>
                        <button
                            v-if="!p.isHome"
                            type="button"
                            class="ms-auto inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 font-bold text-rose-700 transition hover:bg-rose-600 hover:text-white dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-300"
                            @click="moveToTrash(p.id)"
                        >
                            <Trash2 class="h-3.5 w-3.5" />
                            <span>{{ adminDict.ui.delete }}</span>
                        </button>
                    </template>
                    <template v-else>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-1.5 font-bold text-white hover:bg-emerald-700"
                            @click="router.post(`/admin/pages/${p.id}/restore`)"
                        >
                            <RotateCcw class="h-3.5 w-3.5" />
                            <span>{{ pick({ ar: 'استعادة من السلة', en: 'Restore', fr: 'Restaurer' }) }}</span>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- TABLE VIEW -->
        <div v-else class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead>
                        <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white">
                            <th class="px-5 py-3 text-start">{{ pick({ ar: 'الصفحة والرابط', en: 'Page & Path', fr: 'Page' }) }}</th>
                            <th class="px-5 py-3 text-center">{{ pick({ ar: 'الحالة', en: 'Status', fr: 'Statut' }) }}</th>
                            <th class="px-5 py-3 text-center">{{ pick({ ar: 'الأقسام والإصدار', en: 'Sections & Ver', fr: 'Blocs' }) }}</th>
                            <th class="px-5 py-3 text-end">{{ pick({ ar: 'الإجراءات', en: 'Actions', fr: 'Actions' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="p in filteredPages" :key="`tbl-${p.id}`" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-3.5">
                                <div class="font-extrabold text-asbu-primary dark:text-white">{{ p.translations[current]?.title || p.translations.ar.title }}</div>
                                <div dir="ltr" class="font-mono text-[11px] text-slate-400">/{{ current }}/p/{{ p.translations[current]?.slug || p.translations.ar.slug }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-extrabold" :class="statusClass(p.status)">
                                    {{ adminDict.dashboard.statuses[p.status] || p.status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center font-mono text-slate-600 dark:text-slate-300">
                                {{ p.translations.ar.sectionsCount }} blocks · v{{ p.revisionsCount }}
                            </td>
                            <td class="px-5 py-3.5 text-end">
                                <div class="inline-flex items-center gap-1.5">
                                    <template v-if="!showingTrashed">
                                        <Link :href="`/admin/pages/${p.id}/edit`" class="inline-flex items-center gap-1 rounded-xl border border-amber-200 bg-amber-50 px-2.5 py-1.5 font-extrabold text-amber-800 hover:bg-amber-500 hover:text-white">
                                            <Pencil class="h-3.5 w-3.5" />
                                            <span>{{ adminDict.ui.edit }}</span>
                                        </Link>
                                        <a :href="previewHref(p)" target="_blank" rel="noopener noreferrer" class="rounded-xl border border-sky-200 bg-sky-50 p-1.5 text-sky-700 hover:bg-sky-600 hover:text-white">
                                            <Eye class="h-3.5 w-3.5" />
                                        </a>
                                        <button type="button" class="rounded-xl border border-indigo-200 bg-indigo-50 p-1.5 text-indigo-700 hover:bg-indigo-600 hover:text-white" @click="router.post(`/admin/pages/${p.id}/duplicate`)">
                                            <Copy class="h-3.5 w-3.5" />
                                        </button>
                                        <button v-if="!p.isHome" type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="moveToTrash(p.id)">
                                            <Trash2 class="h-3.5 w-3.5" />
                                            <span>{{ adminDict.ui.delete }}</span>
                                        </button>
                                    </template>
                                    <template v-else>
                                        <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3 py-1.5 font-bold text-white" @click="router.post(`/admin/pages/${p.id}/restore`)">
                                            <RotateCcw class="h-3.5 w-3.5" />
                                            <span>{{ pick({ ar: 'استعادة', en: 'Restore', fr: 'Restaurer' }) }}</span>
                                        </button>
                                    </template>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
