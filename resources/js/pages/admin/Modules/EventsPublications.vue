<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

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
    <Head title="Events, Reports & Inbox — ASBU Admin" />

    <div class="space-y-6">
        <form class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark" @submit.prevent="eventForm.post('/admin/events', { onSuccess: () => eventForm.reset() })">
            <h1 class="mb-4 text-lg font-bold text-slate-900 dark:text-white">Add Calendar Event</h1>
            <div class="grid gap-3 sm:grid-cols-3">
                <input v-model="eventForm.starts_at" type="date" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <select v-model="eventForm.status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                    <option value="upcoming">Upcoming</option>
                    <option value="past">Past</option>
                </select>
                <input v-model="eventForm.location" required placeholder="Location" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="eventForm.title_ar" required placeholder="Title (AR)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="eventForm.title_en" required placeholder="Title (EN)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
                <input v-model="eventForm.title_fr" required placeholder="Title (FR)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900" />
            </div>
            <button type="submit" class="mt-4 rounded-xl bg-asbu-primary px-5 py-2 text-xs font-bold text-white">Save Event</button>
        </form>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <h2 class="mb-3 text-base font-bold">Calendar Events ({{ events.length }})</h2>
                <ul class="space-y-2 text-xs">
                    <li v-for="e in events" :key="e.id" class="rounded-lg bg-slate-50 p-3 dark:bg-slate-900">
                        <div class="font-bold">{{ e.title }}</div>
                        <div class="text-slate-500">{{ e.date }} · {{ e.location }} ({{ e.status }})</div>
                    </li>
                </ul>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <h2 class="mb-3 text-base font-bold">Contact Inquiries ({{ inquiries.length }})</h2>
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
