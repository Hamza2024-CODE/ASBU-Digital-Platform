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
}

const ALL_GROUPS: Record<'site' | 'system', GroupTab[]> = {
    site: [
        { key: 'site', icon: Globe, ar: 'بيانات المركز', en: 'Site Identity', fr: 'Identité du site' },
        { key: 'contact', icon: Mail, ar: 'الاتصال والموقع', en: 'Contact & Geo', fr: 'Contact & Géo' },
        { key: 'branding', icon: Palette, ar: 'الشعارات والحقوق', en: 'Logos & Copyright', fr: 'Logos & Droits' },
        { key: 'languages', icon: Languages, ar: 'اللغات المتاحة', en: 'Languages', fr: 'Langues' },
        { key: 'seo', icon: Search, ar: 'SEO والخرائط', en: 'SEO & Sitemap', fr: 'SEO & Sitemap' },
        { key: 'social', icon: Share2, ar: 'التواصل والمنصات', en: 'Social & Portals', fr: 'Réseaux sociaux' },
        { key: 'privacy', icon: Shield, ar: 'الخصوصية والارتباط', en: 'Privacy & Cookies', fr: 'Confidentialité' },
        { key: 'maintenance', icon: Wrench, ar: 'وضع الصيانة', en: 'Maintenance Mode', fr: 'Maintenance' },
    ],
    system: [
        { key: 'mail', icon: Bell, ar: 'البريد والإشعارات', en: 'Mail & Alerts', fr: 'Messagerie' },
        { key: 'storage', icon: HardDrive, ar: 'التخزين والملفات', en: 'Storage & Quotas', fr: 'Stockage' },
        { key: 'security', icon: Lock, ar: 'الأمان والجلسات', en: 'Security & MFA', fr: 'Sécurité' },
        { key: 'backup', icon: SlidersHorizontal, ar: 'جدولة النسخ', en: 'Backup Policy', fr: 'Sauvegardes' },
    ],
};

const tabs = computed(() => ALL_GROUPS[props.mode]);
const activeGroup = ref<string>(tabs.value[0].key);

const drafts = reactive<Record<string, Record<string, unknown>>>(
    JSON.parse(JSON.stringify(props.settingsByGroup)),
);

type SettingPrimitive = string | number | boolean | null | string[];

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
</script>

<template>
    <Head :title="mode === 'site' ? adminDict.nav.siteSettings : adminDict.nav.systemSettings" />

    <div class="space-y-6">
        <div>
            <h1 class="flex items-center gap-2 text-xl font-extrabold text-asbu-primary dark:text-white">
                <SlidersHorizontal class="h-5 w-5 text-asbu-gold" />
                <span>{{ mode === 'site' ? adminDict.nav.siteSettings : adminDict.nav.systemSettings }}</span>
            </h1>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                {{ pick({ ar: 'إدارة شاملة ومباشرة لإعدادات المنصة والبيانات والسياسات دون تدخل برمجي.', en: 'Centralized real-time configuration stored in database with audit logging.', fr: 'Configuration centralisée en base de données avec journal d’audit.' }) }}
            </p>
        </div>

        <!-- Tabs -->
        <div class="flex flex-wrap gap-2">
            <button
                v-for="tab in tabs"
                :key="tab.key"
                type="button"
                class="inline-flex items-center gap-2 rounded-2xl px-4 py-2 text-xs font-extrabold transition"
                :class="
                    activeGroup === tab.key
                        ? 'bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white shadow-sm'
                        : 'bg-white text-slate-700 hover:border-asbu-gold dark:bg-slate-900 dark:text-slate-200'
                "
                @click="activeGroup = tab.key"
            >
                <component :is="tab.icon" class="h-4 w-4" />
                <span>{{ pick(tab) }}</span>
            </button>
        </div>

        <!-- Active Settings Group Card -->
        <div
            v-if="drafts[activeGroup]"
            class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90"
        >
            <div class="mb-5 flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4 dark:border-slate-800">
                <h2 class="text-base font-extrabold text-asbu-primary dark:text-white">
                    {{ pick(tabs.find((t) => t.key === activeGroup)!) }}
                </h2>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-extrabold text-white shadow-sm"
                    @click="saveGroup(activeGroup)"
                >
                    <Save class="h-4 w-4" />
                    <span>{{ pick({ ar: 'حفظ الإعدادات', en: 'Save Group', fr: 'Enregistrer' }) }}</span>
                </button>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div
                    v-for="(val, key) in drafts[activeGroup]"
                    :key="key"
                    class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-900/50"
                >
                    <label class="mb-1.5 block text-xs font-extrabold text-slate-700 dark:text-slate-200">
                        {{ humanizeKey(String(key)) }}
                    </label>

                    <label v-if="isBooleanVal(val)" class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold text-slate-600 dark:text-slate-300">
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
        </div>
    </div>
</template>
