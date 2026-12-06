<script setup lang="ts">
import { ref, watchEffect } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Check, Copy, KeyRound, Lock, LogOut, Maximize2, Minimize2, QrCode, ShieldCheck } from '@lucide/vue';
import QRCode from 'qrcode';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const { adminDict, pick } = useAdminLocale();

const props = defineProps<{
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

const qrDataUrl = ref<string | null>(null);
const qrZoomed = ref(false);
const copiedSecret = ref(false);

watchEffect(async () => {
    const uri = props.provisioningUri;
    if (!uri || props.mfaEnabled) {
        qrDataUrl.value = null;
        return;
    }
    try {
        qrDataUrl.value = await QRCode.toDataURL(uri, {
            width: 384,
            margin: 2,
            errorCorrectionLevel: 'M',
            color: {
                dark: '#0B182E',
                light: '#FFFFFF',
            },
        });
    } catch {
        qrDataUrl.value = null;
    }
});

async function copySecret(): Promise<void> {
    if (!props.pendingSecret || typeof navigator === 'undefined' || !navigator.clipboard) return;
    try {
        await navigator.clipboard.writeText(props.pendingSecret);
        copiedSecret.value = true;
        window.setTimeout(() => {
            copiedSecret.value = false;
        }, 2200);
    } catch {
        copiedSecret.value = false;
    }
}

const enableForm = useForm({ code: '' });
const disableForm = useForm({ password: '' });
const sessionsForm = useForm({ password: '' });
</script>

<template>
    <Head :title="adminDict.modules.securityTitle" />

    <div class="space-y-6">
        <AdminPageHeader
            :icon="Lock"
            accent="rose"
            :title="adminDict.nav.security"
            :subtitle="pick({ ar: 'إدارة المصادقة الثنائية TOTP عبر رمز QR أو المفتاح اليدوي ومراقبة الجلسات النشطة.', en: 'Configure TOTP two-factor authentication via QR or secret key and audit login activity.', fr: 'Configurez l’authentification TOTP MFA et contrôlez les sessions actives.' })"
            :stats="[
                { label: 'MFA', value: mfaEnabled ? pick({ ar: 'مفعّل', en: 'Enabled', fr: 'Activé' }) : pick({ ar: 'معطّل', en: 'Disabled', fr: 'Désactivé' }), tone: mfaEnabled ? 'emerald' : 'amber' },
                { label: pick({ ar: 'محاولات الدخول', en: 'Attempts', fr: 'Tentatives' }), value: recentLoginAttempts.length, tone: 'navy' },
            ]"
        />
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

            <div v-if="!mfaEnabled" class="space-y-6">
                <p class="text-sm text-slate-600 dark:text-slate-300">
                    {{
                        pick({
                            ar: 'اختر إحدى الطريقتين التاليتين لربط حسابك بتطبيق المصادقة (Google Authenticator / Microsoft Authenticator / Authy / 1Password)، ثم أدخل الرمز السداسي لتفعيل الحماية:',
                            en: 'Choose either method below to link your authenticator app (Google Authenticator / 1Password / Authy), then enter the 6-digit verification code:',
                            fr: 'Choisissez l’une des deux méthodes ci-dessous pour lier votre application d’authentification, puis saisissez le code à 6 chiffres :',
                        })
                    }}
                </p>

                <!-- Two Setup Methods Grid: Method 1 (Large QR Code) + Method 2 (Manual Secret Key) -->
                <div class="grid gap-6 lg:grid-cols-12">
                    <!-- Method 1: Large High-Contrast Offline QR Code -->
                    <div class="flex flex-col items-center justify-between rounded-3xl border border-blue-200/80 bg-gradient-to-br from-blue-50/80 via-white to-cyan-50/70 p-6 text-center shadow-xs lg:col-span-5 dark:border-sky-900/60 dark:from-slate-900/90 dark:via-slate-900 dark:to-sky-950/50">
                        <div class="mb-4 flex w-full items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-600/12 px-3 py-1 text-xs font-extrabold text-blue-700 dark:bg-sky-500/20 dark:text-sky-300">
                                <QrCode class="h-4 w-4" />
                                {{ pick({ ar: 'الطريقة 1: مسح رمز QR Code', en: 'Method 1: Scan QR Code', fr: 'Méthode 1 : Scanner le QR Code' }) }}
                            </span>

                            <button
                                v-if="qrDataUrl"
                                type="button"
                                class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-bold text-slate-700 shadow-2xs transition hover:border-asbu-gold dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                                @click="qrZoomed = !qrZoomed"
                            >
                                <Minimize2 v-if="qrZoomed" class="h-3.5 w-3.5" />
                                <Maximize2 v-else class="h-3.5 w-3.5" />
                                <span>{{ qrZoomed ? pick({ ar: 'تصغير', en: 'Normal', fr: 'Réduire' }) : pick({ ar: 'تكبير إضافي', en: 'Enlarge', fr: 'Agrandir' }) }}</span>
                            </button>
                        </div>

                        <div
                            v-if="qrDataUrl"
                            class="flex items-center justify-center rounded-3xl border-4 border-asbu-gold/60 bg-white p-4 shadow-xl transition-all duration-300"
                        >
                            <img
                                :src="qrDataUrl"
                                :alt="pick({ ar: 'رمز QR للمصادقة الثنائية TOTP MFA', en: 'TOTP MFA QR Code', fr: 'QR Code TOTP MFA' })"
                                class="rounded-xl transition-all duration-300"
                                :class="qrZoomed ? 'h-72 w-72 sm:h-88 sm:w-88' : 'h-60 w-60 sm:h-68 sm:w-68'"
                            />
                        </div>
                        <div
                            v-else
                            class="flex h-60 w-60 items-center justify-center rounded-3xl border border-dashed border-slate-300 bg-white text-xs text-slate-500"
                        >
                            QR Code
                        </div>

                        <p class="mt-4 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                            {{ pick({ ar: 'وجّه كاميرا تطبيق المصادقة نحو هذا الرمز لإضافة الحساب مباشرة.', en: 'Point your authenticator app camera at this code to link immediately.', fr: 'Scannez ce code avec votre application d’authentification.' }) }}
                        </p>
                    </div>

                    <!-- Method 2: Manual Secret Key + OTPAuth URI + 6-Digit Activation -->
                    <div class="flex flex-col justify-between gap-5 rounded-3xl border border-slate-200/80 bg-slate-50/70 p-6 lg:col-span-7 dark:border-slate-800 dark:bg-slate-900/60">
                        <div class="space-y-4">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-500/15 px-3 py-1 text-xs font-extrabold text-amber-800 dark:bg-asbu-gold/20 dark:text-asbu-gold">
                                <KeyRound class="h-4 w-4" />
                                {{ pick({ ar: 'الطريقة 2: الإدخال اليدوي للمفتاح السري', en: 'Method 2: Manual Secret Entry', fr: 'Méthode 2 : Saisie manuelle de la clé' }) }}
                            </span>

                            <div class="space-y-3 rounded-2xl border border-slate-200/80 bg-white p-4 dark:border-slate-800 dark:bg-slate-950/70">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-slate-500 dark:text-slate-400">
                                        {{ pick({ ar: 'المفتاح السري (Secret Key):', en: 'Secret Key:', fr: 'Clé secrète :' }) }}
                                    </span>
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-[11px] font-bold text-asbu-primary transition hover:border-asbu-gold hover:bg-asbu-gold/15 dark:border-slate-700 dark:bg-slate-800 dark:text-asbu-gold"
                                        @click="copySecret"
                                    >
                                        <Check v-if="copiedSecret" class="h-3.5 w-3.5 text-emerald-500" />
                                        <Copy v-else class="h-3.5 w-3.5" />
                                        <span>{{ copiedSecret ? pick({ ar: 'تم النسخ', en: 'Copied!', fr: 'Copié !' }) : pick({ ar: 'نسخ المفتاح', en: 'Copy Secret', fr: 'Copier la clé' }) }}</span>
                                    </button>
                                </div>

                                <div
                                    dir="ltr"
                                    class="break-all rounded-xl bg-slate-100 px-3.5 py-2.5 font-mono text-sm font-extrabold tracking-wider text-asbu-primary dark:bg-slate-900 dark:text-amber-200"
                                >
                                    {{ pendingSecret }}
                                </div>

                                <div dir="ltr" class="break-all rounded-xl bg-slate-50 p-3 font-mono text-[11px] text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                                    <span class="font-bold text-slate-700 dark:text-slate-300">URI:</span> {{ provisioningUri }}
                                </div>
                            </div>
                        </div>

                        <!-- Verification Step -->
                        <form
                            class="rounded-2xl border border-emerald-200/70 bg-white p-4 shadow-2xs dark:border-emerald-900/50 dark:bg-slate-950/70"
                            @submit.prevent="enableForm.post('/admin/security/mfa/enable')"
                        >
                            <label class="mb-2 block text-xs font-extrabold text-slate-700 dark:text-slate-200">
                                {{ pick({ ar: 'الخطوة الأخيرة: أدخل رمز التحقق السداسي من التطبيق', en: 'Final Step: Enter 6-Digit TOTP Code from App', fr: 'Étape finale : Saisissez le code à 6 chiffres' }) }}
                            </label>
                            <div class="flex flex-wrap items-center gap-3">
                                <input
                                    v-model="enableForm.code"
                                    dir="ltr"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="one-time-code"
                                    maxlength="6"
                                    required
                                    placeholder="000000"
                                    class="w-44 rounded-2xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-center font-mono text-lg font-extrabold tracking-[0.3em] text-asbu-primary focus:border-asbu-primary focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white"
                                />
                                <button
                                    type="submit"
                                    :disabled="enableForm.processing"
                                    class="rounded-2xl bg-gradient-to-r from-asbu-primary via-asbu-secondary to-cyan-600 px-6 py-3 text-xs font-extrabold text-white shadow-md transition hover:-translate-y-0.5 disabled:opacity-60"
                                >
                                    {{ pick({ ar: 'تفعيل MFA', en: 'Enable MFA', fr: 'Activer MFA' }) }}
                                </button>
                            </div>
                            <p v-if="enableForm.errors.code" class="mt-2 text-xs font-semibold text-rose-600">{{ enableForm.errors.code }}</p>
                        </form>
                    </div>
                </div>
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
