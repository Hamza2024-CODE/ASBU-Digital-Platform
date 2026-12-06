<script setup lang="ts">
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Plus, ShieldCheck, Trash2, Users } from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const { adminDict, pick } = useAdminLocale();
const viewMode = ref<'cards' | 'table'>('table');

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
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="Users"
            accent="navy"
            :title="adminDict.nav.users"
            :subtitle="pick({ ar: 'إدارة حسابات الموظفين والأدوار والصلاحيات التفصيلية وحالة التفعيل والتحقق الثنائي.', en: 'Manage staff accounts, RBAC role assignments, active states, and MFA verification.', fr: 'Gérez les comptes, rôles RBAC, statuts actifs et MFA.' })"
            :stats="[
                { label: pick({ ar: 'المستخدمون', en: 'Users', fr: 'Utilisateurs' }), value: users.length, tone: 'navy' },
                { label: pick({ ar: 'MFA مفعّل', en: 'MFA Active', fr: 'MFA actif' }), value: users.filter((u) => u.mfaEnabled).length, tone: 'emerald' },
            ]"
        />

        <form class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95" @submit.prevent="form.post('/admin/users', { onSuccess: () => form.reset() })">
            <h2 class="mb-4 text-sm font-extrabold text-asbu-primary dark:text-white">{{ adminDict.modules.usersCreateHeading }}</h2>
            <div class="grid gap-3 sm:grid-cols-4">
                <input v-model="form.name" required :placeholder="pick({ ar: 'الاسم الكامل', en: 'Full Name', fr: 'Nom complet' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.email" dir="ltr" type="email" required :placeholder="pick({ ar: 'البريد الإلكتروني', en: 'Email', fr: 'E-mail' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="form.password" dir="ltr" type="password" required minlength="12" :placeholder="pick({ ar: 'كلمة مرور قوية (12+ حرف)', en: 'Strong Password (12+ chars)', fr: 'Mot de passe fort (12+ car.)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <select v-model="form.role_slug" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                    <option v-for="r in roles" :key="r.slug" :value="r.slug">{{ r.name_ar }} · {{ r.name_en }}</option>
                </select>
            </div>
            <button type="submit" class="mt-4 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                <Plus class="h-4 w-4" />
                <span>{{ pick({ ar: 'إنشاء الحساب', en: 'Create User', fr: 'Créer l’utilisateur' }) }}</span>
            </button>
        </form>

        <!-- TABLE VIEW -->
        <div v-if="viewMode === 'table'" class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead>
                        <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white">
                            <th class="px-5 py-3 text-start">{{ pick({ ar: 'المستخدم', en: 'User', fr: 'Utilisateur' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'الدور', en: 'Role', fr: 'Rôle' }) }}</th>
                            <th class="px-4 py-3 text-center">MFA</th>
                            <th class="px-4 py-3 text-center">{{ pick({ ar: 'الحالة', en: 'Active', fr: 'Actif' }) }}</th>
                            <th class="px-5 py-3 text-end">{{ pick({ ar: 'حذف', en: 'Delete', fr: 'Supprimer' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="u in users" :key="u.id" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-3">
                                <div class="font-extrabold text-asbu-primary dark:text-white">{{ u.name }}</div>
                                <div dir="ltr" class="inline-block font-mono text-[11px] text-slate-500">{{ u.email }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <select
                                    :value="u.roles[0] || 'journalist'"
                                    class="rounded-xl border border-amber-200 bg-amber-50/70 px-2.5 py-1 text-xs font-bold text-amber-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100"
                                    @change="(e) => changeUserRole(u.id, (e.target as HTMLSelectElement).value, u.isActive)"
                                >
                                    <option v-for="r in roles" :key="r.slug" :value="r.slug">{{ r.name_ar }} ({{ r.slug }})</option>
                                </select>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-bold" :class="u.mfaEnabled ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600'">
                                    <ShieldCheck v-if="u.mfaEnabled" class="h-3 w-3" />
                                    <span>{{ u.mfaEnabled ? pick({ ar: 'مفعّل', en: 'Enabled', fr: 'Activé' }) : pick({ ar: 'معطّل', en: 'Off', fr: 'Désactivé' }) }}</span>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button
                                    type="button"
                                    class="rounded-xl px-3 py-1 font-extrabold transition"
                                    :class="u.isActive ? 'border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100'"
                                    @click="changeUserRole(u.id, u.roles[0] || 'journalist', !u.isActive)"
                                >
                                    {{ u.isActive ? pick({ ar: 'نشط', en: 'Active', fr: 'Actif' }) : pick({ ar: 'معلّق', en: 'Suspended', fr: 'Suspendu' }) }}
                                </button>
                            </td>
                            <td class="px-5 py-3 text-end">
                                <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="deleteUser(u.id, u.email)">
                                    <Trash2 class="h-3.5 w-3.5" />
                                    <span>{{ adminDict.ui.delete }}</span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- CARDS VIEW -->
        <div v-else class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <div v-for="u in users" :key="`card-${u.id}`" class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                <div>
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-extrabold" :class="u.isActive ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'">
                            {{ u.isActive ? pick({ ar: 'نشط', en: 'Active', fr: 'Actif' }) : pick({ ar: 'معلّق', en: 'Suspended', fr: 'Suspendu' }) }}
                        </span>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold" :class="u.mfaEnabled ? 'bg-sky-100 text-sky-800' : 'bg-slate-100 text-slate-500'">
                            MFA: {{ u.mfaEnabled ? 'ON' : 'OFF' }}
                        </span>
                    </div>
                    <div class="text-sm font-extrabold text-asbu-primary dark:text-white">{{ u.name }}</div>
                    <div dir="ltr" class="mt-0.5 font-mono text-xs text-slate-500">{{ u.email }}</div>
                    <select
                        :value="u.roles[0] || 'journalist'"
                        class="mt-3 w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900"
                        @change="(e) => changeUserRole(u.id, (e.target as HTMLSelectElement).value, u.isActive)"
                    >
                        <option v-for="r in roles" :key="r.slug" :value="r.slug">{{ r.name_ar }} ({{ r.slug }})</option>
                    </select>
                </div>
                <div class="mt-4 flex items-center justify-between gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                    <button type="button" class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-800" @click="changeUserRole(u.id, u.roles[0] || 'journalist', !u.isActive)">
                        {{ u.isActive ? pick({ ar: 'تعليق', en: 'Suspend', fr: 'Suspendre' }) : pick({ ar: 'تفعيل', en: 'Activate', fr: 'Activer' }) }}
                    </button>
                    <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="deleteUser(u.id, u.email)">
                        <Trash2 class="h-3.5 w-3.5" />
                        <span>{{ adminDict.ui.delete }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
