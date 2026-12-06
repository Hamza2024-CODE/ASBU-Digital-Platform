<script setup lang="ts">
import { reactive, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { BarChart3, Plus, Save, Trash2 } from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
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
const viewMode = ref<'cards' | 'table'>('cards');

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
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="BarChart3"
            accent="teal"
            :title="adminDict.modules.indicatorsHeading"
            :subtitle="pick({ ar: 'تحديث الأرقام القياسية والمؤشرات الإحصائية ثلاثية اللغات وسلاسل الرسوم البيانية.', en: 'Manage verified KPIs, multilingual units, and chart trend series.', fr: 'Gérez les indicateurs clés vérifiés et séries graphiques.' })"
            :stats="[
                { label: pick({ ar: 'المؤشرات', en: 'Indicators', fr: 'Indicateurs' }), value: indicators.length, tone: 'teal' },
                { label: pick({ ar: 'موثقة', en: 'Verified', fr: 'Vérifiés' }), value: indicators.filter((i) => i.isVerified).length, tone: 'emerald' },
            ]"
        />

        <!-- Add New KPI Indicator -->
        <form class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95" @submit.prevent="createIndicator">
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
            <button type="submit" :disabled="newForm.processing" class="mt-4 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2 text-xs font-bold text-white shadow-sm">
                <Plus class="h-4 w-4" />
                <span>{{ pick({ ar: 'إضافة المؤشر', en: 'Add Indicator', fr: 'Ajouter' }) }}</span>
            </button>
        </form>

        <!-- CARDS VIEW -->
        <div v-if="viewMode === 'cards'" class="grid gap-4 lg:grid-cols-2">
            <div
                v-for="item in drafts"
                :key="item.id"
                class="rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95"
            >
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <code class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-extrabold text-asbu-primary dark:bg-slate-800 dark:text-asbu-gold">{{ item.code }}</code>
                    <div class="flex items-center gap-2">
                        <label class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">
                            <input v-model="item.is_verified" type="checkbox" class="rounded" />
                            <span>{{ pick({ ar: 'موثق', en: 'Verified', fr: 'Vérifié' }) }}</span>
                        </label>
                    </div>
                </div>
                <div class="grid gap-2.5 sm:grid-cols-2">
                    <input v-model="item.display_value" dir="ltr" type="text" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-extrabold dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="item.trend_series" dir="ltr" type="text" class="rounded-xl border border-slate-200 px-3 py-1.5 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="item.label_ar" dir="rtl" type="text" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="item.label_en" dir="ltr" type="text" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="item.label_fr" dir="ltr" type="text" class="sm:col-span-2 rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                    <button type="button" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-1.5 text-xs font-bold text-white hover:bg-emerald-700" @click="saveIndicator(item)">
                        <Save class="h-3.5 w-3.5" />
                        <span>{{ adminDict.ui.save }}</span>
                    </button>
                    <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="deleteIndicator(item.id)">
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
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الكود', en: 'Code', fr: 'Code' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'القيمة', en: 'Value', fr: 'Valeur' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'التسمية عربي', en: 'Label AR', fr: 'Libellé AR' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'التسمية EN', en: 'Label EN', fr: 'Libellé EN' }) }}</th>
                            <th class="px-4 py-3 text-center">{{ pick({ ar: 'موثق', en: 'Verified', fr: 'Vérifié' }) }}</th>
                            <th class="px-4 py-3 text-end">{{ pick({ ar: 'حفظ / حذف', en: 'Actions', fr: 'Actions' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="item in drafts" :key="`tbl-${item.id}`" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                            <td dir="ltr" class="px-4 py-3 font-mono font-bold text-asbu-primary dark:text-asbu-gold">{{ item.code }}</td>
                            <td class="px-3 py-2.5"><input v-model="item.display_value" dir="ltr" class="w-24 rounded-xl border border-slate-200 px-2.5 py-1.5 font-extrabold dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-3 py-2.5"><input v-model="item.label_ar" dir="rtl" class="w-full min-w-[140px] rounded-xl border border-slate-200 px-2.5 py-1.5 dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-3 py-2.5"><input v-model="item.label_en" dir="ltr" class="w-full min-w-[140px] rounded-xl border border-slate-200 px-2.5 py-1.5 dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-3 py-2.5 text-center"><input v-model="item.is_verified" type="checkbox" class="h-4 w-4 rounded" /></td>
                            <td class="px-4 py-2.5 text-end">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3 py-1.5 font-bold text-white hover:bg-emerald-700" @click="saveIndicator(item)">
                                        <Save class="h-3.5 w-3.5" />
                                        <span>{{ adminDict.ui.save }}</span>
                                    </button>
                                    <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="deleteIndicator(item.id)">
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
