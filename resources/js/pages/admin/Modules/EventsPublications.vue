<script setup lang="ts">
import { reactive, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    CalendarDays,
    FileDown,
    FileText,
    Image as ImageIcon,
    Mail,
    MessageSquareReply,
    Plus,
    Save,
    Send,
    Trash2,
    Upload,
} from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    events: Array<{
        id: number;
        date: string | null;
        status: string;
        featuredMediaId: number | null;
        imageUrl: string | null;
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
        coverMediaId: number | null;
        coverUrl: string | null;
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
    clearedImages: Array<{ id: number; title: string; url: string | null }>;
    inquiries: Array<{ id: number; name: string; email: string; subject: string; message: string; status: string; created_at: string }>;
}>();

const { adminDict, pick } = useAdminLocale();
const activeTab = ref<'events' | 'publications' | 'inquiries'>('events');
const viewMode = ref<'cards' | 'table'>('cards');
const replyingId = ref<number | null>(null);

const replyForm = useForm({
    reply_message: '',
    status: 'resolved',
});

const eventForm = useForm<{
    starts_at: string;
    status: string;
    featured_media_id: number | null;
    image_file: File | null;
    title_ar: string;
    title_en: string;
    title_fr: string;
    location: string;
    event_type: string;
}>({
    starts_at: '2027-02-15',
    status: 'upcoming',
    featured_media_id: null,
    image_file: null,
    title_ar: '',
    title_en: '',
    title_fr: '',
    location: 'Algiers',
    event_type: 'Coordination Meeting',
});

const pubForm = useForm<{
    publication_type: string;
    published_year: number;
    file_media_id: number | null;
    cover_media_id: number | null;
    image_file: File | null;
    title_ar: string;
    title_en: string;
    title_fr: string;
    summary_ar: string;
    summary_en: string;
    summary_fr: string;
}>({
    publication_type: 'report',
    published_year: 2026,
    file_media_id: null,
    cover_media_id: null,
    image_file: null,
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
        featured_media_id: e.featuredMediaId,
        imageUrl: e.imageUrl,
        image_file: null as File | null,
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
        cover_media_id: p.coverMediaId,
        coverUrl: p.coverUrl,
        image_file: null as File | null,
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

function submitNewEvent(): void {
    eventForm.post('/admin/events', {
        forceFormData: true,
        onSuccess: () => eventForm.reset('title_ar', 'title_en', 'title_fr', 'image_file', 'featured_media_id'),
    });
}

function saveEvent(ev: (typeof eventDrafts)[number]): void {
    router.post(
        `/admin/events/${ev.id}`,
        {
            _method: 'put',
            starts_at: ev.starts_at,
            status: ev.status,
            featured_media_id: ev.featured_media_id,
            image_file: ev.image_file,
            title_ar: ev.title_ar,
            title_en: ev.title_en,
            title_fr: ev.title_fr,
            location: ev.location,
            event_type: ev.event_type,
        },
        {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                ev.image_file = null;
            },
        },
    );
}

function submitNewPub(): void {
    pubForm.post('/admin/publications', {
        forceFormData: true,
        onSuccess: () => pubForm.reset('title_ar', 'title_en', 'title_fr', 'summary_ar', 'summary_en', 'summary_fr', 'image_file', 'cover_media_id'),
    });
}

function savePublication(pub: (typeof pubDrafts)[number]): void {
    router.post(
        `/admin/publications/${pub.id}`,
        {
            _method: 'put',
            publication_type: pub.publication_type,
            published_year: pub.published_year,
            file_media_id: pub.file_media_id,
            cover_media_id: pub.cover_media_id,
            image_file: pub.image_file,
            is_published: pub.is_published,
            title_ar: pub.title_ar,
            title_en: pub.title_en,
            title_fr: pub.title_fr,
            summary_ar: pub.summary_ar,
            summary_en: pub.summary_en,
            summary_fr: pub.summary_fr,
        },
        {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                pub.image_file = null;
            },
        },
    );
}

function imageUrlById(id: number | null, fallback: string | null): string | null {
    if (id !== null) {
        const match = props.clearedImages.find((img) => img.id === id);
        if (match?.url) return match.url;
    }
    return fallback;
}

function submitReply(inqId: number): void {
    replyForm.post(`/admin/inquiries/${inqId}/reply`, {
        preserveScroll: true,
        onSuccess: () => {
            replyingId.value = null;
            replyForm.reset('reply_message');
        },
    });
}
</script>

<template>
    <Head :title="adminDict.modules.eventsTitle" />

    <div class="space-y-6">
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="CalendarDays"
            accent="amber"
            :title="adminDict.nav.events"
            :subtitle="pick({ ar: 'إدارة الرزنامة الإعلامية والتقارير PDF مع رفع أو اختيار الصور والرد المباشر على المراسلات.', en: 'Manage calendar events, PDF reports with cover photos (upload or select), and direct inquiry replies.', fr: 'Gérez événements, rapports PDF avec visuels et réponses aux demandes.' })"
            :stats="[
                { label: pick({ ar: 'الفعاليات', en: 'Events', fr: 'Événements' }), value: events.length, tone: 'amber' },
                { label: pick({ ar: 'التقارير PDF', en: 'PDFs', fr: 'Rapports' }), value: publications.length, tone: 'emerald' },
                { label: pick({ ar: 'المراسلات', en: 'Inquiries', fr: 'Demandes' }), value: inquiries.length, tone: 'rose' },
            ]"
        />

        <!-- Section Switcher Tabs -->
        <div class="flex flex-wrap gap-2">
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-2xl border px-4 py-2.5 text-xs font-extrabold transition"
                :class="activeTab === 'events' ? 'border-asbu-primary bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white shadow-sm' : 'border-slate-200 bg-white text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200'"
                @click="activeTab = 'events'"
            >
                <CalendarDays class="h-4 w-4" />
                <span>{{ adminDict.modules.eventsListHeading }} ({{ events.length }})</span>
            </button>
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-2xl border px-4 py-2.5 text-xs font-extrabold transition"
                :class="activeTab === 'publications' ? 'border-asbu-primary bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white shadow-sm' : 'border-slate-200 bg-white text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200'"
                @click="activeTab = 'publications'"
            >
                <FileText class="h-4 w-4" />
                <span>{{ pick({ ar: 'التقارير والمنشورات PDF', en: 'Reports & PDF Publications', fr: 'Rapports & PDF' }) }} ({{ publications.length }})</span>
            </button>
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-2xl border px-4 py-2.5 text-xs font-extrabold transition"
                :class="activeTab === 'inquiries' ? 'border-asbu-primary bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white shadow-sm' : 'border-slate-200 bg-white text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200'"
                @click="activeTab = 'inquiries'"
            >
                <Mail class="h-4 w-4" />
                <span>{{ adminDict.modules.inquiriesHeading }} ({{ inquiries.length }})</span>
            </button>
        </div>

        <!-- TAB 1: Events CRUD with Image Library Picker & Direct Image Upload -->
        <div v-show="activeTab === 'events'" class="space-y-6">
            <form class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95" @submit.prevent="submitNewEvent">
                <h2 class="mb-4 text-sm font-extrabold text-asbu-primary dark:text-white">{{ adminDict.modules.eventsAddHeading }}</h2>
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

                    <select v-model="eventForm.featured_media_id" class="rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                        <option :value="null">{{ pick({ ar: '-- اختيار صورة من المكتبة --', en: '-- Pick Cover Image --', fr: '-- Choisir image --' }) }}</option>
                        <option v-for="img in clearedImages" :key="img.id" :value="img.id">{{ img.title }}</option>
                    </select>

                    <label class="flex cursor-pointer items-center justify-between gap-2 rounded-2xl border border-dashed border-asbu-secondary/50 bg-sky-50/60 px-3 py-2 text-xs font-bold text-asbu-primary hover:border-asbu-gold sm:col-span-2 dark:border-slate-700 dark:bg-slate-900 dark:text-sky-300">
                        <span class="inline-flex items-center gap-2 truncate">
                            <Upload class="h-4 w-4 shrink-0 text-asbu-gold" />
                            <span class="truncate">
                                {{ eventForm.image_file ? eventForm.image_file.name : pick({ ar: 'أو رفع صورة جديدة للفعالية مباشرة (PNG / JPG / WEBP)', en: 'Or upload new event cover photo directly', fr: 'Ou téléverser une image directement' }) }}
                            </span>
                        </span>
                        <input type="file" accept="image/*" class="hidden" @change="(e) => { eventForm.image_file = (e.target as HTMLInputElement).files?.[0] ?? null; }" />
                    </label>
                </div>
                <button type="submit" :disabled="eventForm.processing" class="mt-4 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                    <Plus class="h-4 w-4" />
                    <span>{{ pick({ ar: 'حفظ الفعالية والصورة', en: 'Save Event & Photo', fr: 'Enregistrer' }) }}</span>
                </button>
            </form>

            <!-- Events TABLE View -->
            <div v-if="viewMode === 'table'" class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead>
                            <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white">
                                <th class="px-4 py-3 text-start">{{ pick({ ar: 'الصورة', en: 'Image', fr: 'Image' }) }}</th>
                                <th class="px-4 py-3 text-start">{{ pick({ ar: 'التاريخ', en: 'Date', fr: 'Date' }) }}</th>
                                <th class="px-4 py-3 text-start">{{ pick({ ar: 'العنوان (عربي)', en: 'Title AR', fr: 'Titre AR' }) }}</th>
                                <th class="px-4 py-3 text-start">{{ pick({ ar: 'صورة جديدة / من المكتبة', en: 'Cover Asset', fr: 'Image' }) }}</th>
                                <th class="px-4 py-3 text-center">{{ pick({ ar: 'الحالة', en: 'Status', fr: 'Statut' }) }}</th>
                                <th class="px-4 py-3 text-end">{{ pick({ ar: 'حفظ / حذف', en: 'Actions', fr: 'Actions' }) }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            <tr v-for="ev in eventDrafts" :key="ev.id" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-2.5">
                                    <img
                                        :src="imageUrlById(ev.featured_media_id, ev.imageUrl) || '/images/editorial/cooperation-summit.webp'"
                                        alt=""
                                        class="h-11 w-16 rounded-xl border border-slate-200 object-cover dark:border-slate-700"
                                    />
                                </td>
                                <td class="px-3 py-2.5"><input v-model="ev.starts_at" type="date" class="rounded-xl border border-slate-200 px-2.5 py-1.5 dark:border-slate-700 dark:bg-slate-900" /></td>
                                <td class="px-3 py-2.5"><input v-model="ev.title_ar" dir="rtl" class="w-full min-w-[160px] rounded-xl border border-slate-200 px-3 py-1.5 dark:border-slate-700 dark:bg-slate-900" /></td>
                                <td class="px-3 py-2.5">
                                    <div class="flex flex-col gap-1">
                                        <select v-model="ev.featured_media_id" class="w-44 rounded-xl border border-slate-200 px-2 py-1 text-[11px] dark:border-slate-700 dark:bg-slate-900">
                                            <option :value="null">— Default —</option>
                                            <option v-for="img in clearedImages" :key="img.id" :value="img.id">{{ img.title }}</option>
                                        </select>
                                        <label class="inline-flex cursor-pointer items-center gap-1 text-[11px] font-bold text-sky-700 hover:underline dark:text-sky-300">
                                            <Upload class="h-3 w-3" />
                                            <span>{{ ev.image_file ? ev.image_file.name : pick({ ar: 'رفع صورة...', en: 'Upload photo...', fr: 'Importer...' }) }}</span>
                                            <input type="file" accept="image/*" class="hidden" @change="(e) => { ev.image_file = (e.target as HTMLInputElement).files?.[0] ?? null; }" />
                                        </label>
                                    </div>
                                </td>
                                <td class="px-3 py-2.5 text-center">
                                    <select v-model="ev.status" class="rounded-xl border border-slate-200 px-2.5 py-1.5 font-bold dark:border-slate-700 dark:bg-slate-900">
                                        <option value="upcoming">upcoming</option>
                                        <option value="past">past</option>
                                    </select>
                                </td>
                                <td class="px-4 py-2.5 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3 py-1.5 font-bold text-white hover:bg-emerald-700" @click="saveEvent(ev)">
                                            <Save class="h-3.5 w-3.5" />
                                            <span>{{ adminDict.ui.save }}</span>
                                        </button>
                                        <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="router.delete(`/admin/events/${ev.id}`)">
                                            <Trash2 class="h-3.5 w-3.5" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Events CARDS View -->
            <div v-else class="grid gap-4 md:grid-cols-2">
                <div v-for="ev in eventDrafts" :key="ev.id" class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                    <div class="relative h-36 bg-slate-900">
                        <img
                            :src="imageUrlById(ev.featured_media_id, ev.imageUrl) || '/images/editorial/cooperation-summit.webp'"
                            alt=""
                            class="h-full w-full object-cover"
                        />
                        <label class="absolute bottom-2.5 end-2.5 inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-slate-950/80 px-3 py-1.5 text-[11px] font-bold text-white backdrop-blur hover:bg-asbu-gold hover:text-slate-950">
                            <Upload class="h-3.5 w-3.5" />
                            <span>{{ ev.image_file ? ev.image_file.name : pick({ ar: 'رفع / تغيير الصورة', en: 'Upload / Change Photo', fr: 'Changer image' }) }}</span>
                            <input type="file" accept="image/*" class="hidden" @change="(e) => { ev.image_file = (e.target as HTMLInputElement).files?.[0] ?? null; }" />
                        </label>
                    </div>
                    <div class="space-y-2.5 p-5">
                        <div class="flex items-center justify-between gap-2">
                            <input v-model="ev.starts_at" type="date" class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                            <select v-model="ev.status" class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900">
                                <option value="upcoming">upcoming</option>
                                <option value="past">past</option>
                            </select>
                        </div>
                        <input v-model="ev.title_ar" dir="rtl" class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900" />
                        <div class="grid gap-2 sm:grid-cols-2">
                            <input v-model="ev.location" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                            <select v-model="ev.featured_media_id" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900">
                                <option :value="null">— Image from library —</option>
                                <option v-for="img in clearedImages" :key="img.id" :value="img.id">{{ img.title }}</option>
                            </select>
                        </div>
                        <div class="flex justify-end gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                            <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3.5 py-1.5 text-xs font-bold text-white" @click="saveEvent(ev)">
                                <Save class="h-3.5 w-3.5" />
                                <span>{{ adminDict.ui.save }}</span>
                            </button>
                            <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="router.delete(`/admin/events/${ev.id}`)">
                                <Trash2 class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: Publications & PDF Reports CRUD with Cover Photo -->
        <div v-show="activeTab === 'publications'" class="space-y-6">
            <form class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95" @submit.prevent="submitNewPub">
                <h2 class="mb-4 text-sm font-extrabold text-asbu-primary dark:text-white">
                    {{ pick({ ar: 'إضافة تقرير أو منشور PDF جديد مع صورة غلاف', en: 'Add Report / PDF Publication with Cover Image', fr: 'Ajouter une publication PDF avec visuel' }) }}
                </h2>
                <div class="grid gap-3 sm:grid-cols-3">
                    <select v-model="pubForm.publication_type" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                        <option value="report">Report / تقرير</option>
                        <option value="study">Study / دراسة</option>
                        <option value="charter">Charter / ميثاق</option>
                    </select>
                    <input v-model.number="pubForm.published_year" type="number" min="1980" max="2100" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <select v-model="pubForm.file_media_id" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                        <option :value="null">{{ pick({ ar: '-- إرفاق ملف PDF من الوسائط --', en: '-- Attach Cleared PDF --', fr: '-- Joindre un PDF --' }) }}</option>
                        <option v-for="doc in clearedDocs" :key="doc.id" :value="doc.id">{{ doc.title }}</option>
                    </select>

                    <input v-model="pubForm.title_ar" required :placeholder="pick({ ar: 'العنوان (عربي)', en: 'Title (AR)', fr: 'Titre (AR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="pubForm.title_en" dir="ltr" required :placeholder="pick({ ar: 'العنوان (إنجليزي)', en: 'Title (EN)', fr: 'Titre (EN)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="pubForm.title_fr" dir="ltr" required :placeholder="pick({ ar: 'العنوان (فرنسي)', en: 'Title (FR)', fr: 'Titre (FR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />

                    <select v-model="pubForm.cover_media_id" class="rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                        <option :value="null">{{ pick({ ar: '-- اختيار صورة غلاف من المكتبة --', en: '-- Pick Cover Image --', fr: '-- Choisir image --' }) }}</option>
                        <option v-for="img in clearedImages" :key="img.id" :value="img.id">{{ img.title }}</option>
                    </select>

                    <label class="flex cursor-pointer items-center justify-between gap-2 rounded-2xl border border-dashed border-asbu-secondary/50 bg-sky-50/60 px-3 py-2 text-xs font-bold text-asbu-primary hover:border-asbu-gold sm:col-span-2 dark:border-slate-700 dark:bg-slate-900 dark:text-sky-300">
                        <span class="inline-flex items-center gap-2 truncate">
                            <ImageIcon class="h-4 w-4 shrink-0 text-asbu-gold" />
                            <span class="truncate">
                                {{ pubForm.image_file ? pubForm.image_file.name : pick({ ar: 'أو رفع صورة غلاف جديدة للمنشور (PNG / JPG / WEBP)', en: 'Or upload new publication cover photo directly', fr: 'Ou téléverser une couverture' }) }}
                            </span>
                        </span>
                        <input type="file" accept="image/*" class="hidden" @change="(e) => { pubForm.image_file = (e.target as HTMLInputElement).files?.[0] ?? null; }" />
                    </label>
                </div>
                <button type="submit" :disabled="pubForm.processing" class="mt-4 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                    <Plus class="h-4 w-4" />
                    <span>{{ pick({ ar: 'نشر المنشور وصورته', en: 'Save Publication & Cover', fr: 'Enregistrer' }) }}</span>
                </button>
            </form>

            <!-- Publications Cards/Rows -->
            <div class="grid gap-4 md:grid-cols-2">
                <div v-for="pub in pubDrafts" :key="pub.id" class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                    <div class="relative h-36 bg-slate-900">
                        <img
                            :src="imageUrlById(pub.cover_media_id, pub.coverUrl) || '/images/official/asbu-center-hq.webp'"
                            alt=""
                            class="h-full w-full object-cover"
                        />
                        <label class="absolute bottom-2.5 end-2.5 inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-slate-950/80 px-3 py-1.5 text-[11px] font-bold text-white backdrop-blur hover:bg-asbu-gold hover:text-slate-950">
                            <Upload class="h-3.5 w-3.5" />
                            <span>{{ pub.image_file ? pub.image_file.name : pick({ ar: 'رفع / تغيير الغلاف', en: 'Upload / Change Cover', fr: 'Changer image' }) }}</span>
                            <input type="file" accept="image/*" class="hidden" @change="(e) => { pub.image_file = (e.target as HTMLInputElement).files?.[0] ?? null; }" />
                        </label>
                    </div>
                    <div class="space-y-2.5 p-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <input v-model.number="pub.published_year" type="number" class="w-20 rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900" />
                            <input v-model="pub.title_ar" dir="rtl" class="flex-1 min-w-[160px] rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900" />
                        </div>
                        <select v-model="pub.cover_media_id" class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900">
                            <option :value="null">— Cover photo from library —</option>
                            <option v-for="img in clearedImages" :key="img.id" :value="img.id">{{ img.title }}</option>
                        </select>
                        <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                            <a v-if="pub.downloadUrl" :href="pub.downloadUrl" target="_blank" rel="noopener noreferrer" class="rounded-xl border border-sky-200 bg-sky-50 p-2 text-sky-700 hover:bg-sky-600 hover:text-white">
                                <FileDown class="h-4 w-4" />
                            </a>
                            <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-emerald-700" @click="savePublication(pub)">
                                <Save class="h-3.5 w-3.5" />
                                <span>{{ adminDict.ui.save }}</span>
                            </button>
                            <button type="button" class="rounded-xl border border-rose-200 bg-rose-50 p-2 text-rose-700 hover:bg-rose-600 hover:text-white" @click="router.delete(`/admin/publications/${pub.id}`)">
                                <Trash2 class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: Inquiries Management + Direct Reply -->
        <div v-show="activeTab === 'inquiries'" class="grid gap-4 md:grid-cols-2">
            <div v-for="inq in inquiries" :key="inq.id" class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                <div class="space-y-1.5 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-extrabold text-asbu-primary dark:text-white">{{ inq.subject }} — {{ inq.name }}</span>
                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold" :class="inq.status === 'resolved' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'">{{ inq.status }}</span>
                    </div>
                    <div dir="ltr" class="font-mono text-[11px] text-slate-500">{{ inq.email }}</div>
                    <p class="mt-2 leading-relaxed text-slate-700 dark:text-slate-300">{{ inq.message }}</p>

                    <div v-if="replyingId === inq.id" class="mt-3 space-y-2 rounded-2xl border border-sky-200 bg-sky-50/70 p-3 dark:border-sky-800 dark:bg-sky-950/40">
                        <textarea v-model="replyForm.reply_message" rows="2" required :placeholder="pick({ ar: 'نص الرد وإرسال إشعار...', en: 'Reply message...', fr: 'Réponse...' })" class="w-full rounded-xl border border-slate-300 bg-white p-2 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                        <div class="flex justify-end gap-2">
                            <button type="button" class="rounded-xl bg-emerald-600 px-3 py-1.5 font-bold text-white" @click="submitReply(inq.id)">
                                <Send class="inline h-3 w-3 me-1" />{{ adminDict.ui.send }}
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                    <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-bold text-sky-700 hover:bg-sky-600 hover:text-white" @click="replyingId = replyingId === inq.id ? null : inq.id">
                        <MessageSquareReply class="h-3.5 w-3.5" />
                        <span>{{ pick({ ar: 'رد وإشعار', en: 'Reply', fr: 'Répondre' }) }}</span>
                    </button>
                    <button type="button" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-600 hover:text-white" @click="router.delete(`/admin/inquiries/${inq.id}`)">
                        <Trash2 class="h-3.5 w-3.5" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
