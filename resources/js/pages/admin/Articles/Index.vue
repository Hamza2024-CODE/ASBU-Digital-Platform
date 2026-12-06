<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Plus, ShieldCheck, Trash2 } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const { adminDict, pick } = useAdminLocale();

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
</script>

<template>
    <Head :title="adminDict.modules.articlesTitle" />

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.articlesHeading }}</h1>
            <Link href="/admin/articles/create" class="inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:-translate-y-0.5 transition">
                <Plus class="h-4 w-4" />
                <span>{{ adminDict.dashboard.newArticle }}</span>
            </Link>
        </div>

        <div class="flex flex-wrap gap-2">
            <Link
                href="/admin/articles"
                class="rounded-xl px-3.5 py-1.5 text-xs font-bold transition"
                :class="activeStatus === 'all' ? 'bg-asbu-primary text-white shadow-xs' : 'bg-white text-slate-700 dark:bg-asbu-surface-dark dark:text-slate-200'"
            >
                {{ pick({ ar: 'الكل', en: 'All', fr: 'Tous' }) }}
            </Link>
            <Link
                v-for="s in statuses"
                :key="s"
                :href="`/admin/articles?status=${s}`"
                class="rounded-xl px-3.5 py-1.5 text-xs font-bold transition"
                :class="activeStatus === s ? 'bg-asbu-primary text-white shadow-xs' : 'bg-white text-slate-700 dark:bg-asbu-surface-dark dark:text-slate-200'"
            >
                {{ adminDict.dashboard.statuses[s] || s.replace('_', ' ') }}
            </Link>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/90 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 text-xs text-slate-500 dark:border-slate-800 dark:bg-slate-900/70">
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'المقال', en: 'Article', fr: 'Article' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الحالة', en: 'Status', fr: 'Statut' }) }}</th>
                            <th class="px-4 py-3 text-center">AR / EN / FR</th>
                            <th class="px-4 py-3 text-center">{{ pick({ ar: 'الحقوق', en: 'Rights Cleared', fr: 'Droits' }) }}</th>
                            <th class="px-4 py-3 text-end">{{ pick({ ar: 'الإجراءات', en: 'Actions', fr: 'Actions' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="art in articles.data" :key="art.id">
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900 dark:text-white">
                                    {{ pick({ ar: art.translations.ar.title || art.translations.en.title || `#${art.id}`, en: art.translations.en.title || art.translations.ar.title || `#${art.id}`, fr: art.translations.fr.title || art.translations.en.title || `#${art.id}` }) }}
                                </div>
                                <div class="text-xs text-slate-500">{{ art.categoryName }} · {{ art.authorName }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full bg-asbu-primary/10 px-2.5 py-0.5 text-xs font-semibold text-asbu-primary dark:bg-sky-900/40 dark:text-sky-300">
                                    {{ adminDict.dashboard.statuses[art.status] || art.status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center font-mono text-xs">
                                <span :class="art.translations.ar.title ? 'text-emerald-600' : 'text-slate-400'">AR</span> ·
                                <span :class="art.translations.en.title ? 'text-emerald-600' : 'text-slate-400'">EN</span> ·
                                <span :class="art.translations.fr.title ? 'text-emerald-600' : 'text-slate-400'">FR</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <ShieldCheck v-if="art.publicClearanceConfirmed" class="mx-auto h-4 w-4 text-emerald-600" />
                                <span v-else class="text-xs font-semibold text-amber-600">{{ pick({ ar: 'معلّق', en: 'Pending', fr: 'En attente' }) }}</span>
                            </td>
                            <td class="px-4 py-3 text-end">
                                <div class="inline-flex items-center gap-1.5">
                                    <Link :href="`/admin/articles/${art.id}/edit`" class="rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-800 hover:bg-asbu-primary hover:text-white dark:bg-slate-800 dark:text-slate-200">
                                        {{ pick({ ar: 'تعديل / سير العمل', en: 'Edit / Workflow', fr: 'Éditer / Flux' }) }}
                                    </Link>
                                    <button
                                        type="button"
                                        class="rounded-xl bg-rose-50 p-1.5 text-rose-600 hover:bg-rose-100"
                                        @click="router.delete(`/admin/articles/${art.id}`)"
                                    >
                                        <Trash2 class="h-3.5 w-3.5" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
