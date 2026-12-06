<script setup lang="ts">
import { reactive } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Plus, Save, Trash2 } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    indicators: Array<{
        id: number;
        code: string;
        category: string;
        displayValue: string;
        isVerified: boolean;
        isFeaturedHome: boolean;
        labelAr: string;
        labelEn: string;
        labelFr: string;
        unitAr: string;
        unitEn: string;
        unitFr: string;
        trendSeries: string;
    }>;
}>();

const { adminDict, pick } = useAdminLocale();

const newForm = useForm({
    display_value: '',
    category: 'institutional',
    is_verified: true,
    is_featured_home: true,
    label_ar: '',
    label_en: '',
    label_fr: '',
    unit_ar: '',
    unit_en: '',
    unit_fr: '',
    trend_series: '10,20,35,50,70',
});

const drafts = reactive(
    props.indicators.map((i) => ({
        id: i.id,
        code: i.code,
        display_value: i.displayValue,
        is_verified: i.isVerified,
        is_featured_home: i.isFeaturedHome,
        label_ar: i.labelAr,
        label_en: i.labelEn,
        label_fr: i.labelFr,
        unit_ar: i.unitAr,
        unit_en: i.unitEn,
        unit_fr: i.unitFr,
        trend_series: i.trendSeries,
    })),
);

function createIndicator(): void {
    newForm.post('/admin/indicators', {
        onSuccess: () => newForm.reset('display_value', 'label_ar', 'label_en', 'label_fr', 'unit_ar', 'unit_en', 'unit_fr'),
    });
}

function saveIndicator(item: (typeof drafts)[number]): void {
    router.put(`/admin/indicators/${item.id}`, item);
}

function deleteIndicator(id: number): void {
    if (!confirm(pick({ ar: 'حذف هذا المؤشر نهائياً؟', en: 'Delete this indicator?', fr: 'Supprimer cet indicateur ?' }))) return;
    router.delete(`/admin/indicators/${id}`);
}
</script>

<template>
    <Head :title="adminDict.modules.indicatorsTitle" />

    <div class="space-y-6">
        <h1 class="text-xl font-extrabold text-asbu-primary dark:text-white">{{ adminDict.modules.indicatorsHeading }}</h1>

        <!-- Add New KPI Indicator -->
        <form class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90" @submit.prevent="createIndicator">
            <h2 class="mb-4 text-sm font-extrabold text-asbu-primary dark:text-white">
                {{ pick({ ar: 'إضافة مؤشر إحصائي جديد', en: 'Add Statistical Indicator / Chart Series', fr: 'Ajouter un indicateur KPI' }) }}
            </h2>
            <div class="grid gap-3 sm:grid-cols-3">
                <input v-model="newForm.display_value" dir="ltr" required :placeholder="pick({ ar: 'القيمة المعروضة (مثل +950)', en: 'Display Value (e.g. +950)', fr: 'Valeur (ex. +950)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="newForm.trend_series" dir="ltr" :placeholder="pick({ ar: 'سلسلة الرسم البياني (أرقام مفصولة بفاصلة)', en: 'Chart points CSV (10,20,30)', fr: 'Série graphique CSV' })" class="rounded-2xl border border-slate-300 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                <label class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 px-3 py-2 text-xs font-bold dark:border-slate-700">
                    <input v-model="newForm.is_verified" type="checkbox" class="rounded" />
                    <span>{{ pick({ ar: 'بيان موثق رسمياً', en: 'Officially Verified', fr: 'Officiel vérifié' }) }}</span>
                </label>
                <input v-model="newForm.label_ar" dir="rtl" required :placeholder="pick({ ar: 'التسمية (عربي)', en: 'Label (AR)', fr: 'Libellé (AR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="newForm.label_en" dir="ltr" required :placeholder="pick({ ar: 'التسمية (إنجليزي)', en: 'Label (EN)', fr: 'Libellé (EN)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="newForm.label_fr" dir="ltr" required :placeholder="pick({ ar: 'التسمية (فرنسي)', en: 'Label (FR)', fr: 'Libellé (FR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="newForm.unit_ar" dir="rtl" :placeholder="pick({ ar: 'الوحدة (عربي)', en: 'Unit (AR)', fr: 'Unité (AR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="newForm.unit_en" dir="ltr" :placeholder="pick({ ar: 'الوحدة (إنجليزي)', en: 'Unit (EN)', fr: 'Unité (EN)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="newForm.unit_fr" dir="ltr" :placeholder="pick({ ar: 'الوحدة (فرنسي)', en: 'Unit (FR)', fr: 'Unité (FR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
            </div>
            <button type="submit" :disabled="newForm.processing" class="mt-4 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2 text-xs font-bold text-white">
                <Plus class="h-4 w-4" />
                <span>{{ pick({ ar: 'إضافة المؤشر', en: 'Add Indicator', fr: 'Ajouter' }) }}</span>
            </button>
        </form>

        <!-- Existing Indicators Edit / Delete -->
        <div
            v-for="item in drafts"
            :key="item.id"
            class="rounded-3xl border border-slate-200/80 bg-white/90 p-5 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90"
        >
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <code class="text-xs font-bold text-asbu-secondary">{{ item.code }}</code>
                <div class="flex items-center gap-3">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold">
                        <input v-model="item.is_verified" type="checkbox" class="rounded" />
                        <span>{{ pick({ ar: 'مؤشر موثق رسمياً', en: 'Verified Public Indicator', fr: 'Indicateur officiel vérifié' }) }}</span>
                    </label>
                    <button type="button" class="rounded-xl bg-rose-50 p-1.5 text-rose-600 hover:bg-rose-100" @click="deleteIndicator(item.id)">
                        <Trash2 class="h-4 w-4" />
                    </button>
                </div>
            </div>
            <div class="grid gap-3 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'القيمة المعروضة', en: 'Display Value', fr: 'Valeur' }) }}</label>
                    <input v-model="item.display_value" dir="ltr" type="text" class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'التسمية (عربي)', en: 'Arabic Label', fr: 'Libellé AR' }) }}</label>
                    <input v-model="item.label_ar" dir="rtl" type="text" class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'التسمية (إنجليزي)', en: 'English Label', fr: 'Libellé EN' }) }}</label>
                    <input v-model="item.label_en" dir="ltr" type="text" class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'التسمية (فرنسي)', en: 'French Label', fr: 'Libellé FR' }) }}</label>
                    <input v-model="item.label_fr" dir="ltr" type="text" class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'نقاط الرسم البياني (CSV)', en: 'Sparkline Points (CSV)', fr: 'Série CSV' }) }}</label>
                    <input v-model="item.trend_series" dir="ltr" type="text" class="w-full rounded-2xl border border-slate-300 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
            </div>
            <button type="button" class="mt-3 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-4 py-2 text-xs font-bold text-white" @click="saveIndicator(item)">
                <Save class="h-3.5 w-3.5" />
                <span>{{ pick({ ar: 'حفظ المؤشر', en: 'Save Indicator', fr: 'Enregistrer' }) }}</span>
            </button>
        </div>
    </div>
</template>
