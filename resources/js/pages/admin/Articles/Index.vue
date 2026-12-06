<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { FileText, Pencil, Plus, ShieldCheck, Trash2 } from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const { adminDict, pick } = useAdminLocale();
const viewMode = ref<'cards' | 'table'>('table');

defineProps<{
    articles: {
        data: Array<{
            id: number;
            status: string;
            contentScope: string;
            publicClearanceConfirmed: boolean;
            authorName: string | null;
            categoryName: string;
            publishedAt: string | null;
            translations: Record<'ar' | 'en' | 'fr', { title: string | null; status: string }>;
        }>;
    };
    activeStatus: string;
    statuses: string[];
}>();

function statusBadgeClass(status: string): string {
    if (status === 'published') return 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300';
    if (status === 'in_review') return 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300';
    if (status === 'approved') return 'bg-sky-100 text-sky-800 dark:bg-sky-950/60 dark:text-sky-300';
    if (status === 'scheduled') return 'bg-cyan-100 text-cyan-800 dark:bg-cyan-950/60 dark:text-cyan-300';
    return 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300';
}
</script>

<template>
    <Head :title="adminDict.modules.articlesTitle" />

    <div class="space-y-6">
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="FileText"
            accent="indigo"
            :title="adminDict.modules.articlesHeading"
            :subtitle="pick({ ar: 'إدارة الأخبار والمقالات ثلاثية اللغات عبر مسار المراجعة والاعتماد والنشر.', en: 'Manage trilingual newsroom articles, clearance status, and workflow transitions.', fr: 'Gérez les actualités trilingues et le flux éditorial.' })"
            :stats="[
                { label: pick({ ar: 'المعروض', en: 'Showing', fr: 'Affichés' }), value: articles.data.length, tone: 'navy' },
            ]"
        >
            <template #actions>
                <Link href="/admin/articles/create" class="inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-4 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:-translate-y-0.5">
                    <Plus class="h-4 w-4" />
                    <span>{{ adminDict.dashboard.newArticle }}</span>
                </Link>
            </template>
        </AdminPageHeader>

        <!-- Filter Pills Card -->
        <div class="flex flex-wrap gap-2 rounded-2xl border border-slate-200/80 bg-white/95 p-3 shadow-xs dark:border-slate-800 dark:bg-[#0E1A2E]/95">
            <Link
                href="/admin/articles"
                class="rounded-xl px-3.5 py-1.5 text-xs font-bold transition"
                :class="activeStatus === 'all' ? 'bg-asbu-primary text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-900 dark:text-slate-200'"
            >
                {{ pick({ ar: 'الكل', en: 'All', fr: 'Tous' }) }}
            </Link>
            <Link
                v-for="s in statuses"
                :key="s"
                :href="`/admin/articles?status=${s}`"
                class="rounded-xl px-3.5 py-1.5 text-xs font-bold transition"
                :class="activeStatus === s ? 'bg-asbu-primary text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-900 dark:text-slate-200'"
            >
                {{ adminDict.dashboard.statuses[s] || s.replace('_', ' ') }}
            </Link>
        </div>

        <!-- TABLE VIEW -->
        <div v-if="viewMode === 'table'" class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-sm">
                    <thead>
                        <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-xs text-white">
                            <th class="px-5 py-3.5 text-start">{{ pick({ ar: 'المقال', en: 'Article', fr: 'Article' }) }}</th>
                            <th class="px-4 py-3.5 text-start">{{ pick({ ar: 'الحالة', en: 'Status', fr: 'Statut' }) }}</th>
                            <th class="px-4 py-3.5 text-center">AR / EN / FR</th>
                            <th class="px-4 py-3.5 text-center">{{ pick({ ar: 'الحقوق', en: 'Rights Cleared', fr: 'Droits' }) }}</th>
                            <th class="px-5 py-3.5 text-end">{{ pick({ ar: 'الإجراءات', en: 'Actions', fr: 'Actions' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="art in articles.data" :key="art.id" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-3.5">
                                <div class="font-extrabold text-asbu-primary dark:text-white">
                                    {{ pick({ ar: art.translations.ar.title || art.translations.en.title || `#${art.id}`, en: art.translations.en.title || art.translations.ar.title || `#${art.id}`, fr: art.translations.fr.title || art.translations.en.title || `#${art.id}` }) }}
                                </div>
                                <div class="mt-0.5 text-xs text-slate-500">{{ art.categoryName }} · {{ art.authorName }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-extrabold" :class="statusBadgeClass(art.status)">
                                    {{ adminDict.dashboard.statuses[art.status] || art.status }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-center font-mono text-xs font-bold">
                                <span :class="art.translations.ar.title ? 'text-emerald-600' : 'text-slate-400'">AR</span> ·
                                <span :class="art.translations.en.title ? 'text-emerald-600' : 'text-slate-400'">EN</span> ·
                                <span :class="art.translations.fr.title ? 'text-emerald-600' : 'text-slate-400'">FR</span>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span v-if="art.publicClearanceConfirmed" class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                    <ShieldCheck class="h-3.5 w-3.5" />
                                    <span>OK</span>
                                </span>
                                <span v-else class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-700">{{ pick({ ar: 'معلّق', en: 'Pending', fr: 'En attente' }) }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-end">
                                <div class="inline-flex items-center gap-1.5">
                                    <Link :href="`/admin/articles/${art.id}/edit`" class="inline-flex items-center gap-1 rounded-xl border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-extrabold text-amber-800 transition hover:bg-amber-500 hover:text-white dark:border-amber-800 dark:bg-amber-950/50 dark:text-amber-300">
                                        <Pencil class="h-3.5 w-3.5" />
                                        <span>{{ adminDict.ui.edit }}</span>
                                    </Link>
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-600 hover:text-white dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-300"
                                        @click="router.delete(`/admin/articles/${art.id}`)"
                                    >
                                        <Trash2 class="h-3.5 w-3.5" />
                                        <span>{{ adminDict.ui.delete }}</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- CARDS VIEW -->
        <div v-else class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <div
                v-for="art in articles.data"
                :key="`card-${art.id}`"
                class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-asbu-gold/60 dark:border-slate-800 dark:bg-[#0E1A2E]/95"
            >
                <div>
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-extrabold" :class="statusBadgeClass(art.status)">
                            {{ adminDict.dashboard.statuses[art.status] || art.status }}
                        </span>
                        <span class="font-mono text-[11px] font-bold">
                            <span :class="art.translations.ar.title ? 'text-emerald-600' : 'text-slate-400'">AR</span>·<span :class="art.translations.en.title ? 'text-emerald-600' : 'text-slate-400'">EN</span>·<span :class="art.translations.fr.title ? 'text-emerald-600' : 'text-slate-400'">FR</span>
                        </span>
                    </div>
                    <h2 class="text-sm font-extrabold text-asbu-primary dark:text-white">
                        {{ pick({ ar: art.translations.ar.title || art.translations.en.title || `#${art.id}`, en: art.translations.en.title || art.translations.ar.title || `#${art.id}`, fr: art.translations.fr.title || art.translations.en.title || `#${art.id}` }) }}
                    </h2>
                    <div class="mt-1 text-xs text-slate-500">{{ art.categoryName }} · {{ art.authorName }}</div>
                </div>

                <div class="mt-4 flex items-center justify-between gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                    <span class="text-[11px] font-bold" :class="art.publicClearanceConfirmed ? 'text-emerald-600' : 'text-amber-600'">
                        {{ art.publicClearanceConfirmed ? pick({ ar: 'حقوق موثقة', en: 'Cleared', fr: 'Validé' }) : pick({ ar: 'حقوق معلقة', en: 'Pending', fr: 'En attente' }) }}
                    </span>
                    <div class="flex items-center gap-1.5">
                        <Link :href="`/admin/articles/${art.id}/edit`" class="inline-flex items-center gap-1 rounded-xl border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-extrabold text-amber-800 hover:bg-amber-500 hover:text-white">
                            <Pencil class="h-3.5 w-3.5" />
                            <span>{{ adminDict.ui.edit }}</span>
                        </Link>
                        <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="router.delete(`/admin/articles/${art.id}`)">
                            <Trash2 class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
