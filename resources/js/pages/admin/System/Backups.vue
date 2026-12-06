<script setup lang="ts">
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Download, HardDriveDownload, Plus, RotateCcw, Trash2 } from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

defineProps<{
    backups: Array<{
        id: number;
        filename: string;
        sizeBytes: number;
        tablesCount: number;
        summary: Record<string, number>;
        creatorName: string;
        createdAt: string | null;
    }>;
}>();

const { adminDict, pick } = useAdminLocale();
const viewMode = ref<'cards' | 'table'>('cards');

function createBackup(): void {
    router.post('/admin/backups');
}

function restoreBackup(id: number, filename: string): void {
    const msg = pick({
        ar: `استعادة النسخة الاحتياطية ${filename}؟ سيتم استبدال الجداول الحالية بالنسخة المحددة.`,
        en: `Restore snapshot ${filename}? Current tables will be replaced cleanly inside a transaction.`,
        fr: `Restaurer ${filename} ? Les données actuelles seront remplacées.`,
    });
    if (!confirm(msg)) return;
    router.post(`/admin/backups/${id}/restore`);
}
</script>

<template>
    <Head :title="adminDict.nav.backups" />

    <div class="space-y-6">
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="HardDriveDownload"
            accent="emerald"
            :title="adminDict.nav.backups"
            :subtitle="pick({ ar: 'إنشاء لقطات احتياطية مشفرة ومحمية لبيانات البوابة والصفحات والإعدادات واستعادتها عند الحاجة.', en: 'Generate structured database & settings snapshots, download JSON archives, or restore safely.', fr: 'Créez, téléchargez et restaurez des sauvegardes complètes du CMS.' })"
            :stats="[
                { label: pick({ ar: 'اللقطات المحفوظة', en: 'Snapshots', fr: 'Sauvegardes' }), value: backups.length, tone: 'emerald' },
            ]"
        >
            <template #actions>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:-translate-y-0.5"
                    @click="createBackup"
                >
                    <Plus class="h-4 w-4" />
                    <span>{{ pick({ ar: 'إنشاء نسخة احتياطية الآن', en: 'Create Snapshot Now', fr: 'Créer une sauvegarde' }) }}</span>
                </button>
            </template>
        </AdminPageHeader>

        <!-- CARDS VIEW -->
        <div v-if="viewMode === 'cards'" class="grid gap-4 md:grid-cols-2">
            <div
                v-for="b in backups"
                :key="b.id"
                class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95"
            >
                <div>
                    <div dir="ltr" class="font-mono text-sm font-extrabold text-asbu-primary dark:text-white">{{ b.filename }}</div>
                    <div class="mt-2 flex flex-wrap gap-2 text-[11px] font-bold">
                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                            {{ b.tablesCount }} {{ pick({ ar: 'جدول', en: 'tables', fr: 'tables' }) }}
                        </span>
                        <span class="rounded-full bg-sky-100 px-2.5 py-0.5 text-sky-800 dark:bg-sky-950/60 dark:text-sky-300">
                            {{ Math.max(1, Math.round(b.sizeBytes / 1024)) }} KB
                        </span>
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            {{ b.creatorName }}
                        </span>
                    </div>
                    <div dir="ltr" class="mt-2 font-mono text-[11px] text-slate-400">{{ b.createdAt }}</div>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                    <a
                        :href="`/admin/backups/${b.id}/download`"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-bold text-sky-700 hover:bg-sky-600 hover:text-white dark:border-sky-800 dark:bg-sky-950/50 dark:text-sky-300"
                    >
                        <Download class="h-3.5 w-3.5" />
                        <span>{{ pick({ ar: 'تحميل', en: 'Download', fr: 'Télécharger' }) }}</span>
                    </a>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-800 hover:bg-amber-500 hover:text-white dark:border-amber-800 dark:bg-amber-950/50 dark:text-amber-300"
                        @click="restoreBackup(b.id, b.filename)"
                    >
                        <RotateCcw class="h-3.5 w-3.5" />
                        <span>{{ pick({ ar: 'استعادة', en: 'Restore', fr: 'Restaurer' }) }}</span>
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-600 hover:text-white dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-300"
                        @click="router.delete(`/admin/backups/${b.id}`)"
                    >
                        <Trash2 class="h-3.5 w-3.5" />
                        <span>{{ adminDict.ui.delete }}</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- TABLE VIEW -->
        <div v-else class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead>
                        <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white">
                            <th class="px-5 py-3 text-start">{{ pick({ ar: 'ملف النسخة', en: 'Snapshot File', fr: 'Fichier' }) }}</th>
                            <th class="px-5 py-3 text-center">{{ pick({ ar: 'الجداول', en: 'Tables', fr: 'Tables' }) }}</th>
                            <th class="px-5 py-3 text-center">{{ pick({ ar: 'الحجم', en: 'Size', fr: 'Taille' }) }}</th>
                            <th class="px-5 py-3 text-start">{{ pick({ ar: 'المنشئ والتاريخ', en: 'Creator & Date', fr: 'Auteur & Date' }) }}</th>
                            <th class="px-5 py-3 text-end">{{ pick({ ar: 'الإجراءات', en: 'Actions', fr: 'Actions' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="b in backups" :key="`tbl-${b.id}`" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                            <td dir="ltr" class="px-5 py-3 font-mono font-extrabold text-asbu-primary dark:text-white">{{ b.filename }}</td>
                            <td class="px-5 py-3 text-center">{{ b.tablesCount }}</td>
                            <td class="px-5 py-3 text-center">{{ Math.max(1, Math.round(b.sizeBytes / 1024)) }} KB</td>
                            <td class="px-5 py-3 text-slate-500">{{ b.creatorName }} · <span dir="ltr">{{ b.createdAt }}</span></td>
                            <td class="px-5 py-3 text-end">
                                <div class="inline-flex items-center gap-1.5">
                                    <a :href="`/admin/backups/${b.id}/download`" class="inline-flex items-center gap-1 rounded-xl border border-sky-200 bg-sky-50 px-2.5 py-1.5 font-bold text-sky-700 hover:bg-sky-600 hover:text-white">
                                        <Download class="h-3.5 w-3.5" />
                                        <span>{{ pick({ ar: 'تحميل', en: 'Download', fr: 'Télécharger' }) }}</span>
                                    </a>
                                    <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-amber-200 bg-amber-50 px-2.5 py-1.5 font-bold text-amber-800 hover:bg-amber-500 hover:text-white" @click="restoreBackup(b.id, b.filename)">
                                        <RotateCcw class="h-3.5 w-3.5" />
                                        <span>{{ pick({ ar: 'استعادة', en: 'Restore', fr: 'Restaurer' }) }}</span>
                                    </button>
                                    <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="router.delete(`/admin/backups/${b.id}`)">
                                        <Trash2 class="h-3.5 w-3.5" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-if="backups.length === 0" class="rounded-3xl border border-dashed border-slate-300 bg-white/60 p-10 text-center text-xs text-slate-500 dark:border-slate-700 dark:bg-slate-900/40">
            {{ pick({ ar: 'لا توجد نسخ احتياطية مسجلة بعد. انقر أعلاه لإنشاء أول نسخة.', en: 'No snapshots yet. Click above to create your first backup.', fr: 'Aucune sauvegarde. Cliquez ci-dessus pour en créer une.' }) }}
        </div>
    </div>
</template>
