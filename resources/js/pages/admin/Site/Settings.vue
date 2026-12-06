<script setup lang="ts">
import { computed, reactive, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import {
    Bell,
    Globe,
    HardDrive,
    Languages,
    Lock,
    Mail,
    Palette,
    Save,
    Search,
    Share2,
    Shield,
    SlidersHorizontal,
    Wrench,
} from '@lucide/vue';
import type { Component } from 'vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    settingsByGroup: Record<string, Record<string, unknown>>;
    mode: 'site' | 'system';
}>();

const { adminDict, pick } = useAdminLocale();

interface GroupTab {
    key: string;
    icon: Component;
    ar: string;
    en: string;
    fr: string;
    toneClass: string;
}

const ALL_GROUPS: Record<'site' | 'system', GroupTab[]> = {
    site: [
        { key: 'site', icon: Globe, ar: 'بيانات المركز', en: 'Site Identity', fr: 'Identité du site', toneClass: 'bg-sky-100 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300' },
        { key: 'contact', icon: Mail, ar: 'الاتصال والموقع', en: 'Contact & Geo', fr: 'Contact & Géo', toneClass: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' },
        { key: 'branding', icon: Palette, ar: 'الشعارات والحقوق', en: 'Logos & Copyright', fr: 'Logos & Droits', toneClass: 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' },
        { key: 'languages', icon: Languages, ar: 'اللغات المتاحة', en: 'Languages', fr: 'Langues', toneClass: 'bg-indigo-100 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300' },
        { key: 'seo', icon: Search, ar: 'SEO والخرائط', en: 'SEO & Sitemap', fr: 'SEO & Sitemap', toneClass: 'bg-teal-100 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300' },
        { key: 'social', icon: Share2, ar: 'التواصل والمنصات', en: 'Social & Portals', fr: 'Réseaux sociaux', toneClass: 'bg-cyan-100 text-cyan-700 dark:bg-cyan-950/60 dark:text-cyan-300' },
        { key: 'privacy', icon: Shield, ar: 'الخصوصية والارتباط', en: 'Privacy & Cookies', fr: 'Confidentialité', toneClass: 'bg-violet-100 text-violet-700 dark:bg-violet-950/60 dark:text-violet-300' },
        { key: 'maintenance', icon: Wrench, ar: 'وضع الصيانة', en: 'Maintenance Mode', fr: 'Maintenance', toneClass: 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300' },
    ],
    system: [
        { key: 'mail', icon: Bell, ar: 'البريد والإشعارات', en: 'Mail & Alerts', fr: 'Messagerie', toneClass: 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' },
        { key: 'storage', icon: HardDrive, ar: 'التخزين والملفات', en: 'Storage & Quotas', fr: 'Stockage', toneClass: 'bg-sky-100 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300' },
        { key: 'security', icon: Lock, ar: 'الأمان والجلسات', en: 'Security & MFA', fr: 'Sécurité', toneClass: 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300' },
        { key: 'backup', icon: SlidersHorizontal, ar: 'جدولة النسخ', en: 'Backup Policy', fr: 'Sauvegardes', toneClass: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' },
    ],
};

const tabs = computed(() => ALL_GROUPS[props.mode]);
const activeGroup = ref<string>(tabs.value[0].key);
const viewMode = ref<'cards' | 'table'>('cards');

const drafts = reactive<Record<string, Record<string, unknown>>>(
    JSON.parse(JSON.stringify(props.settingsByGroup)),
);

type SettingPrimitive = string | number | boolean | null | string[];

const totalFieldsCount = computed(() =>
    tabs.value.reduce((acc, tab) => acc + Object.keys(drafts[tab.key] ?? {}).length, 0),
);

function saveGroup(groupKey: string): void {
    router.put(`/admin/settings/${groupKey}`, {
        values: (drafts[groupKey] ?? {}) as Record<string, SettingPrimitive>,
    });
}

function isBooleanVal(val: unknown): boolean {
    return typeof val === 'boolean';
}

function isArrayVal(val: unknown): boolean {
    return Array.isArray(val);
}

function formatArray(val: unknown): string {
    return Array.isArray(val) ? val.join(',') : '';
}

function updateArrayField(groupKey: string, fieldKey: string, raw: string): void {
    drafts[groupKey][fieldKey] = raw
        .split(',')
        .map((s) => s.trim())
        .filter(Boolean);
}

function humanizeKey(key: string): string {
    return key
        .replace(/_/g, ' ')
        .replace(/\b\w/g, (c) => c.toUpperCase());
}

function fieldCount(groupKey: string): number {
    return Object.keys(drafts[groupKey] ?? {}).length;
}
</script>

<template>
    <Head :title="mode === 'site' ? adminDict.nav.siteSettings : adminDict.nav.systemSettings" />

    <div class="space-y-6">
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="mode === 'site' ? SlidersHorizontal : Wrench"
            accent="indigo"
            :title="mode === 'site' ? adminDict.nav.siteSettings : adminDict.nav.systemSettings"
            :subtitle="pick({ ar: 'إدارة شاملة ومباشرة لإعدادات المنصة والبيانات والسياسات دون تدخل برمجي.', en: 'Centralized real-time configuration stored in database with audit logging.', fr: 'Configuration centralisée en base de données avec journal d’audit.' })"
            :badge="pick({ ar: 'تحديث فوري', en: 'Live Sync', fr: 'Synchro Live' })"
            :stats="[
                { label: pick({ ar: 'المجموعات', en: 'Groups', fr: 'Groupes' }), value: tabs.length, tone: 'navy' },
                { label: pick({ ar: 'الإعدادات', en: 'Settings', fr: 'Paramètres' }), value: totalFieldsCount, tone: 'gold' },
            ]"
        >
            <template #actions>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:-translate-y-0.5"
                    @click="saveGroup(activeGroup)"
                >
                    <Save class="h-4 w-4" />
                    <span>{{ pick({ ar: 'حفظ المجموعة الحالية', en: 'Save Active Group', fr: 'Enregistrer le groupe' }) }}</span>
                </button>
            </template>
        </AdminPageHeader>

        <!-- Group Switcher Cards -->
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <button
                v-for="tab in tabs"
                :key="tab.key"
                type="button"
                class="flex items-center justify-between gap-3 rounded-2xl border p-3.5 text-start transition"
                :class="
                    activeGroup === tab.key
                        ? 'border-asbu-primary bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white shadow-md'
                        : 'border-slate-200/80 bg-white/95 text-slate-800 hover:border-asbu-gold dark:border-slate-800 dark:bg-[#0E1A2E]/95 dark:text-slate-100'
                "
                @click="activeGroup = tab.key"
            >
                <div class="flex min-w-0 items-center gap-2.5">
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl"
                        :class="activeGroup === tab.key ? 'bg-white/20 text-white' : tab.toneClass"
                    >
                        <component :is="tab.icon" class="h-4.5 w-4.5" />
                    </span>
                    <span class="truncate text-xs font-extrabold">{{ pick(tab) }}</span>
                </div>
                <span
                    class="rounded-full px-2 py-0.5 text-[10px] font-extrabold"
                    :class="activeGroup === tab.key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-300'"
                >
                    {{ fieldCount(tab.key) }}
                </span>
            </button>
        </div>

        <!-- Active Group: Cards View OR Table View -->
        <div
            v-if="drafts[activeGroup]"
            class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95"
        >
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/70 px-6 py-4 dark:border-slate-800 dark:bg-slate-900/50">
                <div class="flex items-center gap-2">
                    <component :is="tabs.find((t) => t.key === activeGroup)?.icon" class="h-4.5 w-4.5 text-asbu-gold" />
                    <h2 class="text-base font-extrabold text-asbu-primary dark:text-white">
                        {{ pick(tabs.find((t) => t.key === activeGroup)!) }}
                    </h2>
                </div>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-2 text-xs font-extrabold text-white shadow-sm transition hover:brightness-110"
                    @click="saveGroup(activeGroup)"
                >
                    <Save class="h-4 w-4" />
                    <span>{{ pick({ ar: 'حفظ الإعدادات', en: 'Save Group', fr: 'Enregistrer' }) }}</span>
                </button>
            </div>

            <!-- CARDS VIEW -->
            <div v-if="viewMode === 'cards'" class="grid gap-4 p-6 sm:grid-cols-2">
                <div
                    v-for="(val, key) in drafts[activeGroup]"
                    :key="key"
                    class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 transition hover:border-asbu-gold/60 dark:border-slate-800 dark:bg-slate-900/50"
                >
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <label class="text-xs font-extrabold text-asbu-primary dark:text-white">
                            {{ humanizeKey(String(key)) }}
                        </label>
                        <code dir="ltr" class="rounded-lg bg-white px-2 py-0.5 text-[10px] font-bold text-slate-400 ring-1 ring-slate-200 dark:bg-slate-800 dark:ring-slate-700">
                            {{ activeGroup }}.{{ key }}
                        </code>
                    </div>

                    <label
                        v-if="isBooleanVal(val)"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-xl border px-3 py-2 text-xs font-bold transition"
                        :class="
                            val
                                ? 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300'
                                : 'border-slate-200 bg-white text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'
                        "
                    >
                        <input v-model="drafts[activeGroup][key]" type="checkbox" class="h-4 w-4 rounded" />
                        <span>{{ val ? pick({ ar: 'مفعّل', en: 'Enabled', fr: 'Activé' }) : pick({ ar: 'معطّل', en: 'Disabled', fr: 'Désactivé' }) }}</span>
                    </label>

                    <input
                        v-else-if="isArrayVal(val)"
                        :value="formatArray(val)"
                        dir="ltr"
                        type="text"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900"
                        @input="(e) => updateArrayField(activeGroup, String(key), (e.target as HTMLInputElement).value)"
                    />

                    <input
                        v-else
                        v-model="drafts[activeGroup][key]"
                        :dir="String(key).endsWith('_ar') ? 'rtl' : 'ltr'"
                        type="text"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium dark:border-slate-700 dark:bg-slate-900"
                    />
                </div>
            </div>

            <!-- TABLE VIEW -->
            <div v-else class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead>
                        <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white">
                            <th class="px-5 py-3 text-start">{{ pick({ ar: 'الإعداد', en: 'Setting Label', fr: 'Paramètre' }) }}</th>
                            <th class="px-5 py-3 text-start">{{ pick({ ar: 'المفتاح التقني', en: 'Technical Key', fr: 'Clé' }) }}</th>
                            <th class="px-5 py-3 text-start">{{ pick({ ar: 'القيمة والتعديل', en: 'Value', fr: 'Valeur' }) }}</th>
                            <th class="px-5 py-3 text-end">{{ pick({ ar: 'حفظ', en: 'Save', fr: 'Enregistrer' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="(val, key) in drafts[activeGroup]" :key="`tbl-${key}`" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-3 font-extrabold text-asbu-primary dark:text-white">
                                {{ humanizeKey(String(key)) }}
                            </td>
                            <td dir="ltr" class="px-5 py-3 font-mono text-[11px] text-slate-500">
                                {{ activeGroup }}.{{ key }}
                            </td>
                            <td class="px-5 py-3">
                                <label v-if="isBooleanVal(val)" class="inline-flex cursor-pointer items-center gap-2 font-bold">
                                    <input v-model="drafts[activeGroup][key]" type="checkbox" class="h-4 w-4 rounded" />
                                    <span :class="val ? 'text-emerald-600' : 'text-slate-500'">
                                        {{ val ? pick({ ar: 'مفعّل', en: 'Enabled', fr: 'Activé' }) : pick({ ar: 'معطّل', en: 'Disabled', fr: 'Désactivé' }) }}
                                    </span>
                                </label>
                                <input
                                    v-else-if="isArrayVal(val)"
                                    :value="formatArray(val)"
                                    dir="ltr"
                                    type="text"
                                    class="w-full min-w-[220px] rounded-xl border border-slate-200 bg-white px-3 py-1.5 font-mono text-xs dark:border-slate-700 dark:bg-slate-900"
                                    @input="(e) => updateArrayField(activeGroup, String(key), (e.target as HTMLInputElement).value)"
                                />
                                <input
                                    v-else
                                    v-model="drafts[activeGroup][key]"
                                    :dir="String(key).endsWith('_ar') ? 'rtl' : 'ltr'"
                                    type="text"
                                    class="w-full min-w-[220px] rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900"
                                />
                            </td>
                            <td class="px-5 py-3 text-end">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3 py-1.5 font-bold text-white hover:bg-emerald-700"
                                    @click="saveGroup(activeGroup)"
                                >
                                    <Save class="h-3.5 w-3.5" />
                                    <span>{{ adminDict.ui.save }}</span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
