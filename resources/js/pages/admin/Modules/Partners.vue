<script setup lang="ts">
import { reactive } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ExternalLink, Plus, Save, Trash2 } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    partners: Array<{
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
    }>;
    clearedLogos: Array<{ id: number; title: string; url: string | null }>;
}>();

const { adminDict, pick } = useAdminLocale();

const form = useForm({
    region: 'arab',
    partner_type: 'arab_member',
    website_url: '',
    logo_media_id: null as number | null,
    name_ar: '',
    name_en: '',
    name_fr: '',
    role_ar: '',
    role_en: '',
    role_fr: '',
    map_x: 55,
    map_y: 47,
});

const drafts = reactive(
    props.partners.map((p) => ({
        id: p.id,
        region: p.region,
        partner_type: p.partnerType,
        website_url: p.websiteUrl,
        logo_media_id: p.logoMediaId,
        is_active: p.isActive,
        name_ar: p.nameAr,
        name_en: p.nameEn,
        name_fr: p.nameFr,
        role_ar: p.roleAr,
        role_en: p.roleEn,
        role_fr: p.roleFr,
        map_x: p.mapX,
        map_y: p.mapY,
    })),
);

function removePartner(id: number): void {
    if (!confirm(pick({ ar: 'حذف هذا الشريك؟', en: 'Delete partner?', fr: 'Supprimer ce partenaire ?' }))) return;
    router.delete(`/admin/partners/${id}`);
}
</script>

<template>
    <Head :title="adminDict.modules.partnersTitle" />

    <div class="space-y-6">
        <form class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90" @submit.prevent="form.post('/admin/partners', { onSuccess: () => form.reset() })">
            <h1 class="mb-4 text-lg font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.partnersHeading }}</h1>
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
                <input v-model="form.website_url" dir="ltr" type="url" :placeholder="pick({ ar: 'رابط الموقع الرسمي https://...', en: 'Official URL https://...', fr: 'Site web https://...' })" class="sm:col-span-3 rounded-2xl border border-slate-300 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
            </div>
            <button type="submit" class="mt-4 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                <Plus class="h-4 w-4" />
                <span>{{ pick({ ar: 'إضافة الشريك', en: 'Add Partner', fr: 'Ajouter' }) }}</span>
            </button>
        </form>

        <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
            <h2 class="mb-4 text-base font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.partnersListHeading }} ({{ partners.length }})</h2>
            <div class="space-y-3">
                <div
                    v-for="p in drafts"
                    :key="p.id"
                    class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-900/50"
                >
                    <div class="grid gap-2 sm:grid-cols-4">
                        <input v-model="p.name_ar" dir="rtl" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                        <input v-model="p.name_en" dir="ltr" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                        <input v-model="p.website_url" dir="ltr" placeholder="https://..." class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                        <div class="flex items-center justify-end gap-2">
                            <a v-if="p.website_url" :href="p.website_url" target="_blank" rel="noopener noreferrer" class="rounded-xl bg-white p-1.5 text-slate-600 ring-1 ring-slate-200">
                                <ExternalLink class="h-3.5 w-3.5" />
                            </a>
                            <button type="button" class="rounded-xl bg-asbu-primary px-3 py-1.5 text-xs font-bold text-white" @click="router.put(`/admin/partners/${p.id}`, p)">
                                <Save class="h-3.5 w-3.5" />
                            </button>
                            <button type="button" class="rounded-xl bg-rose-50 p-1.5 text-rose-600 hover:bg-rose-100" @click="removePartner(p.id)">
                                <Trash2 class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
