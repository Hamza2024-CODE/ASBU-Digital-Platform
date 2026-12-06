<script setup lang="ts">
import { reactive, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { CalendarDays, FileDown, FileText, Mail, Plus, Save, Trash2 } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    events: Array<{
        id: number;
        date: string | null;
        status: string;
        title: string;
        titleAr: string;
        titleEn: string;
        titleFr: string;
        location: string;
        eventType: string;
    }>;
    publications: Array<{
        id: number;
        year: number;
        type: string;
        rightsStatus: string;
        isPublished: boolean;
        fileMediaId: number | null;
        downloadUrl: string | null;
        title: string;
        titleAr: string;
        titleEn: string;
        titleFr: string;
        summaryAr: string;
        summaryEn: string;
        summaryFr: string;
    }>;
    clearedDocs: Array<{ id: number; title: string }>;
    inquiries: Array<{ id: number; name: string; email: string; subject: string; message: string; status: string; created_at: string }>;
}>();

const { adminDict, pick } = useAdminLocale();
const activeTab = ref<'events' | 'publications' | 'inquiries'>('events');

const eventForm = useForm({
    starts_at: '2027-02-15',
    status: 'upcoming',
    title_ar: '',
    title_en: '',
    title_fr: '',
    location: 'Algiers',
    event_type: 'Coordination Meeting',
});

const pubForm = useForm({
    publication_type: 'report',
    published_year: 2026,
    file_media_id: null as number | null,
    title_ar: '',
    title_en: '',
    title_fr: '',
    summary_ar: '',
    summary_en: '',
    summary_fr: '',
});

const eventDrafts = reactive(
    props.events.map((e) => ({
        id: e.id,
        starts_at: e.date || '2027-01-01',
        status: e.status,
        title_ar: e.titleAr || e.title,
        title_en: e.titleEn || e.title,
        title_fr: e.titleFr || e.title,
        location: e.location || 'Algiers',
        event_type: e.eventType || 'Coordination Meeting',
    })),
);

const pubDrafts = reactive(
    props.publications.map((p) => ({
        id: p.id,
        publication_type: p.type,
        published_year: p.year,
        file_media_id: p.fileMediaId,
        is_published: p.isPublished,
        downloadUrl: p.downloadUrl,
        title_ar: p.titleAr || p.title,
        title_en: p.titleEn || p.title,
        title_fr: p.titleFr || p.title,
        summary_ar: p.summaryAr,
        summary_en: p.summaryEn,
        summary_fr: p.summaryFr,
    })),
);
</script>

<template>
    <Head :title="adminDict.modules.eventsTitle" />

    <div class="space-y-6">
        <!-- Section Switcher Tabs -->
        <div class="flex flex-wrap gap-2">
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-extrabold transition"
                :class="activeTab === 'events' ? 'bg-asbu-primary text-white shadow-sm' : 'bg-white text-slate-700 dark:bg-slate-900 dark:text-slate-200'"
                @click="activeTab = 'events'"
            >
                <CalendarDays class="h-4 w-4" />
                <span>{{ adminDict.modules.eventsListHeading }} ({{ events.length }})</span>
            </button>
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-extrabold transition"
                :class="activeTab === 'publications' ? 'bg-asbu-primary text-white shadow-sm' : 'bg-white text-slate-700 dark:bg-slate-900 dark:text-slate-200'"
                @click="activeTab = 'publications'"
            >
                <FileText class="h-4 w-4" />
                <span>{{ pick({ ar: 'التقارير والمنشورات PDF', en: 'Reports & PDF Publications', fr: 'Rapports & PDF' }) }} ({{ publications.length }})</span>
            </button>
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-extrabold transition"
                :class="activeTab === 'inquiries' ? 'bg-asbu-primary text-white shadow-sm' : 'bg-white text-slate-700 dark:bg-slate-900 dark:text-slate-200'"
                @click="activeTab = 'inquiries'"
            >
                <Mail class="h-4 w-4" />
                <span>{{ adminDict.modules.inquiriesHeading }} ({{ inquiries.length }})</span>
            </button>
        </div>

        <!-- TAB 1: Events CRUD -->
        <div v-show="activeTab === 'events'" class="space-y-6">
            <form class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90" @submit.prevent="eventForm.post('/admin/events', { onSuccess: () => eventForm.reset() })">
                <h1 class="mb-4 text-lg font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.eventsAddHeading }}</h1>
                <div class="grid gap-3 sm:grid-cols-3">
                    <input v-model="eventForm.starts_at" type="date" required class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <select v-model="eventForm.status" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                        <option value="upcoming">{{ pick({ ar: 'قادم', en: 'Upcoming', fr: 'À venir' }) }}</option>
                        <option value="past">{{ pick({ ar: 'سابق', en: 'Past', fr: 'Passé' }) }}</option>
                    </select>
                    <input v-model="eventForm.location" required :placeholder="pick({ ar: 'الموقع', en: 'Location', fr: 'Lieu' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="eventForm.title_ar" required :placeholder="pick({ ar: 'العنوان (عربي)', en: 'Title (AR)', fr: 'Titre (AR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="eventForm.title_en" dir="ltr" required :placeholder="pick({ ar: 'العنوان (إنجليزي)', en: 'Title (EN)', fr: 'Titre (EN)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="eventForm.title_fr" dir="ltr" required :placeholder="pick({ ar: 'العنوان (فرنسي)', en: 'Title (FR)', fr: 'Titre (FR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <button type="submit" class="mt-4 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                    <Plus class="h-4 w-4" />
                    <span>{{ pick({ ar: 'حفظ الفعالية', en: 'Save Event', fr: 'Enregistrer' }) }}</span>
                </button>
            </form>

            <div class="space-y-3">
                <div v-for="ev in eventDrafts" :key="ev.id" class="flex flex-wrap items-center gap-2 rounded-2xl border border-slate-200/80 bg-white/90 p-4 dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                    <input v-model="ev.starts_at" type="date" class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="ev.title_ar" dir="rtl" class="flex-1 min-w-[160px] rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="ev.location" class="w-36 rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <select v-model="ev.status" class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900">
                        <option value="upcoming">upcoming</option>
                        <option value="past">past</option>
                    </select>
                    <button type="button" class="rounded-xl bg-asbu-primary p-2 text-white" @click="router.put(`/admin/events/${ev.id}`, ev)">
                        <Save class="h-3.5 w-3.5" />
                    </button>
                    <button type="button" class="rounded-xl bg-rose-50 p-2 text-rose-600 hover:bg-rose-100" @click="router.delete(`/admin/events/${ev.id}`)">
                        <Trash2 class="h-3.5 w-3.5" />
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB 2: Publications & PDF Reports CRUD -->
        <div v-show="activeTab === 'publications'" class="space-y-6">
            <form class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90" @submit.prevent="pubForm.post('/admin/publications', { onSuccess: () => pubForm.reset() })">
                <h2 class="mb-4 text-lg font-extrabold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'إضافة تقرير أو منشور PDF جديد', en: 'Add Report / PDF Publication', fr: 'Ajouter une publication PDF' }) }}
                </h2>
                <div class="grid gap-3 sm:grid-cols-3">
                    <select v-model="pubForm.publication_type" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                        <option value="report">Report / تقرير</option>
                        <option value="document">Technical Doc / وثيقة تقنية</option>
                        <option value="guide">Guide / دليل إرشادي</option>
                    </select>
                    <input v-model.number="pubForm.published_year" type="number" min="1980" max="2100" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <select v-model="pubForm.file_media_id" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                        <option :value="null">{{ pick({ ar: '-- إرفاق ملف PDF من الوسائط --', en: '-- Attach Cleared PDF --', fr: '-- Joindre un PDF --' }) }}</option>
                        <option v-for="doc in clearedDocs" :key="doc.id" :value="doc.id">{{ doc.title }}</option>
                    </select>
                    <input v-model="pubForm.title_ar" required :placeholder="pick({ ar: 'العنوان (عربي)', en: 'Title (AR)', fr: 'Titre (AR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="pubForm.title_en" dir="ltr" required :placeholder="pick({ ar: 'العنوان (إنجليزي)', en: 'Title (EN)', fr: 'Titre (EN)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="pubForm.title_fr" dir="ltr" required :placeholder="pick({ ar: 'العنوان (فرنسي)', en: 'Title (FR)', fr: 'Titre (FR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <button type="submit" class="mt-4 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                    <Plus class="h-4 w-4" />
                    <span>{{ pick({ ar: 'نشر المنشور', en: 'Save Publication', fr: 'Enregistrer' }) }}</span>
                </button>
            </form>

            <div class="space-y-3">
                <div v-for="pub in pubDrafts" :key="pub.id" class="flex flex-wrap items-center gap-2 rounded-2xl border border-slate-200/80 bg-white/90 p-4 dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                    <input v-model.number="pub.published_year" type="number" class="w-20 rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="pub.title_ar" dir="rtl" class="flex-1 min-w-[180px] rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <a v-if="pub.downloadUrl" :href="pub.downloadUrl" target="_blank" rel="noopener noreferrer" class="rounded-xl bg-emerald-50 p-2 text-emerald-700 dark:bg-emerald-950/50">
                        <FileDown class="h-4 w-4" />
                    </a>
                    <button type="button" class="rounded-xl bg-asbu-primary p-2 text-white" @click="router.put(`/admin/publications/${pub.id}`, pub)">
                        <Save class="h-3.5 w-3.5" />
                    </button>
                    <button type="button" class="rounded-xl bg-rose-50 p-2 text-rose-600 hover:bg-rose-100" @click="router.delete(`/admin/publications/${pub.id}`)">
                        <Trash2 class="h-3.5 w-3.5" />
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB 3: Inquiries Management -->
        <div v-show="activeTab === 'inquiries'" class="space-y-3">
            <div v-for="inq in inquiries" :key="inq.id" class="flex flex-wrap items-start justify-between gap-4 rounded-3xl border border-slate-200/80 bg-white/90 p-5 shadow-xs dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                <div class="space-y-1 text-xs">
                    <div class="text-sm font-extrabold text-asbu-primary dark:text-white">{{ inq.subject }} — {{ inq.name }}</div>
                    <div dir="ltr" class="font-mono text-slate-500">{{ inq.email }}</div>
                    <p class="mt-2 leading-relaxed text-slate-700 dark:text-slate-300">{{ inq.message }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <select
                        :value="inq.status"
                        class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900"
                        @change="(e) => router.patch(`/admin/inquiries/${inq.id}`, { status: (e.target as HTMLSelectElement).value })"
                    >
                        <option value="new">New</option>
                        <option value="in_progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                    </select>
                    <button type="button" class="rounded-xl bg-rose-50 p-2 text-rose-600 hover:bg-rose-100" @click="router.delete(`/admin/inquiries/${inq.id}`)">
                        <Trash2 class="h-4 w-4" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
