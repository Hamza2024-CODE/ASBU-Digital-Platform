<script setup lang="ts">
import { computed, reactive, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Languages, Plus, Save, Search, Trash2 } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    entries: Array<{
        id: number;
        group: string;
        key: string;
        value_ar: string;
        value_en: string;
        value_fr: string;
        status: 'draft' | 'in_review' | 'published';
    }>;
}>();

const { adminDict, pick } = useAdminLocale();
const q = ref('');

const newForm = useForm({
    group: 'ui',
    key: '',
    value_ar: '',
    value_en: '',
    value_fr: '',
    status: 'published',
});

const drafts = reactive<Record<number, { value_ar: string; value_en: string; value_fr: string; status: string }>>({});
for (const entry of props.entries) {
    drafts[entry.id] = {
        value_ar: entry.value_ar,
        value_en: entry.value_en,
        value_fr: entry.value_fr,
        status: entry.status,
    };
}

const filteredEntries = computed(() => {
    const s = q.value.trim().toLowerCase();
    if (!s) return props.entries;
    return props.entries.filter(
        (e) =>
            e.group.toLowerCase().includes(s) ||
            e.key.toLowerCase().includes(s) ||
            e.value_ar.toLowerCase().includes(s) ||
            e.value_en.toLowerCase().includes(s) ||
            e.value_fr.toLowerCase().includes(s),
    );
});

function addTranslation(): void {
    newForm.post('/admin/translations', {
        onSuccess: () => newForm.reset('key', 'value_ar', 'value_en', 'value_fr'),
    });
}
</script>

<template>
    <Head :title="adminDict.nav.translations" />

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="flex items-center gap-2 text-xl font-extrabold text-asbu-primary dark:text-white">
                    <Languages class="h-5 w-5 text-asbu-gold" />
                    <span>{{ adminDict.nav.translations }}</span>
                </h1>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    {{ pick({ ar: 'إضافة وتعديل ومراجعة ونشر النصوص والعبارات الديناميكية للغات العربية والإنجليزية والفرنسية.', en: 'Create, edit, review, and publish dynamic multilingual UI strings.', fr: 'Ajouter, éditer, réviser et publier les traductions trilingues.' }) }}
                </p>
            </div>

            <div class="relative w-full max-w-xs">
                <Search class="pointer-events-none absolute top-1/2 start-3 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input
                    v-model="q"
                    type="search"
                    :placeholder="pick({ ar: 'بحث في الترجمات...', en: 'Filter strings...', fr: 'Filtrer...' })"
                    class="w-full rounded-2xl border border-slate-200 bg-white py-2 ps-9 pe-3 text-xs dark:border-slate-700 dark:bg-slate-900"
                />
            </div>
        </div>

        <!-- Add Entry Form -->
        <form class="rounded-3xl border border-slate-200/80 bg-white/90 p-5 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90" @submit.prevent="addTranslation">
            <h2 class="mb-3 text-sm font-extrabold text-asbu-primary dark:text-white">
                {{ pick({ ar: 'إضافة مفتاح ترجمة جديد', en: 'Add Trilingual Key', fr: 'Nouvelle clé de traduction' }) }}
            </h2>
            <div class="grid gap-3 sm:grid-cols-3">
                <input v-model="newForm.group" dir="ltr" required placeholder="group (ui, footer)" class="rounded-xl border border-slate-300 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="newForm.key" dir="ltr" required placeholder="key (e.g. heroCta)" class="rounded-xl border border-slate-300 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                <select v-model="newForm.status" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold dark:border-slate-700 dark:bg-slate-900">
                    <option value="published">{{ adminDict.dashboard.statuses.published }}</option>
                    <option value="in_review">{{ adminDict.dashboard.statuses.in_review }}</option>
                    <option value="draft">{{ adminDict.dashboard.statuses.draft }}</option>
                </select>
                <input v-model="newForm.value_ar" dir="rtl" required :placeholder="pick({ ar: 'النص بالعربية', en: 'Arabic value', fr: 'Texte AR' })" class="rounded-xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="newForm.value_en" dir="ltr" required :placeholder="pick({ ar: 'النص بالإنجليزية', en: 'English value', fr: 'Texte EN' })" class="rounded-xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="newForm.value_fr" dir="ltr" required :placeholder="pick({ ar: 'النص بالفرنسية', en: 'French value', fr: 'Texte FR' })" class="rounded-xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
            </div>
            <button type="submit" :disabled="newForm.processing" class="mt-3 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-4 py-2 text-xs font-bold text-white">
                <Plus class="h-4 w-4" />
                <span>{{ pick({ ar: 'إضافة الترجمة', en: 'Add Translation', fr: 'Ajouter' }) }}</span>
            </button>
        </form>

        <!-- Existing Entries -->
        <div class="space-y-3">
            <div
                v-for="entry in filteredEntries"
                :key="entry.id"
                class="rounded-3xl border border-slate-200/80 bg-white/90 p-4 shadow-xs backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90"
            >
                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                    <code dir="ltr" class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-extrabold text-asbu-primary dark:bg-slate-800 dark:text-asbu-gold">
                        {{ entry.group }}.{{ entry.key }}
                    </code>
                    <div class="flex items-center gap-2">
                        <select v-model="drafts[entry.id].status" class="rounded-xl border border-slate-200 px-2.5 py-1 text-[11px] font-bold dark:border-slate-700 dark:bg-slate-900">
                            <option value="published">{{ adminDict.dashboard.statuses.published }}</option>
                            <option value="in_review">{{ adminDict.dashboard.statuses.in_review }}</option>
                            <option value="draft">{{ adminDict.dashboard.statuses.draft }}</option>
                        </select>
                        <button type="button" class="rounded-xl bg-asbu-primary p-1.5 text-white" @click="router.put(`/admin/translations/${entry.id}`, drafts[entry.id])">
                            <Save class="h-3.5 w-3.5" />
                        </button>
                        <button type="button" class="rounded-xl bg-rose-50 p-1.5 text-rose-600 hover:bg-rose-100" @click="router.delete(`/admin/translations/${entry.id}`)">
                            <Trash2 class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>
                <div class="grid gap-2 sm:grid-cols-3">
                    <input v-model="drafts[entry.id].value_ar" dir="rtl" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="drafts[entry.id].value_en" dir="ltr" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="drafts[entry.id].value_fr" dir="ltr" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
            </div>
        </div>
    </div>
</template>
