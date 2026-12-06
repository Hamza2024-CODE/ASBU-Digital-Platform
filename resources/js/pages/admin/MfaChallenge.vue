<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { KeyRound } from '@lucide/vue';

const form = useForm({
    code: '',
});

function submit(): void {
    form.post('/admin/mfa/challenge');
}
</script>

<template>
    <Head title="MFA Verification — ASBU Center CMS" />

    <div class="flex min-h-screen items-center justify-center bg-slate-100 px-4 dark:bg-asbu-dark">
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-lg dark:border-slate-800 dark:bg-asbu-surface-dark">
            <div class="mb-5 flex items-center gap-3">
                <div class="rounded-xl bg-asbu-primary/10 p-3 text-asbu-primary dark:bg-sky-900/40 dark:text-sky-300">
                    <KeyRound class="h-6 w-6" />
                </div>
                <div>
                    <h1 class="text-lg font-bold text-slate-900 dark:text-white">Multi-Factor Authentication</h1>
                    <p class="text-xs text-slate-600 dark:text-slate-300">Enter your 6-digit authenticator code or recovery code.</p>
                </div>
            </div>

            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">Verification Code</label>
                    <input
                        v-model="form.code"
                        type="text"
                        required
                        autofocus
                        placeholder="123456 or ABCD-EFGH"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-center font-mono text-base tracking-widest focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900"
                    />
                    <p v-if="form.errors.code" class="mt-1 text-xs text-rose-600">{{ form.errors.code }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full rounded-xl bg-asbu-primary px-4 py-2.5 text-sm font-bold text-white hover:bg-asbu-secondary"
                >
                    Verify & Continue
                </button>
            </form>

            <div class="mt-5 text-center">
                <Link href="/admin/logout" method="post" as="button" class="text-xs font-semibold text-slate-500 hover:text-rose-600">
                    Sign out
                </Link>
            </div>
        </div>
    </div>
</template>
