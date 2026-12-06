<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

defineProps<{
    users: Array<{
        id: number;
        name: string;
        email: string;
        isActive: boolean;
        mfaEnabled: boolean;
        lastLoginAt: string | null;
        roles: string[];
    }>;
    roles: Array<{ id: number; slug: string; name_ar: string; name_en: string }>;
}>();

const form = useForm({
    name: '',
    email: '',
    password: '',
    role_slug: 'journalist',
});
</script>

<template>
    <Head title="Users & RBAC — ASBU Admin" />

    <div class="space-y-6">
        <form class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark" @submit.prevent="form.post('/admin/users', { onSuccess: () => form.reset() })">
            <h1 class="mb-4 text-lg font-bold text-slate-900 dark:text-white">Create Staff Account (RBAC)</h1>
            <div class="grid gap-3 sm:grid-cols-4">
                <input v-model="form.name" required placeholder="Full Name" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.email" type="email" required placeholder="Email" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.password" type="password" required minlength="12" placeholder="Strong Password (12+ chars)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <select v-model="form.role_slug" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                    <option v-for="r in roles" :key="r.slug" :value="r.slug">{{ r.name_en }} ({{ r.name_ar }})</option>
                </select>
            </div>
            <button type="submit" class="mt-4 rounded-xl bg-asbu-primary px-5 py-2 text-xs font-bold text-white">Create User</button>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
            <table class="w-full text-start text-xs">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-slate-500 dark:border-slate-800 dark:bg-slate-900">
                        <th class="px-4 py-3 text-start">User</th>
                        <th class="px-4 py-3 text-start">Role</th>
                        <th class="px-4 py-3 text-center">MFA</th>
                        <th class="px-4 py-3 text-center">Active</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    <tr v-for="u in users" :key="u.id">
                        <td class="px-4 py-3">
                            <div class="font-bold text-slate-900 dark:text-white">{{ u.name }}</div>
                            <div class="text-slate-500">{{ u.email }}</div>
                        </td>
                        <td class="px-4 py-3 font-mono">{{ u.roles.join(', ') }}</td>
                        <td class="px-4 py-3 text-center">{{ u.mfaEnabled ? 'Enabled' : 'Off' }}</td>
                        <td class="px-4 py-3 text-center">
                            <button
                                type="button"
                                class="rounded px-2 py-1 font-semibold"
                                :class="u.isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
                                @click="router.patch(`/admin/users/${u.id}`, { role_slug: u.roles[0] || 'journalist', is_active: !u.isActive })"
                            >
                                {{ u.isActive ? 'Active' : 'Suspended' }}
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
