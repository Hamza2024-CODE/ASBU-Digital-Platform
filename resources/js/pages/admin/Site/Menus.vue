<script setup lang="ts">
import { computed, reactive, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowDown, ArrowUp, ListTree, Plus, Save, Trash2 } from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    menus: Array<{
        id: number;
        location: string;
        name: string;
        items: Array<{
            id: number;
            routeKey: string;
            urlPath: string;
            sortOrder: number;
            isActive: boolean;
            labelAr: string;
            labelEn: string;
            labelFr: string;
        }>;
    }>;
    pages: Array<{ id: number; code: string; titleAr: string; slugAr: string }>;
}>();

const { adminDict, pick } = useAdminLocale();
const activeMenuId = ref(props.menus[0]?.id ?? 1);
const viewMode = ref<'cards' | 'table'>('table');

const activeMenu = computed(() => props.menus.find((m) => m.id === activeMenuId.value) ?? props.menus[0]);

const newForm = useForm({
    menu_id: activeMenuId.value,
    url_path: '',
    label_ar: '',
    label_en: '',
    label_fr: '',
    is_active: true,
});

const editableItems = reactive<Record<number, { label_ar: string; label_en: string; label_fr: string; url_path: string; is_active: boolean; sort_order: number }>>({});

for (const m of props.menus) {
    for (const item of m.items) {
        editableItems[item.id] = {
            label_ar: item.labelAr,
            label_en: item.labelEn,
            label_fr: item.labelFr,
            url_path: item.urlPath,
            is_active: item.isActive,
            sort_order: item.sortOrder,
        };
    }
}

function submitNewItem(): void {
    newForm.menu_id = activeMenu.value?.id ?? activeMenuId.value;
    newForm.post('/admin/menus/items', {
        onSuccess: () => {
            newForm.reset('url_path', 'label_ar', 'label_en', 'label_fr');
        },
    });
}

function saveItem(id: number): void {
    router.put(`/admin/menus/items/${id}`, editableItems[id]);
}

function moveItem(index: number, delta: -1 | 1): void {
    if (!activeMenu.value) return;
    const list = [...activeMenu.value.items];
    const target = index + delta;
    if (target < 0 || target >= list.length) return;
    const [item] = list.splice(index, 1);
    list.splice(target, 0, item);
    router.post('/admin/menus/reorder', { ordered_ids: list.map((i) => i.id) });
}

function attachPageSlug(slug: string): void {
    newForm.url_path = `p/${slug}`;
}
</script>

<template>
    <Head :title="adminDict.nav.menus" />

    <div class="space-y-6">
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="ListTree"
            accent="teal"
            :title="adminDict.nav.menus"
            :subtitle="pick({ ar: 'إدارة قوائم الرأس والتذييل وترتيب الروابط وربطها بالصفحات المؤسسية.', en: 'Add, rename, reorder, enable/disable, and delete header and footer navigation links.', fr: 'Gérez les menus d’en-tête et de pied de page en 3 langues.' })"
            :stats="[
                { label: pick({ ar: 'القوائم', en: 'Menus', fr: 'Menus' }), value: menus.length, tone: 'navy' },
                { label: pick({ ar: 'الروابط النشطة', en: 'Active Links', fr: 'Liens' }), value: activeMenu?.items.length ?? 0, tone: 'sky' },
            ]"
        />

        <!-- Menu Location Tabs -->
        <div class="flex flex-wrap gap-2">
            <button
                v-for="m in menus"
                :key="m.id"
                type="button"
                class="rounded-2xl border px-4 py-2 text-xs font-extrabold transition"
                :class="
                    activeMenu?.id === m.id
                        ? 'border-asbu-primary bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white shadow-sm'
                        : 'border-slate-200 bg-white text-slate-700 hover:border-asbu-gold dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200'
                "
                @click="activeMenuId = m.id"
            >
                {{ m.name }} ({{ m.items.length }})
            </button>
        </div>

        <!-- Add Link Form Card -->
        <form class="rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95" @submit.prevent="submitNewItem">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-sm font-extrabold text-asbu-primary dark:text-white">
                    {{ pick({ ar: 'إضافة رابط جديد للقائمة المحددة', en: 'Add Navigation Link', fr: 'Ajouter un lien' }) }}
                </h2>
                <select
                    class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900"
                    @change="(e) => attachPageSlug((e.target as HTMLSelectElement).value)"
                >
                    <option value="">{{ pick({ ar: '-- ربط سريع بصفحة --', en: '-- Quick link CMS Page --', fr: '-- Lier une page --' }) }}</option>
                    <option v-for="p in pages" :key="p.id" :value="p.slugAr">{{ p.titleAr }} (/p/{{ p.slugAr }})</option>
                </select>
            </div>

            <div class="grid gap-3 sm:grid-cols-4">
                <input v-model="newForm.label_ar" required :placeholder="pick({ ar: 'التسمية (عربي)', en: 'Label (AR)', fr: 'Libellé (AR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="newForm.label_en" dir="ltr" required :placeholder="pick({ ar: 'التسمية (إنجليزي)', en: 'Label (EN)', fr: 'Libellé (EN)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="newForm.label_fr" dir="ltr" required :placeholder="pick({ ar: 'التسمية (فرنسي)', en: 'Label (FR)', fr: 'Libellé (FR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="newForm.url_path" dir="ltr" :placeholder="pick({ ar: 'المسار (مثل about أو https://...)', en: 'Path (e.g. about or https://...)', fr: 'Chemin (ex. about)' })" class="rounded-2xl border border-slate-300 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
            </div>

            <button type="submit" :disabled="newForm.processing" class="mt-3 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2 text-xs font-bold text-white shadow-sm">
                <Plus class="h-4 w-4" />
                <span>{{ pick({ ar: 'إضافة للقائمة', en: 'Add Item', fr: 'Ajouter' }) }}</span>
            </button>
        </form>

        <!-- TABLE VIEW -->
        <div v-if="activeMenu && viewMode === 'table'" class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead>
                        <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white">
                            <th class="px-4 py-3 text-center">{{ pick({ ar: 'الترتيب', en: 'Order', fr: 'Ordre' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'العنوان (عربي)', en: 'Label AR', fr: 'Libellé AR' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'العنوان (إنجليزي)', en: 'Label EN', fr: 'Libellé EN' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'العنوان (فرنسي)', en: 'Label FR', fr: 'Libellé FR' }) }}</th>
                            <th class="px-4 py-3 text-start">{{ pick({ ar: 'المسار', en: 'Path', fr: 'Chemin' }) }}</th>
                            <th class="px-4 py-3 text-center">{{ pick({ ar: 'مفعل', en: 'Active', fr: 'Actif' }) }}</th>
                            <th class="px-4 py-3 text-end">{{ pick({ ar: 'تعديل / حذف', en: 'Edit / Delete', fr: 'Actions' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="(item, idx) in activeMenu.items" :key="`tbl-${item.id}`" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                            <td class="px-4 py-3 text-center">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" class="rounded-lg bg-slate-100 p-1 text-slate-600 hover:text-asbu-primary dark:bg-slate-800" @click="moveItem(idx, -1)">
                                        <ArrowUp class="h-3.5 w-3.5" />
                                    </button>
                                    <button type="button" class="rounded-lg bg-slate-100 p-1 text-slate-600 hover:text-asbu-primary dark:bg-slate-800" @click="moveItem(idx, 1)">
                                        <ArrowDown class="h-3.5 w-3.5" />
                                    </button>
                                </div>
                            </td>
                            <td class="px-3 py-2.5"><input v-model="editableItems[item.id].label_ar" dir="rtl" class="w-full min-w-[120px] rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-3 py-2.5"><input v-model="editableItems[item.id].label_en" dir="ltr" class="w-full min-w-[120px] rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-3 py-2.5"><input v-model="editableItems[item.id].label_fr" dir="ltr" class="w-full min-w-[120px] rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-3 py-2.5"><input v-model="editableItems[item.id].url_path" dir="ltr" class="w-full min-w-[130px] rounded-xl border border-slate-200 px-2.5 py-1.5 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" /></td>
                            <td class="px-3 py-2.5 text-center">
                                <input v-model="editableItems[item.id].is_active" type="checkbox" class="h-4 w-4 rounded" />
                            </td>
                            <td class="px-4 py-2.5 text-end">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3 py-1.5 font-bold text-white hover:bg-emerald-700" @click="saveItem(item.id)">
                                        <Save class="h-3.5 w-3.5" />
                                        <span>{{ adminDict.ui.save }}</span>
                                    </button>
                                    <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="router.delete(`/admin/menus/items/${item.id}`)">
                                        <Trash2 class="h-3.5 w-3.5" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- CARDS VIEW -->
        <div v-else-if="activeMenu" class="grid gap-4 md:grid-cols-2">
            <div
                v-for="(item, idx) in activeMenu.items"
                :key="item.id"
                class="rounded-3xl border border-slate-200/80 bg-white/95 p-4 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95"
            >
                <div class="mb-3 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5">
                        <span class="rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-bold text-slate-500 dark:bg-slate-800">#{{ idx + 1 }}</span>
                        <button type="button" class="rounded-lg bg-slate-100 p-1.5 text-slate-600 hover:text-asbu-primary dark:bg-slate-800" @click="moveItem(idx, -1)">
                            <ArrowUp class="h-3.5 w-3.5" />
                        </button>
                        <button type="button" class="rounded-lg bg-slate-100 p-1.5 text-slate-600 hover:text-asbu-primary dark:bg-slate-800" @click="moveItem(idx, 1)">
                            <ArrowDown class="h-3.5 w-3.5" />
                        </button>
                    </div>
                    <label class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                        <input v-model="editableItems[item.id].is_active" type="checkbox" class="rounded" />
                        <span>{{ pick({ ar: 'مفعّل', en: 'Active', fr: 'Actif' }) }}</span>
                    </label>
                </div>

                <div v-if="editableItems[item.id]" class="grid gap-2 sm:grid-cols-2">
                    <input v-model="editableItems[item.id].label_ar" dir="rtl" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="editableItems[item.id].label_en" dir="ltr" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="editableItems[item.id].label_fr" dir="ltr" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="editableItems[item.id].url_path" dir="ltr" class="rounded-xl border border-slate-200 px-3 py-1.5 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>

                <div class="mt-3 flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                    <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-emerald-700" @click="saveItem(item.id)">
                        <Save class="h-3.5 w-3.5" />
                        <span>{{ adminDict.ui.save }}</span>
                    </button>
                    <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="router.delete(`/admin/menus/items/${item.id}`)">
                        <Trash2 class="h-3.5 w-3.5" />
                        <span>{{ adminDict.ui.delete }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
