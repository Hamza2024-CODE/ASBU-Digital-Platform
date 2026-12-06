<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ShieldCheck, CheckCircle2, Lock, Workflow } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

defineProps<{
    roles: Array<{ slug: string; labelAr: string; labelEn: string; scope: string }>;
    workflowStages: Array<{ key: string; ar: string; en: string; fr: string }>;
    contentMatrix: Array<{ entity: string; ar: boolean; en: boolean; fr: boolean; rightsGate: string }>;
}>();
</script>

<template>
    <Head title="CMS Prototype — ASBU Digital Platform" />

    <div class="space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
            <div class="mb-2 inline-flex items-center gap-2 rounded-full bg-asbu-primary/10 px-3 py-1 text-xs font-semibold text-asbu-primary dark:bg-sky-900/40 dark:text-sky-300">
                <ShieldCheck class="h-4 w-4" />
                <span>Phase 2 CMS Architecture Prototype</span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                نظام إدارة المحتوى والحوكمة التحريرية (CMS Prototype)
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                نموذج أولي يوضح آلية عمل لوحة الإدارة في المراحل القادمة: المراجعة متعددة المراحل، التحقق الإلزامي من حقوق النشر قبل العرض العام، إدارة اللغات الثلاث (AR / EN / FR)، ومصفوفة الأدوار الثمانية المحمية بالمصادقة الثنائية (MFA).
            </p>
        </div>

        <!-- Editorial Workflow Stages -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
            <div class="mb-4 flex items-center gap-2 text-base font-bold text-slate-900 dark:text-white">
                <Workflow class="h-5 w-5 text-asbu-primary dark:text-sky-400" />
                <span>سير العمل التحريري (Editorial Approval & Rights Clearance Pipeline)</span>
            </div>
            <div class="grid gap-3 sm:grid-cols-5">
                <div
                    v-for="(stage, idx) in workflowStages"
                    :key="stage.key"
                    class="rounded-xl border border-slate-200 bg-slate-50 p-3.5 dark:border-slate-700 dark:bg-slate-900"
                >
                    <div class="text-xs font-bold text-asbu-secondary dark:text-sky-400">0{{ idx + 1 }} · {{ stage.key }}</div>
                    <div class="mt-1 font-bold text-slate-900 dark:text-white">{{ stage.ar }}</div>
                    <div class="text-xs text-slate-600 dark:text-slate-300">{{ stage.en }} / {{ stage.fr }}</div>
                </div>
            </div>
        </div>

        <!-- Trilingual + Content Rights Matrix -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
            <div class="mb-4 flex items-center gap-2 text-base font-bold text-slate-900 dark:text-white">
                <Lock class="h-5 w-5 text-asbu-gold" />
                <span>مصفوفة اللغات الثلاث وضابط حقوق الهيئات الأعضاء</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-start text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs text-slate-500 dark:border-slate-700">
                            <th class="py-2 text-start">Entity / Content Scope</th>
                            <th class="py-2 text-center">AR</th>
                            <th class="py-2 text-center">EN</th>
                            <th class="py-2 text-center">FR</th>
                            <th class="py-2 text-start">Rights Gate Policy</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="row in contentMatrix" :key="row.entity">
                            <td class="py-3 font-medium text-slate-900 dark:text-white">{{ row.entity }}</td>
                            <td class="py-3 text-center">
                                <CheckCircle2 v-if="row.ar" class="mx-auto h-4 w-4 text-emerald-600" />
                                <span v-else class="text-xs font-semibold text-rose-600">Excluded</span>
                            </td>
                            <td class="py-3 text-center">
                                <CheckCircle2 v-if="row.en" class="mx-auto h-4 w-4 text-emerald-600" />
                                <span v-else class="text-xs font-semibold text-rose-600">Excluded</span>
                            </td>
                            <td class="py-3 text-center">
                                <CheckCircle2 v-if="row.fr" class="mx-auto h-4 w-4 text-emerald-600" />
                                <span v-else class="text-xs font-semibold text-rose-600">Excluded</span>
                            </td>
                            <td class="py-3 text-xs font-semibold text-slate-600 dark:text-slate-300">{{ row.rightsGate }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 8 Roles RBAC Matrix -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
            <h2 class="mb-4 text-base font-bold text-slate-900 dark:text-white">الأدوار والصلاحيات (8 Roles — RBAC Blueprint)</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <div
                    v-for="role in roles"
                    :key="role.slug"
                    class="rounded-xl border border-slate-200 p-4 dark:border-slate-800 dark:bg-slate-900/50"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-asbu-primary dark:text-sky-400">{{ role.labelAr }}</span>
                        <code class="rounded bg-slate-100 px-2 py-0.5 text-xs dark:bg-slate-800">{{ role.slug }}</code>
                    </div>
                    <div class="text-xs font-semibold text-slate-700 dark:text-slate-200">{{ role.labelEn }}</div>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ role.scope }}</p>
                </div>
            </div>
        </div>
    </div>
</template>
