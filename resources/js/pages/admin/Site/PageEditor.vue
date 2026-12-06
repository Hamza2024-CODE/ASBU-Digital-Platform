<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    ArrowDown,
    ArrowUp,
    CheckCircle2,
    Eye,
    EyeOff,
    History,
    Layers,
    Plus,
    RotateCcw,
    Save,
    Send,
    Trash2,
} from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

interface SectionBlock {
    id: string;
    type: 'hero_banner' | 'rich_text' | 'kpi_grid' | 'cards_grid' | 'exchanges_hub' | 'cta_banner';
    title_ar: string;
    title_en: string;
    title_fr: string;
    subtitle_ar: string;
    subtitle_en: string;
    subtitle_fr: string;
    cta_url?: string;
    visible: boolean;
}

const props = defineProps<{
    page: null | {
        id: number;
        code: string;
        section_key: string;
        status: string;
        template_key: string;
        is_published: boolean;
        is_home: boolean;
        hero_media_id: number | null;
        translations: Record<'ar' | 'en' | 'fr', { title: string; slug: string; summary: string; content_html: string }>;
        sections: SectionBlock[];
        revisions: Array<{ id: number; locale: string; version: number; title: string; status: string; note: string; editor: string; createdAt: string }>;
    };
    clearedImages: Array<{ id: number; title: string; url: string | null }>;
}>();

const { adminDict, current, pick } = useAdminLocale();
const activeLocaleTab = ref<'ar' | 'en' | 'fr'>('ar');

const form = useForm({
    code: props.page?.code ?? '',
    section_key: props.page?.section_key ?? 'custom',
    status: props.page?.status ?? 'draft',
    template_key: props.page?.template_key ?? 'default',
    hero_media_id: props.page?.hero_media_id ?? null,
    translations: props.page?.translations ?? {
        ar: { title: '', slug: '', summary: '', content_html: '' },
        en: { title: '', slug: '', summary: '', content_html: '' },
        fr: { title: '', slug: '', summary: '', content_html: '' },
    },
    sections: (props.page?.sections ?? []) as SectionBlock[],
});

const BLOCK_TYPES: Array<{ type: SectionBlock['type']; ar: string; en: string; fr: string }> = [
    { type: 'hero_banner', ar: 'بنر ترويسة وصورة', en: 'Hero Banner', fr: 'Bannière Hero' },
    { type: 'rich_text', ar: 'نص ومحتوى تعريفي', en: 'Rich Text Section', fr: 'Section texte' },
    { type: 'kpi_grid', ar: 'لوحة المؤشرات الإحصائية', en: 'KPI Metrics Grid', fr: 'Indicateurs KPI' },
    { type: 'cards_grid', ar: 'بطاقات خدمات ومزايا', en: 'Feature Cards Block', fr: 'Cartes de services' },
    { type: 'exchanges_hub', ar: 'بوابة التبادلات الإلكترونية', en: 'Exchanges Web Hub', fr: 'Portail ASBU Exchanges' },
    { type: 'cta_banner', ar: 'شريط دعوة لاتخاذ إجراء', en: 'Call-to-Action Banner', fr: 'Bannière d’action' },
];

function addSection(type: SectionBlock['type']): void {
    const preset = BLOCK_TYPES.find((b) => b.type === type)!;
    form.sections.push({
        id: `sec-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
        type,
        title_ar: preset.ar,
        title_en: preset.en,
        title_fr: preset.fr,
        subtitle_ar: '',
        subtitle_en: '',
        subtitle_fr: '',
        cta_url: type === 'cta_banner' ? '/ar/contact' : '',
        visible: true,
    });
}

function moveSection(index: number, delta: -1 | 1): void {
    const target = index + delta;
    if (target < 0 || target >= form.sections.length) return;
    const copy = [...form.sections];
    const [moved] = copy.splice(index, 1);
    copy.splice(target, 0, moved);
    form.sections = copy;
}

function removeSection(index: number): void {
    if (!confirm(pick({ ar: 'حذف هذا القسم؟', en: 'Delete this section?', fr: 'Supprimer cette section ?' }))) {
        return;
    }
    form.sections.splice(index, 1);
}

function savePage(): void {
    if (props.page) {
        form.put(`/admin/pages/${props.page.id}`);
    } else {
        form.post('/admin/pages');
    }
}

function transitionStatus(status: string): void {
    if (!props.page) return;
    router.post(`/admin/pages/${props.page.id}/transition`, { status });
}

const previewUrl = computed(() => {
    if (!props.page) return null;
    if (props.page.is_home) return `/${current.value}`;
    const slug = form.translations[current.value]?.slug || form.translations.ar.slug;
    return `/${current.value}/p/${slug}?preview=1`;
});
</script>

<template>
    <Head :title="page ? `${page.translations.ar.title} — ${adminDict.nav.pages}` : pick({ ar: 'إنشاء صفحة', en: 'New Page', fr: 'Nouvelle page' })" />

    <div class="space-y-6">
        <!-- Header Card -->
        <AdminPageHeader
            :icon="Layers"
            accent="sky"
            :title="page ? (page.translations[current]?.title || page.code) : pick({ ar: 'بناء صفحة مؤسسية جديدة', en: 'Build New Portal Page', fr: 'Créer une nouvelle page' })"
            :subtitle="pick({ ar: 'محرر الأقسام المرئي ثلاثي اللغات مع حفظ المسودات والمعاينة واستعادة الإصدارات.', en: 'Visual section block builder with trilingual editing, preview, and revision history.', fr: 'Constructeur visuel trilingue avec aperçu et historique des versions.' })"
        >
            <template #actions>
                <Link href="/admin/pages" class="rounded-2xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:border-asbu-gold dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    ← {{ adminDict.nav.pages }}
                </Link>
                <a
                    v-if="previewUrl"
                    :href="previewUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-2xl border border-sky-200 bg-sky-50 px-4 py-2 text-xs font-bold text-sky-800 hover:bg-sky-100 dark:border-sky-800 dark:bg-sky-950/50 dark:text-sky-300"
                >
                    <Eye class="h-4 w-4 text-cyan-500" />
                    <span>{{ pick({ ar: 'معاينة قبل النشر', en: 'Preview Page', fr: 'Prévisualiser' }) }}</span>
                </a>
                <button
                    type="button"
                    :disabled="form.processing"
                    class="inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm"
                    @click="savePage"
                >
                    <Save class="h-4 w-4" />
                    <span>{{ pick({ ar: 'حفظ المسودة والأقسام', en: 'Save Draft & Blocks', fr: 'Enregistrer brouillon' }) }}</span>
                </button>
            </template>
        </AdminPageHeader>

        <div class="grid gap-6 xl:grid-cols-12">
            <!-- Main Content & Section Visual Builder -->
            <div class="space-y-6 xl:col-span-8">
                <!-- Page Settings + Trilingual Content -->
                <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                    <div class="mb-5 grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'القالب', en: 'Template', fr: 'Modèle' }) }}</label>
                            <select v-model="form.template_key" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-semibold dark:border-slate-700 dark:bg-slate-900">
                                <option value="default">{{ pick({ ar: 'قالب ASBU القياسي', en: 'Standard ASBU Layout', fr: 'Standard ASBU' }) }}</option>
                                <option value="landing">{{ pick({ ar: 'صفحة هبوط تفاعلية', en: 'Visual Landing Showcase', fr: 'Page d’accueil visuelle' }) }}</option>
                                <option value="report">{{ pick({ ar: 'صفحة وثائق وتقارير', en: 'Document Showcase', fr: 'Page documentaire' }) }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'الحالة', en: 'Status', fr: 'Statut' }) }}</label>
                            <select v-model="form.status" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-semibold dark:border-slate-700 dark:bg-slate-900">
                                <option value="draft">{{ adminDict.dashboard.statuses.draft }}</option>
                                <option value="in_review">{{ adminDict.dashboard.statuses.in_review }}</option>
                                <option value="approved">{{ adminDict.dashboard.statuses.approved }}</option>
                                <option value="published">{{ adminDict.dashboard.statuses.published }}</option>
                                <option value="archived">{{ adminDict.dashboard.statuses.archived }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'صورة الغلاف من الوسائط', en: 'Hero Image (Media)', fr: 'Image d’en-tête' }) }}</label>
                            <select v-model="form.hero_media_id" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-semibold dark:border-slate-700 dark:bg-slate-900">
                                <option :value="null">— Default Broadcast Hub —</option>
                                <option v-for="img in clearedImages" :key="img.id" :value="img.id">{{ img.title }}</option>
                            </select>
                        </div>
                    </div>

                    <!-- Trilingual Tabs -->
                    <div class="mb-4 flex gap-2 border-b border-slate-200 pb-2 dark:border-slate-800">
                        <button
                            v-for="loc in (['ar', 'en', 'fr'] as const)"
                            :key="loc"
                            type="button"
                            class="rounded-xl px-4 py-1.5 text-xs font-bold uppercase transition"
                            :class="activeLocaleTab === loc ? 'bg-asbu-primary text-white' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300'"
                            @click="activeLocaleTab = loc"
                        >
                            {{ loc }}
                        </button>
                    </div>

                    <div v-for="loc in (['ar', 'en', 'fr'] as const)" v-show="activeLocaleTab === loc" :key="`tr-${loc}`" :dir="loc === 'ar' ? 'rtl' : 'ltr'" class="space-y-3">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'عنوان الصفحة', en: 'Page Title', fr: 'Titre' }) }} ({{ loc.toUpperCase() }})</label>
                                <input v-model="form.translations[loc].title" type="text" class="w-full rounded-2xl border border-slate-300 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'الرابط اللطيف (Slug)', en: 'URL Slug', fr: 'Slug URL' }) }} ({{ loc.toUpperCase() }})</label>
                                <input v-model="form.translations[loc].slug" dir="ltr" type="text" class="w-full rounded-2xl border border-slate-300 px-3.5 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                            </div>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'الوصف المختصر', en: 'Summary', fr: 'Résumé' }) }}</label>
                            <textarea v-model="form.translations[loc].summary" rows="2" class="w-full rounded-2xl border border-slate-300 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-900"></textarea>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'المحتوى النصي الاختياري (HTML)', en: 'Rich Content Body (Sanitized)', fr: 'Contenu principal' }) }}</label>
                            <textarea v-model="form.translations[loc].content_html" rows="4" class="w-full rounded-2xl border border-slate-300 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-900"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Visual No-Code Section Builder -->
                <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4 dark:border-slate-800">
                        <div>
                            <h2 class="flex items-center gap-2 text-base font-extrabold text-asbu-primary dark:text-white">
                                <Layers class="h-4.5 w-4.5 text-asbu-gold" />
                                <span>{{ pick({ ar: 'منشئ الأقسام المرئي (دون كتابة كود)', en: 'Visual Page Section Builder (No-Code)', fr: 'Constructeur visuel de sections' }) }}</span>
                            </h2>
                            <p class="mt-0.5 text-xs text-slate-500">
                                {{ pick({ ar: 'أضف أقساماً، عدّل عناوينها باللغات الثلاث، أعد ترتيبها أو أخفِها قبل النشر.', en: 'Add component blocks, edit AR/EN/FR text, reorder, toggle visibility, or remove cleanly.', fr: 'Ajoutez des blocs, réordonnez, masquez ou supprimez sans code.' }) }}
                            </p>
                        </div>
                    </div>

                    <!-- Add Section Palette Buttons -->
                    <div class="mb-5 flex flex-wrap gap-2">
                        <button
                            v-for="bt in BLOCK_TYPES"
                            :key="bt.type"
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-2xl border border-asbu-primary/25 bg-asbu-primary/5 px-3 py-2 text-xs font-bold text-asbu-primary transition hover:border-asbu-gold hover:bg-asbu-gold/15 dark:border-slate-700 dark:bg-slate-800 dark:text-amber-200"
                            @click="addSection(bt.type)"
                        >
                            <Plus class="h-3.5 w-3.5" />
                            <span>{{ pick(bt) }}</span>
                        </button>
                    </div>

                    <div v-if="form.sections.length === 0" class="rounded-2xl border border-dashed border-slate-300 p-8 text-center text-xs text-slate-500 dark:border-slate-700">
                        {{ pick({ ar: 'لا توجد أقسام مضافة بعد. انقر على أي مكون أعلاه لإضافته إلى الصفحة.', en: 'No section blocks yet. Click any block above to append it.', fr: 'Aucune section. Cliquez ci-dessus pour ajouter un bloc.' }) }}
                    </div>

                    <div v-else class="space-y-4">
                        <div
                            v-for="(sec, idx) in form.sections"
                            :key="sec.id"
                            class="rounded-2xl border p-4 transition"
                            :class="sec.visible ? 'border-slate-200 bg-slate-50/70 dark:border-slate-700 dark:bg-slate-900/60' : 'border-dashed border-amber-300 bg-amber-50/30 opacity-75 dark:border-amber-700/50'"
                        >
                            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="rounded-lg bg-asbu-primary px-2 py-0.5 font-mono text-[10px] font-bold text-white">#{{ idx + 1 }}</span>
                                    <span class="text-xs font-extrabold text-slate-800 dark:text-slate-100">
                                        {{ sec.type }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" class="rounded-lg bg-white p-1.5 text-slate-600 shadow-2xs hover:text-asbu-primary dark:bg-slate-800 dark:text-slate-300" @click="moveSection(idx, -1)">
                                        <ArrowUp class="h-3.5 w-3.5" />
                                    </button>
                                    <button type="button" class="rounded-lg bg-white p-1.5 text-slate-600 shadow-2xs hover:text-asbu-primary dark:bg-slate-800 dark:text-slate-300" @click="moveSection(idx, 1)">
                                        <ArrowDown class="h-3.5 w-3.5" />
                                    </button>
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1 rounded-lg bg-white px-2.5 py-1 text-[11px] font-bold shadow-2xs dark:bg-slate-800"
                                        @click="sec.visible = !sec.visible"
                                    >
                                        <Eye v-if="sec.visible" class="h-3.5 w-3.5 text-emerald-500" />
                                        <EyeOff v-else class="h-3.5 w-3.5 text-amber-500" />
                                        <span>{{ sec.visible ? pick({ ar: 'ظاهر', en: 'Visible', fr: 'Visible' }) : pick({ ar: 'مخفي', en: 'Hidden', fr: 'Masqué' }) }}</span>
                                    </button>
                                    <button type="button" class="rounded-lg bg-rose-50 p-1.5 text-rose-600 hover:bg-rose-100" @click="removeSection(idx)">
                                        <Trash2 class="h-3.5 w-3.5" />
                                    </button>
                                </div>
                            </div>

                            <div class="grid gap-2.5 sm:grid-cols-3">
                                <input v-model="sec.title_ar" dir="rtl" :placeholder="pick({ ar: 'العنوان (عربي)', en: 'Title (AR)', fr: 'Titre (AR)' })" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                                <input v-model="sec.title_en" dir="ltr" :placeholder="pick({ ar: 'العنوان (إنجليزي)', en: 'Title (EN)', fr: 'Titre (EN)' })" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                                <input v-model="sec.title_fr" dir="ltr" :placeholder="pick({ ar: 'العنوان (فرنسي)', en: 'Title (FR)', fr: 'Titre (FR)' })" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                                <input v-model="sec.subtitle_ar" dir="rtl" :placeholder="pick({ ar: 'الوصف (عربي)', en: 'Subtitle (AR)', fr: 'Sous-titre (AR)' })" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                                <input v-model="sec.subtitle_en" dir="ltr" :placeholder="pick({ ar: 'الوصف (إنجليزي)', en: 'Subtitle (EN)', fr: 'Sous-titre (EN)' })" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                                <input v-model="sec.subtitle_fr" dir="ltr" :placeholder="pick({ ar: 'الوصف (فرنسي)', en: 'Subtitle (FR)', fr: 'Sous-titre (FR)' })" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right/End Column: Publishing Workflow & Revisions History -->
            <aside class="space-y-6 xl:col-span-4">
                <div v-if="page" class="rounded-3xl border border-slate-200/80 bg-white/90 p-5 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                    <h3 class="mb-3 text-sm font-extrabold text-asbu-primary dark:text-white">
                        {{ pick({ ar: 'دورة اعتماد ونشر الصفحة', en: 'Editorial Publishing Workflow', fr: 'Flux de publication' }) }}
                    </h3>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" class="inline-flex items-center justify-center gap-1 rounded-xl bg-amber-500/15 px-3 py-2 text-xs font-bold text-amber-800 dark:text-amber-200" @click="transitionStatus('in_review')">
                            <Send class="h-3.5 w-3.5" />
                            <span>{{ adminDict.dashboard.statuses.in_review }}</span>
                        </button>
                        <button type="button" class="inline-flex items-center justify-center gap-1 rounded-xl bg-cyan-500/15 px-3 py-2 text-xs font-bold text-cyan-800 dark:text-cyan-200" @click="transitionStatus('approved')">
                            <CheckCircle2 class="h-3.5 w-3.5" />
                            <span>{{ adminDict.dashboard.statuses.approved }}</span>
                        </button>
                        <button type="button" class="col-span-2 inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-2.5 text-xs font-extrabold text-white shadow-xs" @click="transitionStatus('published')">
                            <CheckCircle2 class="h-4 w-4" />
                            <span>{{ pick({ ar: 'نشر التعديلات على الموقع العام', en: 'Publish Page Live', fr: 'Publier maintenant' }) }}</span>
                        </button>
                    </div>
                </div>

                <!-- Revisions Rollback History -->
                <div v-if="page" class="rounded-3xl border border-slate-200/80 bg-white/90 p-5 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                    <h3 class="mb-3 flex items-center gap-2 text-sm font-extrabold text-asbu-primary dark:text-white">
                        <History class="h-4 w-4 text-asbu-gold" />
                        <span>{{ pick({ ar: 'سجل الإصدارات والاستعادة', en: 'Revisions & Version Restore', fr: 'Historique et restauration' }) }}</span>
                    </h3>
                    <div class="max-h-96 space-y-2.5 overflow-y-auto text-xs">
                        <div
                            v-for="rev in page.revisions"
                            :key="rev.id"
                            class="flex items-center justify-between gap-2 rounded-2xl border border-slate-100 bg-slate-50/80 p-3 dark:border-slate-800 dark:bg-slate-900/60"
                        >
                            <div class="min-w-0">
                                <div class="font-bold text-slate-900 dark:text-white">
                                    v{{ rev.version }} ({{ rev.locale.toUpperCase() }}) · {{ rev.title }}
                                </div>
                                <div class="text-[11px] text-slate-500">{{ rev.editor }} · {{ rev.createdAt }}</div>
                            </div>
                            <button
                                type="button"
                                class="inline-flex shrink-0 items-center gap-1 rounded-xl bg-white px-2.5 py-1.5 text-[11px] font-bold text-asbu-primary ring-1 ring-slate-200 hover:border-asbu-gold dark:bg-slate-800 dark:text-asbu-gold dark:ring-slate-700"
                                @click="router.post(`/admin/pages/${page.id}/revisions/${rev.id}/restore`)"
                            >
                                <RotateCcw class="h-3 w-3" />
                                <span>{{ pick({ ar: 'استعادة', en: 'Restore', fr: 'Restaurer' }) }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</template>
