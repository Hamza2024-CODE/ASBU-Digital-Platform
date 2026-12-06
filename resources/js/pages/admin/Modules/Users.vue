<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { Trash2 } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const { adminDict, pick } = useAdminLocale();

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

function changeUserRole(userId: number, roleSlug: string, isActive: boolean): void {
    router.patch(`/admin/users/${userId}`, { role_slug: roleSlug, is_active: isActive });
}

function deleteUser(userId: number, email: string): void {
    if (!confirm(pick({ ar: `حذف المستخدم ${email}؟`, en: `Archive user ${email}?`, fr: `Archiver ${email} ?` }))) return;
    router.delete(`/admin/users/${userId}`);
}
</script>

<template>
    <Head :title="adminDict.modules.usersTitle" />

    <div class="space-y-6">
        <form class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90" @submit.prevent="form.post('/admin/users', { onSuccess: () => form.reset() })">
            <h1 class="mb-4 text-lg font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.usersCreateHeading }}</h1>
            <div class="grid gap-3 sm:grid-cols-4">
                <input v-model="form.name" required :placeholder="pick({ ar: 'الاسم الكامل', en: 'Full Name', fr: 'Nom complet' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.email" dir="ltr" type="email" required :placeholder="pick({ ar: 'البريد الإلكتروني', en: 'Email', fr: 'E-mail' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.password" dir="ltr" type="password" required minlength="12" :placeholder="pick({ ar: 'كلمة مرور قوية (12+ حرف)', en: 'Strong Password (12+ chars)', fr: 'Mot de passe fort (12+ car.)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <select v-model="form.role_slug" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                    <option v-for="r in roles" :key="r.slug" :value="r.slug">{{ r.name_ar }} · {{ r.name_en }}</option>
                </select>
            </div>
            <button type="submit" class="mt-4 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                {{ pick({ ar: 'إنشاء الحساب', en: 'Create User', fr: 'Créer l’utilisateur' }) }}
            </button>
        </form>

        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/90 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 text-slate-500 dark:border-slate-800 dark:bg-slate-900/70">
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'المستخدم', en: 'User', fr: 'Utilisateur' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الدور', en: 'Role', fr: 'Rôle' }) }}</th>
                            <th class="px-4 py-3 text-center">MFA</th>
                            <th class="px-4 py-3 text-center">{{ pick({ ar: 'الحالة', en: 'Active', fr: 'Actif' }) }}</th>
                            <th class="px-4 py-3 text-end">{{ pick({ ar: 'حذف', en: 'Delete', fr: 'Supprimer' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="u in users" :key="u.id">
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900 dark:text-white">{{ u.name }}</div>
                                <div dir="ltr" class="inline-block text-slate-500">{{ u.email }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <select
                                    :value="u.roles[0] || 'journalist'"
                                    class="rounded-xl border border-slate-200 px-2.5 py-1 text-xs font-bold dark:border-slate-700 dark:bg-slate-900"
                                    @change="(e) => changeUserRole(u.id, (e.target as HTMLSelectElement).value, u.isActive)"
                                >
                                    <option v-for="r in roles" :key="r.slug" :value="r.slug">{{ r.name_ar }} ({{ r.slug }})</option>
                                </select>
                            </td>
                            <td class="px-4 py-3 text-center">{{ u.mfaEnabled ? pick({ ar: 'مفعّل', en: 'Enabled', fr: 'Activé' }) : pick({ ar: 'معطّل', en: 'Off', fr: 'Désactivé' }) }}</td>
                            <td class="px-4 py-3 text-center">
                                <button
                                    type="button"
                                    class="rounded-lg px-2.5 py-1 font-bold"
                                    :class="u.isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
                                    @click="changeUserRole(u.id, u.roles[0] || 'journalist', !u.isActive)"
                                >
                                    {{ u.isActive ? pick({ ar: 'نشط', en: 'Active', fr: 'Actif' }) : pick({ ar: 'معلّق', en: 'Suspended', fr: 'Suspendu' }) }}
                                </button>
                            </td>
                            <td class="px-4 py-3 text-end">
                                <button type="button" class="rounded-xl bg-rose-50 p-1.5 text-rose-600 hover:bg-rose-100" @click="deleteUser(u.id, u.email)">
                                    <Trash2 class="h-4 w-4" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
