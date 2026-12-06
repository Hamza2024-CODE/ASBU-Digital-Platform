<script setup lang="ts">
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Bot,
    CheckCircle2,
    Headset,
    MessageSquareText,
    Move,
    RotateCcw,
    Send,
    Sparkles,
    X,
    ArrowUpRight,
} from '@lucide/vue';
import { useLocale } from '@/composables/useLocale';
import type { ChatbotPublicConfig, ChatbotQuickPrompt } from '@/types/inertia';

interface ChatMessage {
    id: number | string;
    sender: 'visitor' | 'bot' | 'admin';
    body: string;
    action?: { label: string; url: string } | null;
    escalated?: boolean;
    createdAt?: string | null;
}

const STORAGE_TOKEN_KEY = 'asbu-chatbot-token';
const STORAGE_POS_KEY = 'asbu-chatbot-pos';
const ORB_SIZE = 58;
const EDGE_MARGIN = 14;

const page = usePage();
const { current, dir, pick } = useLocale();

const config = computed<ChatbotPublicConfig | null>(() => page.props.chatbotConfig ?? null);
const isEnabled = computed(() => config.value?.enabled === true);

const open = ref(false);
const loading = ref(false);
const showEscalationForm = ref(false);
const draft = ref('');
const conversationStatus = ref<string>('new');
const messages = ref<ChatMessage[]>([]);
const scrollBox = ref<HTMLElement | null>(null);
const hasUnreadAdminReply = ref(false);

const escalationName = ref('');
const escalationEmail = ref('');
const escalationOrg = ref('');
const escalationMessage = ref('');
const escalationError = ref('');

let pollTimer: number | null = null;
const sessionToken = ref<string>('');

const viewportW = ref(1280);
const viewportH = ref(800);
const orbX = ref(20);
const orbY = ref(710);
const isDragging = ref(false);
const isHovered = ref(false);

let dragStartPointerX = 0;
let dragStartPointerY = 0;
let dragStartOrbX = 0;
let dragStartOrbY = 0;
let dragMoved = false;
let suppressNextClick = false;

function clampCoords(x: number, y: number): { x: number; y: number } {
    const maxX = Math.max(EDGE_MARGIN, viewportW.value - ORB_SIZE - EDGE_MARGIN);
    const maxY = Math.max(EDGE_MARGIN, viewportH.value - ORB_SIZE - EDGE_MARGIN);
    return {
        x: Math.min(maxX, Math.max(EDGE_MARGIN, x)),
        y: Math.min(maxY, Math.max(EDGE_MARGIN, y)),
    };
}

function getDefaultCoords(): { x: number; y: number } {
    const bottomGap = viewportW.value < 1280 ? 96 : 24;
    const defaultX = dir.value === 'rtl' ? 20 : Math.max(20, viewportW.value - ORB_SIZE - 20);
    const defaultY = Math.max(EDGE_MARGIN, viewportH.value - ORB_SIZE - bottomGap);
    return clampCoords(defaultX, defaultY);
}

function loadSavedCoords(): void {
    viewportW.value = window.innerWidth;
    viewportH.value = window.innerHeight;
    try {
        const raw = localStorage.getItem(STORAGE_POS_KEY);
        if (raw) {
            const parsed = JSON.parse(raw);
            if (typeof parsed?.x === 'number' && typeof parsed?.y === 'number') {
                const clamped = clampCoords(parsed.x, parsed.y);
                orbX.value = clamped.x;
                orbY.value = clamped.y;
                return;
            }
        }
    } catch {
        // Fallback to default corner.
    }
    const def = getDefaultCoords();
    orbX.value = def.x;
    orbY.value = def.y;
}

function saveCoords(): void {
    try {
        localStorage.setItem(STORAGE_POS_KEY, JSON.stringify({ x: Math.round(orbX.value), y: Math.round(orbY.value) }));
    } catch {
        // Ignore restricted storage environments.
    }
}

function onPointerDown(e: PointerEvent): void {
    if (e.button !== 0 && e.pointerType === 'mouse') return;
    dragStartPointerX = e.clientX;
    dragStartPointerY = e.clientY;
    dragStartOrbX = orbX.value;
    dragStartOrbY = orbY.value;
    dragMoved = false;
    window.addEventListener('pointermove', onPointerMove, { passive: false });
    window.addEventListener('pointerup', onPointerUp);
    window.addEventListener('pointercancel', onPointerUp);
}

function onPointerMove(e: PointerEvent): void {
    const dx = e.clientX - dragStartPointerX;
    const dy = e.clientY - dragStartPointerY;
    if (!dragMoved && Math.hypot(dx, dy) > 6) {
        dragMoved = true;
        isDragging.value = true;
    }
    if (dragMoved) {
        e.preventDefault();
        const clamped = clampCoords(dragStartOrbX + dx, dragStartOrbY + dy);
        orbX.value = clamped.x;
        orbY.value = clamped.y;
    }
}

function onPointerUp(): void {
    window.removeEventListener('pointermove', onPointerMove);
    window.removeEventListener('pointerup', onPointerUp);
    window.removeEventListener('pointercancel', onPointerUp);

    if (dragMoved) {
        isDragging.value = false;
        suppressNextClick = true;
        saveCoords();
    } else {
        isDragging.value = false;
    }
}

function handleOrbClick(): void {
    if (suppressNextClick) {
        suppressNextClick = false;
        return;
    }
    open.value = !open.value;
}

function handleWindowResize(): void {
    viewportW.value = window.innerWidth;
    viewportH.value = window.innerHeight;
    const clamped = clampCoords(orbX.value, orbY.value);
    orbX.value = clamped.x;
    orbY.value = clamped.y;
}

const orbStyle = computed(() => ({
    left: `${orbX.value}px`,
    top: `${orbY.value}px`,
    width: `${ORB_SIZE}px`,
    height: `${ORB_SIZE}px`,
}));

const tooltipOnEnd = computed(() => orbX.value < viewportW.value / 2);

const dialogStyle = computed(() => {
    const width = Math.min(400, viewportW.value - 24);
    const orbCenterX = orbX.value + ORB_SIZE / 2;
    const alignedLeft =
        orbCenterX > viewportW.value / 2
            ? orbX.value + ORB_SIZE - width
            : orbX.value;
    const left = Math.min(viewportW.value - width - 12, Math.max(12, alignedLeft));

    const openAbove = orbY.value > viewportH.value / 2;
    if (openAbove) {
        const bottom = viewportH.value - orbY.value + 14;
        const maxH = Math.max(280, Math.min(540, orbY.value - 26));
        return {
            left: `${left}px`,
            bottom: `${bottom}px`,
            width: `${width}px`,
            maxHeight: `${maxH}px`,
        };
    }
    const top = orbY.value + ORB_SIZE + 14;
    const maxH = Math.max(280, Math.min(540, viewportH.value - top - 20));
    return {
        left: `${left}px`,
        top: `${top}px`,
        width: `${width}px`,
        maxHeight: `${maxH}px`,
    };
});

const headerGradient = computed(() => {
    const tone = config.value?.accentTone || 'navy_gold';
    if (tone === 'teal_cyan') {
        return 'from-[#0D4F5C] via-[#0E7490] to-[#083344]';
    }
    if (tone === 'indigo_sky') {
        return 'from-[#1E296B] via-[#254496] to-[#0F2A5C]';
    }
    return 'from-[#0B192E] via-[#1B365D] to-[#0F4C5C]';
});

function getOrCreateToken(): string {
    try {
        const existing = localStorage.getItem(STORAGE_TOKEN_KEY);
        if (existing && /^[a-zA-Z0-9_-]{12,72}$/.test(existing)) {
            return existing;
        }
        const generated =
            'asbu_' +
            (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function'
                ? crypto.randomUUID().replace(/-/g, '')
                : `${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 12)}`);
        localStorage.setItem(STORAGE_TOKEN_KEY, generated);
        return generated;
    } catch {
        return `asbu_${Date.now().toString(36)}_fallback`;
    }
}

function getCsrfHeaders(): Record<string, string> {
    const headers: Record<string, string> = {
        Accept: 'application/json',
        'Content-Type': 'application/json',
    };
    try {
        const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
        if (match && match[1]) {
            headers['X-XSRF-TOKEN'] = decodeURIComponent(match[1]);
        } else {
            const meta = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (meta) {
                headers['X-CSRF-TOKEN'] = meta;
            }
        }
    } catch {
        // Ignore cookie access errors.
    }
    return headers;
}

async function scrollToBottom(): Promise<void> {
    await nextTick();
    if (scrollBox.value) {
        scrollBox.value.scrollTop = scrollBox.value.scrollHeight;
    }
}

async function fetchHistory(silent = false): Promise<void> {
    if (!isEnabled.value || !sessionToken.value) return;
    try {
        const res = await fetch(
            `/${current.value}/chatbot/history?token=${encodeURIComponent(sessionToken.value)}`,
            {
                credentials: 'same-origin',
                headers: { Accept: 'application/json' },
            },
        );
        if (!res.ok) return;
        const payload = await res.json();
        const incoming = payload.conversation;
        if (incoming && Array.isArray(incoming.messages)) {
            const prevCount = messages.value.length;
            conversationStatus.value = incoming.status || 'new';
            messages.value = incoming.messages;
            if (!open.value && incoming.messages.length > prevCount) {
                const lastMsg = incoming.messages[incoming.messages.length - 1];
                if (lastMsg?.sender === 'admin') {
                    hasUnreadAdminReply.value = true;
                }
            }
            if (!silent || incoming.messages.length > prevCount) {
                await scrollToBottom();
            }
        }
    } catch {
        // Silent network tolerance.
    }
}

async function sendMessage(text?: string, qaId?: number): Promise<void> {
    const clean = (text ?? draft.value).trim();
    if (!clean || loading.value || !isEnabled.value) return;

    if (!qaId && text === undefined) {
        draft.value = '';
    }

    messages.value.push({
        id: `local_${Date.now()}`,
        sender: 'visitor',
        body: clean,
        createdAt: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
    });
    await scrollToBottom();

    loading.value = true;
    try {
        const res = await fetch(`/${current.value}/chatbot/message`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: getCsrfHeaders(),
            body: JSON.stringify({
                token: sessionToken.value,
                message: clean,
                qa_id: qaId ?? null,
            }),
        });
        if (!res.ok) {
            messages.value.push({
                id: `err_${Date.now()}`,
                sender: 'bot',
                body: pick({
                    ar: 'تعذّر الوصول إلى المساعد حالياً، يرجى المحاولة مجدداً.',
                    en: 'Unable to reach assistant right now, please retry.',
                    fr: 'Impossible de joindre l’assistant pour le moment.',
                }),
            });
            return;
        }
        const payload = await res.json();
        if (payload.conversation) {
            conversationStatus.value = payload.conversation.status || 'bot_active';
            messages.value = payload.conversation.messages ?? [];
        }
    } finally {
        loading.value = false;
        await scrollToBottom();
    }
}

async function submitEscalation(): Promise<void> {
    if (!isEnabled.value || loading.value) return;
    if (escalationName.value.trim().length < 2 || escalationMessage.value.trim().length < 3) {
        escalationError.value = pick({
            ar: 'يرجى كتابة الاسم والرسالة لإرسالها إلى الإدارة.',
            en: 'Please enter your name and message for the Admin team.',
            fr: 'Veuillez saisir votre nom et votre message.',
        });
        return;
    }

    escalationError.value = '';
    loading.value = true;
    try {
        const res = await fetch(`/${current.value}/chatbot/escalate`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: getCsrfHeaders(),
            body: JSON.stringify({
                token: sessionToken.value,
                visitor_name: escalationName.value.trim(),
                visitor_email: escalationEmail.value.trim() || null,
                visitor_organization: escalationOrg.value.trim() || null,
                message: escalationMessage.value.trim(),
            }),
        });
        if (!res.ok) {
            escalationError.value = pick({
                ar: 'تعذّر إرسال الطلب حالياً. تأكد من صحة البيانات.',
                en: 'Failed to submit escalation. Please verify fields.',
                fr: 'Échec de l’envoi à l’administration.',
            });
            return;
        }
        const payload = await res.json();
        if (payload.conversation) {
            conversationStatus.value = payload.conversation.status || 'needs_admin';
            messages.value = payload.conversation.messages ?? [];
        }
        showEscalationForm.value = false;
        escalationMessage.value = '';
        await scrollToBottom();
    } finally {
        loading.value = false;
    }
}

function handleQuickPrompt(prompt: ChatbotQuickPrompt): void {
    sendMessage(prompt.question, prompt.id);
}

function resetChatSession(): void {
    try {
        const fresh =
            'asbu_' +
            (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function'
                ? crypto.randomUUID().replace(/-/g, '')
                : `${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 10)}`);
        localStorage.setItem(STORAGE_TOKEN_KEY, fresh);
        sessionToken.value = fresh;
    } catch {
        sessionToken.value = `asbu_${Date.now().toString(36)}_reset`;
    }
    messages.value = [];
    conversationStatus.value = 'new';
    showEscalationForm.value = false;
}

function isExternalUrl(url: string): boolean {
    return /^https?:\/\//i.test(url);
}

function stopPolling(): void {
    if (pollTimer !== null) {
        window.clearInterval(pollTimer);
        pollTimer = null;
    }
}

function startPolling(): void {
    stopPolling();
    pollTimer = window.setInterval(() => {
        if (open.value || conversationStatus.value === 'needs_admin') {
            fetchHistory(true);
        }
    }, 10000);
}

watch(open, async (isOpen) => {
    if (isOpen) {
        hasUnreadAdminReply.value = false;
        await fetchHistory(false);
        await scrollToBottom();
    }
});

onMounted(() => {
    loadSavedCoords();
    window.addEventListener('resize', handleWindowResize, { passive: true });
    sessionToken.value = getOrCreateToken();
    if (isEnabled.value) {
        fetchHistory(true);
        startPolling();
    }
});

onUnmounted(() => {
    window.removeEventListener('resize', handleWindowResize);
    window.removeEventListener('pointermove', onPointerMove);
    window.removeEventListener('pointerup', onPointerUp);
    window.removeEventListener('pointercancel', onPointerUp);
    stopPolling();
});
</script>

<template>
    <div v-if="isEnabled && config" class="no-print">
        <!-- Floating Chatbot Drawer -->
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="translate-y-4 scale-95 opacity-0"
            enter-to-class="translate-y-0 scale-100 opacity-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="translate-y-0 scale-100 opacity-100"
            leave-to-class="translate-y-4 scale-95 opacity-0"
        >
            <section
                v-if="open"
                role="dialog"
                :aria-label="config.botName"
                :style="dialogStyle"
                class="fixed z-50 flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-[0_24px_60px_-15px_rgba(7,17,30,0.45)] backdrop-blur-2xl dark:border-white/15 dark:bg-[#0E1A2E]/95"
            >
                <!-- Header -->
                <header :class="`relative flex items-center justify-between gap-3 bg-gradient-to-r ${headerGradient} px-4 py-3.5 text-white`">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-asbu-gold/60 backdrop-blur-md">
                            <Bot class="h-5 w-5 text-asbu-gold" />
                            <span class="absolute -bottom-0.5 -end-0.5 h-2.5 w-2.5 rounded-full bg-emerald-400 ring-2 ring-[#0B192E]"></span>
                        </div>
                        <div class="min-w-0">
                            <h2 class="truncate text-sm font-extrabold tracking-tight text-white">
                                {{ config.botName }}
                            </h2>
                            <p class="flex items-center gap-1.5 text-[11px] font-medium text-slate-200">
                                <span
                                    class="inline-block h-1.5 w-1.5 rounded-full"
                                    :class="conversationStatus === 'needs_admin' ? 'bg-amber-300' : 'bg-emerald-300'"
                                ></span>
                                <span v-if="conversationStatus === 'needs_admin'">
                                    {{ pick({ ar: 'بانتظار رد الإدارة المباشر', en: 'Escalated to Admin Desk', fr: 'Transmis à l’administration' }) }}
                                </span>
                                <span v-else-if="conversationStatus === 'admin_replied'">
                                    {{ pick({ ar: 'متصل بفريق الإدارة', en: 'Admin Team Replied', fr: 'Réponse de l’équipe ASBU' }) }}
                                </span>
                                <span v-else>
                                    {{ pick({ ar: 'متصل مباشرة بلوحة الإدارة', en: 'Connected to ASBU Admin', fr: 'Connecté au portail ASBU' }) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1">
                        <button
                            v-if="config.allowEscalation"
                            type="button"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/10 text-amber-200 transition hover:bg-white/20"
                            :title="pick({ ar: 'مراسلة الإدارة مباشرة', en: 'Message Admin Directly', fr: 'Contacter l’équipe' })"
                            @click="showEscalationForm = !showEscalationForm"
                        >
                            <Headset class="h-4 w-4" />
                        </button>
                        <button
                            type="button"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/10 text-slate-200 transition hover:bg-white/20"
                            :title="pick({ ar: 'محادثة جديدة', en: 'New Conversation', fr: 'Nouvelle conversation' })"
                            @click="resetChatSession"
                        >
                            <RotateCcw class="h-4 w-4" />
                        </button>
                        <button
                            type="button"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/10 text-white transition hover:bg-rose-500/80"
                            :aria-label="pick({ ar: 'إغلاق', en: 'Close', fr: 'Fermer' })"
                            @click="open = false"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>
                </header>

                <!-- Escalate to Admin Slide Panel -->
                <div
                    v-if="showEscalationForm && config.allowEscalation"
                    class="border-b border-amber-200/70 bg-amber-50/90 p-3.5 dark:border-amber-800/40 dark:bg-amber-950/30"
                >
                    <div class="mb-2 flex items-center justify-between">
                        <span class="flex items-center gap-1.5 text-xs font-extrabold text-amber-900 dark:text-amber-200">
                            <Headset class="h-3.5 w-3.5" />
                            {{ pick({ ar: 'إرسال استفسار مباشر للوحة الإدارة', en: 'Send Direct Request to ASBU Admin', fr: 'Demande directe à l’administration' }) }}
                        </span>
                        <button type="button" class="text-xs font-bold text-slate-500 hover:text-slate-700" @click="showEscalationForm = false">
                            ✕
                        </button>
                    </div>
                    <div class="space-y-2">
                        <div class="grid grid-cols-2 gap-2">
                            <input
                                v-model="escalationName"
                                type="text"
                                :placeholder="pick({ ar: 'الاسم الكامل *', en: 'Full name *', fr: 'Nom complet *' })"
                                class="rounded-xl border border-amber-300/70 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white"
                            />
                            <input
                                v-model="escalationEmail"
                                type="email"
                                :placeholder="pick({ ar: 'البريد (اختياري)', en: 'Email (optional)', fr: 'E-mail (optionnel)' })"
                                class="rounded-xl border border-amber-300/70 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white"
                            />
                        </div>
                        <input
                            v-model="escalationOrg"
                            type="text"
                            :placeholder="pick({ ar: 'الهيئة / المؤسسة الإعلامية (اختياري)', en: 'Broadcaster / Organization', fr: 'Organisme / Média' })"
                            class="w-full rounded-xl border border-amber-300/70 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white"
                        />
                        <textarea
                            v-model="escalationMessage"
                            rows="2"
                            :placeholder="pick({ ar: 'اكتب رسالتك لفريق الإدارة...', en: 'Write your message for our admin team...', fr: 'Écrivez votre message...' })"
                            class="w-full rounded-xl border border-amber-300/70 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white"
                        ></textarea>
                        <p v-if="escalationError" class="text-[11px] font-bold text-rose-600 dark:text-rose-400">
                            {{ escalationError }}
                        </p>
                        <button
                            type="button"
                            :disabled="loading"
                            class="w-full rounded-xl bg-gradient-to-r from-[#1B365D] to-[#0F4C5C] py-2 text-xs font-extrabold text-white transition hover:brightness-110 disabled:opacity-50"
                            @click="submitEscalation"
                        >
                            {{ pick({ ar: 'إرسال للوحة الإدارة الآن', en: 'Send to Admin Dashboard', fr: 'Envoyer au tableau de bord' }) }}
                        </button>
                    </div>
                </div>

                <!-- Messages Feed -->
                <div ref="scrollBox" class="flex-1 space-y-3 overflow-y-auto p-4">
                    <!-- Welcome Greeting Bubble -->
                    <div class="flex items-start gap-2.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-asbu-primary/10 text-asbu-primary dark:bg-asbu-gold/15 dark:text-asbu-gold">
                            <Sparkles class="h-3.5 w-3.5" />
                        </span>
                        <div class="max-w-[85%] rounded-2xl rounded-ts-sm border border-slate-200/80 bg-slate-50 px-3.5 py-2.5 text-xs leading-relaxed text-slate-800 shadow-xs dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100">
                            {{ config.welcome }}
                        </div>
                    </div>

                    <!-- Admin-managed Quick Question Chips -->
                    <div
                        v-if="config.showQuickPrompts && config.quickPrompts.length > 0 && messages.length === 0"
                        class="space-y-1.5 ps-9"
                    >
                        <p class="text-[10.5px] font-bold text-slate-500 dark:text-slate-400">
                            {{ pick({ ar: 'أسئلة سريعة مقترحة:', en: 'Quick topics:', fr: 'Sujets rapides :' }) }}
                        </p>
                        <div class="flex flex-wrap gap-1.5">
                            <button
                                v-for="qp in config.quickPrompts"
                                :key="qp.id"
                                type="button"
                                class="rounded-xl border border-asbu-primary/20 bg-white px-2.5 py-1.5 text-start text-[11px] font-bold text-asbu-primary shadow-2xs transition hover:border-asbu-gold hover:bg-asbu-gold/10 dark:border-slate-700 dark:bg-slate-800/80 dark:text-sky-200 dark:hover:border-asbu-gold"
                                @click="handleQuickPrompt(qp)"
                            >
                                {{ qp.question }}
                            </button>
                        </div>
                    </div>

                    <!-- Conversation Bubbles -->
                    <template v-for="msg in messages" :key="msg.id">
                        <!-- Visitor Message -->
                        <div v-if="msg.sender === 'visitor'" class="flex justify-end">
                            <div class="max-w-[85%] rounded-2xl rounded-te-sm bg-gradient-to-r from-[#1B365D] to-[#0F4C5C] px-3.5 py-2.5 text-xs leading-relaxed text-white shadow-sm">
                                <p class="whitespace-pre-line">{{ msg.body }}</p>
                                <span v-if="msg.createdAt" class="mt-1 block text-end text-[9px] text-white/70">{{ msg.createdAt }}</span>
                            </div>
                        </div>

                        <!-- Admin Human Reply -->
                        <div v-else-if="msg.sender === 'admin'" class="flex items-start gap-2.5">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-700 dark:text-emerald-300">
                                <CheckCircle2 class="h-4 w-4" />
                            </span>
                            <div class="max-w-[85%] rounded-2xl rounded-ts-sm border border-emerald-300/70 bg-emerald-50 px-3.5 py-2.5 text-xs leading-relaxed text-emerald-950 shadow-xs dark:border-emerald-800/70 dark:bg-emerald-950/40 dark:text-emerald-100">
                                <span class="mb-1 inline-flex items-center gap-1 rounded-full bg-emerald-600/15 px-2 py-0.5 text-[10px] font-extrabold text-emerald-800 dark:text-emerald-300">
                                    {{ pick({ ar: 'رد مباشر من الإدارة', en: 'Admin Team Reply', fr: 'Réponse de l’équipe' }) }}
                                </span>
                                <p class="whitespace-pre-line">{{ msg.body }}</p>
                                <span v-if="msg.createdAt" class="mt-1 block text-[9px] opacity-65">{{ msg.createdAt }}</span>
                            </div>
                        </div>

                        <!-- Automated Bot Reply -->
                        <div v-else class="flex items-start gap-2.5">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-asbu-primary/10 text-asbu-primary dark:bg-asbu-gold/15 dark:text-asbu-gold">
                                <Bot class="h-3.5 w-3.5" />
                            </span>
                            <div class="max-w-[85%] space-y-2 rounded-2xl rounded-ts-sm border border-slate-200/80 bg-slate-50 px-3.5 py-2.5 text-xs leading-relaxed text-slate-800 shadow-xs dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100">
                                <p class="whitespace-pre-line">{{ msg.body }}</p>
                                <div v-if="msg.action && msg.action.url" class="pt-0.5">
                                    <a
                                        v-if="isExternalUrl(msg.action.url)"
                                        :href="msg.action.url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 rounded-full bg-asbu-primary px-3 py-1 text-[11px] font-bold text-white transition hover:bg-asbu-secondary"
                                    >
                                        <span>{{ msg.action.label }}</span>
                                        <ArrowUpRight class="h-3 w-3" />
                                    </a>
                                    <Link
                                        v-else
                                        :href="msg.action.url"
                                        class="inline-flex items-center gap-1 rounded-full bg-asbu-primary px-3 py-1 text-[11px] font-bold text-white transition hover:bg-asbu-secondary"
                                        @click="open = false"
                                    >
                                        <span>{{ msg.action.label }}</span>
                                        <ArrowUpRight class="h-3 w-3" />
                                    </Link>
                                </div>
                                <span v-if="msg.createdAt" class="block text-[9px] text-slate-400">{{ msg.createdAt }}</span>
                            </div>
                        </div>
                    </template>

                    <!-- Typing indicator -->
                    <div v-if="loading" class="flex items-center gap-2 ps-9 text-xs text-slate-400">
                        <span class="inline-flex gap-1 rounded-full bg-slate-100 px-3 py-1.5 dark:bg-slate-800">
                            <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-asbu-gold"></span>
                            <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-asbu-gold [animation-delay:0.15s]"></span>
                            <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-asbu-gold [animation-delay:0.3s]"></span>
                        </span>
                    </div>
                </div>

                <!-- Input Bar -->
                <form
                    class="flex items-center gap-2 border-t border-slate-200/80 bg-white/90 px-3 py-2.5 dark:border-slate-800 dark:bg-[#0B1628]"
                    @submit.prevent="sendMessage()"
                >
                    <input
                        v-model="draft"
                        type="text"
                        :placeholder="pick({ ar: 'اكتب سؤالك هنا...', en: 'Ask anything about ASBU...', fr: 'Posez votre question...' })"
                        class="flex-1 rounded-2xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-asbu-primary focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white"
                    />
                    <button
                        type="submit"
                        :disabled="loading || !draft.trim()"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-r from-[#1B365D] to-[#0F4C5C] text-white shadow-sm transition hover:brightness-110 disabled:opacity-40"
                        :aria-label="pick({ ar: 'إرسال', en: 'Send', fr: 'Envoyer' })"
                    >
                        <Send class="h-4 w-4 rtl:-scale-x-100" />
                    </button>
                </form>
            </section>
        </Transition>

        <!-- Draggable Circular Floating Chatbot Orb -->
        <div
            :style="orbStyle"
            class="fixed z-40 touch-none select-none"
            @mouseenter="isHovered = true"
            @mouseleave="isHovered = false"
        >
            <!-- Ambient Soft Halo Pulse when idle -->
            <span
                v-if="!open && !isDragging"
                class="pointer-events-none absolute -inset-1 animate-pulse rounded-full bg-gradient-to-tr from-asbu-gold/45 via-cyan-400/35 to-asbu-gold/45 blur-md"
                aria-hidden="true"
            ></span>

            <!-- Hover Pill Tooltip (does not cover content at rest) -->
            <Transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="scale-95 opacity-0"
                enter-to-class="scale-100 opacity-100"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="scale-100 opacity-100"
                leave-to-class="scale-95 opacity-0"
            >
                <div
                    v-if="isHovered && !isDragging && !open"
                    class="pointer-events-none absolute top-1/2 -translate-y-1/2 whitespace-nowrap rounded-full border border-asbu-gold/40 bg-[#0B1626]/95 px-3 py-1.5 text-[11px] font-bold text-white shadow-xl backdrop-blur-xl"
                    :class="tooltipOnEnd ? 'left-full ml-2.5' : 'right-full mr-2.5'"
                >
                    <div class="flex items-center gap-1.5">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        <span>{{ config.botName }}</span>
                        <span class="text-white/40">·</span>
                        <span class="text-[10px] font-medium text-asbu-gold">
                            {{ pick({ ar: 'اسحب للتحريك', en: 'Drag to move', fr: 'Glisser' }) }}
                        </span>
                    </div>
                </div>
            </Transition>

            <button
                type="button"
                :aria-expanded="open"
                :aria-label="config.botName"
                :class="`group relative flex h-full w-full items-center justify-center rounded-full bg-gradient-to-br ${headerGradient} text-white shadow-[0_14px_35px_-6px_rgba(11,22,38,0.6)] ring-2 ring-asbu-gold/85 backdrop-blur-xl transition-transform duration-200 ${isDragging ? 'scale-110 cursor-grabbing ring-4 ring-asbu-gold' : 'cursor-grab hover:scale-105 active:scale-95'}`"
                @pointerdown="onPointerDown"
                @click="handleOrbClick"
            >
                <!-- Subtle Inner Shimmer Rim -->
                <span class="pointer-events-none absolute inset-1 rounded-full border border-white/20" aria-hidden="true"></span>

                <X v-if="open" class="relative h-6 w-6 text-asbu-gold transition-transform duration-200 group-hover:rotate-90" />
                <template v-else>
                    <MessageSquareText class="relative h-6 w-6 text-asbu-gold transition-transform duration-200 group-hover:scale-110" />
                    <span
                        class="absolute -bottom-0.5 -end-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-[#0B1626] text-sky-300 ring-1 ring-asbu-gold/70 shadow-xs"
                        aria-hidden="true"
                    >
                        <Move class="h-2.5 w-2.5" />
                    </span>
                </template>

                <span
                    v-if="hasUnreadAdminReply && !open"
                    class="absolute -top-0.5 -start-0.5 h-3.5 w-3.5 rounded-full bg-emerald-400 ring-2 ring-[#0B1626] animate-bounce"
                ></span>
            </button>
        </div>
    </div>
</template>
