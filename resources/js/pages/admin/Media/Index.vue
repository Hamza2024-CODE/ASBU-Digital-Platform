<script setup lang="ts">
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Folder,
    FolderPlus,
    Image as ImageIcon,
    Link2,
    Lock,
    RefreshCw,
    Search,
    ShieldCheck,
    Trash2,
    Upload,
} from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    mediaItems: {
        data: Array<{
            id: number;
            uuid: string;
            folderId: number | null;
            folderName: string | null;
            mediaType: string;
            rightsStatus: string;
            publicClearanceConfirmed: boolean;
            rightsHolder: string | null;
            filename: string;
            mimeType: string;
            sizeBytes: number;
            url: string | null;
            title: string;
            usageCount: number;
            usageRefs: string[];
            createdAt: string | null;
        }>;
    };
    folders: Array<{ id: number; name: string; slug: string; color: string; media_count: number }>;
    filters: { folder_id: number | null; type: string; rights: string; q: string };
}>();

const { adminDict, pick } = useAdminLocale();
const viewMode = ref<'cards' | 'table'>('cards');

const filterForm = ref({
    folder_id: props.filters.folder_id ?? '',
    type: props.filters.type,
    rights: props.filters.rights,
    q: props.filters.q,
});

const uploadForm = useForm<{
    files: File[];
    folder_id: number | null;
    rights_status: string;
    rights_holder: string;
    title_ar: string;
}>({
    files: [],
    folder_id: props.filters.folder_id ?? null,
    rights_status: 'cleared_public',
    rights_holder: 'ASBU Center',
    title_ar: '',
});

const folderForm = useForm({
    name: '',
    color: '#1B365D',
});

function applyFilters(): void {
    router.get('/admin/media', filterForm.value, { preserveState: true });
}

function selectFolder(folderId: number | ''): void {
    filterForm.value.folder_id = folderId;
    applyFilters();
}

function onFilesChange(e: Event): void {
    const list = (e.target as HTMLInputElement).files;
    uploadForm.files = list ? Array.from(list) : [];
}

function submitUpload(): void {
    uploadForm.post('/admin/media', {
        forceFormData: true,
        onSuccess: () => uploadForm.reset('files', 'title_ar'),
    });
}

function onReplaceFile(mediaId: number, e: Event): void {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (!file) return;
    router.post(`/admin/media/${mediaId}/replace`, { file }, { forceFormData: true });
}
</script>

<template>
    <Head :title="adminDict.modules.mediaTitle" />

    <div class="space-y-6">
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="ImageIcon"
            accent="emerald"
            :title="adminDict.modules.mediaHeading"
            :subtitle="pick({ ar: 'رفع متعدد، تصنيف بالمجلدات، تتبع أماكن الاستخدام، استبدال الملفات دون كسر الروابط، وحماية الملفات المستخدمة.', en: 'Multi-upload DAM library with folders, usage tracking, in-place replace, and delete protection.', fr: 'Médiathèque DAM avec dossiers, suivi d’utilisation, remplacement sans rupture et protection.' })"
            :stats="[
                { label: pick({ ar: 'الملفات المعروضة', en: 'Assets', fr: 'Fichiers' }), value: mediaItems.data.length, tone: 'emerald' },
                { label: pick({ ar: 'المجلدات', en: 'Folders', fr: 'Dossiers' }), value: folders.length, tone: 'navy' },
            ]"
        />

        <div class="grid gap-6 xl:grid-cols-12">
            <!-- DAM Folders Sidebar -->
            <aside class="space-y-4 xl:col-span-3">
                <div class="rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                    <h2 class="mb-3 flex items-center gap-2 text-sm font-extrabold text-asbu-primary dark:text-white">
                        <Folder class="h-4 w-4 text-asbu-gold" />
                        <span>{{ pick({ ar: 'المجلدات والتصنيف', en: 'Media Folders', fr: 'Dossiers' }) }}</span>
                    </h2>

                    <div class="space-y-1.5 text-xs">
                        <button
                            type="button"
                            class="flex w-full items-center justify-between rounded-xl px-3 py-2 font-bold transition"
                            :class="!filterForm.folder_id ? 'bg-asbu-primary text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 dark:bg-slate-900 dark:text-slate-200'"
                            @click="selectFolder('')"
                        >
                            <span>{{ pick({ ar: 'جميع الملفات', en: 'All Assets', fr: 'Tous les fichiers' }) }}</span>
                        </button>

                        <button
                            v-for="f in folders"
                            :key="f.id"
                            type="button"
                            class="flex w-full items-center justify-between rounded-xl px-3 py-2 font-bold transition"
                            :class="Number(filterForm.folder_id) === f.id ? 'bg-asbu-primary text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 dark:bg-slate-900 dark:text-slate-200'"
                            @click="selectFolder(f.id)"
                        >
                            <span class="truncate">{{ f.name }}</span>
                            <span class="rounded-full bg-black/10 px-2 py-0.5 text-[10px]">{{ f.media_count }}</span>
                        </button>
                    </div>

                    <!-- Create Folder -->
                    <form class="mt-4 space-y-2 border-t border-slate-100 pt-3 dark:border-slate-800" @submit.prevent="folderForm.post('/admin/media/folders', { onSuccess: () => folderForm.reset('name') })">
                        <div class="flex gap-2">
                            <input
                                v-model="folderForm.name"
                                required
                                :placeholder="pick({ ar: 'اسم مجلد جديد...', en: 'New folder name...', fr: 'Nouveau dossier...' })"
                                class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900"
                            />
                            <button type="submit" class="rounded-xl bg-asbu-primary px-3 py-1.5 text-white hover:bg-asbu-secondary">
                                <FolderPlus class="h-4 w-4" />
                            </button>
                        </div>
                    </form>
                </div>
            </aside>

            <!-- Upload + Filter + DAM Asset Grid/Table -->
            <div class="space-y-6 xl:col-span-9">
                <!-- Multi-Upload Form -->
                <form class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95" @submit.prevent="submitUpload">
                    <h2 class="mb-4 text-sm font-extrabold text-asbu-primary dark:text-white">{{ pick({ ar: 'رفع ملفات جديدة للنظام', en: 'Upload New Assets', fr: 'Téléverser des fichiers' }) }}</h2>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'رفع متعدد (صور، PDF، فيديو، صوت)', en: 'Select File(s) (Multi-Upload)', fr: 'Fichier(s) multiple(s)' }) }}</label>
                            <input type="file" multiple required class="w-full rounded-2xl border border-slate-300 p-2 text-xs dark:border-slate-700" @change="onFilesChange" />
                            <p v-if="uploadForm.errors.files" class="mt-1 text-xs text-rose-600">{{ uploadForm.errors.files }}</p>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'المجلد الهدف', en: 'Target Folder', fr: 'Dossier cible' }) }}</label>
                            <select v-model="uploadForm.folder_id" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                                <option :value="null">— Global —</option>
                                <option v-for="f in folders" :key="f.id" :value="f.id">{{ f.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'حالة الحقوق', en: 'Rights Status', fr: 'Droits' }) }}</label>
                            <select v-model="uploadForm.rights_status" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                                <option value="cleared_public">{{ pick({ ar: 'مصرح للعامة', en: 'Cleared Public', fr: 'Public' }) }}</option>
                                <option value="internal_only">{{ pick({ ar: 'داخلي فقط', en: 'Internal Only', fr: 'Interne' }) }}</option>
                                <option value="member_restricted">{{ pick({ ar: 'مقيد للأعضاء', en: 'Member Restricted', fr: 'Membres' }) }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'عنوان الملف (عربي)', en: 'Asset Title', fr: 'Titre' }) }}</label>
                            <input v-model="uploadForm.title_ar" type="text" class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                        </div>
                    </div>
                    <button type="submit" :disabled="uploadForm.processing" class="mt-4 inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                        <Upload class="h-4 w-4" />
                        <span>{{ pick({ ar: 'فحص ورفع الملفات', en: 'Validate & Upload Assets', fr: 'Valider et téléverser' }) }}</span>
                    </button>
                </form>

                <!-- Search & Type Filters -->
                <div class="flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200/80 bg-white/95 p-3 shadow-xs dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                    <div class="relative flex-1 min-w-[180px]">
                        <Search class="pointer-events-none absolute top-1/2 start-3 h-4 w-4 -translate-y-1/2 text-slate-400" />
                        <input
                            v-model="filterForm.q"
                            type="search"
                            :placeholder="pick({ ar: 'بحث بالاسم...', en: 'Search filename...', fr: 'Rechercher...' })"
                            class="w-full rounded-xl border border-slate-200 py-1.5 ps-9 pe-3 text-xs dark:border-slate-700 dark:bg-slate-900"
                            @keyup.enter="applyFilters"
                        />
                    </div>
                    <select v-model="filterForm.type" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" @change="applyFilters">
                        <option value="all">{{ pick({ ar: 'كل الأنواع', en: 'All Types', fr: 'Tous types' }) }}</option>
                        <option value="image">Images</option>
                        <option value="document">PDF / Docs</option>
                        <option value="audio">Audio</option>
                        <option value="video">Video</option>
                    </select>
                    <select v-model="filterForm.rights" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" @change="applyFilters">
                        <option value="all">{{ pick({ ar: 'كل الصلاحيات', en: 'All Rights', fr: 'Tous statuts' }) }}</option>
                        <option value="cleared_public">Cleared Public</option>
                        <option value="internal_only">Internal</option>
                        <option value="member_restricted">Restricted</option>
                    </select>
                </div>

                <!-- CARDS VIEW -->
                <div v-if="viewMode === 'cards'" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="item in mediaItems.data"
                        :key="item.id"
                        class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white/95 p-4 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95"
                    >
                        <div>
                            <div class="mb-3 flex h-36 items-center justify-center overflow-hidden rounded-2xl bg-slate-50 p-2 dark:bg-slate-900">
                                <img v-if="item.url && item.mediaType === 'image'" :src="item.url" :alt="item.title" class="max-h-32 w-auto rounded-lg object-contain" />
                                <div v-else class="flex flex-col items-center text-xs text-slate-500">
                                    <Lock class="mb-1 h-6 w-6" />
                                    <span>{{ item.mediaType.toUpperCase() }}</span>
                                </div>
                            </div>

                            <div class="truncate text-sm font-extrabold text-slate-900 dark:text-white">{{ item.title }}</div>
                            <div dir="ltr" class="mt-0.5 text-[11px] text-slate-500">
                                {{ item.mimeType }} · {{ Math.max(1, Math.round(item.sizeBytes / 1024)) }} KB
                            </div>

                            <div class="mt-2 flex flex-wrap gap-1.5">
                                <span
                                    v-if="item.usageCount > 0"
                                    class="inline-flex items-center gap-1 rounded-full bg-indigo-50 px-2.5 py-0.5 text-[10px] font-bold text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300"
                                >
                                    <Link2 class="h-3 w-3" />
                                    {{ item.usageRefs.join(', ') }}
                                </span>
                                <span v-else class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold text-slate-500 dark:bg-slate-800">
                                    {{ pick({ ar: 'غير مستخدم', en: 'Unlinked', fr: 'Non lié' }) }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 text-xs dark:border-slate-800">
                            <span class="inline-flex items-center gap-1 font-bold" :class="item.publicClearanceConfirmed ? 'text-emerald-600' : 'text-amber-600'">
                                <ShieldCheck class="h-3.5 w-3.5" />
                                {{ item.rightsStatus }}
                            </span>

                            <div class="flex items-center gap-1.5">
                                <label
                                    class="inline-flex cursor-pointer items-center gap-1 rounded-xl border border-sky-200 bg-sky-50 px-2.5 py-1 text-[11px] font-bold text-sky-700 hover:bg-sky-600 hover:text-white dark:border-sky-800 dark:bg-sky-950/50 dark:text-sky-300"
                                    :title="pick({ ar: 'استبدال الملف مع حفظ الارتباطات', en: 'Replace File Keeping Refs', fr: 'Remplacer' })"
                                >
                                    <RefreshCw class="h-3 w-3" />
                                    <input type="file" class="hidden" @change="(e) => onReplaceFile(item.id, e)" />
                                </label>
                                <button
                                    v-if="!item.publicClearanceConfirmed"
                                    type="button"
                                    class="rounded-xl bg-emerald-600 px-2.5 py-1 text-[11px] font-bold text-white hover:bg-emerald-700"
                                    @click="router.patch(`/admin/media/${item.id}/clearance`, { rights_status: 'cleared_public' })"
                                >
                                    {{ pick({ ar: 'توثيق', en: 'Clear', fr: 'Valider' }) }}
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-rose-700 hover:bg-rose-600 hover:text-white dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-300"
                                    @click="router.delete(`/admin/media/${item.id}`)"
                                >
                                    <Trash2 class="h-3.5 w-3.5" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TABLE VIEW -->
                <div v-else class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                    <div class="overflow-x-auto">
                        <table class="w-full text-start text-xs">
                            <thead>
                                <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white">
                                    <th class="px-4 py-3 text-start">{{ pick({ ar: 'الملف', en: 'Asset', fr: 'Fichier' }) }}</th>
                                    <th class="px-4 py-3 text-center">{{ pick({ ar: 'النوع والحجم', en: 'Type & Size', fr: 'Type & Taille' }) }}</th>
                                    <th class="px-4 py-3 text-center">{{ pick({ ar: 'الارتباطات', en: 'References', fr: 'Références' }) }}</th>
                                    <th class="px-4 py-3 text-center">{{ pick({ ar: 'الحقوق', en: 'Rights', fr: 'Droits' }) }}</th>
                                    <th class="px-4 py-3 text-end">{{ pick({ ar: 'الإجراءات', en: 'Actions', fr: 'Actions' }) }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                <tr v-for="item in mediaItems.data" :key="`tbl-${item.id}`" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <img v-if="item.url && item.mediaType === 'image'" :src="item.url" alt="" class="h-10 w-10 shrink-0 rounded-xl bg-slate-100 object-cover" />
                                            <div v-else class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 font-mono text-[10px] font-bold text-slate-600 dark:bg-slate-800">
                                                {{ item.mediaType.toUpperCase() }}
                                            </div>
                                            <div>
                                                <div class="font-extrabold text-asbu-primary dark:text-white">{{ item.title }}</div>
                                                <div dir="ltr" class="font-mono text-[11px] text-slate-400">{{ item.filename }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td dir="ltr" class="px-4 py-3 text-center text-slate-500">
                                        {{ item.mimeType }} · {{ Math.max(1, Math.round(item.sizeBytes / 1024)) }} KB
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span v-if="item.usageCount > 0" class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[10px] font-bold text-indigo-700">{{ item.usageRefs.join(', ') }}</span>
                                        <span v-else class="text-slate-400">—</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold" :class="item.publicClearanceConfirmed ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'">
                                            {{ item.rightsStatus }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="inline-flex items-center gap-1.5">
                                            <label class="inline-flex cursor-pointer items-center gap-1 rounded-xl border border-sky-200 bg-sky-50 px-2.5 py-1.5 font-bold text-sky-700 hover:bg-sky-600 hover:text-white">
                                                <RefreshCw class="h-3.5 w-3.5" />
                                                <input type="file" class="hidden" @change="(e) => onReplaceFile(item.id, e)" />
                                            </label>
                                            <button v-if="!item.publicClearanceConfirmed" type="button" class="rounded-xl bg-emerald-600 px-2.5 py-1.5 font-bold text-white" @click="router.patch(`/admin/media/${item.id}/clearance`, { rights_status: 'cleared_public' })">
                                                {{ pick({ ar: 'توثيق', en: 'Clear', fr: 'Valider' }) }}
                                            </button>
                                            <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="router.delete(`/admin/media/${item.id}`)">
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
        </div>
    </div>
</template>
