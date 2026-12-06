<script setup lang="ts">
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { CheckCircle2, Eye, Palette, RotateCcw, Save, Sparkles, Upload } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';
import type { ThemeConfig } from '@/types/inertia';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    draft: ThemeConfig;
    active: ThemeConfig;
    officialDefault: ThemeConfig;
    presets: Array<{
        id: number;
        slug: string;
        name_ar: string;
        name_en: string;
        name_fr: string;
        is_official_asbu: boolean;
        is_active: boolean;
    }>;
    imageAssets: Array<{ id: number; url: string | null; title: string }>;
}>();

const { adminDict, current, pick } = useAdminLocale();

const form = useForm<ThemeConfig>({ ...props.draft });

const presetForm = useForm({
    name_ar: '',
    name_en: '',
    name_fr: '',
});

const uploadSlot = ref<'logoAr' | 'logoEn' | 'emblem' | 'favicon' | 'pwaIcon' | 'heroBgImage' | 'footerBgImage'>('logoAr');

function saveDraft(): void {
    form.post('/admin/theme/draft');
}

function publishTheme(): void {
    form.post('/admin/theme/publish');
}

function savePreset(): void {
    presetForm.post('/admin/theme/presets', {
        onSuccess: () => presetForm.reset(),
    });
}

function handleBrandUpload(e: Event): void {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (!file) return;
    router.post(
        '/admin/theme/upload-asset',
        { slot: uploadSlot.value, file },
        { forceFormData: true },
    );
}
</script>

<template>
    <Head :title="adminDict.nav.theme" />

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="flex items-center gap-2 text-xl font-extrabold text-asbu-primary dark:text-white">
                    <Palette class="h-5 w-5 text-asbu-gold" />
                    <span>{{ adminDict.nav.theme }}</span>
                </h1>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    {{ pick({ ar: 'تخصيص الهوية البصرية والشعارات والألوان والخطوط وفق دليل ASBU الرسمي مع المعاينة الفورية.', en: 'Configure colors, AR/EN/FR typography, logos, PWA icons, card styling, and saved presets.', fr: 'Personnalisez couleurs, polices, logos, icônes PWA et prévisualisez avant publication.' }) }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    :href="`/${current}?theme_preview=1`"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-2xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:border-asbu-gold dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
                >
                    <Eye class="h-4 w-4 text-cyan-500" />
                    <span>{{ pick({ ar: 'معاينة المسودة على الموقع', en: 'Preview Draft Live', fr: 'Prévisualiser le brouillon' }) }}</span>
                </a>
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-2xl border border-asbu-primary/30 bg-white px-4 py-2 text-xs font-bold text-asbu-primary dark:border-slate-700 dark:bg-slate-900 dark:text-amber-200"
                    @click="saveDraft"
                >
                    <Save class="h-4 w-4" />
                    <span>{{ pick({ ar: 'حفظ كمسودة', en: 'Save Draft', fr: 'Enregistrer brouillon' }) }}</span>
                </button>
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2 text-xs font-extrabold text-white shadow-sm"
                    @click="publishTheme"
                >
                    <CheckCircle2 class="h-4 w-4" />
                    <span>{{ pick({ ar: 'نشر المظهر على البوابة', en: 'Publish Theme Live', fr: 'Publier le thème' }) }}</span>
                </button>
            </div>
        </div>

        <!-- Live Brand Preview Ribbon -->
        <div
            class="overflow-hidden rounded-3xl border border-slate-200/80 p-6 text-white shadow-lg transition-all"
            :style="{ background: `linear-gradient(135deg, ${form.primaryColor}, ${form.secondaryColor})` }"
        >
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <img :src="form.emblem" alt="Emblem" class="h-14 w-14 rounded-2xl bg-white p-1.5 shadow-md" />
                    <div>
                        <span class="rounded-full px-3 py-0.5 text-[11px] font-extrabold text-slate-900" :style="{ backgroundColor: form.goldColor }">
                            {{ pick({ ar: 'معاينة فورية للهوية البصرية', en: 'Live Identity Preview', fr: 'Aperçu visuel en direct' }) }}
                        </span>
                        <h2 class="mt-1.5 text-xl font-extrabold">{{ adminDict.brandTitle }}</h2>
                    </div>
                </div>
                <div class="flex gap-2">
                    <span class="px-4 py-2 text-xs font-extrabold text-slate-900 shadow-xs" :class="form.buttonRadius" :style="{ backgroundColor: form.goldColor }">
                        {{ pick({ ar: 'نموذج زر رئيسي', en: 'Primary Button', fr: 'Bouton principal' }) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <!-- Colors, Fonts & Layout Controls -->
            <div class="space-y-6 lg:col-span-8">
                <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                    <h2 class="mb-4 text-sm font-extrabold text-asbu-primary dark:text-white">
                        {{ pick({ ar: 'لوحة الألوان وفق دليل ASBU', en: 'Official Palette & Surface Tokens', fr: 'Palette officielle ASBU' }) }}
                    </h2>

                    <div class="grid gap-4 sm:grid-cols-3 md:grid-cols-5">
                        <label class="space-y-1 text-xs font-bold">
                            <span>{{ pick({ ar: 'اللون الأساسي', en: 'Primary', fr: 'Primaire' }) }}</span>
                            <div class="flex items-center gap-2">
                                <input v-model="form.primaryColor" type="color" class="h-9 w-12 cursor-pointer rounded-lg border-0" />
                                <input v-model="form.primaryColor" dir="ltr" class="w-full rounded-xl border border-slate-200 px-2 py-1 font-mono text-[11px] dark:border-slate-700 dark:bg-slate-900" />
                            </div>
                        </label>
                        <label class="space-y-1 text-xs font-bold">
                            <span>{{ pick({ ar: 'اللون الثانوي', en: 'Secondary', fr: 'Secondaire' }) }}</span>
                            <div class="flex items-center gap-2">
                                <input v-model="form.secondaryColor" type="color" class="h-9 w-12 cursor-pointer rounded-lg border-0" />
                                <input v-model="form.secondaryColor" dir="ltr" class="w-full rounded-xl border border-slate-200 px-2 py-1 font-mono text-[11px] dark:border-slate-700 dark:bg-slate-900" />
                            </div>
                        </label>
                        <label class="space-y-1 text-xs font-bold">
                            <span>{{ pick({ ar: 'الذهبي المؤسسي', en: 'ASBU Gold', fr: 'Or ASBU' }) }}</span>
                            <div class="flex items-center gap-2">
                                <input v-model="form.goldColor" type="color" class="h-9 w-12 cursor-pointer rounded-lg border-0" />
                                <input v-model="form.goldColor" dir="ltr" class="w-full rounded-xl border border-slate-200 px-2 py-1 font-mono text-[11px] dark:border-slate-700 dark:bg-slate-900" />
                            </div>
                        </label>
                        <label class="space-y-1 text-xs font-bold">
                            <span>{{ pick({ ar: 'الخلفية الفاتحة', en: 'Light BG', fr: 'Fond clair' }) }}</span>
                            <div class="flex items-center gap-2">
                                <input v-model="form.bgLight" type="color" class="h-9 w-12 cursor-pointer rounded-lg border-0" />
                                <input v-model="form.bgLight" dir="ltr" class="w-full rounded-xl border border-slate-200 px-2 py-1 font-mono text-[11px] dark:border-slate-700 dark:bg-slate-900" />
                            </div>
                        </label>
                        <label class="space-y-1 text-xs font-bold">
                            <span>{{ pick({ ar: 'الخلفية الداكنة', en: 'Dark BG', fr: 'Fond sombre' }) }}</span>
                            <div class="flex items-center gap-2">
                                <input v-model="form.bgDark" type="color" class="h-9 w-12 cursor-pointer rounded-lg border-0" />
                                <input v-model="form.bgDark" dir="ltr" class="w-full rounded-xl border border-slate-200 px-2 py-1 font-mono text-[11px] dark:border-slate-700 dark:bg-slate-900" />
                            </div>
                        </label>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'الخط العربي', en: 'Arabic Font', fr: 'Police arabe' }) }}</label>
                            <select v-model="form.fontAr" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                                <option value="Cairo">Cairo (Official ASBU)</option>
                                <option value="Tajawal">Tajawal</option>
                                <option value="IBM Plex Sans Arabic">IBM Plex Sans Arabic</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'الخط الإنجليزي / الفرنسي', en: 'Latin Font (EN/FR)', fr: 'Police latine' }) }}</label>
                            <select v-model="form.fontEn" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                                <option value="Plus Jakarta Sans">Plus Jakarta Sans</option>
                                <option value="Inter">Inter</option>
                                <option value="Outfit">Outfit</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'استدارة الأزرار والبطاقات', en: 'Button & Card Radius', fr: 'Arrondis UI' }) }}</label>
                            <div class="grid grid-cols-2 gap-2">
                                <select v-model="form.buttonRadius" class="rounded-2xl border border-slate-200 bg-slate-50 px-2.5 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                                    <option value="rounded-lg">Rounded</option>
                                    <option value="rounded-2xl">Modern</option>
                                    <option value="rounded-full">Pill</option>
                                </select>
                                <select v-model="form.cardRadius" class="rounded-2xl border border-slate-200 bg-slate-50 px-2.5 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                                    <option value="rounded-xl">Compact</option>
                                    <option value="rounded-2xl">Soft</option>
                                    <option value="rounded-3xl">Glass</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Brand Logos, Favicon, PWA & Hero Background Assets -->
                <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                    <h2 class="mb-4 text-sm font-extrabold text-asbu-primary dark:text-white">
                        {{ pick({ ar: 'الشعارات، الأيقونات، وخلفيات البوابة', en: 'Logos, Favicon, PWA Icons & Backdrops', fr: 'Logos, Favicon & Arrière-plans' }) }}
                    </h2>

                    <div class="mb-5 flex flex-wrap items-center gap-3 rounded-2xl border border-dashed border-asbu-gold/60 bg-amber-50/40 p-4 dark:bg-slate-900/60">
                        <select v-model="uploadSlot" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold dark:border-slate-700 dark:bg-slate-800">
                            <option value="logoAr">Logo Arabic</option>
                            <option value="logoEn">Logo English/French</option>
                            <option value="emblem">ASBU Emblem</option>
                            <option value="favicon">Favicon</option>
                            <option value="pwaIcon">PWA Icon</option>
                            <option value="heroBgImage">Hero Backdrop</option>
                            <option value="footerBgImage">Footer Backdrop</option>
                        </select>
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-asbu-primary px-4 py-2 text-xs font-bold text-white hover:bg-asbu-secondary">
                            <Upload class="h-3.5 w-3.5" />
                            <span>{{ pick({ ar: 'رفع واستبدال الصورة مباشرة', en: 'Upload & Replace Asset', fr: 'Téléverser' }) }}</span>
                            <input type="file" accept="image/*" class="hidden" @change="handleBrandUpload" />
                        </label>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-bold">Logo (AR)</label>
                            <input v-model="form.logoAr" dir="ltr" class="w-full rounded-xl border border-slate-200 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">Logo (EN/FR)</label>
                            <input v-model="form.logoEn" dir="ltr" class="w-full rounded-xl border border-slate-200 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">Favicon Path</label>
                            <input v-model="form.favicon" dir="ltr" class="w-full rounded-xl border border-slate-200 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">PWA Icon Path</label>
                            <input v-model="form.pwaIcon" dir="ltr" class="w-full rounded-xl border border-slate-200 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'خلفية الصفحة الرئيسية', en: 'Home Hero Background Path', fr: 'Image Hero principale' }) }}</label>
                            <input v-model="form.heroBgImage" dir="ltr" class="w-full rounded-xl border border-slate-200 px-3 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Presets & Rollback Sidebar -->
            <aside class="space-y-6 lg:col-span-4">
                <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-5 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="flex items-center gap-1.5 text-sm font-extrabold text-asbu-primary dark:text-white">
                            <Sparkles class="h-4 w-4 text-asbu-gold" />
                            <span>{{ pick({ ar: 'قوالب المظهر المحفوظة', en: 'Saved Theme Presets', fr: 'Modèles enregistrés' }) }}</span>
                        </h3>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 rounded-xl bg-amber-500/15 px-2.5 py-1 text-[11px] font-bold text-amber-800 dark:text-amber-200"
                            @click="router.post('/admin/theme/reset')"
                        >
                            <RotateCcw class="h-3 w-3" />
                            <span>{{ pick({ ar: 'الافتراضي الرسمي', en: 'Official Reset', fr: 'Réinitialiser' }) }}</span>
                        </button>
                    </div>

                    <div class="space-y-2.5">
                        <div
                            v-for="p in presets"
                            :key="p.id"
                            class="flex items-center justify-between gap-2 rounded-2xl border p-3"
                            :class="p.is_active ? 'border-emerald-400/60 bg-emerald-50/40 dark:bg-emerald-950/30' : 'border-slate-100 bg-slate-50/70 dark:border-slate-800 dark:bg-slate-900/50'"
                        >
                            <div class="min-w-0">
                                <div class="truncate text-xs font-extrabold text-slate-900 dark:text-white">
                                    {{ current === 'en' ? p.name_en : current === 'fr' ? p.name_fr : p.name_ar }}
                                </div>
                                <div class="text-[10px] text-slate-500">
                                    {{ p.is_official_asbu ? 'ASBU Official' : p.slug }}
                                </div>
                            </div>
                            <button
                                type="button"
                                class="shrink-0 rounded-xl bg-asbu-primary px-3 py-1.5 text-[11px] font-bold text-white"
                                @click="router.post(`/admin/theme/presets/${p.id}/activate`)"
                            >
                                {{ pick({ ar: 'تفعيل', en: 'Activate', fr: 'Activer' }) }}
                            </button>
                        </div>
                    </div>

                    <!-- Save New Preset -->
                    <form class="mt-5 space-y-2 border-t border-slate-100 pt-4 dark:border-slate-800" @submit.prevent="savePreset">
                        <div class="text-xs font-bold text-slate-700 dark:text-slate-200">
                            {{ pick({ ar: 'حفظ المظهر الحالي كقالب جديد', en: 'Save Current Draft as Preset', fr: 'Enregistrer comme modèle' }) }}
                        </div>
                        <input v-model="presetForm.name_ar" required :placeholder="pick({ ar: 'اسم القالب (عربي)', en: 'Preset Name (AR)', fr: 'Nom (AR)' })" class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                        <input v-model="presetForm.name_en" dir="ltr" required :placeholder="pick({ ar: 'اسم القالب (إنجليزي)', en: 'Preset Name (EN)', fr: 'Nom (EN)' })" class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                        <input v-model="presetForm.name_fr" dir="ltr" required :placeholder="pick({ ar: 'اسم القالب (فرنسي)', en: 'Preset Name (FR)', fr: 'Nom (FR)' })" class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                        <button type="submit" :disabled="presetForm.processing" class="w-full rounded-xl bg-slate-800 py-2 text-xs font-bold text-white dark:bg-slate-700">
                            {{ pick({ ar: 'حفظ القالب', en: 'Save Preset', fr: 'Enregistrer' }) }}
                        </button>
                    </form>
                </div>
            </aside>
        </div>
    </div>
</template>
