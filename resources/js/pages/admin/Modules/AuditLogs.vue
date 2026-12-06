<script setup lang="ts">
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import { ScrollText } from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const { adminDict, pick } = useAdminLocale();
const viewMode = ref<'cards' | 'table'>('table');

defineProps<{
    logs: {
        data: Array<{
            id: number;
            action: string;
            actorName: string;
            roles: string | null;
            subject: string;
            ip: string | null;
            newValues: Record<string, unknown> | null;
            createdAt: string | null;
        }>;
    };
}>();

function actionToneClass(action: string): string {
    if (action.includes('delete') || action.includes('denied') || action.includes('trash')) {
        return 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300';
    }
    if (action.includes('publish') || action.includes('restore') || action.includes('enable') || action.includes('sent')) {
        return 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300';
    }
    if (action.includes('update') || action.includes('edit')) {
        return 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300';
    }
    return 'bg-sky-100 text-sky-800 dark:bg-sky-950/60 dark:text-sky-300';
}
</script>

<template>
    <Head :title="adminDict.modules.auditTitle" />

    <div class="space-y-6">
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="ScrollText"
            accent="navy"
            :title="adminDict.modules.auditHeading"
            :subtitle="pick({ ar: 'تتبع دقيق غير قابل للتعديل لجميع عمليات الإنشاء والتعديل والحذف والنشر والمراسلات.', en: 'Immutable trail of all CMS modifications, logins, workflow approvals, and dispatches.', fr: 'Journal immuable de toutes les actions, modifications et publications.' })"
            :stats="[
                { label: pick({ ar: 'الأحداث المسجلة', en: 'Logged Events', fr: 'Événements' }), value: logs.data.length, tone: 'navy' },
            ]"
        />

        <!-- TABLE VIEW -->
        <div v-if="viewMode === 'table'" class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead>
                        <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white">
                            <th class="px-5 py-3 text-start">{{ pick({ ar: 'الإجراء', en: 'Action', fr: 'Action' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الفاعل', en: 'Actor', fr: 'Acteur' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الموضوع', en: 'Subject', fr: 'Sujet' }) }}</th>
                            <th class="px-4 py-3 text-start">IP</th>
                            <th class="px-5 py-3 text-start">{{ pick({ ar: 'التوقيت', en: 'Timestamp', fr: 'Horodatage' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="log in logs.data" :key="log.id" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-3">
                                <span dir="ltr" class="inline-block rounded-full px-2.5 py-0.5 font-mono text-[11px] font-extrabold" :class="actionToneClass(log.action)">
                                    {{ log.action }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-bold">{{ log.actorName }} <span class="font-normal text-slate-400">({{ log.roles || 'none' }})</span></td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ log.subject }}</td>
                            <td dir="ltr" class="px-4 py-3 font-mono">{{ log.ip }}</td>
                            <td dir="ltr" class="px-5 py-3 text-slate-500">{{ log.createdAt }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- CARDS VIEW -->
        <div v-else class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <div v-for="log in logs.data" :key="`card-${log.id}`" class="rounded-3xl border border-slate-200/80 bg-white/95 p-4 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                <div class="mb-2 flex items-center justify-between gap-2">
                    <span dir="ltr" class="rounded-full px-2.5 py-0.5 font-mono text-[11px] font-extrabold" :class="actionToneClass(log.action)">
                        {{ log.action }}
                    </span>
                    <span dir="ltr" class="font-mono text-[10px] text-slate-400">{{ log.ip }}</span>
                </div>
                <div class="text-xs font-extrabold text-asbu-primary dark:text-white">{{ log.actorName }}</div>
                <div class="mt-0.5 text-[11px] text-slate-500">{{ log.subject }}</div>
                <div dir="ltr" class="mt-2 font-mono text-[10px] text-slate-400">{{ log.createdAt }}</div>
            </div>
        </div>
    </div>
</template>
