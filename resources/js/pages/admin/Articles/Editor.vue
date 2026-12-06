<script setup lang="ts">
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { FileText, Save, Send, MessageSquare } from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    article: null | {
        id: number;
        status: string;
        category_id: number | null;
        featured_media_id: number | null;
        content_scope: string;
        is_featured: boolean;
        is_breaking: boolean;
        public_clearance_confirmed: boolean;
        reading_time_minutes: number;
        scheduled_at: string | null;
        translations: Record<'ar' | 'en' | 'fr', { title: string; slug: string; excerpt: string; content_html: string; translation_status: string }>;
        workflows: Array<{ id: number; from: string | null; to: string; actor: string | null; note: string | null; at: string | null }>;
        revisionsCount: number;
        comments: Array<{ id: number; author: string | null; comment: string; at: string | null }>;
    };
    categories: Array<{ id: number; name: string }>;
    clearedMedia: Array<{ id: number; title: string; url: string | null }>;
}>();

const { adminDict, pick } = useAdminLocale();
const activeLocaleTab = ref<'ar' | 'en' | 'fr'>('ar');

const form = useForm({
    category_id: props.article?.category_id ?? props.categories[0]?.id ?? null,
    featured_media_id: props.article?.featured_media_id ?? null,
    content_scope: props.article?.content_scope ?? 'institutional_news',
    is_featured: props.article?.is_featured ?? false,
    is_breaking: props.article?.is_breaking ?? false,
    public_clearance_confirmed: props.article?.public_clearance_confirmed ?? false,
    reading_time_minutes: props.article?.reading_time_minutes ?? 3,
    translations: props.article?.translations ?? {
        ar: { title: '', slug: '', excerpt: '', content_html: '', translation_status: 'draft' },
        en: { title: '', slug: '', excerpt: '', content_html: '', translation_status: 'draft' },
        fr: { title: '', slug: '', excerpt: '', content_html: '', translation_status: 'draft' },
    },
});

const workflowNote = ref('');
const scheduledAt = ref(props.article?.scheduled_at ?? '');
const commentForm = useForm({ comment: '' });

function saveArticle(): void {
    if (props.article) {
        form.put(`/admin/articles/${props.article.id}`);
    } else {
        form.post('/admin/articles');
    }
}

function transition(toStatus: string): void {
    if (!props.article) return;
    router.post(`/admin/articles/${props.article.id}/transition`, {
        to_status: toStatus,
        note: workflowNote.value || null,
        scheduled_at: toStatus === 'scheduled' ? scheduledAt.value : null,
    });
}
</script>

<template>
    <Head :title="article ? `${adminDict.modules.articleEditHeading} #${article.id}` : adminDict.modules.articleNewHeading" />

    <div class="space-y-6">
        <AdminPageHeader
            :icon="FileText"
            accent="indigo"
            :title="article ? `${adminDict.modules.articleEditHeading} #${article.id}` : adminDict.modules.articleNewHeading"
            :badge="article ? (adminDict.dashboard.statuses[article.status] || article.status) : undefined"
            :subtitle="pick({ ar: 'تحرير المحتوى بالعربية والإنجليزية والفرنسية مع ضبط مسار الاعتماد وتوثيق الحقوق.', en: 'Trilingual editorial workspace with workflow transitions and clearance tracking.', fr: 'Espace de rédaction trilingue avec validation éditoriale.' })"
        >
            <template #actions>
                <button type="button" :disabled="form.processing" class="inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm" @click="saveArticle">
                    <Save class="h-4 w-4" />
                    <span>{{ pick({ ar: 'حفظ المسودة والترجمات', en: 'Save Draft / Translations', fr: 'Enregistrer brouillon / traductions' }) }}</span>
                </button>
            </template>
        </AdminPageHeader>

        <form class="space-y-6 rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95" @submit.prevent="saveArticle">

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-semibold">Category</label>
                    <select v-model="form.category_id" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                        <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold">Content Scope (Phase 1 Policy)</label>
                    <select v-model="form.content_scope" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                        <option value="institutional_news">Institutional News</option>
                        <option value="service_info">Service Information</option>
                        <option value="activity_coverage">Activity Coverage</option>
                        <option value="cleared_report">Cleared Report</option>
                        <option value="member_restricted">Member Restricted (Never Public)</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold">Cleared Featured Media</label>
                    <select v-model="form.featured_media_id" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                        <option :value="null">— Default Emblem —</option>
                        <option v-for="m in clearedMedia" :key="m.id" :value="m.id">{{ m.title }}</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap gap-6 rounded-xl bg-slate-50 p-4 text-xs dark:bg-slate-900">
                <label class="inline-flex items-center gap-2 font-semibold">
                    <input v-model="form.public_clearance_confirmed" type="checkbox" class="rounded" />
                    <span>Public Rights Clearance Confirmed (Required to Publish)</span>
                </label>
                <label class="inline-flex items-center gap-2 font-semibold">
                    <input v-model="form.is_featured" type="checkbox" class="rounded" />
                    <span>Featured on Home</span>
                </label>
            </div>

            <!-- Trilingual Tabs -->
            <div class="flex gap-2 border-b border-slate-200 pb-2 dark:border-slate-800">
                <button
                    v-for="loc in (['ar', 'en', 'fr'] as const)"
                    :key="loc"
                    type="button"
                    class="rounded-lg px-4 py-1.5 text-xs font-bold uppercase"
                    :class="activeLocaleTab === loc ? 'bg-asbu-primary text-white' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300'"
                    @click="activeLocaleTab = loc"
                >
                    {{ loc }}
                </button>
            </div>

            <div v-for="loc in (['ar', 'en', 'fr'] as const)" v-show="activeLocaleTab === loc" :key="`tab-${loc}`" :dir="loc === 'ar' ? 'rtl' : 'ltr'" class="space-y-4">
                <div>
                    <label class="mb-1 block text-xs font-semibold">Title ({{ loc.toUpperCase() }})</label>
                    <input v-model="form.translations[loc].title" type="text" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold">URL Slug ({{ loc.toUpperCase() }})</label>
                    <input v-model="form.translations[loc].slug" type="text" dir="ltr" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 font-mono text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold">Excerpt ({{ loc.toUpperCase() }})</label>
                    <textarea v-model="form.translations[loc].excerpt" rows="2" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-900"></textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold">Body HTML (Sanitized server-side via allowlist) ({{ loc.toUpperCase() }})</label>
                    <textarea v-model="form.translations[loc].content_html" rows="6" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-900"></textarea>
                </div>
            </div>
        </form>

        <!-- Workflow Controls -->
        <div v-if="article" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
            <h2 class="mb-4 text-base font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.editorialWorkflowHeading }} ({{ article.revisionsCount }})</h2>
            <div class="mb-4 grid gap-3 sm:grid-cols-2">
                <input v-model="workflowNote" type="text" :placeholder="pick({ ar: 'ملاحظة التحويل التحريري...', en: 'Workflow transition note...', fr: 'Note de transition...' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="scheduledAt" type="datetime-local" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" class="rounded-xl bg-sky-600 px-3 py-2 text-xs font-bold text-white" @click="transition('in_review')">{{ pick({ ar: 'إرسال للمراجعة', en: 'Submit for Review', fr: 'Soumettre' }) }}</button>
                <button type="button" class="rounded-xl bg-amber-600 px-3 py-2 text-xs font-bold text-white" @click="transition('changes_requested')">{{ pick({ ar: 'طلب تعديل', en: 'Request Changes', fr: 'Demander révision' }) }}</button>
                <button type="button" class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-bold text-white" @click="transition('approved')">{{ pick({ ar: 'اعتماد', en: 'Approve', fr: 'Approuver' }) }}</button>
                <button type="button" class="rounded-xl bg-purple-600 px-3 py-2 text-xs font-bold text-white" @click="transition('scheduled')">{{ pick({ ar: 'جدولة النشر', en: 'Schedule', fr: 'Planifier' }) }}</button>
                <button type="button" class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-bold text-white" @click="transition('published')">{{ pick({ ar: 'نشر الآن', en: 'Publish Now', fr: 'Publier maintenant' }) }}</button>
                <button type="button" class="rounded-xl bg-slate-700 px-3 py-2 text-xs font-bold text-white" @click="transition('archived')">{{ pick({ ar: 'أرشفة', en: 'Archive', fr: 'Archiver' }) }}</button>
            </div>

            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div>
                    <h3 class="mb-2 text-xs font-bold uppercase text-slate-500">Transition History</h3>
                    <ul class="space-y-2 text-xs">
                        <li v-for="wf in article.workflows" :key="wf.id" class="rounded-lg bg-slate-50 p-2.5 dark:bg-slate-900">
                            <span class="font-bold">{{ wf.from || 'new' }} → {{ wf.to }}</span> by {{ wf.actor }} ({{ wf.at }})
                            <div v-if="wf.note" class="text-slate-500">{{ wf.note }}</div>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="mb-2 flex items-center gap-1 text-xs font-bold uppercase text-slate-500">
                        <MessageSquare class="h-3.5 w-3.5" />
                        <span>Editorial Notes</span>
                    </h3>
                    <form class="mb-3 flex gap-2" @submit.prevent="commentForm.post(`/admin/articles/${article.id}/comment`, { onSuccess: () => commentForm.reset() })">
                        <input v-model="commentForm.comment" type="text" required placeholder="Add review comment..." class="flex-1 rounded-lg border border-slate-300 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                        <button type="submit" class="rounded-lg bg-asbu-primary px-3 py-1.5 text-xs font-bold text-white">
                            <Send class="h-3.5 w-3.5" />
                        </button>
                    </form>
                    <ul class="space-y-2 text-xs">
                        <li v-for="c in article.comments" :key="c.id" class="rounded-lg bg-slate-50 p-2.5 dark:bg-slate-900">
                            <div class="font-bold">{{ c.author }} <span class="font-normal text-slate-400">({{ c.at }})</span></div>
                            <div>{{ c.comment }}</div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>
