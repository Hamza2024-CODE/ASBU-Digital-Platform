<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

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
    <Head title="KPIs & Statistics — ASBU Admin" />

    <div class="space-y-4">
        <h1 class="text-xl font-bold text-slate-900 dark:text-white">Achievements & Statistical Indicators (CMS Updatable)</h1>
        <div
            v-for="item in drafts"
            :key="item.id"
            class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark"
        >
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <code class="text-xs font-bold text-asbu-secondary">{{ item.code }}</code>
                <label class="inline-flex items-center gap-2 text-xs font-semibold">
                    <input v-model="item.is_verified" type="checkbox" class="rounded" />
                    <span>Officially Verified Public Indicator</span>
                </label>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-semibold">Display Value</label>
                    <input v-model="item.display_value" type="text" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold">Arabic Label</label>
                    <input v-model="item.label_ar" type="text" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold">English Label</label>
                    <input v-model="item.label_en" type="text" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold">French Label</label>
                    <input v-model="item.label_fr" type="text" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
            </div>
            <button type="button" class="mt-3 rounded-xl bg-asbu-primary px-4 py-2 text-xs font-bold text-white" @click="saveIndicator(item)">
                Save Indicator
            </button>
        </div>
    </div>
</template>
