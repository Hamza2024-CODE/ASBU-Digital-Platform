<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Download, HardDriveDownload, Plus, RotateCcw, Trash2 } from '@lucide/vue';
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
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="flex items-center gap-2 text-xl font-extrabold text-asbu-primary dark:text-white">
                    <HardDriveDownload class="h-5 w-5 text-asbu-gold" />
                    <span>{{ adminDict.nav.backups }}</span>
                </h1>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    {{ pick({ ar: 'إنشاء لقطات احتياطية مشفرة ومحمية لبيانات البوابة والصفحات والإعدادات واستعادتها عند الحاجة.', en: 'Generate structured database & settings snapshots, download JSON archives, or restore safely.', fr: 'Créez, téléchargez et restaurez des sauvegardes complètes du CMS.' }) }}
                </p>
            </div>

            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:-translate-y-0.5"
                @click="createBackup"
            >
                <Plus class="h-4 w-4" />
                <span>{{ pick({ ar: 'إنشاء نسخة احتياطية الآن', en: 'Create Snapshot Now', fr: 'Créer une sauvegarde' }) }}</span>
            </button>
        </div>

        <div class="space-y-3">
            <div
                v-for="b in backups"
                :key="b.id"
                class="flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-slate-200/80 bg-white/90 p-5 shadow-xs backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90"
            >
                <div>
                    <div dir="ltr" class="font-mono text-sm font-extrabold text-asbu-primary dark:text-white">{{ b.filename }}</div>
                    <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        {{ b.tablesCount }} {{ pick({ ar: 'جدول', en: 'tables', fr: 'tables' }) }} · {{ Math.max(1, Math.round(b.sizeBytes / 1024)) }} KB · {{ b.creatorName }} · {{ b.createdAt }}
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a
                        :href="`/admin/backups/${b.id}/download`"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-700 hover:border-asbu-gold dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                    >
                        <Download class="h-3.5 w-3.5" />
                        <span>{{ pick({ ar: 'تحميل', en: 'Download', fr: 'Télécharger' }) }}</span>
                    </a>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-amber-500/15 px-3 py-2 text-xs font-bold text-amber-800 hover:bg-amber-500/25 dark:text-amber-200"
                        @click="restoreBackup(b.id, b.filename)"
                    >
                        <RotateCcw class="h-3.5 w-3.5" />
                        <span>{{ pick({ ar: 'استعادة', en: 'Restore', fr: 'Restaurer' }) }}</span>
                    </button>
                    <button
                        type="button"
                        class="rounded-xl bg-rose-50 p-2 text-rose-600 hover:bg-rose-100"
                        @click="router.delete(`/admin/backups/${b.id}`)"
                    >
                        <Trash2 class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <div v-if="backups.length === 0" class="rounded-3xl border border-dashed border-slate-300 bg-white/60 p-10 text-center text-xs text-slate-500 dark:border-slate-700 dark:bg-slate-900/40">
                {{ pick({ ar: 'لا توجد نسخ احتياطية مسجلة بعد. انقر أعلاه لإنشاء أول نسخة.', en: 'No snapshots yet. Click above to create your first backup.', fr: 'Aucune sauvegarde. Cliquez ci-dessus pour en créer une.' }) }}
            </div>
        </div>
    </div>
</template>
