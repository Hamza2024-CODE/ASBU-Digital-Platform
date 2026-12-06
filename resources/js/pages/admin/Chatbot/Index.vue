<script setup lang="ts">
import { computed, reactive, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Bot,
    CheckCircle2,
    Edit3,
    Headset,
    MessageSquareText,
    Plus,
    Power,
    Save,
    Send,
    SlidersHorizontal,
    Sparkles,
    Trash2,
} from '@lucide/vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { useAdminLocale } from '@/composables/useAdminLocale';

defineOptions({ layout: AdminLayout });

interface QaItem {
    id: number;
    category: 'general' | 'exchange' | 'technical' | 'events' | 'publications' | string;
    keywords_ar: string;
    keywords_en: string;
    keywords_fr: string;
    question_ar: string;
    question_en: string;
    question_fr: string;
    answer_ar: string;
    answer_en: string;
    answer_fr: string;
    action_label_ar: string;
    action_label_en: string;
    action_label_fr: string;
    action_url: string;
    sort_order: number;
    is_active: boolean;
    hit_count: number;
}

interface ConvMessage {
    id: number;
    senderType: 'visitor' | 'bot' | 'admin';
    adminName: string | null;
    body: string;
    escalated: boolean;
    createdAt: string | null;
}

interface ConversationRow {
    id: number;
    sessionToken: string;
    locale: string;
    visitorName: string | null;
    visitorEmail: string | null;
    visitorOrganization: string | null;
    status: string;
    unreadByAdmin: boolean;
    lastMessageAt: string | null;
    createdAt: string | null;
    messages: ConvMessage[];
}

const props = defineProps<{
    chatbotSettings: Record<string, unknown>;
    qaItems: QaItem[];
    conversations: ConversationRow[];
    stats: {
        totalQa: number;
        activeQa: number;
        totalHits: number;
        totalConversations: number;
        needsAdminCount: number;
        totalMessages: number;
    };
}>();

const { adminDict, pick } = useAdminLocale();

const activeTab = ref<'inbox' | 'qa' | 'settings'>('inbox');
const viewMode = ref<'cards' | 'table'>('cards');
const selectedConvId = ref<number | null>(props.conversations[0]?.id ?? null);

const selectedConversation = computed(
    () => props.conversations.find((c) => c.id === selectedConvId.value) ?? props.conversations[0] ?? null,
);

const settingsForm = reactive({
    enabled: Boolean(props.chatbotSettings.enabled ?? true),
    allow_visitor_escalation: Boolean(props.chatbotSettings.allow_visitor_escalation ?? true),
    show_quick_prompts: Boolean(props.chatbotSettings.show_quick_prompts ?? true),
    accent_tone: String(props.chatbotSettings.accent_tone ?? 'navy_gold'),
    bot_name_ar: String(props.chatbotSettings.bot_name_ar ?? 'مساعد ASBU الرقمي'),
    bot_name_en: String(props.chatbotSettings.bot_name_en ?? 'ASBU Digital Assistant'),
    bot_name_fr: String(props.chatbotSettings.bot_name_fr ?? 'Assistant Numérique ASBU'),
    welcome_ar: String(props.chatbotSettings.welcome_ar ?? ''),
    welcome_en: String(props.chatbotSettings.welcome_en ?? ''),
    welcome_fr: String(props.chatbotSettings.welcome_fr ?? ''),
    offline_ar: String(props.chatbotSettings.offline_ar ?? ''),
    offline_en: String(props.chatbotSettings.offline_en ?? ''),
    offline_fr: String(props.chatbotSettings.offline_fr ?? ''),
});

function saveSettings(): void {
    router.put('/admin/chatbot/settings', settingsForm, { preserveScroll: true });
}

function quickToggleBot(): void {
    settingsForm.enabled = !settingsForm.enabled;
    saveSettings();
}

const replyForm = useForm({
    body: '',
    status: 'admin_replied',
});

function submitReply(convId: number): void {
    if (!replyForm.body.trim()) return;
    replyForm.post(`/admin/chatbot/conversations/${convId}/reply`, {
        preserveScroll: true,
        onSuccess: () => replyForm.reset('body'),
    });
}

function updateConvStatus(convId: number, status: string): void {
    router.patch(`/admin/chatbot/conversations/${convId}/status`, { status }, { preserveScroll: true });
}

function deleteConversation(convId: number): void {
    router.delete(`/admin/chatbot/conversations/${convId}`, { preserveScroll: true });
}

const qaCreateForm = useForm({
    category: 'general',
    keywords_ar: '',
    keywords_en: '',
    keywords_fr: '',
    question_ar: '',
    question_en: '',
    question_fr: '',
    answer_ar: '',
    answer_en: '',
    answer_fr: '',
    action_label_ar: '',
    action_label_en: '',
    action_label_fr: '',
    action_url: '',
    sort_order: 10,
    is_active: true,
});

function submitCreateQa(): void {
    qaCreateForm.post('/admin/chatbot/qa', {
        preserveScroll: true,
        onSuccess: () =>
            qaCreateForm.reset(
                'keywords_ar',
                'keywords_en',
                'keywords_fr',
                'question_ar',
                'question_en',
                'question_fr',
                'answer_ar',
                'answer_en',
                'answer_fr',
                'action_label_ar',
                'action_label_en',
                'action_label_fr',
                'action_url',
            ),
    });
}

const editingQaId = ref<number | null>(null);
const qaEditForm = useForm({
    category: 'general',
    keywords_ar: '',
    keywords_en: '',
    keywords_fr: '',
    question_ar: '',
    question_en: '',
    question_fr: '',
    answer_ar: '',
    answer_en: '',
    answer_fr: '',
    action_label_ar: '',
    action_label_en: '',
    action_label_fr: '',
    action_url: '',
    sort_order: 10,
    is_active: true,
});

function startEditQa(item: QaItem): void {
    editingQaId.value = item.id;
    qaEditForm.category = item.category;
    qaEditForm.keywords_ar = item.keywords_ar;
    qaEditForm.keywords_en = item.keywords_en;
    qaEditForm.keywords_fr = item.keywords_fr;
    qaEditForm.question_ar = item.question_ar;
    qaEditForm.question_en = item.question_en;
    qaEditForm.question_fr = item.question_fr;
    qaEditForm.answer_ar = item.answer_ar;
    qaEditForm.answer_en = item.answer_en;
    qaEditForm.answer_fr = item.answer_fr;
    qaEditForm.action_label_ar = item.action_label_ar;
    qaEditForm.action_label_en = item.action_label_en;
    qaEditForm.action_label_fr = item.action_label_fr;
    qaEditForm.action_url = item.action_url;
    qaEditForm.sort_order = item.sort_order;
    qaEditForm.is_active = item.is_active;
}

function submitEditQa(qaId: number): void {
    qaEditForm.put(`/admin/chatbot/qa/${qaId}`, {
        preserveScroll: true,
        onSuccess: () => {
            editingQaId.value = null;
        },
    });
}

function deleteQa(qaId: number): void {
    router.delete(`/admin/chatbot/qa/${qaId}`, { preserveScroll: true });
}

function convStatusBadge(status: string): string {
    if (status === 'needs_admin') {
        return 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300';
    }
    if (status === 'admin_replied') {
        return 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300';
    }
    if (status === 'closed') {
        return 'bg-slate-200 text-slate-700 dark:bg-slate-800 dark:text-slate-300';
    }
    return 'bg-sky-100 text-sky-800 dark:bg-sky-950/60 dark:text-sky-300';
}
</script>

<template>
    <Head :title="adminDict.nav.chatbot" />

    <div class="space-y-6">
        <AdminPageHeader
            v-model:view-mode="viewMode"
            :icon="Bot"
            accent="teal"
            :title="pick({ ar: 'إدارة الشات بوت والمساعد الآلي', en: 'ASBU Chatbot Control & AI Desk', fr: 'Gestion du Chatbot & Assistant' })"
            :subtitle="pick({ ar: 'تفعيل البوت في الواجهة العامة، تخصيص الرسائل، بناء قاعدة الأسئلة الذكية، والرد المباشر على الزوار.', en: 'Toggle live front-office widget, curate trilingual knowledge answers, and respond directly to visitor chats.', fr: 'Contrôlez le widget public, gérez la base de connaissances et répondez aux visiteurs en direct.' })"
            :badge="settingsForm.enabled ? pick({ ar: 'مفعّل في الموقع العام', en: 'Live on Public Front', fr: 'Actif sur le portail' }) : pick({ ar: 'متوقف مؤقتاً', en: 'Paused on Front', fr: 'En pause' })"
            :stats="[
                { label: pick({ ar: 'بانتظار الإدارة', en: 'Needs Admin', fr: 'Attente Admin' }), value: stats.needsAdminCount, tone: 'rose' },
                { label: pick({ ar: 'المحادثات', en: 'Conversations', fr: 'Conversations' }), value: stats.totalConversations, tone: 'navy' },
                { label: pick({ ar: 'الإجابات النشطة', en: 'Active Q&A', fr: 'Q&R Actives' }), value: `${stats.activeQa}/${stats.totalQa}`, tone: 'emerald' },
                { label: pick({ ar: 'الاستخدامات', en: 'Total Hits', fr: 'Interactions' }), value: stats.totalHits, tone: 'gold' },
            ]"
        >
            <template #actions>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:-translate-y-0.5"
                    :class="settingsForm.enabled ? 'bg-gradient-to-r from-emerald-600 to-teal-600' : 'bg-gradient-to-r from-rose-600 to-amber-600'"
                    @click="quickToggleBot"
                >
                    <Power class="h-4 w-4" />
                    <span>
                        {{
                            settingsForm.enabled
                                ? pick({ ar: 'البوت مفعّل (إيقاف؟)', en: 'Bot Online (Disable?)', fr: 'Bot Actif (Désactiver ?)' })
                                : pick({ ar: 'البوت متوقف (تفعيل؟)', en: 'Bot Paused (Enable?)', fr: 'Bot Inactif (Activer ?)' })
                        }}
                    </span>
                </button>
            </template>
        </AdminPageHeader>

        <!-- Primary Navigation Tabs -->
        <div class="flex flex-wrap gap-2 rounded-2xl border border-slate-200/80 bg-white/95 p-2 shadow-xs dark:border-slate-800 dark:bg-[#0E1A2E]/95">
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-extrabold transition"
                :class="
                    activeTab === 'inbox'
                        ? 'bg-gradient-to-r from-asbu-primary to-cyan-700 text-white shadow-sm'
                        : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'
                "
                @click="activeTab = 'inbox'"
            >
                <Headset class="h-4 w-4" />
                <span>{{ pick({ ar: 'محادثات الزوار والرد المباشر', en: 'Visitor Conversations', fr: 'Conversations Visiteurs' }) }}</span>
                <span
                    v-if="stats.needsAdminCount > 0"
                    class="rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-black text-white"
                >
                    {{ stats.needsAdminCount }}
                </span>
            </button>

            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-extrabold transition"
                :class="
                    activeTab === 'qa'
                        ? 'bg-gradient-to-r from-asbu-primary to-cyan-700 text-white shadow-sm'
                        : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'
                "
                @click="activeTab = 'qa'"
            >
                <Sparkles class="h-4 w-4" />
                <span>{{ pick({ ar: 'قاعدة المعرفة والأسئلة التلقائية', en: 'Knowledge Base (Q&A)', fr: 'Base de Connaissances' }) }}</span>
            </button>

            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-extrabold transition"
                :class="
                    activeTab === 'settings'
                        ? 'bg-gradient-to-r from-asbu-primary to-cyan-700 text-white shadow-sm'
                        : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'
                "
                @click="activeTab = 'settings'"
            >
                <SlidersHorizontal class="h-4 w-4" />
                <span>{{ pick({ ar: 'إعدادات الشات بوت والمظهر', en: 'Bot Settings & Theme', fr: 'Paramètres du Bot' }) }}</span>
            </button>
        </div>

        <!-- TAB 1: VISITOR CONVERSATIONS INBOX -->
        <section v-if="activeTab === 'inbox'" class="space-y-5">
            <div v-if="conversations.length === 0" class="rounded-3xl border border-slate-200 bg-white/95 p-10 text-center shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
                <MessageSquareText class="mx-auto mb-3 h-10 w-10 text-cyan-500" />
                <p class="text-sm font-extrabold text-slate-700 dark:text-slate-200">
                    {{ pick({ ar: 'لا توجد محادثات زوار مسجلة بعد', en: 'No visitor conversations logged yet', fr: 'Aucune conversation enregistrée pour le moment' }) }}
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    {{ pick({ ar: 'عند بدء أي زائر للمحادثة من الواجهة الأمامية ستظهر المحادثات وطلبات الدعم هنا فوراً.', en: 'As soon as visitors chat on the public portal, transcripts and admin escalation alerts appear here.', fr: 'Les échanges et demandes apparaîtront ici en temps réel.' }) }}
                </p>
            </div>

            <!-- Cards Dual Pane Inbox -->
            <div v-else-if="viewMode === 'cards'" class="grid gap-6 lg:grid-cols-12">
                <!-- Left Thread Selector -->
                <div class="space-y-2.5 lg:col-span-5">
                    <div
                        v-for="conv in conversations"
                        :key="conv.id"
                        class="cursor-pointer rounded-3xl border p-4 transition-all"
                        :class="
                            selectedConversation?.id === conv.id
                                ? 'border-asbu-primary bg-gradient-to-br from-sky-50/90 to-white shadow-md dark:border-cyan-500/70 dark:from-[#122645] dark:to-[#0E1A2E]'
                                : 'border-slate-200/80 bg-white/95 hover:border-asbu-gold/70 dark:border-slate-800 dark:bg-[#0E1A2E]/95'
                        "
                        @click="selectedConvId = conv.id"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="truncate text-xs font-extrabold text-slate-900 dark:text-white">
                                        {{ conv.visitorName || pick({ ar: `زائر #${conv.id}`, en: `Visitor #${conv.id}`, fr: `Visiteur #${conv.id}` }) }}
                                    </span>
                                    <span v-if="conv.unreadByAdmin" class="h-2 w-2 rounded-full bg-rose-500"></span>
                                    <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold uppercase dark:bg-slate-800">
                                        {{ conv.locale }}
                                    </span>
                                </div>
                                <div v-if="conv.visitorEmail || conv.visitorOrganization" class="mt-0.5 truncate text-[11px] text-slate-500">
                                    {{ [conv.visitorOrganization, conv.visitorEmail].filter(Boolean).join(' · ') }}
                                </div>
                            </div>

                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold" :class="convStatusBadge(conv.status)">
                                {{ conv.status }}
                            </span>
                        </div>

                        <p class="mt-2 line-clamp-2 text-xs text-slate-600 dark:text-slate-300">
                            {{ conv.messages[conv.messages.length - 1]?.body ?? '—' }}
                        </p>

                        <div class="mt-2 flex items-center justify-between text-[10px] text-slate-400">
                            <span dir="ltr">{{ conv.lastMessageAt || conv.createdAt }}</span>
                            <span>{{ conv.messages.length }} {{ pick({ ar: 'رسائل', en: 'msgs', fr: 'msgs' }) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right Active Transcript + Live Admin Reply -->
                <div
                    v-if="selectedConversation"
                    class="flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-sm lg:col-span-7 dark:border-slate-800 dark:bg-[#0E1A2E]/95"
                >
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/80 px-5 py-4 dark:border-slate-800 dark:bg-slate-900/60">
                        <div>
                            <h3 class="text-sm font-extrabold text-asbu-primary dark:text-white">
                                {{ selectedConversation.visitorName || pick({ ar: `محادثة زائر #${selectedConversation.id}`, en: `Visitor Chat #${selectedConversation.id}`, fr: `Session #${selectedConversation.id}` }) }}
                            </h3>
                            <p class="text-[11px] text-slate-500">
                                {{ [selectedConversation.visitorOrganization, selectedConversation.visitorEmail, selectedConversation.sessionToken].filter(Boolean).join(' · ') }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <select
                                :value="selectedConversation.status"
                                class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
                                @change="updateConvStatus(selectedConversation.id, ($event.target as HTMLSelectElement).value)"
                            >
                                <option value="bot_active">bot_active</option>
                                <option value="needs_admin">needs_admin</option>
                                <option value="admin_replied">admin_replied</option>
                                <option value="closed">closed</option>
                            </select>

                            <button
                                type="button"
                                class="inline-flex items-center gap-1 rounded-xl bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 dark:bg-rose-950/50 dark:text-rose-300"
                                @click="deleteConversation(selectedConversation.id)"
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                <span>{{ adminDict.ui.delete }}</span>
                            </button>
                        </div>
                    </div>

                    <div class="max-h-[420px] flex-1 space-y-3 overflow-y-auto p-5">
                        <div
                            v-for="m in selectedConversation.messages"
                            :key="m.id"
                            class="flex flex-col"
                            :class="m.senderType === 'visitor' ? 'items-start' : 'items-end'"
                        >
                            <div
                                class="max-w-[85%] rounded-2xl px-4 py-2.5 text-xs leading-relaxed shadow-2xs"
                                :class="
                                    m.senderType === 'visitor'
                                        ? 'border border-slate-200 bg-slate-50 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white'
                                        : m.senderType === 'admin'
                                          ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white'
                                          : 'bg-gradient-to-r from-[#1B365D] to-[#0F4C5C] text-white'
                                "
                            >
                                <div class="mb-1 flex items-center gap-2 text-[10px] font-extrabold opacity-85">
                                    <span v-if="m.senderType === 'visitor'">{{ pick({ ar: 'الزائر', en: 'Visitor', fr: 'Visiteur' }) }}</span>
                                    <span v-else-if="m.senderType === 'admin'">
                                        {{ pick({ ar: 'رد الإدارة', en: 'Admin', fr: 'Admin' }) }} {{ m.adminName ? `(${m.adminName})` : '' }}
                                    </span>
                                    <span v-else>{{ pick({ ar: 'الشات بوت الآلي', en: 'Bot', fr: 'Bot' }) }}</span>
                                    <span v-if="m.createdAt" dir="ltr">· {{ m.createdAt }}</span>
                                </div>
                                <p class="whitespace-pre-line">{{ m.body }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Admin Direct Reply Composer -->
                    <form
                        class="border-t border-slate-100 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-900/50"
                        @submit.prevent="submitReply(selectedConversation.id)"
                    >
                        <label class="mb-1.5 block text-xs font-extrabold text-emerald-700 dark:text-emerald-300">
                            {{ pick({ ar: 'إرسال رد إداري فوري (يظهر للزائر داخل الشات بوت)', en: 'Send Direct Admin Reply (Appears live in Visitor Chat)', fr: 'Envoyer une réponse directe (Visible dans le Chat)' }) }}
                        </label>
                        <div class="flex gap-2">
                            <input
                                v-model="replyForm.body"
                                type="text"
                                :placeholder="pick({ ar: 'اكتب رد الإدارة للزائر...', en: 'Write admin response...', fr: 'Écrire une réponse...' })"
                                class="flex-1 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-xs text-slate-900 focus:border-emerald-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white"
                            />
                            <button
                                type="submit"
                                :disabled="replyForm.processing || !replyForm.body.trim()"
                                class="inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm hover:brightness-110 disabled:opacity-50"
                            >
                                <Send class="h-3.5 w-3.5" />
                                <span>{{ adminDict.ui.send }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table View for Conversations -->
            <div v-else class="overflow-x-auto rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]">
                <table class="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
                    <thead class="bg-slate-50 dark:bg-slate-900/60">
                        <tr>
                            <th class="px-4 py-3 text-start font-extrabold">{{ pick({ ar: 'الزائر', en: 'Visitor', fr: 'Visiteur' }) }}</th>
                            <th class="px-4 py-3 text-start font-extrabold">{{ pick({ ar: 'الحالة', en: 'Status', fr: 'Statut' }) }}</th>
                            <th class="px-4 py-3 text-start font-extrabold">{{ pick({ ar: 'آخر رسالة', en: 'Last Message', fr: 'Dernier message' }) }}</th>
                            <th class="px-4 py-3 text-start font-extrabold">{{ pick({ ar: 'إجراء', en: 'Action', fr: 'Action' }) }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="conv in conversations" :key="conv.id" class="hover:bg-slate-50/80 dark:hover:bg-slate-900/40">
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900 dark:text-white">{{ conv.visitorName || `#${conv.id}` }}</div>
                                <div class="text-[11px] text-slate-500">{{ conv.visitorEmail || conv.sessionToken }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold" :class="convStatusBadge(conv.status)">
                                    {{ conv.status }}
                                </span>
                            </td>
                            <td class="max-w-xs truncate px-4 py-3 text-slate-600 dark:text-slate-300">
                                {{ conv.messages[conv.messages.length - 1]?.body ?? '—' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        class="rounded-xl bg-sky-50 px-3 py-1 font-bold text-sky-700 hover:bg-sky-100 dark:bg-sky-950/50 dark:text-sky-300"
                                        @click="
                                            selectedConvId = conv.id;
                                            viewMode = 'cards';
                                        "
                                    >
                                        {{ pick({ ar: 'فتح والرد', en: 'Open & Reply', fr: 'Répondre' }) }}
                                    </button>
                                    <button
                                        type="button"
                                        class="rounded-xl bg-rose-50 px-3 py-1 font-bold text-rose-700 hover:bg-rose-100 dark:bg-rose-950/50 dark:text-rose-300"
                                        @click="deleteConversation(conv.id)"
                                    >
                                        {{ adminDict.ui.delete }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- TAB 2: KNOWLEDGE BASE Q&A CRUD -->
        <section v-else-if="activeTab === 'qa'" class="space-y-6">
            <!-- Create New Q&A Rule -->
            <form
                class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95"
                @submit.prevent="submitCreateQa"
            >
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-sm font-extrabold text-asbu-primary dark:text-white">
                        <Plus class="h-4.5 w-4.5 text-asbu-gold" />
                        <span>{{ pick({ ar: 'إضافة سؤال وإجابة ذكية جديدة', en: 'Add Knowledge Base Q&A Rule', fr: 'Ajouter une règle Q&R' }) }}</span>
                    </h2>
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-200">
                        <input v-model="qaCreateForm.is_active" type="checkbox" class="rounded border-slate-300 text-asbu-primary" />
                        <span>{{ pick({ ar: 'مفعّل', en: 'Active', fr: 'Actif' }) }}</span>
                    </label>
                </div>

                <div class="grid gap-3 sm:grid-cols-4">
                    <select v-model="qaCreateForm.category" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                        <option value="general">general</option>
                        <option value="technical">technical</option>
                        <option value="exchange">exchange</option>
                        <option value="events">events</option>
                        <option value="publications">publications</option>
                    </select>
                    <input v-model="qaCreateForm.action_url" type="text" placeholder="/events or https://..." class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model.number="qaCreateForm.sort_order" type="number" placeholder="Sort order" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="qaCreateForm.keywords_ar" type="text" :placeholder="pick({ ar: 'كلمات مفتاحية عربية (مفصولة بفاصلة)', en: 'Arabic keywords (comma)', fr: 'Mots-clés AR' })" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>

                <div class="mt-3 grid gap-3 sm:grid-cols-3">
                    <input v-model="qaCreateForm.question_ar" type="text" required :placeholder="pick({ ar: 'السؤال بالعربية *', en: 'Question (AR) *', fr: 'Question (AR) *' })" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="qaCreateForm.question_en" type="text" required :placeholder="pick({ ar: 'السؤال بالإنجليزية *', en: 'Question (EN) *', fr: 'Question (EN) *' })" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="qaCreateForm.question_fr" type="text" required :placeholder="pick({ ar: 'السؤال بالفرنسية *', en: 'Question (FR) *', fr: 'Question (FR) *' })" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>

                <div class="mt-3 grid gap-3 sm:grid-cols-3">
                    <textarea v-model="qaCreateForm.answer_ar" rows="2" required :placeholder="pick({ ar: 'الإجابة بالعربية *', en: 'Answer (AR) *', fr: 'Réponse (AR) *' })" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                    <textarea v-model="qaCreateForm.answer_en" rows="2" required :placeholder="pick({ ar: 'الإجابة بالإنجليزية *', en: 'Answer (EN) *', fr: 'Réponse (EN) *' })" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                    <textarea v-model="qaCreateForm.answer_fr" rows="2" required :placeholder="pick({ ar: 'الإجابة بالفرنسية *', en: 'Answer (FR) *', fr: 'Réponse (FR) *' })" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                </div>

                <div class="mt-3 grid gap-3 sm:grid-cols-4">
                    <input v-model="qaCreateForm.keywords_en" type="text" :placeholder="pick({ ar: 'كلمات مفتاحية EN', en: 'Keywords (EN)', fr: 'Mots-clés EN' })" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="qaCreateForm.action_label_ar" type="text" :placeholder="pick({ ar: 'نص زر الرابط (AR)', en: 'Button label (AR)', fr: 'Bouton (AR)' })" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="qaCreateForm.action_label_en" type="text" :placeholder="pick({ ar: 'نص زر الرابط (EN)', en: 'Button label (EN)', fr: 'Bouton (EN)' })" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                    <input v-model="qaCreateForm.action_label_fr" type="text" :placeholder="pick({ ar: 'نص زر الرابط (FR)', en: 'Button label (FR)', fr: 'Bouton (FR)' })" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>

                <div class="mt-4 flex justify-end">
                    <button
                        type="submit"
                        :disabled="qaCreateForm.processing"
                        class="inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-asbu-primary to-cyan-700 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm hover:brightness-110"
                    >
                        <Plus class="h-4 w-4" />
                        <span>{{ pick({ ar: 'إضافة إلى قاعدة المعرفة', en: 'Save Q&A Rule', fr: 'Ajouter la règle' }) }}</span>
                    </button>
                </div>
            </form>

            <!-- Q&A Cards / Table List -->
            <div v-if="viewMode === 'cards'" class="grid gap-4 md:grid-cols-2">
                <article
                    v-for="item in qaItems"
                    :key="item.id"
                    class="rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95"
                >
                    <template v-if="editingQaId !== item.id">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="rounded-full bg-cyan-50 px-2.5 py-0.5 text-[10px] font-extrabold text-cyan-800 dark:bg-cyan-950/60 dark:text-cyan-300">
                                    {{ item.category }}
                                </span>
                                <span
                                    class="rounded-full px-2 py-0.5 text-[10px] font-bold"
                                    :class="item.is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-slate-200 text-slate-600'"
                                >
                                    {{ item.is_active ? pick({ ar: 'مفعّل', en: 'Active', fr: 'Actif' }) : pick({ ar: 'مخفي', en: 'Disabled', fr: 'Inactif' }) }}
                                </span>
                                <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-extrabold text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                                    {{ item.hit_count }} hits
                                </span>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 rounded-xl bg-sky-50 px-2.5 py-1 text-[11px] font-bold text-sky-700 hover:bg-sky-100 dark:bg-sky-950/50 dark:text-sky-300"
                                    @click="startEditQa(item)"
                                >
                                    <Edit3 class="h-3 w-3" />
                                    <span>{{ adminDict.ui.edit }}</span>
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 rounded-xl bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700 hover:bg-rose-100 dark:bg-rose-950/50 dark:text-rose-300"
                                    @click="deleteQa(item.id)"
                                >
                                    <Trash2 class="h-3 w-3" />
                                    <span>{{ adminDict.ui.delete }}</span>
                                </button>
                            </div>
                        </div>

                        <h3 class="mt-3 text-sm font-extrabold text-slate-900 dark:text-white">{{ item.question_ar }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ item.answer_ar }}</p>
                        <div v-if="item.keywords_ar" class="mt-2 text-[11px] font-semibold text-slate-400">
                            {{ item.keywords_ar }}
                        </div>
                    </template>

                    <template v-else>
                        <form class="space-y-2.5" @submit.prevent="submitEditQa(item.id)">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-extrabold text-asbu-primary dark:text-asbu-gold">{{ adminDict.ui.edit }} #{{ item.id }}</span>
                                <label class="inline-flex items-center gap-1.5 text-xs font-bold">
                                    <input v-model="qaEditForm.is_active" type="checkbox" class="rounded" />
                                    <span>Active</span>
                                </label>
                            </div>
                            <input v-model="qaEditForm.question_ar" type="text" required class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                            <input v-model="qaEditForm.question_en" type="text" required class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                            <textarea v-model="qaEditForm.answer_ar" rows="2" required class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                            <textarea v-model="qaEditForm.answer_en" rows="2" required class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                            <input v-model="qaEditForm.keywords_ar" type="text" placeholder="Keywords AR" class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                            <input v-model="qaEditForm.action_url" type="text" placeholder="/path" class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900" />
                            <div class="flex justify-end gap-2">
                                <button type="button" class="rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-bold dark:bg-slate-800" @click="editingQaId = null">Cancel</button>
                                <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-1.5 text-xs font-bold text-white">{{ adminDict.ui.save }}</button>
                            </div>
                        </form>
                    </template>
                </article>
            </div>

            <div v-else class="overflow-x-auto rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]">
                <table class="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
                    <thead class="bg-slate-50 dark:bg-slate-900/60">
                        <tr>
                            <th class="px-4 py-3 text-start font-extrabold">Question</th>
                            <th class="px-4 py-3 text-start font-extrabold">Category</th>
                            <th class="px-4 py-3 text-start font-extrabold">Hits</th>
                            <th class="px-4 py-3 text-start font-extrabold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="item in qaItems" :key="item.id">
                            <td class="px-4 py-3 font-bold">{{ item.question_ar }}</td>
                            <td class="px-4 py-3">{{ item.category }}</td>
                            <td class="px-4 py-3">{{ item.hit_count }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <button type="button" class="rounded-xl bg-sky-50 px-2.5 py-1 font-bold text-sky-700" @click="startEditQa(item); viewMode = 'cards'">{{ adminDict.ui.edit }}</button>
                                    <button type="button" class="rounded-xl bg-rose-50 px-2.5 py-1 font-bold text-rose-700" @click="deleteQa(item.id)">{{ adminDict.ui.delete }}</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- TAB 3: BOT IDENTITY & SETTINGS -->
        <section v-else class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-sm dark:border-slate-800 dark:bg-[#0E1A2E]/95">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <h2 class="flex items-center gap-2 text-sm font-extrabold text-asbu-primary dark:text-white">
                    <CheckCircle2 class="h-4.5 w-4.5 text-emerald-500" />
                    <span>{{ pick({ ar: 'التحكم المباشر بسلوك وهوية الشات بوت', en: 'Live Chatbot Behavior & Branding Settings', fr: 'Comportement et identité du Chatbot' }) }}</span>
                </h2>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm hover:brightness-110"
                    @click="saveSettings"
                >
                    <Save class="h-4 w-4" />
                    <span>{{ adminDict.ui.save }}</span>
                </button>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <label class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50/80 p-3.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900">
                    <span>{{ pick({ ar: 'إظهار البوت للزوار', en: 'Show Chatbot on Front', fr: 'Afficher le Chatbot' }) }}</span>
                    <input v-model="settingsForm.enabled" type="checkbox" class="h-4 w-4 rounded text-asbu-primary" />
                </label>

                <label class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50/80 p-3.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900">
                    <span>{{ pick({ ar: 'تحويل المحادثات للإدارة', en: 'Allow Admin Escalation', fr: 'Transfert Admin' }) }}</span>
                    <input v-model="settingsForm.allow_visitor_escalation" type="checkbox" class="h-4 w-4 rounded text-asbu-primary" />
                </label>

                <label class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50/80 p-3.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-900">
                    <span>{{ pick({ ar: 'إظهار الأسئلة السريعة', en: 'Show Quick Prompts', fr: 'Questions rapides' }) }}</span>
                    <input v-model="settingsForm.show_quick_prompts" type="checkbox" class="h-4 w-4 rounded text-asbu-primary" />
                </label>

                <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-3 dark:border-slate-700 dark:bg-slate-900">
                    <span class="mb-1 block text-[11px] font-bold text-slate-500">{{ pick({ ar: 'طابع الألوان', en: 'Accent Theme', fr: 'Couleur' }) }}</span>
                    <select v-model="settingsForm.accent_tone" class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold dark:border-slate-700 dark:bg-slate-800">
                        <option value="navy_gold">ASBU Navy & Gold</option>
                        <option value="teal_cyan">Broadcast Teal & Cyan</option>
                        <option value="indigo_sky">Studio Indigo & Sky</option>
                    </select>
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'اسم المساعد (العربية)', en: 'Bot Name (AR)', fr: 'Nom (AR)' }) }}</label>
                    <input v-model="settingsForm.bot_name_ar" type="text" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'اسم المساعد (EN)', en: 'Bot Name (EN)', fr: 'Nom (EN)' }) }}</label>
                    <input v-model="settingsForm.bot_name_en" type="text" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'اسم المساعد (FR)', en: 'Bot Name (FR)', fr: 'Nom (FR)' }) }}</label>
                    <input v-model="settingsForm.bot_name_fr" type="text" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900" />
                </div>
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'رسالة الترحيب (العربية)', en: 'Welcome Message (AR)', fr: 'Accueil (AR)' }) }}</label>
                    <textarea v-model="settingsForm.welcome_ar" rows="3" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'رسالة الترحيب (EN)', en: 'Welcome Message (EN)', fr: 'Accueil (EN)' }) }}</label>
                    <textarea v-model="settingsForm.welcome_en" rows="3" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'رسالة الترحيب (FR)', en: 'Welcome Message (FR)', fr: 'Accueil (FR)' }) }}</label>
                    <textarea v-model="settingsForm.welcome_fr" rows="3" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                </div>
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'رد تعذر التطابق (العربية)', en: 'Fallback Reply (AR)', fr: 'Réponse défaut (AR)' }) }}</label>
                    <textarea v-model="settingsForm.offline_ar" rows="3" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'رد تعذر التطابق (EN)', en: 'Fallback Reply (EN)', fr: 'Réponse défaut (EN)' }) }}</label>
                    <textarea v-model="settingsForm.offline_en" rows="3" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">{{ pick({ ar: 'رد تعذر التطابق (FR)', en: 'Fallback Reply (FR)', fr: 'Réponse défaut (FR)' }) }}</label>
                    <textarea v-model="settingsForm.offline_fr" rows="3" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
                </div>
            </div>
        </section>
    </div>
</template>
