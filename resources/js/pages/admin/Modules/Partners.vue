<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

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
    <Head title="Partners & Cooperation Map — ASBU Admin" />

    <div class="space-y-6">
        <form class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark" @submit.prevent="form.post('/admin/partners', { onSuccess: () => form.reset() })">
            <h1 class="mb-4 text-lg font-bold text-slate-900 dark:text-white">Add Cooperation Partner / Broadcaster Node</h1>
            <div class="grid gap-3 sm:grid-cols-3">
                <select v-model="form.region" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                    <option value="arab">Arab Region</option>
                    <option value="international">International</option>
                </select>
                <select v-model="form.partner_type" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                    <option value="arab_member">Arab Member Broadcaster</option>
                    <option value="international_union">International Union</option>
                    <option value="technical_partner">Technical Partner</option>
                </select>
                <div class="flex gap-2">
                    <input v-model.number="form.map_x" type="number" min="5" max="95" placeholder="X" class="w-1/2 rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model.number="form.map_y" type="number" min="5" max="68" placeholder="Y" class="w-1/2 rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <input v-model="form.name_ar" required placeholder="Name (AR)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.name_en" required placeholder="Name (EN)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.name_fr" required placeholder="Name (FR)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.role_ar" required placeholder="Role (AR)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.role_en" required placeholder="Role (EN)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.role_fr" required placeholder="Role (FR)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
            </div>
            <button type="submit" class="mt-4 rounded-xl bg-asbu-primary px-5 py-2 text-xs font-bold text-white">Add Partner</button>
        </form>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
            <h2 class="mb-4 text-base font-bold text-slate-900 dark:text-white">Registered Cooperation Map Nodes ({{ partners.length }})</h2>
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
