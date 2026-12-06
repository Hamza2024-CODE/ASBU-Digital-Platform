<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const { adminDict, pick } = useAdminLocale();

defineProps<{
    events: Array<{ id: number; date: string | null; status: string; title: string; location: string }>;
    publications: Array<{ id: number; year: number; type: string; rightsStatus: string; title: string }>;
    inquiries: Array<{ id: number; name: string; email: string; subject: string; message: string; created_at: string }>;
}>();

const eventForm = useForm({
    starts_at: '2027-02-15',
    status: 'upcoming',
    title_ar: '',
    title_en: '',
    title_fr: '',
    location: 'Algiers',
    event_type: 'Coordination Meeting',
});
</script>

<template>
    <Head :title="adminDict.modules.eventsTitle" />

    <div class="space-y-6">
        <form class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90" @submit.prevent="eventForm.post('/admin/events', { onSuccess: () => eventForm.reset() })">
            <h1 class="mb-4 text-lg font-extrabold text-slate-900 dark:text-white">{{ adminDict.modules.eventsAddHeading }}</h1>
            <div class="grid gap-3 sm:grid-cols-3">
                <input v-model="eventForm.starts_at" type="date" required class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <select v-model="eventForm.status" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                    <option value="upcoming">{{ pick({ ar: 'قادم', en: 'Upcoming', fr: 'À venir' }) }}</option>
                    <option value="past">{{ pick({ ar: 'سابق', en: 'Past', fr: 'Passé' }) }}</option>
                </select>
                <input v-model="eventForm.location" required :placeholder="pick({ ar: 'الموقع', en: 'Location', fr: 'Lieu' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="eventForm.title_ar" required :placeholder="pick({ ar: 'العنوان (بالعربية)', en: 'Title (AR)', fr: 'Titre (AR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="eventForm.title_en" required :placeholder="pick({ ar: 'العنوان (بالإنجليزية)', en: 'Title (EN)', fr: 'Titre (EN)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="eventForm.title_fr" required :placeholder="pick({ ar: 'العنوان (بالفرنسية)', en: 'Title (FR)', fr: 'Titre (FR)' })" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
            </div>
            <button type="submit" class="mt-4 rounded-2xl bg-gradient-to-r from-asbu-primary to-asbu-secondary px-5 py-2.5 text-xs font-bold text-white shadow-sm">
                {{ pick({ ar: 'حفظ الفعالية', en: 'Save Event', fr: 'Enregistrer' }) }}
            </button>
        </form>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                <h2 class="mb-3 text-base font-extrabold">{{ adminDict.modules.eventsListHeading }} ({{ events.length }})</h2>
                <ul class="space-y-2 text-xs">
                    <li v-for="e in events" :key="e.id" class="rounded-2xl bg-slate-50 p-3 dark:bg-slate-900">
                        <div class="font-bold">{{ e.title }}</div>
                        <div class="text-slate-500">{{ e.date }} · {{ e.location }} ({{ e.status }})</div>
                    </li>
                </ul>
            </div>

            <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/90">
                <h2 class="mb-3 text-base font-extrabold">{{ adminDict.modules.inquiriesHeading }} ({{ inquiries.length }})</h2>
                <ul class="space-y-2 text-xs">
                    <li v-for="inq in inquiries" :key="inq.id" class="rounded-lg bg-slate-50 p-3 dark:bg-slate-900">
                        <div class="font-bold">{{ inq.subject }} — {{ inq.name }}</div>
                        <div class="text-slate-500">{{ inq.email }}</div>
                        <p class="mt-1">{{ inq.message }}</p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>
