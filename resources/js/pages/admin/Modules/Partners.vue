<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const { adminDict, pick } = useAdminLocale();

defineProps<{
    partners: Array<{
        id: number;
        code: string;
        region: string;
        partnerType: string;
        isActive: boolean;
        nameAr: string;
        nameEn: string;
        roleEn: string;
    }>;
}>();

const form = useForm({
    region: 'arab',
    partner_type: 'arab_member',
    name_ar: '',
    name_en: '',
    name_fr: '',
    role_ar: '',
    role_en: '',
    role_fr: '',
    map_x: 55,
    map_y: 47,
});
</script>

<template>
    <Head :title="adminDict.modules.partnersTitle" />

    <div class="space-y-6">
        <form class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90" @submit.prevent="form.post('/admin/partners', { onSuccess: () => form.reset() })">
            <h1 class="mb-4 text-lg font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.partnersHeading }}</h1>
            <div class="grid gap-3 sm:grid-cols-3">
                <select v-model="form.region" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                    <option value="arab">{{ pick({ ar: 'المنطقة العربية', en: 'Arab Region', fr: 'Région arabe' }) }}</option>
                    <option value="international">{{ pick({ ar: 'دولي', en: 'International', fr: 'International' }) }}</option>
                </select>
                <select v-model="form.partner_type" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                    <option value="arab_member">{{ pick({ ar: 'هيئة بث عربية عضو', en: 'Arab Member Broadcaster', fr: 'Organisme membre arabe' }) }}</option>
                    <option value="international_union">{{ pick({ ar: 'اتحاد دولي', en: 'International Union', fr: 'Union internationale' }) }}</option>
                    <option value="technical_partner">{{ pick({ ar: 'شريك تقني', en: 'Technical Partner', fr: 'Partenaire technique' }) }}</option>
                </select>
                <div class="flex gap-2">
                    <input v-model.number="form.map_x" type="number" min="5" max="95" placeholder="X" class="w-1/2 rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model.number="form.map_y" type="number" min="5" max="68" placeholder="Y" class="w-1/2 rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <input v-model="form.name_ar" required :placeholder="pick({ ar: 'الاسم (بالعربية)', en: 'Name (AR)', fr: 'Nom (AR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.name_en" required :placeholder="pick({ ar: 'الاسم (بالإنجليزية)', en: 'Name (EN)', fr: 'Nom (EN)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.name_fr" required :placeholder="pick({ ar: 'الاسم (بالفرنسية)', en: 'Name (FR)', fr: 'Nom (FR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.role_ar" required :placeholder="pick({ ar: 'الدور (بالعربية)', en: 'Role (AR)', fr: 'Rôle (AR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.role_en" required :placeholder="pick({ ar: 'الدور (بالإنجليزية)', en: 'Role (EN)', fr: 'Rôle (EN)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.role_fr" required :placeholder="pick({ ar: 'الدور (بالفرنسية)', en: 'Role (FR)', fr: 'Rôle (FR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
            </div>
            <button type="submit" class="mt-4 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                {{ pick({ ar: 'إضافة الشريك', en: 'Add Partner', fr: 'Ajouter' }) }}
            </button>
        </form>

        <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
            <h2 class="mb-4 text-base font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.partnersListHeading }} ({{ partners.length }})</h2>
            <div class="divide-y divide-slate-100 text-sm dark:divide-slate-800">
                <div v-for="p in partners" :key="p.id" class="flex items-center justify-between py-3">
                    <div>
                        <div class="font-bold text-slate-900 dark:text-white">{{ p.nameAr }} — {{ p.nameEn }}</div>
                        <div class="text-xs text-slate-500">{{ p.roleEn }}</div>
                    </div>
                    <span class="rounded bg-slate-100 px-2.5 py-0.5 text-xs font-semibold dark:bg-slate-800">{{ p.region }}</span>
                </div>
            </div>
        </div>
    </div>
</template>
