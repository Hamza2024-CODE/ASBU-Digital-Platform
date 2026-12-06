<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Lock, ShieldCheck, ArrowRight } from '@lucide/vue';

defineProps<{
    isLocalDemo: boolean;
}>();

const form = useForm({
    email: '',
    password: '',
});

function submit(): void {
    form.post('/admin/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Admin Sign In — ASBU Digital Platform" />

    <div class="flex min-h-screen items-center justify-center bg-slate-100 px-4 py-12 dark:bg-asbu-dark">
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-lg dark:border-slate-800 dark:bg-asbu-surface-dark">
            <div class="mb-6 flex items-center gap-3">
                <img src="/images/brand/asbu-emblem.png" alt="ASBU" class="h-12 w-12 rounded-xl bg-white p-1 ring-1 ring-slate-200" />
                <div>
                    <h1 class="text-lg font-bold text-slate-900 dark:text-white">ASBU Center CMS</h1>
                    <p class="text-xs text-slate-600 dark:text-slate-300">Authenticated Administration Portal</p>
                </div>
            </div>

            <div class="mb-5 flex items-center gap-2 rounded-xl bg-asbu-primary/5 p-3 text-xs text-asbu-primary dark:bg-sky-950/50 dark:text-sky-300">
                <ShieldCheck class="h-4 w-4 shrink-0" />
                <span>Protected by Rate Limiting, RBAC Policies, TOTP MFA & Audit Trail.</span>
            </div>

            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        required
                        autocomplete="username"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900"
                    />
                    <p v-if="form.errors.email" class="mt-1 text-xs text-rose-600">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">Password</label>
                    <input
                        v-model="form.password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900"
                    />
                    <p v-if="form.errors.password" class="mt-1 text-xs text-rose-600">{{ form.errors.password }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-asbu-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-asbu-secondary disabled:opacity-60"
                >
                    <Lock class="h-4 w-4" />
                    <span>Sign In to CMS</span>
                </button>
            </form>

            <div
                v-if="isLocalDemo"
                class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-900 dark:border-amber-800/40 dark:bg-amber-950/40 dark:text-amber-200"
            >
                <div class="font-bold">Local Environment Mode</div>
                <p class="mt-1 text-[11px]">
                    Set <code class="font-mono">ASBU_DEV_SEED_PASSWORD</code> in <code class="font-mono">.env</code> before running <code class="font-mono">php artisan db:seed</code>.
                </p>
            </div>

            <div class="mt-6 border-t border-slate-100 pt-4 text-center dark:border-slate-800">
                <Link href="/ar" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-asbu-primary">
                    <span>Return to Public Portal</span>
                    <ArrowRight class="h-3.5 w-3.5" />
                </Link>
            </div>
        </div>
    </div>
</template>
