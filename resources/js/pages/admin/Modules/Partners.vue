<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ExternalLink, Globe2, ImagePlus, Plus, Save, Trash2, Upload } from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

interface PartnerRow {
    id: number;
    code: string;
    region: string;
    partnerType: string;
    websiteUrl: string;
    logoMediaId: number | null;
    logoUrl: string | null;
    mapX: number;
    mapY: number;
    isActive: boolean;
    nameAr: string;
    nameEn: string;
    nameFr: string;
    roleAr: string;
    roleEn: string;
    roleFr: string;
}

interface PartnerDraft {
    id: number;
    region: string;
    logoUrl: string | null;
    partner_type: string;
    website_url: string;
    logo_media_id: number | null;
    logo_file: File | null;
    previewUrl: string | null;
    is_active: boolean;
    name_ar: string;
    name_en: string;
    name_fr: string;
    role_ar: string;
    role_en: string;
    role_fr: string;
    map_x: number;
    map_y: number;
}

const props = defineProps<{
    partners: PartnerRow[];
    clearedLogos: Array<{ id: number; title: string; url: string | null }>;
}>();

const { adminDict, pick } = useAdminLocale();
const viewMode = ref<'cards' | 'table'>('cards');
const createPreviewUrl = ref<string | null>(null);

const form = useForm({
    region: 'arab',
    partner_type: 'arab_member',
    website_url: '',
    logo_media_id: null as number | null,
    logo_file: null as File | null,
    name_ar: '',
    name_en: '',
    name_fr: '',
    role_ar: '',
    role_en: '',
    role_fr: '',
    map_x: 55,
    map_y: 47,
});

function toDraft(p: PartnerRow): PartnerDraft {
    return {
        id: p.id,
        region: p.region,
        logoUrl: p.logoUrl,
        partner_type: p.partnerType,
        website_url: p.websiteUrl,
        logo_media_id: p.logoMediaId,
        logo_file: null,
        previewUrl: null,
        is_active: p.isActive,
        name_ar: p.nameAr,
        name_en: p.nameEn,
        name_fr: p.nameFr,
        role_ar: p.roleAr,
        role_en: p.roleEn,
        role_fr: p.roleFr,
        map_x: p.mapX,
        map_y: p.mapY,
    };
}

const drafts = ref<PartnerDraft[]>(props.partners.map(toDraft));

watch(
    () => props.partners,
    (next) => {
        drafts.value = next.map(toDraft);
    },
    { deep: true },
);

const createDisplayLogo = computed(() => {
    if (createPreviewUrl.value) return createPreviewUrl.value;
    if (form.logo_media_id) {
        return props.clearedLogos.find((l) => l.id === form.logo_media_id)?.url ?? null;
    }
    return null;
});

function resolveDraftLogoUrl(draft: PartnerDraft): string | null {
    if (draft.previewUrl) return draft.previewUrl;
    if (draft.logo_media_id) {
        const found = props.clearedLogos.find((l) => l.id === draft.logo_media_id);
        if (found?.url) return found.url;
    }
    return draft.logoUrl;
}

function onCreateFileSelected(e: Event): void {
    const file = (e.target as HTMLInputElement).files?.[0] ?? null;
    form.logo_file = file;
    createPreviewUrl.value = file ? URL.createObjectURL(file) : null;
}

function onDraftFileSelected(draft: PartnerDraft, e: Event): void {
    const file = (e.target as HTMLInputElement).files?.[0] ?? null;
    draft.logo_file = file;
    draft.previewUrl = file ? URL.createObjectURL(file) : null;
}

function submitCreatePartner(): void {
    form.post('/admin/partners', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            createPreviewUrl.value = null;
        },
    });
}

function savePartner(draft: PartnerDraft): void {
    router.post(
        `/admin/partners/${draft.id}`,
        {
            _method: 'put',
            region: draft.region,
            partner_type: draft.partner_type,
            website_url: draft.website_url,
            logo_media_id: draft.logo_media_id,
            logo_file: draft.logo_file,
            is_active: draft.is_active ? 1 : 0,
            name_ar: draft.name_ar,
            name_en: draft.name_en,
            name_fr: draft.name_fr,
            role_ar: draft.role_ar,
            role_en: draft.role_en,
            role_fr: draft.role_fr,
            map_x: draft.map_x,
            map_y: draft.map_y,
        },
        {
            forceFormData: true,
            preserveScroll: true,
        },
    );
}

function removePartner(id: number): void {
    if (!confirm(pick({ ar: 'حذف هذا الشريك؟', en: 'Delete partner?', fr: 'Supprimer ce partenaire ?' }))) return;
    router.delete(`/admin/partners/${id}`, { preserveScroll: true });
}
</script>

<template>
    <Head :title="adminDict.modules.partnersTitle" />

    <div class="space-y-6">
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="Globe2"
            accent="sky"
            :title="adminDict.modules.partnersListHeading"
            :subtitle="pick({ ar: 'إضافة وتعديل وحذف الشركاء الإقليميين والدوليين وهيئات البث الأعضاء، وعرض وتغيير شعاراتهم مباشرة.', en: 'Full CRUD management for Arab members, international unions, logo uploads, and cooperation map nodes.', fr: 'Gestion complète des partenaires, logos et membres sur la carte.' })"
            :stats="[
                { label: pick({ ar: 'إجمالي الشركاء', en: 'Total Partners', fr: 'Partenaires' }), value: partners.length, tone: 'navy' },
                { label: pick({ ar: 'الشعارات المرتبطة', en: 'Linked Logos', fr: 'Logos liés' }), value: partners.filter((p) => Boolean(p.logoUrl)).length, tone: 'emerald' },
            ]"
        />

        <!-- Create Partner Form with Media Picker & Direct Logo Upload -->
        <form
            class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95"
            @submit.prevent="submitCreatePartner"
        >
            <h2 class="mb-4 text-sm font-extrabold text-asbu-primary dark:text-white">{{ adminDict.modules.partnersHeading }}</h2>
            <div class="grid gap-3 sm:grid-cols-3">
                <select v-model="form.region" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                    <option value="arab">{{ pick({ ar: 'المنطقة العربية', en: 'Arab Region', fr: 'Région arabe' }) }}</option>
                    <option value="international">{{ pick({ ar: 'دولي', en: 'International', fr: 'International' }) }}</option>
                </select>
                <select v-model="form.partner_type" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                    <option value="arab_member">{{ pick({ ar: 'هيئة بث عربية عضو', en: 'Arab Member Broadcaster', fr: 'Membre arabe' }) }}</option>
                    <option value="international_union">{{ pick({ ar: 'اتحاد دولي', en: 'International Union', fr: 'Union internationale' }) }}</option>
                    <option value="technical_partner">{{ pick({ ar: 'شريك تقني', en: 'Technical Partner', fr: 'Partenaire technique' }) }}</option>
                </select>
                <select v-model="form.logo_media_id" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                    <option :value="null">{{ pick({ ar: '-- الشعار من الوسائط --', en: '-- Select Logo Asset --', fr: '-- Choisir un logo --' }) }}</option>
                    <option v-for="l in clearedLogos" :key="l.id" :value="l.id">{{ l.title }}</option>
                </select>
                <input v-model="form.name_ar" required :placeholder="pick({ ar: 'الاسم (عربي)', en: 'Name (AR)', fr: 'Nom (AR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.name_en" dir="ltr" required :placeholder="pick({ ar: 'الاسم (إنجليزي)', en: 'Name (EN)', fr: 'Nom (EN)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.name_fr" dir="ltr" required :placeholder="pick({ ar: 'الاسم (فرنسي)', en: 'Name (FR)', fr: 'Nom (FR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.role_ar" required :placeholder="pick({ ar: 'الدور (عربي)', en: 'Role (AR)', fr: 'Rôle (AR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.role_en" dir="ltr" required :placeholder="pick({ ar: 'الدور (إنجليزي)', en: 'Role (EN)', fr: 'Rôle (EN)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.role_fr" dir="ltr" required :placeholder="pick({ ar: 'الدور (فرنسي)', en: 'Role (FR)', fr: 'Rôle (FR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.website_url" dir="ltr" type="url" :placeholder="pick({ ar: 'رابط الموقع الرسمي https://...', en: 'Official URL https://...', fr: 'Site web https://...' })" class="sm:col-span-2 rounded-2xl border border-slate-300 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />

                <!-- Direct Upload New Logo + Live Preview -->
                <div class="flex items-center gap-3 rounded-2xl border border-dashed border-sky-300 bg-sky-50/70 px-3 py-2 dark:border-sky-800 dark:bg-sky-950/30">
                    <div class="flex h-10 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1 shadow-2xs ring-1 ring-slate-200">
                        <img v-if="createDisplayLogo" :src="createDisplayLogo" alt="" class="max-h-full max-w-full object-contain" />
                        <ImagePlus v-else class="h-4 w-4 text-slate-400" />
                    </div>
                    <label class="flex cursor-pointer items-center gap-1.5 text-[11px] font-bold text-sky-800 hover:underline dark:text-sky-200">
                        <Upload class="h-3.5 w-3.5 shrink-0" />
                        <span>{{ form.logo_file ? form.logo_file.name : pick({ ar: 'أو رفع شعار جديد (صورة)', en: 'Or upload new logo image', fr: 'Ou téléverser un logo' }) }}</span>
                        <input type="file" accept="image/*" class="sr-only" @change="onCreateFileSelected" />
                    </label>
                </div>
            </div>
            <button type="submit" :disabled="form.processing" class="mt-4 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:brightness-110 disabled:opacity-50">
                <Plus class="h-4 w-4" />
                <span>{{ pick({ ar: 'إضافة الشريك', en: 'Add Partner', fr: 'Ajouter' }) }}</span>
            </button>
        </form>

        <!-- CARDS VIEW (Visual Logo Frame + Media Library Picker + Upload Logo + Inline Edit) -->
        <div v-if="viewMode === 'cards'" class="grid gap-4 md:grid-cols-2">
            <div
                v-for="p in drafts"
                :key="p.id"
                class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm transition hover:border-asbu-gold/60 dark:border-slate-800 dark:bg-[#0E1A2E]/95"
            >
                <div>
                    <!-- Top Header with Region Badge & Visual Logo Showcase + Change Action -->
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3.5 dark:border-slate-800">
                        <div class="flex items-center gap-3">
                            <div class="flex h-14 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-xs">
                                <img
                                    v-if="resolveDraftLogoUrl(p)"
                                    :src="resolveDraftLogoUrl(p)!"
                                    :alt="p.name_ar || p.name_en"
                                    class="max-h-full max-w-full object-contain"
                                />
                                <Globe2 v-else class="h-6 w-6 text-slate-300" />
                            </div>
                            <div class="space-y-1">
                                <span class="inline-block rounded-full bg-sky-100 px-2.5 py-0.5 text-[11px] font-extrabold text-sky-800 dark:bg-sky-950/60 dark:text-sky-300">
                                    {{ p.region }} · {{ p.partner_type }}
                                </span>
                                <label class="flex cursor-pointer items-center gap-1 text-[11px] font-bold text-sky-700 hover:underline dark:text-sky-300">
                                    <Upload class="h-3 w-3" />
                                    <span>{{ p.logo_file ? p.logo_file.name : pick({ ar: 'تغيير / رفع شعار', en: 'Upload New Logo', fr: 'Changer le logo' }) }}</span>
                                    <input type="file" accept="image/*" class="sr-only" @change="onDraftFileSelected(p, $event)" />
                                </label>
                            </div>
                        </div>

                        <a
                            v-if="p.website_url"
                            :href="p.website_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-xl border border-sky-200 bg-sky-50 text-sky-700 hover:bg-sky-600 hover:text-white dark:border-sky-800 dark:bg-sky-950/50 dark:text-sky-300"
                            :title="p.website_url"
                        >
                            <ExternalLink class="h-3.5 w-3.5" />
                        </a>
                    </div>

                    <!-- Logo Asset Picker from Cleared Media Library -->
                    <div class="mb-3">
                        <label class="mb-1 block text-[11px] font-bold text-slate-500 dark:text-slate-400">
                            {{ pick({ ar: 'اختيار شعار من مكتبة الوسائط المصرحة:', en: 'Choose logo from Media Library:', fr: 'Choisir depuis la médiathèque :' }) }}
                        </label>
                        <select
                            v-model="p.logo_media_id"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800 focus:border-asbu-primary focus:bg-white dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100"
                        >
                            <option :value="null">{{ pick({ ar: '-- بدون شعار --', en: '-- No logo --', fr: '-- Aucun logo --' }) }}</option>
                            <option v-for="l in clearedLogos" :key="`card-${p.id}-${l.id}`" :value="l.id">
                                {{ l.title }}
                            </option>
                        </select>
                    </div>

                    <div class="grid gap-2 sm:grid-cols-2">
                        <input v-model="p.name_ar" dir="rtl" :placeholder="pick({ ar: 'الاسم بالعربية', en: 'Name AR', fr: 'Nom AR' })" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                        <input v-model="p.name_en" dir="ltr" :placeholder="pick({ ar: 'الاسم بالإنجليزية', en: 'Name EN', fr: 'Nom EN' })" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                        <input v-model="p.role_ar" dir="rtl" :placeholder="pick({ ar: 'الدور (عربي)', en: 'Role AR', fr: 'Rôle AR' })" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                        <input v-model="p.role_en" dir="ltr" :placeholder="pick({ ar: 'الدور (إنجليزي)', en: 'Role EN', fr: 'Rôle EN' })" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                        <input v-model="p.website_url" dir="ltr" placeholder="https://..." class="sm:col-span-2 rounded-xl border border-slate-200 px-3 py-1.5 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                    <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-4 py-1.5 text-xs font-bold text-white shadow-xs transition hover:bg-emerald-700" @click="savePartner(p)">
                        <Save class="h-3.5 w-3.5" />
                        <span>{{ adminDict.ui.save }}</span>
                    </button>
                    <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-600 hover:text-white dark:border-rose-900 dark:bg-rose-950/50 dark:text-rose-300" @click="removePartner(p.id)">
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
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الشعار وتغييره', en: 'Logo & Change', fr: 'Logo' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الاسم بالعربية', en: 'Name AR', fr: 'Nom AR' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الاسم بالإنجليزية', en: 'Name EN', fr: 'Nom EN' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الموقع الرسمي', en: 'Website', fr: 'Site web' }) }}</th>
                            <th class="px-4 py-3 text-end">{{ pick({ ar: 'حفظ / حذف', en: 'Actions', fr: 'Actions' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="p in drafts" :key="`tbl-${p.id}`" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                            <td class="px-3 py-2.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex h-10 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white p-1">
                                        <img
                                            v-if="resolveDraftLogoUrl(p)"
                                            :src="resolveDraftLogoUrl(p)!"
                                            alt=""
                                            class="max-h-full max-w-full object-contain"
                                        />
                                        <Globe2 v-else class="h-4 w-4 text-slate-300" />
                                    </div>
                                    <div class="min-w-[140px] space-y-1">
                                        <select v-model="p.logo_media_id" class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] dark:border-slate-700 dark:bg-slate-900">
                                            <option :value="null">-- None --</option>
                                            <option v-for="l in clearedLogos" :key="`tbl-${p.id}-${l.id}`" :value="l.id">{{ l.title }}</option>
                                        </select>
                                        <label class="inline-flex cursor-pointer items-center gap-1 text-[10px] font-bold text-sky-700 hover:underline dark:text-sky-300">
                                            <Upload class="h-3 w-3" />
                                            <span>{{ p.logo_file ? p.logo_file.name : pick({ ar: 'رفع شعار جديد', en: 'Upload file', fr: 'Téléverser' }) }}</span>
                                            <input type="file" accept="image/*" class="sr-only" @change="onDraftFileSelected(p, $event)" />
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-2.5"><input v-model="p.name_ar" dir="rtl" class="w-full min-w-[150px] rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-3 py-2.5"><input v-model="p.name_en" dir="ltr" class="w-full min-w-[150px] rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-3 py-2.5"><input v-model="p.website_url" dir="ltr" placeholder="https://..." class="w-full min-w-[170px] rounded-xl border border-slate-200 px-2.5 py-1.5 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-4 py-2.5 text-end">
                                <div class="inline-flex items-center gap-1.5">
                                    <a v-if="p.website_url" :href="p.website_url" target="_blank" rel="noopener noreferrer" class="rounded-xl border border-sky-200 bg-sky-50 p-1.5 text-sky-700 hover:bg-sky-600 hover:text-white">
                                        <ExternalLink class="h-3.5 w-3.5" />
                                    </a>
                                    <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3 py-1.5 font-bold text-white hover:bg-emerald-700" @click="savePartner(p)">
                                        <Save class="h-3.5 w-3.5" />
                                        <span>{{ adminDict.ui.save }}</span>
                                    </button>
                                    <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="removePartner(p.id)">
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
