<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Bell,
    CheckCheck,
    Mail,
    MessageSquareReply,
    Send,
    Sparkles,
    Trash2,
} from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    notifications: Array<{
        id: number;
        senderName: string;
        recipientScope: string;
        recipientTarget: string | null;
        channel: string;
        severity: 'info' | 'success' | 'warning' | 'urgent';
        subject: string;
        body: string;
        isRead: boolean;
        emailedAt: string | null;
        createdAt: string | null;
    }>;
    inquiries: Array<{
        id: number;
        name: string;
        email: string;
        organization: string | null;
        subject: string;
        message: string;
        status: string;
        createdAt: string | null;
    }>;
    staffUsers: Array<{ id: number; name: string; email: string }>;
    roles: Array<{ id: number; slug: string; name_ar: string; name_en: string }>;
}>();

const { adminDict, pick } = useAdminLocale();
const viewMode = ref<'cards' | 'table'>('cards');
const activeTab = ref<'alerts' | 'inquiries'>('alerts');

const composeForm = useForm({
    recipient_scope: 'all_admins',
    recipient_target: '',
    channel: 'both',
    severity: 'info',
    subject: '',
    body: '',
});

const replyingToId = ref<number | null>(null);
const replyForm = useForm({
    reply_message: '',
    status: 'resolved',
});

const unreadCount = computed(() => props.notifications.filter((n) => !n.isRead).length);
const newInquiriesCount = computed(() => props.inquiries.filter((i) => i.status === 'new').length);

function submitNotification(): void {
    composeForm.post('/admin/notifications', {
        preserveScroll: true,
        onSuccess: () => composeForm.reset('subject', 'body', 'recipient_target'),
    });
}

function sendReply(inquiryId: number): void {
    replyForm.post(`/admin/inquiries/${inquiryId}/reply`, {
        preserveScroll: true,
        onSuccess: () => {
            replyingToId.value = null;
            replyForm.reset('reply_message');
        },
    });
}

function severityClasses(sev: string): string {
    if (sev === 'urgent') return 'bg-rose-100 text-rose-800 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800';
    if (sev === 'warning') return 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800';
    if (sev === 'success') return 'bg-emerald-100 text-emerald-800 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800';
    return 'bg-sky-100 text-sky-800 border-sky-200 dark:bg-sky-950/60 dark:text-sky-300 dark:border-sky-800';
}

function statusPillClass(status: string): string {
    if (status === 'resolved') return 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300';
    if (status === 'in_progress') return 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300';
    return 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300';
}
</script>

<template>
    <Head :title="adminDict.nav.notifications" />

    <div class="space-y-6">
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="Bell"
            accent="gold"
            :title="adminDict.ui.notificationsCenter"
            :subtitle="pick({ ar: 'إرسال الإشعارات والرسائل الداخلية والبريدية للفريق، ومتابعة استفسارات الزوار والرد عليها مباشرة.', en: 'Send internal alerts or email broadcasts to staff and reply directly to portal inquiries.', fr: 'Diffusez des alertes internes/e-mails et répondez aux demandes des visiteurs.' })"
            :badge="pick({ ar: 'تواصل فوري', en: 'Live Messaging', fr: 'Messagerie live' })"
            :stats="[
                { label: pick({ ar: 'إجمالي الإشعارات', en: 'Total Alerts', fr: 'Alertes' }), value: notifications.length, tone: 'navy' },
                { label: pick({ ar: 'غير مقروء', en: 'Unread', fr: 'Non lus' }), value: unreadCount, tone: unreadCount > 0 ? 'amber' : 'emerald' },
                { label: pick({ ar: 'استفسارات جديدة', en: 'New Inquiries', fr: 'Nouveaux' }), value: newInquiriesCount, tone: newInquiriesCount > 0 ? 'rose' : 'sky' },
            ]"
        >
            <template #actions>
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-extrabold text-emerald-800 transition hover:bg-emerald-100 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300"
                    @click="router.post('/admin/notifications/read-all')"
                >
                    <CheckCheck class="h-4 w-4" />
                    <span>{{ adminDict.ui.markAllRead }}</span>
                </button>
            </template>
        </AdminPageHeader>

        <!-- Compose & Send Message / Alert Card -->
        <form
            class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-[#0E1A2E]/95"
            @submit.prevent="submitNotification"
        >
            <div class="mb-4 flex items-center gap-2 border-b border-slate-100 pb-3 dark:border-slate-800">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-sky-600 text-white">
                    <Sparkles class="h-4 w-4" />
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-asbu-primary dark:text-white">
                        {{ pick({ ar: 'إرسال رسالة أو إشعار جديد', en: 'Send New Alert or Email Message', fr: 'Envoyer un nouveau message / alerte' }) }}
                    </h2>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'المستلمون', en: 'Recipients', fr: 'Destinataires' }) }}</label>
                    <select v-model="composeForm.recipient_scope" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-bold dark:border-slate-700 dark:bg-slate-900">
                        <option value="all_admins">{{ pick({ ar: 'جميع المدراء والمحررين', en: 'All Staff & Admins', fr: 'Tout le staff' }) }}</option>
                        <option value="role">{{ pick({ ar: 'حسب الدور الوظيفي', en: 'By Role', fr: 'Par rôle' }) }}</option>
                        <option value="user">{{ pick({ ar: 'موظف محدد', en: 'Specific User', fr: 'Utilisateur précis' }) }}</option>
                        <option value="external_email">{{ pick({ ar: 'بريد إلكتروني خارجي', en: 'External Email', fr: 'E-mail externe' }) }}</option>
                    </select>
                </div>

                <div v-if="composeForm.recipient_scope === 'role'">
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'اختر الدور', en: 'Select Role', fr: 'Choisir un rôle' }) }}</label>
                    <select v-model="composeForm.recipient_target" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-bold dark:border-slate-700 dark:bg-slate-900">
                        <option value="">—</option>
                        <option v-for="r in roles" :key="r.slug" :value="r.slug">{{ r.name_ar }} ({{ r.name_en }})</option>
                    </select>
                </div>

                <div v-else-if="composeForm.recipient_scope === 'user'">
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'اختر الموظف', en: 'Select User', fr: 'Choisir utilisateur' }) }}</label>
                    <select v-model="composeForm.recipient_target" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-bold dark:border-slate-700 dark:bg-slate-900">
                        <option value="">—</option>
                        <option v-for="u in staffUsers" :key="u.id" :value="u.email">{{ u.name }} ({{ u.email }})</option>
                    </select>
                </div>

                <div v-else-if="composeForm.recipient_scope === 'external_email'">
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'البريد المستهدف', en: 'Target Email', fr: 'E-mail cible' }) }}</label>
                    <input v-model="composeForm.recipient_target" dir="ltr" type="email" required placeholder="partner@example.org" class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'قناة الإرسال', en: 'Channel', fr: 'Canal' }) }}</label>
                    <select v-model="composeForm.channel" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-bold dark:border-slate-700 dark:bg-slate-900">
                        <option value="both">{{ pick({ ar: 'إشعار داخلي + بريد إلكتروني', en: 'Internal + Email', fr: 'Interne + E-mail' }) }}</option>
                        <option value="internal">{{ pick({ ar: 'إشعار داخل لوحة الإدارة فقط', en: 'Internal Only', fr: 'Interne seul' }) }}</option>
                        <option value="email">{{ pick({ ar: 'بريد إلكتروني فقط', en: 'Email Only', fr: 'E-mail seul' }) }}</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'الأولوية واللون', en: 'Severity', fr: 'Priorité' }) }}</label>
                    <select v-model="composeForm.severity" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-bold dark:border-slate-700 dark:bg-slate-900">
                        <option value="info">{{ pick({ ar: 'معلومة (أزرق)', en: 'Info (Blue)', fr: 'Info (Bleu)' }) }}</option>
                        <option value="success">{{ pick({ ar: 'اعتماد / نجاح (أخضر)', en: 'Success (Green)', fr: 'Succès (Vert)' }) }}</option>
                        <option value="warning">{{ pick({ ar: 'تنبيه هام (برتقالي)', en: 'Warning (Amber)', fr: 'Alerte (Ambre)' }) }}</option>
                        <option value="urgent">{{ pick({ ar: 'عاجل (أحمر)', en: 'Urgent (Red)', fr: 'Urgent (Rouge)' }) }}</option>
                    </select>
                </div>

                <div class="sm:col-span-2 lg:col-span-4">
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'عنوان الرسالة / الإشعار', en: 'Subject', fr: 'Objet' }) }}</label>
                    <input v-model="composeForm.subject" required :placeholder="pick({ ar: 'مثال: تحديث جدول النشرات الإخبارية المسائية', en: 'e.g. Evening News Bulletin Schedule Update', fr: 'Ex. Mise à jour du programme' })" class="w-full rounded-2xl border border-slate-300 px-4 py-2 text-xs font-bold dark:border-slate-700 dark:bg-slate-900" />
                </div>

                <div class="sm:col-span-2 lg:col-span-4">
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'نص الرسالة', en: 'Message Body', fr: 'Contenu' }) }}</label>
                    <textarea v-model="composeForm.body" rows="3" required :placeholder="pick({ ar: 'اكتب نص الإشعار أو الرسالة الرسمية...', en: 'Write notification or email body...', fr: 'Rédigez le message...' })" class="w-full rounded-2xl border border-slate-300 px-4 py-2.5 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                </div>
            </div>

            <button
                type="submit"
                :disabled="composeForm.processing"
                class="mt-4 inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-indigo-600 via-asbu-secondary to-sky-600 px-6 py-2.5 text-xs font-extrabold text-white shadow-md transition hover:-translate-y-0.5 disabled:opacity-60"
            >
                <Send class="h-4 w-4" />
                <span>{{ pick({ ar: 'إرسال الرسالة والإشعار الآن', en: 'Send Message & Alert', fr: 'Envoyer maintenant' }) }}</span>
            </button>
        </form>

        <!-- Sub-tabs: Alerts vs Visitor Inquiries -->
        <div class="flex flex-wrap gap-2">
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-extrabold transition"
                :class="activeTab === 'alerts' ? 'bg-asbu-primary text-white shadow-sm' : 'bg-white text-slate-700 dark:bg-slate-900 dark:text-slate-200'"
                @click="activeTab = 'alerts'"
            >
                <Bell class="h-4 w-4 text-asbu-gold" />
                <span>{{ pick({ ar: 'سجل الإشعارات والرسائل', en: 'Notifications Feed', fr: 'Journal des alertes' }) }} ({{ notifications.length }})</span>
            </button>
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-extrabold transition"
                :class="activeTab === 'inquiries' ? 'bg-asbu-primary text-white shadow-sm' : 'bg-white text-slate-700 dark:bg-slate-900 dark:text-slate-200'"
                @click="activeTab = 'inquiries'"
            >
                <Mail class="h-4 w-4 text-sky-500" />
                <span>{{ pick({ ar: 'استفسارات الزوار والرد المباشر', en: 'Visitor Inquiries & Replies', fr: 'Demandes & Réponses' }) }} ({{ inquiries.length }})</span>
            </button>
        </div>

        <!-- TAB 1: NOTIFICATIONS (Cards or Table) -->
        <template v-if="activeTab === 'alerts'">
            <div v-if="viewMode === 'cards'" class="grid gap-4 md:grid-cols-2">
                <div
                    v-for="n in notifications"
                    :key="n.id"
                    class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm transition hover:border-asbu-gold/60 dark:border-slate-800 dark:bg-[#0E1A2E]/95"
                >
                    <div>
                        <div class="mb-2.5 flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-extrabold uppercase" :class="severityClasses(n.severity)">
                                {{ n.severity }} · {{ n.channel }}
                            </span>
                            <span dir="ltr" class="font-mono text-[11px] text-slate-400">{{ n.createdAt }}</span>
                        </div>
                        <h3 class="text-sm font-extrabold text-asbu-primary dark:text-white">{{ n.subject }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ n.body }}</p>
                        <div class="mt-3 text-[11px] text-slate-500">
                            {{ pick({ ar: 'المرسل:', en: 'From:', fr: 'De :' }) }} <strong>{{ n.senderName }}</strong>
                            · {{ pick({ ar: 'الهدف:', en: 'Target:', fr: 'Cible :' }) }} <span class="font-mono">{{ n.recipientTarget || n.recipientScope }}</span>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                        <button
                            v-if="!n.isRead"
                            type="button"
                            class="inline-flex items-center gap-1 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-100 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300"
                            @click="router.post(`/admin/notifications/${n.id}/read`)"
                        >
                            <CheckCheck class="h-3.5 w-3.5" />
                            <span>{{ pick({ ar: 'مقروء', en: 'Mark Read', fr: 'Lu' }) }}</span>
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-600 hover:text-white dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-300"
                            @click="router.delete(`/admin/notifications/${n.id}`)"
                        >
                            <Trash2 class="h-3.5 w-3.5" />
                            <span>{{ adminDict.ui.delete }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <div v-else class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead>
                            <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white">
                                <th class="px-4 py-3 text-start">{{ pick({ ar: 'الموضوع والرسالة', en: 'Subject & Body', fr: 'Objet' }) }}</th>
                                <th class="px-4 py-3 text-start">{{ pick({ ar: 'المستلم / القناة', en: 'Target / Channel', fr: 'Cible / Canal' }) }}</th>
                                <th class="px-4 py-3 text-center">{{ pick({ ar: 'الأولوية', en: 'Severity', fr: 'Priorité' }) }}</th>
                                <th class="px-4 py-3 text-start">{{ pick({ ar: 'التوقيت', en: 'Timestamp', fr: 'Date' }) }}</th>
                                <th class="px-4 py-3 text-end">{{ pick({ ar: 'إجراءات', en: 'Actions', fr: 'Actions' }) }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            <tr v-for="n in notifications" :key="`tbl-${n.id}`" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3">
                                    <div class="font-extrabold text-asbu-primary dark:text-white">{{ n.subject }}</div>
                                    <div class="mt-0.5 line-clamp-2 max-w-md text-[11px] text-slate-500">{{ n.body }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold">{{ n.recipientTarget || n.recipientScope }}</div>
                                    <div class="text-[11px] text-slate-400">{{ n.channel }} · {{ n.senderName }}</div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="rounded-full border px-2.5 py-0.5 text-[10px] font-extrabold uppercase" :class="severityClasses(n.severity)">
                                        {{ n.severity }}
                                    </span>
                                </td>
                                <td dir="ltr" class="px-4 py-3 font-mono text-[11px] text-slate-500">{{ n.createdAt }}</td>
                                <td class="px-4 py-3 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            v-if="!n.isRead"
                                            type="button"
                                            class="inline-flex items-center gap-1 rounded-xl border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 font-bold text-emerald-700 hover:bg-emerald-100"
                                            @click="router.post(`/admin/notifications/${n.id}/read`)"
                                        >
                                            <CheckCheck class="h-3.5 w-3.5" />
                                        </button>
                                        <button
                                            type="button"
                                            class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 font-bold text-rose-700 hover:bg-rose-600 hover:text-white"
                                            @click="router.delete(`/admin/notifications/${n.id}`)"
                                        >
                                            <Trash2 class="h-3.5 w-3.5" />
                                            <span>{{ adminDict.ui.delete }}</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        <!-- TAB 2: VISITOR INQUIRIES (With Reply & Send Email!) -->
        <template v-else>
            <div v-if="viewMode === 'cards'" class="grid gap-4 md:grid-cols-2">
                <div
                    v-for="inq in inquiries"
                    :key="inq.id"
                    class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95"
                >
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-2">
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-extrabold" :class="statusPillClass(inq.status)">
                                {{ inq.status }}
                            </span>
                            <span dir="ltr" class="font-mono text-[11px] text-slate-400">{{ inq.email }}</span>
                        </div>
                        <h3 class="text-sm font-extrabold text-asbu-primary dark:text-white">{{ inq.subject }} — {{ inq.name }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ inq.message }}</p>

                        <!-- Inline Reply Box -->
                        <div v-if="replyingToId === inq.id" class="mt-4 space-y-2 rounded-2xl border border-sky-200 bg-sky-50/70 p-3 dark:border-sky-800 dark:bg-sky-950/40">
                            <textarea
                                v-model="replyForm.reply_message"
                                rows="3"
                                required
                                :placeholder="pick({ ar: 'اكتب الرد لإرساله عبر البريد وحفظ إشعار...', en: 'Write email reply...', fr: 'Rédiger votre réponse...' })"
                                class="w-full rounded-xl border border-slate-300 bg-white p-2.5 text-xs dark:border-slate-700 dark:bg-slate-900"
                            ></textarea>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <select v-model="replyForm.status" class="rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900">
                                    <option value="in_progress">{{ pick({ ar: 'قيد المعالجة', en: 'In Progress', fr: 'En cours' }) }}</option>
                                    <option value="resolved">{{ pick({ ar: 'تم الحل والإغلاق', en: 'Resolved', fr: 'Résolu' }) }}</option>
                                </select>
                                <div class="flex gap-1.5">
                                    <button type="button" class="rounded-xl bg-slate-200 px-3 py-1.5 text-xs font-bold text-slate-700" @click="replyingToId = null">
                                        {{ pick({ ar: 'إلغاء', en: 'Cancel', fr: 'Annuler' }) }}
                                    </button>
                                    <button type="button" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3.5 py-1.5 text-xs font-extrabold text-white" @click="sendReply(inq.id)">
                                        <Send class="h-3.5 w-3.5" />
                                        <span>{{ pick({ ar: 'إرسال الرد', en: 'Send Reply', fr: 'Envoyer' }) }}</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-bold text-sky-700 hover:bg-sky-600 hover:text-white dark:border-sky-800 dark:bg-sky-950/50 dark:text-sky-300"
                            @click="replyingToId = replyingToId === inq.id ? null : inq.id"
                        >
                            <MessageSquareReply class="h-3.5 w-3.5" />
                            <span>{{ pick({ ar: 'رد بالبريد', en: 'Reply', fr: 'Répondre' }) }}</span>
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-600 hover:text-white dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-300"
                            @click="router.delete(`/admin/inquiries/${inq.id}`)"
                        >
                            <Trash2 class="h-3.5 w-3.5" />
                            <span>{{ adminDict.ui.delete }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <div v-else class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead>
                            <tr class="bg-gradient-to-r from-asbu-primary to-asbu-secondary text-white">
                                <th class="px-4 py-3 text-start">{{ pick({ ar: 'المرسل', en: 'Sender', fr: 'Expéditeur' }) }}</th>
                                <th class="px-4 py-3 text-start">{{ pick({ ar: 'الموضوع والرسالة', en: 'Subject & Message', fr: 'Sujet' }) }}</th>
                                <th class="px-4 py-3 text-center">{{ pick({ ar: 'الحالة', en: 'Status', fr: 'Statut' }) }}</th>
                                <th class="px-4 py-3 text-end">{{ pick({ ar: 'إجراءات', en: 'Actions', fr: 'Actions' }) }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            <tr v-for="inq in inquiries" :key="`inq-tbl-${inq.id}`" class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-900 dark:text-white">{{ inq.name }}</div>
                                    <div dir="ltr" class="font-mono text-[11px] text-slate-500">{{ inq.email }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-extrabold text-asbu-primary dark:text-white">{{ inq.subject }}</div>
                                    <div class="mt-0.5 line-clamp-2 max-w-md text-[11px] text-slate-500">{{ inq.message }}</div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <select
                                        :value="inq.status"
                                        class="rounded-xl border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-bold dark:border-slate-700 dark:bg-slate-900"
                                        @change="(e) => router.patch(`/admin/inquiries/${inq.id}`, { status: (e.target as HTMLSelectElement).value })"
                                    >
                                        <option value="new">New</option>
                                        <option value="in_progress">In Progress</option>
                                        <option value="resolved">Resolved</option>
                                    </select>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            class="inline-flex items-center gap-1 rounded-xl border border-sky-200 bg-sky-50 px-2.5 py-1.5 font-bold text-sky-700 hover:bg-sky-600 hover:text-white"
                                            @click="
                                                activeTab = 'inquiries';
                                                viewMode = 'cards';
                                                replyingToId = inq.id;
                                            "
                                        >
                                            <MessageSquareReply class="h-3.5 w-3.5" />
                                            <span>{{ pick({ ar: 'رد', en: 'Reply', fr: 'Répondre' }) }}</span>
                                        </button>
                                        <button
                                            type="button"
                                            class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 font-bold text-rose-700 hover:bg-rose-600 hover:text-white"
                                            @click="router.delete(`/admin/inquiries/${inq.id}`)"
                                        >
                                            <Trash2 class="h-3.5 w-3.5" />
                                            <span>{{ adminDict.ui.delete }}</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>
    </div>
</template>
