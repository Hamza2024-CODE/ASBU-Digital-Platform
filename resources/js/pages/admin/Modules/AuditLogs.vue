<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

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
    <Head title="Audit Logs — ASBU Admin" />

    <div class="space-y-4">
        <h1 class="text-xl font-bold text-slate-900 dark:text-white">Immutable Security & Editorial Audit Log</h1>
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-slate-500 dark:border-slate-800 dark:bg-slate-900">
                            <th class="px-4 py-3 text-start">Action</th>
                            <th class="px-4 py-3 text-start">Actor</th>
                            <th class="px-4 py-3 text-start">Subject</th>
                            <th class="px-4 py-3 text-start">IP</th>
                            <th class="px-4 py-3 text-start">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="log in logs.data" :key="log.id">
                            <td class="px-4 py-2.5 font-mono font-bold text-asbu-primary dark:text-sky-400">{{ log.action }}</td>
                            <td class="px-4 py-2.5">{{ log.actorName }} <span class="text-slate-400">({{ log.roles || 'none' }})</span></td>
                            <td class="px-4 py-2.5">{{ log.subject }}</td>
                            <td class="px-4 py-2.5 font-mono">{{ log.ip }}</td>
                            <td class="px-4 py-2.5 text-slate-500">{{ log.createdAt }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
