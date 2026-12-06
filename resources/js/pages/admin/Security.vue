<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ShieldCheck, KeyRound, LogOut } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const { adminDict, pick } = useAdminLocale();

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

const enableForm = useForm({ code: '' });
const disableForm = useForm({ password: '' });
const sessionsForm = useForm({ password: '' });
</script>

<template>
    <Head :title="adminDict.modules.securityTitle" />

    <div class="space-y-6">
        <div
            v-if="recoveryCodesFlash"
            class="rounded-3xl border border-amber-300 bg-amber-50 p-5 dark:border-amber-700 dark:bg-amber-950/50"
        >
            <h2 class="font-bold text-amber-900 dark:text-amber-200">{{ adminDict.modules.securityRecoveryHeading }}</h2>
            <div class="mt-3 grid grid-cols-2 gap-2 font-mono text-xs sm:grid-cols-4">
                <div v-for="rc in recoveryCodesFlash" :key="rc" class="rounded bg-white px-2.5 py-1.5 text-center text-slate-900">
                    {{ rc }}
                </div>
            </div>
        </div>

        <!-- TOTP MFA Configuration -->
        <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
            <div class="mb-4 flex items-center gap-2 text-base font-extrabold text-slate-900 dark:text-white">
                <KeyRound class="h-5 w-5 text-asbu-primary dark:text-sky-400" />
                <span>{{ pick({ ar: 'المصادقة الثنائية (TOTP MFA)', en: 'Two-Factor Authentication (TOTP MFA)', fr: 'Authentification à deux facteurs (TOTP MFA)' }) }}</span>
            </div>

            <div v-if="!mfaEnabled" class="space-y-4">
                <p class="text-sm text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'أضف المفتاح السري التالي إلى تطبيق المصادقة (Google Authenticator / 1Password / Authy) ثم أدخل الرمز السداسي لتفعيل الحماية:', en: 'Add the secret key below to your authenticator app (Google Authenticator / 1Password / Authy), then enter the 6-digit code:', fr: 'Ajoutez la clé secrète ci-dessous à votre application d’authentification, puis saisissez le code à 6 chiffres :' }) }}
                </p>
                <div dir="ltr" class="rounded-2xl bg-slate-100 p-4 font-mono text-xs dark:bg-slate-900">
                    <div><span class="font-bold">Secret:</span> {{ pendingSecret }}</div>
                    <div class="mt-2 break-all text-slate-500"><span class="font-bold">URI:</span> {{ provisioningUri }}</div>
                </div>
                <form class="flex flex-wrap items-end gap-3" @submit.prevent="enableForm.post('/admin/security/mfa/enable')">
                    <div>
                        <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'رمز التحقق السداسي (TOTP)', en: '6-Digit TOTP Code', fr: 'Code TOTP à 6 chiffres' }) }}</label>
                        <input
                            v-model="enableForm.code"
                            dir="ltr"
                            type="text"
                            maxlength="6"
                            required
                            class="rounded-2xl border border-slate-300 px-3.5 py-2 font-mono text-sm dark:border-slate-700 dark:bg-slate-900"
                        />
                        <p v-if="enableForm.errors.code" class="mt-1 text-xs text-rose-600">{{ enableForm.errors.code }}</p>
                    </div>
                    <button type="submit" class="rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-4 py-2 text-sm font-bold text-white">
                        {{ pick({ ar: 'تفعيل MFA', en: 'Enable MFA', fr: 'Activer MFA' }) }}
                    </button>
                </form>
            </div>

            <div v-else class="space-y-4">
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                    <ShieldCheck class="h-4 w-4" />
                    <span>{{ adminDict.profile.mfaEnabledText }}</span>
                </div>
                <form class="flex flex-wrap items-end gap-3" @submit.prevent="disableForm.post('/admin/security/mfa/disable')">
                    <div>
                        <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'تأكيد كلمة المرور لتعطيل MFA', en: 'Confirm Password to Disable MFA', fr: 'Confirmer le mot de passe' }) }}</label>
                        <input
                            v-model="disableForm.password"
                            dir="ltr"
                            type="password"
                            required
                            class="rounded-2xl border border-slate-300 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-900"
                        />
                        <p v-if="disableForm.errors.password" class="mt-1 text-xs text-rose-600">{{ disableForm.errors.password }}</p>
                    </div>
                    <button type="submit" class="rounded-2xl bg-rose-600 px-4 py-2 text-sm font-bold text-white">
                        {{ pick({ ar: 'تعطيل MFA', en: 'Disable MFA', fr: 'Désactiver MFA' }) }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Revoke Other Sessions -->
        <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
            <div class="mb-3 flex items-center gap-2 text-base font-extrabold text-slate-900 dark:text-white">
                <LogOut class="h-5 w-5 text-asbu-primary dark:text-sky-400" />
                <span>{{ pick({ ar: 'إنهاء الجلسات الأخرى على الأجهزة', en: 'Revoke Other Device Sessions', fr: 'Révoquer les autres sessions' }) }}</span>
            </div>
            <form class="flex flex-wrap items-end gap-3" @submit.prevent="sessionsForm.post('/admin/security/sessions/revoke')">
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ adminDict.profile.currentPassword }}</label>
                    <input
                        v-model="sessionsForm.password"
                        dir="ltr"
                        type="password"
                        required
                        class="rounded-2xl border border-slate-300 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-900"
                    />
                    <p v-if="sessionsForm.errors.password" class="mt-1 text-xs text-rose-600">{{ sessionsForm.errors.password }}</p>
                </div>
                <button type="submit" class="rounded-2xl bg-slate-800 px-4 py-2 text-sm font-bold text-white dark:bg-slate-700">
                    {{ pick({ ar: 'تسجيل الخروج من بقية الأجهزة', en: 'Sign Out Other Devices', fr: 'Déconnecter les autres appareils' }) }}
                </button>
            </form>
        </div>

        <!-- Recent Login Attempts -->
        <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
            <h2 class="mb-4 text-base font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.securityLoginsHeading }}</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 dark:border-slate-700">
                            <th class="py-2 text-start">{{ pick({ ar: 'التوقيت', en: 'Time', fr: 'Heure' }) }}</th>
                            <th class="py-2 text-start">IP</th>
                            <th class="py-2 text-start">{{ pick({ ar: 'الحالة', en: 'Status', fr: 'Statut' }) }}</th>
                            <th class="py-2 text-start">{{ pick({ ar: 'السبب', en: 'Reason', fr: 'Motif' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="att in recentLoginAttempts" :key="att.id">
                            <td dir="ltr" class="py-2.5">{{ att.attemptedAt }}</td>
                            <td dir="ltr" class="py-2.5 font-mono">{{ att.ipAddress }}</td>
                            <td class="py-2.5">
                                <span :class="att.succeeded ? 'font-semibold text-emerald-600' : 'font-semibold text-rose-600'">
                                    {{ att.succeeded ? adminDict.dashboard.statusOk : adminDict.dashboard.statusDenied }}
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
