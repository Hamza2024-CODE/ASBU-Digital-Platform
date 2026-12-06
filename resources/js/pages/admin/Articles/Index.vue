<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Plus, ShieldCheck } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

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
    <Head title="Articles CMS — ASBU Admin" />

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">News & Editorial Management</h1>
            <Link href="/admin/articles/create" class="inline-flex items-center gap-1.5 rounded-xl bg-asbu-primary px-4 py-2 text-xs font-bold text-white hover:bg-asbu-secondary">
                <Plus class="h-4 w-4" />
                <span>Create Article</span>
            </Link>
        </div>

        <div class="flex flex-wrap gap-2">
            <Link
                href="/admin/articles"
                class="rounded-lg px-3 py-1.5 text-xs font-semibold"
                :class="activeStatus === 'all' ? 'bg-asbu-primary text-white' : 'bg-white text-slate-700 dark:bg-asbu-surface-dark dark:text-slate-200'"
            >
                All
            </Link>
            <Link
                v-for="s in statuses"
                :key="s"
                :href="`/admin/articles?status=${s}`"
                class="rounded-lg px-3 py-1.5 text-xs font-semibold capitalize"
                :class="activeStatus === s ? 'bg-asbu-primary text-white' : 'bg-white text-slate-700 dark:bg-asbu-surface-dark dark:text-slate-200'"
            >
                {{ s.replace('_', ' ') }}
            </Link>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs text-slate-500 dark:border-slate-800 dark:bg-slate-900">
                            <th class="px-4 py-3 text-start">Article</th>
                            <th class="px-4 py-3 text-start">Status</th>
                            <th class="px-4 py-3 text-center">AR / EN / FR</th>
                            <th class="px-4 py-3 text-center">Rights Cleared</th>
                            <th class="px-4 py-3 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="art in articles.data" :key="art.id">
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900 dark:text-white">
                                    {{ art.translations.ar.title || art.translations.en.title || `Article #${art.id}` }}
                                </div>
                                <div class="text-xs text-slate-500">{{ art.categoryName }} · {{ art.authorName }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full bg-asbu-primary/10 px-2.5 py-0.5 text-xs font-semibold text-asbu-primary dark:bg-sky-900/40 dark:text-sky-300">
                                    {{ art.status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center font-mono text-xs">
                                <span :class="art.translations.ar.title ? 'text-emerald-600' : 'text-slate-400'">AR</span> ·
                                <span :class="art.translations.en.title ? 'text-emerald-600' : 'text-slate-400'">EN</span> ·
                                <span :class="art.translations.fr.title ? 'text-emerald-600' : 'text-slate-400'">FR</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <ShieldCheck v-if="art.publicClearanceConfirmed" class="mx-auto h-4 w-4 text-emerald-600" />
                                <span v-else class="text-xs font-semibold text-amber-600">Pending</span>
                            </td>
                            <td class="px-4 py-3 text-end">
                                <Link :href="`/admin/articles/${art.id}/edit`" class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-800 hover:bg-asbu-primary hover:text-white dark:bg-slate-800 dark:text-slate-200">
                                    Edit / Workflow
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
