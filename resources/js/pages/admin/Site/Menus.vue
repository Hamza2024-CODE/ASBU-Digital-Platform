<script setup lang="ts">
import { computed, reactive, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowDown, ArrowUp, ListTree, Plus, Save, Trash2 } from '@lucide/vue';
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
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="flex items-center gap-2 text-xl font-extrabold text-asbu-primary dark:text-white">
                    <ListTree class="h-5 w-5 text-asbu-gold" />
                    <span>{{ adminDict.nav.menus }}</span>
                </h1>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    {{ pick({ ar: 'إدارة قوائم الرأس والتذييل وترتيب الروابط وربطها بالصفحات المؤسسية.', en: 'Add, rename, reorder, enable/disable, and delete header and footer navigation links.', fr: 'Gérez les menus d’en-tête et de pied de page en 3 langues.' }) }}
                </p>
            </div>
        </div>

        <!-- Menu Location Tabs -->
        <div class="flex flex-wrap gap-2">
            <button
                v-for="m in menus"
                :key="m.id"
                type="button"
                class="rounded-2xl px-4 py-2 text-xs font-extrabold transition"
                :class="activeMenu?.id === m.id ? 'bg-asbu-primary text-white shadow-sm' : 'bg-white text-slate-700 hover:border-asbu-gold dark:bg-slate-900 dark:text-slate-200'"
                @click="activeMenuId = m.id"
            >
                {{ m.name }} ({{ m.items.length }})
            </button>
        </div>

        <!-- Add Link Form -->
        <form class="rounded-3xl border border-slate-200/80 bg-white/90 p-5 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90" @submit.prevent="submitNewItem">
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

            <button type="submit" :disabled="newForm.processing" class="mt-3 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-4 py-2 text-xs font-bold text-white">
                <Plus class="h-4 w-4" />
                <span>{{ pick({ ar: 'إضافة للقائمة', en: 'Add Item', fr: 'Ajouter' }) }}</span>
            </button>
        </form>

        <!-- Menu Items List -->
        <div v-if="activeMenu" class="space-y-3">
            <div
                v-for="(item, idx) in activeMenu.items"
                :key="item.id"
                class="flex flex-wrap items-center gap-3 rounded-3xl border border-slate-200/80 bg-white/90 p-4 shadow-xs backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90"
            >
                <div class="flex items-center gap-1">
                    <button type="button" class="rounded-lg bg-slate-100 p-1.5 text-slate-600 hover:text-asbu-primary dark:bg-slate-800" @click="moveItem(idx, -1)">
                        <ArrowUp class="h-3.5 w-3.5" />
                    </button>
                    <button type="button" class="rounded-lg bg-slate-100 p-1.5 text-slate-600 hover:text-asbu-primary dark:bg-slate-800" @click="moveItem(idx, 1)">
                        <ArrowDown class="h-3.5 w-3.5" />
                    </button>
                </div>

                <div v-if="editableItems[item.id]" class="grid flex-1 gap-2 sm:grid-cols-4">
                    <input v-model="editableItems[item.id].label_ar" dir="rtl" class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="editableItems[item.id].label_en" dir="ltr" class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="editableItems[item.id].label_fr" dir="ltr" class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="editableItems[item.id].url_path" dir="ltr" class="rounded-xl border border-slate-200 px-2.5 py-1.5 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>

                <div v-if="editableItems[item.id]" class="flex items-center gap-2">
                    <label class="inline-flex items-center gap-1 text-xs font-bold">
                        <input v-model="editableItems[item.id].is_active" type="checkbox" class="rounded" />
                        <span>{{ pick({ ar: 'مفعّل', en: 'Active', fr: 'Actif' }) }}</span>
                    </label>
                    <button type="button" class="rounded-xl bg-asbu-primary p-2 text-white" @click="saveItem(item.id)">
                        <Save class="h-3.5 w-3.5" />
                    </button>
                    <button type="button" class="rounded-xl bg-rose-50 p-2 text-rose-600 hover:bg-rose-100" @click="router.delete(`/admin/menus/items/${item.id}`)">
                        <Trash2 class="h-3.5 w-3.5" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
