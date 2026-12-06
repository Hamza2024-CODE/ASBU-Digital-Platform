<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const { adminDict, pick } = useAdminLocale();

const props = defineProps<{
    indicators: Array<{
        id: number;
        code: string;
        displayValue: string;
        isVerified: boolean;
        labelAr: string;
        labelEn: string;
        labelFr: string;
    }>;
}>();

const drafts = reactive(
    props.indicators.map((i) => ({
        id: i.id,
        code: i.code,
        display_value: i.displayValue,
        is_verified: i.isVerified,
        label_ar: i.labelAr,
        label_en: i.labelEn,
        label_fr: i.labelFr,
    })),
);

function saveIndicator(item: (typeof drafts)[number]): void {
    router.put(`/admin/indicators/${item.id}`, {
        display_value: item.display_value,
        is_verified: item.is_verified,
        label_ar: item.label_ar,
        label_en: item.label_en,
        label_fr: item.label_fr,
    });
}
</script>

<template>
    <Head :title="adminDict.modules.indicatorsTitle" />

    <div class="space-y-4">
        <h1 class="text-xl font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.indicatorsHeading }}</h1>
        <div
            v-for="item in drafts"
            :key="item.id"
            class="rounded-3xl border border-slate-200/80 bg-white/90 p-5 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90"
        >
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <code class="text-xs font-bold text-asbu-secondary">{{ item.code }}</code>
                <label class="inline-flex items-center gap-2 text-xs font-semibold">
                    <input v-model="item.is_verified" type="checkbox" class="rounded" />
                    <span>{{ pick({ ar: 'مؤشر موثق رسمياً للنشر العام', en: 'Officially Verified Public Indicator', fr: 'Indicateur public officiel vérifié' }) }}</span>
                </label>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'القيمة المعروضة', en: 'Display Value', fr: 'Valeur affichée' }) }}</label>
                    <input v-model="item.display_value" dir="ltr" type="text" class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'التسمية (بالعربية)', en: 'Arabic Label', fr: 'Libellé arabe' }) }}</label>
                    <input v-model="item.label_ar" dir="rtl" type="text" class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'التسمية (بالإنجليزية)', en: 'English Label', fr: 'Libellé anglais' }) }}</label>
                    <input v-model="item.label_en" dir="ltr" type="text" class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'التسمية (بالفرنسية)', en: 'French Label', fr: 'Libellé français' }) }}</label>
                    <input v-model="item.label_fr" dir="ltr" type="text" class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
            </div>
            <button type="button" class="mt-3 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-4 py-2 text-xs font-bold text-white" @click="saveIndicator(item)">
                {{ pick({ ar: 'حفظ المؤشر', en: 'Save Indicator', fr: 'Enregistrer' }) }}
            </button>
        </div>
    </div>
</template>
