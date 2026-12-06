<script setup lang="ts">
import { computed } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { ShieldCheck, KeyRound, LogOut, CheckCircle2 } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

defineProps<{
    mfaEnabled: boolean;
    pendingSecret: string | null;
    provisioningUri: string | null;
    recoveryCodesFlash: string[] | null;
    recentLoginAttempts: Array<{
        id: number;
        ipAddress: string | null;
        succeeded: boolean;
        failureReason: string | null;
        attemptedAt: string | null;
    }>;
}>();

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);

const enableForm = useForm({ code: '' });
const disableForm = useForm({ password: '' });
const sessionsForm = useForm({ password: '' });
</script>

<template>
    <Head title="Security & MFA — ASBU Admin" />

    <div class="space-y-6">
        <div
            v-if="flashSuccess"
            class="flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-200"
        >
            <CheckCircle2 class="h-5 w-5" />
            <span>{{ flashSuccess }}</span>
        </div>

        <div
            v-if="recoveryCodesFlash"
            class="rounded-2xl border border-amber-300 bg-amber-50 p-5 dark:border-amber-700 dark:bg-amber-950/50"
        >
            <h2 class="font-bold text-amber-900 dark:text-amber-200">Save Your Single-Use Recovery Codes</h2>
            <div class="mt-3 grid grid-cols-2 gap-2 font-mono text-xs sm:grid-cols-4">
                <div v-for="rc in recoveryCodesFlash" :key="rc" class="rounded bg-white px-2.5 py-1.5 text-center text-slate-900">
                    {{ rc }}
                </div>
            </div>
        </div>

        <!-- TOTP MFA Configuration -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
            <div class="mb-4 flex items-center gap-2 text-base font-bold text-slate-900 dark:text-white">
                <KeyRound class="h-5 w-5 text-asbu-primary dark:text-sky-400" />
                <span>المصادقة الثنائية (TOTP MFA)</span>
            </div>

            <div v-if="!mfaEnabled" class="space-y-4">
                <p class="text-sm text-slate-600 dark:text-slate-300">
                    أضف المفتاح السري التالي إلى تطبيق المصادقة (Google Authenticator / 1Password / Authy) ثم أدخل الرمز السداسي لتفعيل الحماية:
                </p>
                <div class="rounded-xl bg-slate-100 p-4 font-mono text-xs dark:bg-slate-900">
                    <div><span class="font-bold">Secret:</span> {{ pendingSecret }}</div>
                    <div class="mt-2 break-all text-slate-500"><span class="font-bold">URI:</span> {{ provisioningUri }}</div>
                </div>
                <form class="flex flex-wrap items-end gap-3" @submit.prevent="enableForm.post('/admin/security/mfa/enable')">
                    <div>
                        <label class="mb-1 block text-xs font-semibold">6-Digit TOTP Code</label>
                        <input
                            v-model="enableForm.code"
                            type="text"
                            maxlength="6"
                            required
                            class="rounded-xl border border-slate-300 px-3.5 py-2 font-mono text-sm dark:border-slate-700 dark:bg-slate-900"
                        />
                        <p v-if="enableForm.errors.code" class="mt-1 text-xs text-rose-600">{{ enableForm.errors.code }}</p>
                    </div>
                    <button type="submit" class="rounded-xl bg-asbu-primary px-4 py-2 text-sm font-bold text-white">
                        Enable MFA
                    </button>
                </form>
            </div>

            <div v-else class="space-y-4">
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                    <ShieldCheck class="h-4 w-4" />
                    <span>MFA Active on Account</span>
                </div>
                <form class="flex flex-wrap items-end gap-3" @submit.prevent="disableForm.post('/admin/security/mfa/disable')">
                    <div>
                        <label class="mb-1 block text-xs font-semibold">Confirm Password to Disable MFA</label>
                        <input
                            v-model="disableForm.password"
                            type="password"
                            required
                            class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-900"
                        />
                        <p v-if="disableForm.errors.password" class="mt-1 text-xs text-rose-600">{{ disableForm.errors.password }}</p>
                    </div>
                    <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-bold text-white">
                        Disable MFA
                    </button>
                </form>
            </div>
        </div>

        <!-- Revoke Other Sessions -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
            <div class="mb-3 flex items-center gap-2 text-base font-bold text-slate-900 dark:text-white">
                <LogOut class="h-5 w-5 text-asbu-primary dark:text-sky-400" />
                <span>إنهاء الجلسات الأخرى (Session Revocation)</span>
            </div>
            <form class="flex flex-wrap items-end gap-3" @submit.prevent="sessionsForm.post('/admin/security/sessions/revoke')">
                <div>
                    <label class="mb-1 block text-xs font-semibold">Current Password</label>
                    <input
                        v-model="sessionsForm.password"
                        type="password"
                        required
                        class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-900"
                    />
                    <p v-if="sessionsForm.errors.password" class="mt-1 text-xs text-rose-600">{{ sessionsForm.errors.password }}</p>
                </div>
                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-bold text-white dark:bg-slate-700">
                    Sign Out Other Devices
                </button>
            </form>
        </div>

        <!-- Recent Login Attempts -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
            <h2 class="mb-4 text-base font-bold text-slate-900 dark:text-white">آخر محاولات الدخول (Recent Login Activity)</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 dark:border-slate-700">
                            <th class="py-2 text-start">Time</th>
                            <th class="py-2 text-start">IP Address</th>
                            <th class="py-2 text-start">Status</th>
                            <th class="py-2 text-start">Reason</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="att in recentLoginAttempts" :key="att.id">
                            <td class="py-2.5">{{ att.attemptedAt }}</td>
                            <td class="py-2.5 font-mono">{{ att.ipAddress }}</td>
                            <td class="py-2.5">
                                <span :class="att.succeeded ? 'text-emerald-600 font-semibold' : 'text-rose-600 font-semibold'">
                                    {{ att.succeeded ? 'Succeeded' : 'Failed' }}
                                </span>
                            </td>
                            <td class="py-2.5 text-slate-500">{{ att.failureReason || '—' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
