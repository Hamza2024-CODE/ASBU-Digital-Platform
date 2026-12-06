<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    Briefcase,
    CheckCircle2,
    Clock,
    Eye,
    EyeOff,
    KeyRound,
    Lock,
    Mail,
    Save,
    ShieldAlert,
    ShieldCheck,
    User,
    UserCog,
} from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    profile: {
        id: number;
        name: string;
        email: string;
        jobTitleAr: string;
        jobTitleEn: string;
        jobTitleFr: string;
        mfaEnabled: boolean;
        lastLoginAt: string | null;
        passwordChangedAt: string | null;
        roles: Array<{
            slug: string;
            nameAr: string;
            nameEn: string;
            nameFr: string;
            label: string;
        }>;
        permissionsCount: number;
    };
}>();

const { adminDict } = useAdminLocale();

const infoForm = useForm({
    name: props.profile.name,
    email: props.profile.email,
    job_title_ar: props.profile.jobTitleAr,
    job_title_en: props.profile.jobTitleEn,
    job_title_fr: props.profile.jobTitleFr,
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const showCurrentPw = ref(false);
const showNewPw = ref(false);
const showConfirmPw = ref(false);

const userInitials = computed(() => {
    const raw = infoForm.name.trim() || 'A';
    const parts = raw.split(/\s+/).filter(Boolean);
    if (parts.length >= 2) {
        return `${parts[0][0]}${parts[1][0]}`.toUpperCase();
    }
    return raw.slice(0, 2).toUpperCase();
});

const passwordStrengthPercent = computed(() => {
    const val = passwordForm.password;
    if (!val) return 0;
    let score = 0;
    if (val.length >= 10) score += 35;
    else score += Math.min(25, val.length * 2.5);
    if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score += 25;
    if (/\d/.test(val)) score += 20;
    if (/[^A-Za-z0-9]/.test(val)) score += 20;
    return Math.min(100, Math.round(score));
});

function submitInfo(): void {
    infoForm.put('/admin/profile', {
        preserveScroll: true,
    });
}

function submitPassword(): void {
    passwordForm.put('/admin/profile/password', {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
    });
}
</script>

<template>
    <Head :title="adminDict.profile.headTitle" />

    <div class="space-y-6">
        <!-- Luminous Profile Identity Header -->
        <section class="relative overflow-hidden rounded-3xl border border-slate-700/70 bg-gradient-to-br from-[#0A182D] via-[#152E52] to-[#0C2140] p-6 text-white shadow-xl sm:p-8">
            <div aria-hidden="true" class="pointer-events-none absolute -top-16 end-10 h-52 w-52 rounded-full bg-asbu-gold/25 blur-3xl"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-20 start-8 h-52 w-52 rounded-full bg-cyan-500/20 blur-3xl"></div>

            <div class="relative z-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div class="flex items-center gap-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-asbu-gold to-amber-300 text-xl font-extrabold text-asbu-dark shadow-lg ring-4 ring-white/15">
                        {{ userInitials }}
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold sm:text-2xl">{{ adminDict.profile.heading }}</h1>
                        <p class="mt-1 text-xs text-slate-300 sm:text-sm">{{ adminDict.profile.subtitle }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span
                        v-for="role in profile.roles"
                        :key="role.slug"
                        class="rounded-full border border-asbu-gold/40 bg-white/10 px-3 py-1 text-xs font-bold text-amber-200"
                    >
                        {{ role.label }}
                    </span>
                </div>
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-12">
            <!-- Personal Information Form -->
            <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl lg:col-span-7 dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                <div class="mb-5 flex items-start gap-3 border-b border-slate-100 pb-4 dark:border-slate-800">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-blue-500/15 text-blue-600 dark:text-blue-300">
                        <UserCog class="h-5 w-5" />
                    </span>
                    <div>
                        <h2 class="text-base font-extrabold text-asbu-primary dark:text-white">
                            {{ adminDict.profile.personalInfoTitle }}
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                            {{ adminDict.profile.personalInfoDesc }}
                        </p>
                    </div>
                </div>

                <form class="space-y-4" @submit.prevent="submitInfo">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">
                                {{ adminDict.profile.fullName }}
                            </label>
                            <div class="relative">
                                <User class="pointer-events-none absolute top-1/2 start-3.5 h-4 w-4 -translate-y-1/2 text-slate-400" />
                                <input
                                    v-model="infoForm.name"
                                    type="text"
                                    required
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50/80 py-2.5 ps-10 pe-3.5 text-sm text-slate-900 focus:border-asbu-primary focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-900/70 dark:text-white"
                                />
                            </div>
                            <p v-if="infoForm.errors.name" class="mt-1 text-xs font-semibold text-rose-600">{{ infoForm.errors.name }}</p>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">
                                {{ adminDict.profile.email }}
                            </label>
                            <div class="relative">
                                <Mail class="pointer-events-none absolute top-1/2 start-3.5 h-4 w-4 -translate-y-1/2 text-slate-400" />
                                <input
                                    v-model="infoForm.email"
                                    dir="ltr"
                                    type="email"
                                    required
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50/80 py-2.5 ps-10 pe-3.5 text-sm text-slate-900 focus:border-asbu-primary focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-900/70 dark:text-white"
                                />
                            </div>
                            <p v-if="infoForm.errors.email" class="mt-1 text-xs font-semibold text-rose-600">{{ infoForm.errors.email }}</p>
                        </div>
                    </div>

                    <!-- Trilingual Job Titles -->
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">
                                {{ adminDict.profile.jobTitleAr }}
                            </label>
                            <div class="relative">
                                <Briefcase class="pointer-events-none absolute top-1/2 start-3 h-4 w-4 -translate-y-1/2 text-slate-400" />
                                <input
                                    v-model="infoForm.job_title_ar"
                                    dir="rtl"
                                    type="text"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50/80 py-2.5 ps-9 pe-3 text-sm text-slate-900 focus:border-asbu-primary focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-900/70 dark:text-white"
                                />
                            </div>
                            <p v-if="infoForm.errors.job_title_ar" class="mt-1 text-xs font-semibold text-rose-600">{{ infoForm.errors.job_title_ar }}</p>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">
                                {{ adminDict.profile.jobTitleEn }}
                            </label>
                            <input
                                v-model="infoForm.job_title_en"
                                dir="ltr"
                                type="text"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/80 px-3.5 py-2.5 text-sm text-slate-900 focus:border-asbu-primary focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-900/70 dark:text-white"
                            />
                            <p v-if="infoForm.errors.job_title_en" class="mt-1 text-xs font-semibold text-rose-600">{{ infoForm.errors.job_title_en }}</p>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">
                                {{ adminDict.profile.jobTitleFr }}
                            </label>
                            <input
                                v-model="infoForm.job_title_fr"
                                dir="ltr"
                                type="text"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/80 px-3.5 py-2.5 text-sm text-slate-900 focus:border-asbu-primary focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-900/70 dark:text-white"
                            />
                            <p v-if="infoForm.errors.job_title_fr" class="mt-1 text-xs font-semibold text-rose-600">{{ infoForm.errors.job_title_fr }}</p>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            :disabled="infoForm.processing"
                            class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-asbu-primary via-asbu-secondary to-cyan-600 px-5 py-3 text-xs font-extrabold text-white shadow-md shadow-asbu-primary/20 transition hover:-translate-y-0.5 hover:shadow-lg disabled:opacity-60"
                        >
                            <Save class="h-4 w-4" />
                            <span>{{ infoForm.processing ? adminDict.profile.savingInfo : adminDict.profile.saveInfo }}</span>
                        </button>
                    </div>
                </form>

                <!-- Account Security & RBAC Metadata Box -->
                <div class="mt-8 rounded-2xl border border-slate-200/70 bg-slate-50/80 p-5 dark:border-slate-800 dark:bg-slate-900/60">
                    <h3 class="mb-4 text-xs font-extrabold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                        {{ adminDict.profile.accountOverviewTitle }}
                    </h3>
                    <div class="grid gap-4 text-xs sm:grid-cols-2">
                        <div class="rounded-xl bg-white p-3.5 shadow-2xs dark:bg-slate-800/70">
                            <div class="font-semibold text-slate-500 dark:text-slate-400">{{ adminDict.profile.permissionsLabel }}</div>
                            <div dir="ltr" class="mt-1 text-lg font-extrabold text-asbu-primary dark:text-white">
                                {{ profile.permissionsCount }}
                            </div>
                        </div>
                        <div class="rounded-xl bg-white p-3.5 shadow-2xs dark:bg-slate-800/70">
                            <div class="font-semibold text-slate-500 dark:text-slate-400">{{ adminDict.profile.mfaStatusLabel }}</div>
                            <div class="mt-1 flex items-center justify-between gap-2">
                                <span
                                    class="inline-flex items-center gap-1 font-bold"
                                    :class="profile.mfaEnabled ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-300'"
                                >
                                    <CheckCircle2 v-if="profile.mfaEnabled" class="h-4 w-4" />
                                    <ShieldAlert v-else class="h-4 w-4" />
                                    <span>{{ profile.mfaEnabled ? adminDict.profile.mfaEnabledText : adminDict.profile.mfaDisabledText }}</span>
                                </span>
                                <Link href="/admin/security" class="text-[11px] font-bold text-asbu-primary hover:underline dark:text-asbu-gold">
                                    {{ adminDict.profile.manageSecurity }}
                                </Link>
                            </div>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-white px-3.5 py-2.5 shadow-2xs dark:bg-slate-800/70">
                            <span class="inline-flex items-center gap-1.5 font-semibold text-slate-500 dark:text-slate-400">
                                <Clock class="h-3.5 w-3.5 text-asbu-gold" />
                                {{ adminDict.profile.lastLoginLabel }}
                            </span>
                            <span dir="ltr" class="font-mono text-[11px] font-bold text-slate-800 dark:text-slate-200">
                                {{ profile.lastLoginAt || adminDict.profile.neverLabel }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-white px-3.5 py-2.5 shadow-2xs dark:bg-slate-800/70">
                            <span class="inline-flex items-center gap-1.5 font-semibold text-slate-500 dark:text-slate-400">
                                <ShieldCheck class="h-3.5 w-3.5 text-emerald-500" />
                                {{ adminDict.profile.lastPasswordChangeLabel }}
                            </span>
                            <span dir="ltr" class="font-mono text-[11px] font-bold text-slate-800 dark:text-slate-200">
                                {{ profile.passwordChangedAt || adminDict.profile.neverLabel }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Change Password Form Card -->
            <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl lg:col-span-5 dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                <div class="mb-5 flex items-start gap-3 border-b border-slate-100 pb-4 dark:border-slate-800">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-amber-500/15 text-amber-600 dark:text-asbu-gold">
                        <KeyRound class="h-5 w-5" />
                    </span>
                    <div>
                        <h2 class="text-base font-extrabold text-asbu-primary dark:text-white">
                            {{ adminDict.profile.passwordTitle }}
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                            {{ adminDict.profile.passwordDesc }}
                        </p>
                    </div>
                </div>

                <form class="space-y-4" @submit.prevent="submitPassword">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">
                            {{ adminDict.profile.currentPassword }}
                        </label>
                        <div class="relative">
                            <Lock class="pointer-events-none absolute top-1/2 start-3.5 h-4 w-4 -translate-y-1/2 text-slate-400" />
                            <input
                                v-model="passwordForm.current_password"
                                dir="ltr"
                                :type="showCurrentPw ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/80 py-2.5 ps-10 pe-10 text-sm text-slate-900 focus:border-asbu-primary focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-900/70 dark:text-white"
                            />
                            <button
                                type="button"
                                class="absolute top-1/2 end-3 -translate-y-1/2 text-slate-400 hover:text-asbu-primary"
                                @click="showCurrentPw = !showCurrentPw"
                            >
                                <EyeOff v-if="showCurrentPw" class="h-4 w-4" />
                                <Eye v-else class="h-4 w-4" />
                            </button>
                        </div>
                        <p v-if="passwordForm.errors.current_password" class="mt-1 text-xs font-semibold text-rose-600">
                            {{ passwordForm.errors.current_password }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">
                            {{ adminDict.profile.newPassword }}
                        </label>
                        <div class="relative">
                            <KeyRound class="pointer-events-none absolute top-1/2 start-3.5 h-4 w-4 -translate-y-1/2 text-slate-400" />
                            <input
                                v-model="passwordForm.password"
                                dir="ltr"
                                :type="showNewPw ? 'text' : 'password'"
                                required
                                minlength="10"
                                autocomplete="new-password"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/80 py-2.5 ps-10 pe-10 text-sm text-slate-900 focus:border-asbu-primary focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-900/70 dark:text-white"
                            />
                            <button
                                type="button"
                                class="absolute top-1/2 end-3 -translate-y-1/2 text-slate-400 hover:text-asbu-primary"
                                @click="showNewPw = !showNewPw"
                            >
                                <EyeOff v-if="showNewPw" class="h-4 w-4" />
                                <Eye v-else class="h-4 w-4" />
                            </button>
                        </div>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                            <div
                                class="h-full rounded-full transition-all duration-300"
                                :class="
                                    passwordStrengthPercent >= 80
                                        ? 'bg-emerald-500'
                                        : passwordStrengthPercent >= 50
                                          ? 'bg-amber-500'
                                          : 'bg-rose-500'
                                "
                                :style="{ width: `${passwordStrengthPercent}%` }"
                            ></div>
                        </div>
                        <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            {{ adminDict.profile.passwordHint }}
                        </p>
                        <p v-if="passwordForm.errors.password" class="mt-1 text-xs font-semibold text-rose-600">
                            {{ passwordForm.errors.password }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">
                            {{ adminDict.profile.confirmPassword }}
                        </label>
                        <div class="relative">
                            <KeyRound class="pointer-events-none absolute top-1/2 start-3.5 h-4 w-4 -translate-y-1/2 text-slate-400" />
                            <input
                                v-model="passwordForm.password_confirmation"
                                dir="ltr"
                                :type="showConfirmPw ? 'text' : 'password'"
                                required
                                minlength="10"
                                autocomplete="new-password"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/80 py-2.5 ps-10 pe-10 text-sm text-slate-900 focus:border-asbu-primary focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-900/70 dark:text-white"
                            />
                            <button
                                type="button"
                                class="absolute top-1/2 end-3 -translate-y-1/2 text-slate-400 hover:text-asbu-primary"
                                @click="showConfirmPw = !showConfirmPw"
                            >
                                <EyeOff v-if="showConfirmPw" class="h-4 w-4" />
                                <Eye v-else class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            :disabled="passwordForm.processing"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-amber-500 via-asbu-gold to-amber-500 px-5 py-3 text-xs font-extrabold text-asbu-dark shadow-md shadow-amber-500/20 transition hover:-translate-y-0.5 hover:shadow-lg disabled:opacity-60"
                        >
                            <Lock class="h-4 w-4" />
                            <span>{{ passwordForm.processing ? adminDict.profile.savingPassword : adminDict.profile.savePassword }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
