<script setup lang="ts">
import { reactive, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ExternalLink, Globe2, Plus, Save, Trash2 } from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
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
const viewMode = ref<'cards' | 'table'>('table');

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
        logoUrl: p.logoUrl,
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
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="Globe2"
            accent="sky"
            :title="adminDict.modules.partnersListHeading"
            :subtitle="pick({ ar: 'إضافة وتعديل وحذف الشركاء الإقليميين والدوليين وهيئات البث الأعضاء وربط شعاراتهم.', en: 'Full CRUD management for Arab members, international unions, and partner map nodes.', fr: 'Gestion complète des partenaires et membres sur la carte.' })"
            :stats="[
                { label: pick({ ar: 'إجمالي الشركاء', en: 'Total Partners', fr: 'Partenaires' }), value: partners.length, tone: 'navy' },
            ]"
        />

        <form class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95" @submit.prevent="form.post('/admin/partners', { onSuccess: () => form.reset() })">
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
                <input v-model="form.website_url" dir="ltr" type="url" :placeholder="pick({ ar: 'رابط الموقع الرسمي https://...', en: 'Official URL https://...', fr: 'Site web https://...' })" class="sm:col-span-3 rounded-2xl border border-slate-300 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
            </div>
            <button type="submit" class="mt-4 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                <Plus class="h-4 w-4" />
                <span>{{ pick({ ar: 'إضافة الشريك', en: 'Add Partner', fr: 'Ajouter' }) }}</span>
            </button>
        </form>

        <!-- TABLE VIEW -->
        <div v-if="viewMode === 'table'" class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead>
                        <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white">
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الاسم بالعربية', en: 'Name AR', fr: 'Nom AR' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الاسم بالإنجليزية', en: 'Name EN', fr: 'Nom EN' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الموقع الرسمي', en: 'Website', fr: 'Site web' }) }}</th>
                            <th class="px-4 py-3 text-end">{{ pick({ ar: 'حفظ / حذف', en: 'Actions', fr: 'Actions' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="p in drafts" :key="`tbl-${p.id}`" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                            <td class="px-3 py-2.5"><input v-model="p.name_ar" dir="rtl" class="w-full min-w-[150px] rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-3 py-2.5"><input v-model="p.name_en" dir="ltr" class="w-full min-w-[150px] rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-3 py-2.5"><input v-model="p.website_url" dir="ltr" placeholder="https://..." class="w-full min-w-[170px] rounded-xl border border-slate-200 px-2.5 py-1.5 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-4 py-2.5 text-end">
                                <div class="inline-flex items-center gap-1.5">
                                    <a v-if="p.website_url" :href="p.website_url" target="_blank" rel="noopener noreferrer" class="rounded-xl border border-sky-200 bg-sky-50 p-1.5 text-sky-700 hover:bg-sky-600 hover:text-white">
                                        <ExternalLink class="h-3.5 w-3.5" />
                                    </a>
                                    <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3 py-1.5 font-bold text-white hover:bg-emerald-700" @click="router.put(`/admin/partners/${p.id}`, p)">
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

        <!-- CARDS VIEW -->
        <div v-else class="grid gap-4 md:grid-cols-2">
            <div
                v-for="p in drafts"
                :key="p.id"
                class="rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95"
            >
                <div class="mb-3 flex items-center justify-between gap-2">
                    <span class="rounded-full bg-sky-100 px-2.5 py-0.5 text-[11px] font-extrabold text-sky-800 dark:bg-sky-950/60 dark:text-sky-300">
                        {{ p.region }} · {{ p.partner_type }}
                    </span>
                    <img v-if="p.logoUrl" :src="p.logoUrl" alt="" class="h-7 w-auto rounded bg-white p-0.5 shadow-2xs" />
                </div>
                <div class="grid gap-2 sm:grid-cols-2">
                    <input v-model="p.name_ar" dir="rtl" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="p.name_en" dir="ltr" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="p.website_url" dir="ltr" placeholder="https://..." class="sm:col-span-2 rounded-xl border border-slate-200 px-3 py-1.5 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div class="mt-3 flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                    <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-emerald-700" @click="router.put(`/admin/partners/${p.id}`, p)">
                        <Save class="h-3.5 w-3.5" />
                        <span>{{ adminDict.ui.save }}</span>
                    </button>
                    <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="removePartner(p.id)">
                        <Trash2 class="h-3.5 w-3.5" />
                        <span>{{ adminDict.ui.delete }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
