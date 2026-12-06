<script setup lang="ts">
import { reactive, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { CalendarDays, FileDown, FileText, Mail, MessageSquareReply, Plus, Save, Send, Trash2 } from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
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
const viewMode = ref<'cards' | 'table'>('table');
const replyingId = ref<number | null>(null);

const replyForm = useForm({
    reply_message: '',
    status: 'resolved',
});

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
            :subtitle="pick({ ar: 'إدارة الرزنامة الإعلامية والتقارير والمنشورات PDF والرد المباشر على مراسلات الزوار.', en: 'Manage calendar events, PDF reports, and visitor inquiries with direct email reply.', fr: 'Gérez le calendrier, les rapports PDF et répondez directement aux demandes.' })"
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

        <!-- TAB 1: Events CRUD -->
        <div v-show="activeTab === 'events'" class="space-y-6">
            <form class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95" @submit.prevent="eventForm.post('/admin/events', { onSuccess: () => eventForm.reset() })">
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
                </div>
                <button type="submit" class="mt-4 inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                    <Plus class="h-4 w-4" />
                    <span>{{ pick({ ar: 'حفظ الفعالية', en: 'Save Event', fr: 'Enregistrer' }) }}</span>
                </button>
            </form>

            <div v-if="viewMode === 'table'" class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead>
                            <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white">
                                <th class="px-4 py-3 text-start">{{ pick({ ar: 'التاريخ', en: 'Date', fr: 'Date' }) }}</th>
                                <th class="px-4 py-3 text-start">{{ pick({ ar: 'العنوان (عربي)', en: 'Title AR', fr: 'Titre AR' }) }}</th>
                                <th class="px-4 py-3 text-start">{{ pick({ ar: 'الموقع', en: 'Location', fr: 'Lieu' }) }}</th>
                                <th class="px-4 py-3 text-center">{{ pick({ ar: 'الحالة', en: 'Status', fr: 'Statut' }) }}</th>
                                <th class="px-4 py-3 text-end">{{ pick({ ar: 'حفظ / حذف', en: 'Actions', fr: 'Actions' }) }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            <tr v-for="ev in eventDrafts" :key="ev.id" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                                <td class="px-3 py-2.5"><input v-model="ev.starts_at" type="date" class="rounded-xl border border-slate-200 px-2.5 py-1.5 dark:border-slate-700 dark:bg-slate-900" /></td>
                                <td class="px-3 py-2.5"><input v-model="ev.title_ar" dir="rtl" class="w-full min-w-[180px] rounded-xl border border-slate-200 px-3 py-1.5 dark:border-slate-700 dark:bg-slate-900" /></td>
                                <td class="px-3 py-2.5"><input v-model="ev.location" class="w-32 rounded-xl border border-slate-200 px-2.5 py-1.5 dark:border-slate-700 dark:bg-slate-900" /></td>
                                <td class="px-3 py-2.5 text-center">
                                    <select v-model="ev.status" class="rounded-xl border border-slate-200 px-2.5 py-1.5 font-bold dark:border-slate-700 dark:bg-slate-900">
                                        <option value="upcoming">upcoming</option>
                                        <option value="past">past</option>
                                    </select>
                                </td>
                                <td class="px-4 py-2.5 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3 py-1.5 font-bold text-white hover:bg-emerald-700" @click="router.put(`/admin/events/${ev.id}`, ev)">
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

            <div v-else class="grid gap-4 md:grid-cols-2">
                <div v-for="ev in eventDrafts" :key="ev.id" class="space-y-3 rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                    <div class="flex items-center justify-between gap-2">
                        <input v-model="ev.starts_at" type="date" class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                        <select v-model="ev.status" class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900">
                            <option value="upcoming">upcoming</option>
                            <option value="past">past</option>
                        </select>
                    </div>
                    <input v-model="ev.title_ar" dir="rtl" class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="ev.location" class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                        <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3.5 py-1.5 text-xs font-bold text-white" @click="router.put(`/admin/events/${ev.id}`, ev)">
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

        <!-- TAB 2: Publications & PDF Reports CRUD -->
        <div v-show="activeTab === 'publications'" class="space-y-6">
            <form class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95" @submit.prevent="pubForm.post('/admin/publications', { onSuccess: () => pubForm.reset() })">
                <h2 class="mb-4 text-sm font-extrabold text-asbu-primary dark:text-white">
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

            <div class="grid gap-3 md:grid-cols-2">
                <div v-for="pub in pubDrafts" :key="pub.id" class="flex flex-wrap items-center gap-2 rounded-3xl border border-slate-200/80 bg-white/95 p-4 shadow-xs dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                    <input v-model.number="pub.published_year" type="number" class="w-20 rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="pub.title_ar" dir="rtl" class="flex-1 min-w-[160px] rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900" />
                    <a v-if="pub.downloadUrl" :href="pub.downloadUrl" target="_blank" rel="noopener noreferrer" class="rounded-xl border border-sky-200 bg-sky-50 p-2 text-sky-700 hover:bg-sky-600 hover:text-white">
                        <FileDown class="h-4 w-4" />
                    </a>
                    <button type="button" class="rounded-xl bg-emerald-600 p-2 text-white hover:bg-emerald-700" @click="router.put(`/admin/publications/${pub.id}`, pub)">
                        <Save class="h-3.5 w-3.5" />
                    </button>
                    <button type="button" class="rounded-xl border border-rose-200 bg-rose-50 p-2 text-rose-700 hover:bg-rose-600 hover:text-white" @click="router.delete(`/admin/publications/${pub.id}`)">
                        <Trash2 class="h-3.5 w-3.5" />
                    </button>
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
