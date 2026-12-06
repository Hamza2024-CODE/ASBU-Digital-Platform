<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { Upload, ShieldCheck, Lock, Trash2 } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const { adminDict, pick } = useAdminLocale();

defineProps<{
    mediaItems: {
        data: Array<{
            id: number;
            mediaType: string;
            rightsStatus: string;
            publicClearanceConfirmed: boolean;
            rightsHolder: string | null;
            filename: string;
            mimeType: string;
            sizeBytes: number;
            url: string | null;
            title: string;
        }>;
    };
}>();

const form = useForm<{
    file: File | null;
    rights_status: string;
    rights_holder: string;
    title_ar: string;
    title_en: string;
}>({
    file: null,
    rights_status: 'internal_only',
    rights_holder: 'ASBU Center',
    title_ar: '',
    title_en: '',
});

function onFileChange(e: Event): void {
    const input = e.target as HTMLInputElement;
    form.file = input.files?.[0] ?? null;
}

function submitUpload(): void {
    form.post('/admin/media', {
        forceFormData: true,
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <Head :title="adminDict.modules.mediaTitle" />

    <div class="space-y-6">
        <form class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90" @submit.prevent="submitUpload">
            <h1 class="mb-4 text-lg font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.mediaHeading }}</h1>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'الملف (JPG, PNG, WEBP, PDF, MP3, MP4)', en: 'File (JPG, PNG, WEBP, PDF, MP3, MP4)', fr: 'Fichier (JPG, PNG, WEBP, PDF, MP3, MP4)' }) }}</label>
                    <input type="file" required class="w-full rounded-2xl border border-slate-300 p-2 text-xs dark:border-slate-700" @change="onFileChange" />
                    <p v-if="form.errors.file" class="mt-1 text-xs text-rose-600">{{ form.errors.file }}</p>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'حالة توثيق الحقوق', en: 'Rights Clearance Status', fr: 'Statut des droits' }) }}</label>
                    <select v-model="form.rights_status" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                        <option value="internal_only">{{ pick({ ar: 'داخلي فقط (قرص خاص)', en: 'Internal Only (Private Disk)', fr: 'Usage interne uniquement' }) }}</option>
                        <option value="member_restricted">{{ pick({ ar: 'مقيد للهيئات الأعضاء', en: 'Member Restricted (Excluded Publicly)', fr: 'Restreint aux membres' }) }}</option>
                        <option value="cleared_public">{{ pick({ ar: 'مصرح بنشره للعامة', en: 'Cleared Public (Institutional Asset)', fr: 'Validé pour publication' }) }}</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'العنوان بالعربية', en: 'Arabic Title', fr: 'Titre en arabe' }) }}</label>
                    <input v-model="form.title_ar" type="text" class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'جهة / مالك الحقوق', en: 'Rights Holder', fr: 'Titulaire des droits' }) }}</label>
                    <input v-model="form.rights_holder" type="text" class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
            </div>
            <button type="submit" :disabled="form.processing" class="mt-4 inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                <Upload class="h-4 w-4" />
                <span>{{ pick({ ar: 'فحص الحقوق والرفع', en: 'Validate & Upload', fr: 'Valider et téléverser' }) }}</span>
            </button>
        </form>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div v-for="item in mediaItems.data" :key="item.id" class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <div>
                    <div class="mb-3 flex h-36 items-center justify-center rounded-xl bg-slate-50 p-3 dark:bg-slate-900">
                        <img v-if="item.url && item.mediaType === 'image'" :src="item.url" :alt="item.title" class="max-h-28 w-auto object-contain" />
                        <div v-else class="flex flex-col items-center text-xs text-slate-500">
                            <Lock class="mb-1 h-6 w-6" />
                            <span>{{ item.mediaType.toUpperCase() }} ({{ item.rightsStatus }})</span>
                        </div>
                    </div>
                    <div class="text-sm font-bold text-slate-900 dark:text-white">{{ item.title }}</div>
                    <div class="mt-1 text-xs text-slate-500">{{ item.mimeType }} · {{ Math.round(item.sizeBytes / 1024) }} KB</div>
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs dark:border-slate-800">
                    <span class="inline-flex items-center gap-1 font-semibold" :class="item.publicClearanceConfirmed ? 'text-emerald-600' : 'text-amber-600'">
                        <ShieldCheck class="h-3.5 w-3.5" />
                        {{ item.rightsStatus }}
                    </span>
                    <div class="flex gap-1.5">
                        <button
                            v-if="!item.publicClearanceConfirmed"
                            type="button"
                            class="rounded bg-emerald-600 px-2 py-1 text-[11px] font-semibold text-white"
                            @click="router.patch(`/admin/media/${item.id}/clearance`, { rights_status: 'cleared_public' })"
                        >
                            Clear
                        </button>
                        <button
                            type="button"
                            class="rounded bg-rose-50 p-1 text-rose-600 hover:bg-rose-100"
                            @click="router.delete(`/admin/media/${item.id}`)"
                        >
                            <Trash2 class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
