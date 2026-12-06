<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const { adminDict, pick } = useAdminLocale();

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
</script>

<template>
    <Head :title="adminDict.modules.auditTitle" />

    <div class="space-y-4">
        <h1 class="text-xl font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.auditHeading }}</h1>
        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/90 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 text-slate-500 dark:border-slate-800 dark:bg-slate-900/70">
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الإجراء', en: 'Action', fr: 'Action' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الفاعل', en: 'Actor', fr: 'Acteur' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الموضوع', en: 'Subject', fr: 'Sujet' }) }}</th>
                            <th class="px-4 py-3 text-start">IP</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'التوقيت', en: 'Timestamp', fr: 'Horodatage' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="log in logs.data" :key="log.id">
                            <td dir="ltr" class="px-4 py-2.5 font-mono font-bold text-asbu-primary dark:text-sky-400">{{ log.action }}</td>
                            <td class="px-4 py-2.5">{{ log.actorName }} <span class="text-slate-400">({{ log.roles || 'none' }})</span></td>
                            <td class="px-4 py-2.5">{{ log.subject }}</td>
                            <td dir="ltr" class="px-4 py-2.5 font-mono">{{ log.ip }}</td>
                            <td dir="ltr" class="px-4 py-2.5 text-slate-500">{{ log.createdAt }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
