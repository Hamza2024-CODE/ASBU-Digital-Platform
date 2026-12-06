<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    Eye,
    EyeOff,
    Globe,
    KeyRound,
    Lock,
    LogIn,
    Mail,
    Monitor,
    Moon,
    Radio,
    ShieldCheck,
    Sparkles,
    Sun,
    UserCheck,
} from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watchEffect } from 'vue';
import { useTheme } from '@/composables/useTheme';
import type { LocaleCode } from '@/types/portal';

defineProps<{
    isLocalDemo: boolean;
}>();

const page = usePage();
const { themeMode, cycleTheme } = useTheme();

const initialLocale = computed<LocaleCode>(() => {
    const loc = page.props.locale?.current;
    return loc === 'en' || loc === 'fr' || loc === 'ar' ? loc : 'ar';
});

const activeLocale = ref<LocaleCode>(initialLocale.value);
const activeDir = computed<'rtl' | 'ltr'>(() => (activeLocale.value === 'ar' ? 'rtl' : 'ltr'));

watchEffect(() => {
    if (typeof document !== 'undefined') {
        document.documentElement.lang = activeLocale.value;
        document.documentElement.dir = activeDir.value;
    }
});

interface LoginCopy {
    pageTitle: string;
    brandTitle: string;
    brandSubtitle: string;
    badgeLive: string;
    heroTagline: string;
    heroDesc: string;
    chips: [string, string, string];
    formTitle: string;
    formSubtitle: string;
    securityBanner: string;
    emailLabel: string;
    emailPlaceholder: string;
    passwordLabel: string;
    passwordPlaceholder: string;
    showPasswordAria: string;
    hidePasswordAria: string;
    submitLabel: string;
    submittingLabel: string;
    localDemoTitle: string;
    localDemoHint: string;
    localDemoEnvPrefix: string;
    returnPortal: string;
    themeLabels: { light: string; dark: string; system: string };
}

const LOGIN_COPY: Record<LocaleCode, LoginCopy> = {
    ar: {
        pageTitle: 'تسجيل الدخول — منظومة إدارة مركز ASBU',
        brandTitle: 'منظومة إدارة مركز التبادل',
        brandSubtitle: 'اتحاد إذاعات الدول العربية (ASBU) · الجزائر',
        badgeLive: 'بوابة التحرير والإدارة المعتمدة',
        heroTagline: 'لوحة التحكم الرقمية للتبادل الإخباري والبرامجي',
        heroDesc: 'بيئة مؤسسية مؤمّنة لإدارة النشرات، اعتماد الحقوق، ومتابعة البث عبر منظومتي MENOS وASBU Cloud.',
        chips: ['حوكمة الأدوار RBAC', 'التحقق الثنائي TOTP MFA', 'تتبع أمني 24/7'],
        formTitle: 'تسجيل الدخول إلى لوحة التحكم',
        formSubtitle: 'أدخل بيانات الاعتماد المؤسسية للوصول إلى مساحة العمل المحمية.',
        securityBanner: 'محمي بتحديد المحاولات، صلاحيات RBAC، التحقق الثنائي TOTP MFA وسجل التدقيق الشامل.',
        emailLabel: 'البريد الإلكتروني المؤسسي',
        emailPlaceholder: 'admin@asbucenter.local',
        passwordLabel: 'كلمة المرور',
        passwordPlaceholder: '••••••••••••',
        showPasswordAria: 'إظهار كلمة المرور',
        hidePasswordAria: 'إخفاء كلمة المرور',
        submitLabel: 'الدخول إلى منظومة الإدارة',
        submittingLabel: 'جارٍ التحقق من الصلاحيات...',
        localDemoTitle: 'بيئة التطوير المحلية · انقر لاختيار حساب تجريبي:',
        localDemoHint: 'كلمة المرور تُقرأ محلياً من المتغير:',
        localDemoEnvPrefix: '.env → ASBU_DEV_SEED_PASSWORD',
        returnPortal: 'العودة إلى البوابة العامة',
        themeLabels: { light: 'نهاري', dark: 'ليلي', system: 'حسب النظام' },
    },
    en: {
        pageTitle: 'CMS Sign In — ASBU Digital Platform',
        brandTitle: 'ASBU Center CMS',
        brandSubtitle: 'Arab States Broadcasting Union · Algiers',
        badgeLive: 'Authenticated Editorial & Admin Gateway',
        heroTagline: 'Unified Broadcast & News Exchange Command',
        heroDesc: 'Secured institutional workspace for newsroom publishing, rights clearance, and MENOS / ASBU Cloud oversight.',
        chips: ['RBAC Governance', 'TOTP MFA Security', '24/7 Audit Trail'],
        formTitle: 'Sign In to Administration Portal',
        formSubtitle: 'Authenticate with your institutional credentials to access the protected CMS workspace.',
        securityBanner: 'Protected by Rate Limiting, RBAC Policies, TOTP MFA & immutable Audit Trail.',
        emailLabel: 'Institutional Email',
        emailPlaceholder: 'admin@asbucenter.local',
        passwordLabel: 'Password',
        passwordPlaceholder: '••••••••••••',
        showPasswordAria: 'Show password',
        hidePasswordAria: 'Hide password',
        submitLabel: 'Sign In to CMS',
        submittingLabel: 'Verifying credentials...',
        localDemoTitle: 'Local Environment · Click to prefill account email:',
        localDemoHint: 'Seed password is read locally from:',
        localDemoEnvPrefix: '.env → ASBU_DEV_SEED_PASSWORD',
        returnPortal: 'Return to Public Portal',
        themeLabels: { light: 'Light', dark: 'Dark', system: 'System' },
    },
    fr: {
        pageTitle: 'Connexion CMS — Plateforme Numérique ASBU',
        brandTitle: 'CMS du Centre ASBU',
        brandSubtitle: 'Union de Radiodiffusion des États Arabes · Alger',
        badgeLive: 'Portail éditorial et administratif sécurisé',
        heroTagline: 'Pilotage numérique de l’échange d’actualités',
        heroDesc: 'Espace institutionnel sécurisé pour la publication, la validation des droits et le suivi MENOS / ASBU Cloud.',
        chips: ['Gouvernance RBAC', 'Double facteur TOTP MFA', 'Journal d’audit 24/7'],
        formTitle: 'Connexion à l’espace d’administration',
        formSubtitle: 'Authentifiez-vous avec vos identifiants institutionnels pour accéder au CMS protégé.',
        securityBanner: 'Protégé par limitation de tentatives, politiques RBAC, MFA TOTP et journalisation complète.',
        emailLabel: 'Adresse e-mail institutionnelle',
        emailPlaceholder: 'admin@asbucenter.local',
        passwordLabel: 'Mot de passe',
        passwordPlaceholder: '••••••••••••',
        showPasswordAria: 'Afficher le mot de passe',
        hidePasswordAria: 'Masquer le mot de passe',
        submitLabel: 'Se connecter au CMS',
        submittingLabel: 'Vérification en cours...',
        localDemoTitle: 'Environnement local · Cliquez pour pré-remplir l’e-mail :',
        localDemoHint: 'Le mot de passe initial est lu localement depuis :',
        localDemoEnvPrefix: '.env → ASBU_DEV_SEED_PASSWORD',
        returnPortal: 'Retour au portail public',
        themeLabels: { light: 'Clair', dark: 'Sombre', system: 'Système' },
    },
};

const copy = computed(() => LOGIN_COPY[activeLocale.value]);

interface ShowcaseSlide {
    src: string;
    label: Record<LocaleCode, string>;
}

const SHOWCASE_SLIDES: ShowcaseSlide[] = [
    {
        src: '/images/editorial/hero-broadcast-hub.webp',
        label: {
            ar: 'غرفة العمليات والبث الرئيسية',
            en: 'Master Broadcast Control Room',
            fr: 'Régie principale de diffusion',
        },
    },
    {
        src: '/images/editorial/tech-menos-cloud.webp',
        label: {
            ar: 'محطة MENOS & ASBU Cloud',
            en: 'MENOS & ASBU Cloud Station',
            fr: 'Station MENOS & ASBU Cloud',
        },
    },
    {
        src: '/images/official/asbu-center-hq.webp',
        label: {
            ar: 'مقر المركز العربي ببوشاوي · الجزائر',
            en: 'ASBU Exchange Center · Algiers',
            fr: 'Centre d’échange ASBU · Alger',
        },
    },
];

const activeSlideIndex = ref(0);
let slideTimer: number | null = null;

onMounted(() => {
    slideTimer = window.setInterval(() => {
        activeSlideIndex.value = (activeSlideIndex.value + 1) % SHOWCASE_SLIDES.length;
    }, 5500);
});

onBeforeUnmount(() => {
    if (slideTimer !== null) {
        window.clearInterval(slideTimer);
    }
});

interface DemoAccount {
    email: string;
    role: Record<LocaleCode, string>;
    accentClass: string;
}

const DEMO_ACCOUNTS: DemoAccount[] = [
    {
        email: 'admin@asbucenter.local',
        role: { ar: 'مدير النظام الأعلى', en: 'Super Admin', fr: 'Super Admin' },
        accentClass: 'border-asbu-gold/50 bg-asbu-gold/15 text-amber-900 hover:bg-asbu-gold/25 dark:text-amber-200',
    },
    {
        email: 'editor@asbucenter.local',
        role: { ar: 'رئيس التحرير', en: 'Chief Editor', fr: 'Rédacteur en chef' },
        accentClass: 'border-emerald-400/50 bg-emerald-500/12 text-emerald-900 hover:bg-emerald-500/20 dark:text-emerald-200',
    },
    {
        email: 'journalist@asbucenter.local',
        role: { ar: 'صحفي محرر', en: 'Journalist', fr: 'Journaliste' },
        accentClass: 'border-cyan-400/50 bg-cyan-500/12 text-cyan-900 hover:bg-cyan-500/20 dark:text-cyan-200',
    },
];

const form = useForm({
    email: '',
    password: '',
});

const showPassword = ref(false);

function selectDemoAccount(email: string): void {
    form.email = email;
}

function submit(): void {
    form.post('/admin/login', {
        onFinish: () => form.reset('password'),
    });
}

const pointerX = ref(50);
const pointerY = ref(50);
const isCardHovered = ref(false);

function onCardPointerMove(event: MouseEvent): void {
    const el = event.currentTarget as HTMLElement | null;
    if (!el) return;
    const rect = el.getBoundingClientRect();
    isCardHovered.value = true;
    pointerX.value = Math.max(0, Math.min(100, ((event.clientX - rect.left) / rect.width) * 100));
    pointerY.value = Math.max(0, Math.min(100, ((event.clientY - rect.top) / rect.height) * 100));
}

function onCardPointerLeave(): void {
    isCardHovered.value = false;
}

const formGlowStyle = computed(() => {
    if (!isCardHovered.value) return { opacity: '0' };
    return {
        opacity: '1',
        background: `radial-gradient(320px circle at ${pointerX.value}% ${pointerY.value}%, rgba(57, 87, 137, 0.12), rgba(196, 164, 98, 0.1) 45%, transparent 75%)`,
    };
});

const portalHref = computed(() => `/${activeLocale.value}`);
const LOCALES: { code: LocaleCode; label: string }[] = [
    { code: 'ar', label: 'العربية' },
    { code: 'en', label: 'EN' },
    { code: 'fr', label: 'FR' },
];
</script>

<template>
    <Head :title="copy.pageTitle" />

    <div
        :dir="activeDir"
        class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-slate-100 px-4 py-10 transition-colors duration-300 sm:px-6 lg:px-8 dark:bg-[#070E1A]"
    >
        <!-- Rich colorful animated mesh & telemetry grid backdrop -->
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 overflow-hidden"
        >
            <div
                class="asbu-orb-float absolute -top-32 start-[-8%] h-[28rem] w-[28rem] rounded-full bg-gradient-to-br from-asbu-primary/25 via-cyan-500/20 to-teal-400/15 blur-3xl dark:from-blue-600/25 dark:via-cyan-500/20"
            ></div>
            <div
                class="asbu-orb-float absolute -bottom-32 end-[-6%] h-[30rem] w-[30rem] rounded-full bg-gradient-to-tr from-asbu-gold/30 via-amber-400/20 to-indigo-500/15 blur-3xl dark:from-asbu-gold/20 dark:via-indigo-500/20"
                style="animation-delay: -4s"
            ></div>
            <div
                class="absolute inset-0 opacity-35 dark:opacity-20"
                style="background-image: radial-gradient(circle at 1px 1px, rgba(57, 87, 137, 0.22) 1px, transparent 0); background-size: 28px 28px;"
            ></div>
        </div>

        <!-- Top floating controls bar (Portal return + Locale + Theme) -->
        <div class="relative z-20 mb-6 flex w-full max-w-5xl flex-wrap items-center justify-between gap-3">
            <Link
                :href="portalHref"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200/80 bg-white/80 px-4 py-2 text-xs font-bold text-asbu-primary shadow-sm backdrop-blur-md transition hover:-translate-y-0.5 hover:border-asbu-gold/60 hover:shadow-md dark:border-slate-700/80 dark:bg-slate-900/80 dark:text-slate-100"
            >
                <ArrowRight v-if="activeDir === 'rtl'" class="h-3.5 w-3.5 text-asbu-gold" />
                <ArrowLeft v-else class="h-3.5 w-3.5 text-asbu-gold" />
                <span>{{ copy.returnPortal }}</span>
            </Link>

            <div class="flex items-center gap-2">
                <!-- Locale pill switcher -->
                <div
                    class="inline-flex items-center gap-1 rounded-full border border-slate-200/80 bg-white/80 p-1 shadow-sm backdrop-blur-md dark:border-slate-700/80 dark:bg-slate-900/80"
                >
                    <Globe class="mx-1.5 h-3.5 w-3.5 text-slate-500 dark:text-slate-400" />
                    <button
                        v-for="loc in LOCALES"
                        :key="loc.code"
                        type="button"
                        class="rounded-full px-2.5 py-1 text-xs font-bold transition"
                        :class="
                            activeLocale === loc.code
                                ? 'bg-asbu-gold text-asbu-dark shadow-xs'
                                : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'
                        "
                        @click="activeLocale = loc.code"
                    >
                        {{ loc.label }}
                    </button>
                </div>

                <!-- Theme cycle button -->
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-white/80 px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm backdrop-blur-md transition hover:border-asbu-gold/60 dark:border-slate-700/80 dark:bg-slate-900/80 dark:text-slate-200"
                    :title="copy.themeLabels[themeMode]"
                    @click="cycleTheme"
                >
                    <Sun v-if="themeMode === 'light'" class="h-3.5 w-3.5 text-amber-500" />
                    <Moon v-else-if="themeMode === 'dark'" class="h-3.5 w-3.5 text-sky-400" />
                    <Monitor v-else class="h-3.5 w-3.5 text-emerald-500" />
                    <span class="hidden sm:inline">{{ copy.themeLabels[themeMode] }}</span>
                </button>
            </div>
        </div>

        <!-- Main split glassmorphic card -->
        <div
            class="relative z-10 grid w-full max-w-5xl overflow-hidden rounded-[2rem] border border-white/70 bg-white/85 shadow-2xl shadow-asbu-primary/15 backdrop-blur-2xl lg:grid-cols-12 dark:border-slate-800/90 dark:bg-slate-900/85 dark:shadow-black/50"
            @mousemove="onCardPointerMove"
            @mouseleave="onCardPointerLeave"
        >
            <!-- Top colorful gradient beam -->
            <div
                aria-hidden="true"
                class="asbu-login-shimmer pointer-events-none absolute inset-x-0 top-0 z-30 h-1.5 bg-gradient-to-r from-asbu-primary via-cyan-400 to-asbu-gold"
            ></div>

            <!-- Interactive cursor aurora inside card -->
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-10 transition-opacity duration-300"
                :style="formGlowStyle"
            ></div>

            <!-- Visual Broadcast Showcase Panel -->
            <aside class="relative flex min-h-[300px] flex-col justify-between overflow-hidden bg-asbu-dark p-7 text-white sm:p-8 lg:col-span-5 lg:min-h-[580px]">
                <!-- Crossfading broadcast photography -->
                <div class="absolute inset-0">
                    <Transition name="asbu-slide-fade" mode="out-in">
                        <img
                            :key="SHOWCASE_SLIDES[activeSlideIndex].src"
                            :src="SHOWCASE_SLIDES[activeSlideIndex].src"
                            :alt="SHOWCASE_SLIDES[activeSlideIndex].label[activeLocale]"
                            class="asbu-ken-burns h-full w-full object-cover opacity-55"
                        />
                    </Transition>
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-asbu-dark/95 via-asbu-primary/75 to-[#0D213F]/90"
                    ></div>
                    <div
                        aria-hidden="true"
                        class="asbu-orb-float absolute -bottom-16 -start-12 h-56 w-56 rounded-full bg-asbu-gold/25 blur-3xl"
                    ></div>
                </div>

                <!-- Top Emblem & Branding -->
                <div class="relative z-10 flex items-center gap-3.5">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white p-1.5 shadow-lg shadow-black/30 ring-2 ring-asbu-gold/70">
                        <img
                            src="/images/brand/asbu-emblem.png"
                            alt="ASBU"
                            class="h-full w-full object-contain"
                        />
                    </div>
                    <div>
                        <div class="text-base font-extrabold tracking-tight text-white sm:text-lg">
                            {{ copy.brandTitle }}
                        </div>
                        <div class="text-[11px] font-medium text-asbu-gold/95">
                            {{ copy.brandSubtitle }}
                        </div>
                    </div>
                </div>

                <!-- Middle Hero Pitch -->
                <div class="relative z-10 my-8 space-y-4">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-asbu-gold/40 bg-white/10 px-3 py-1 text-[11px] font-bold text-amber-200 backdrop-blur-md"
                    >
                        <Radio class="h-3.5 w-3.5 animate-pulse text-emerald-400" />
                        {{ copy.badgeLive }}
                    </span>

                    <h2 class="text-2xl font-extrabold leading-snug text-white sm:text-[1.7rem]">
                        {{ copy.heroTagline }}
                    </h2>

                    <div class="asbu-hero-bar-sheen h-1 w-24 rounded-full bg-gradient-to-r from-asbu-gold via-amber-200 to-cyan-400"></div>

                    <p class="text-xs leading-relaxed text-slate-200/90 sm:text-sm">
                        {{ copy.heroDesc }}
                    </p>
                </div>

                <!-- Bottom Facility Switcher & Security Chips -->
                <div class="relative z-10 space-y-4">
                    <div class="flex flex-wrap gap-2">
                        <span
                            v-for="chip in copy.chips"
                            :key="chip"
                            class="inline-flex items-center gap-1 rounded-xl border border-white/15 bg-white/10 px-2.5 py-1 text-[11px] font-semibold text-slate-100 backdrop-blur-md"
                        >
                            <Sparkles class="h-3 w-3 text-asbu-gold" />
                            {{ chip }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-white/15 pt-3.5">
                        <span class="truncate text-[11px] font-medium text-slate-300">
                            {{ SHOWCASE_SLIDES[activeSlideIndex].label[activeLocale] }}
                        </span>
                        <div class="flex items-center gap-1.5">
                            <button
                                v-for="(slide, idx) in SHOWCASE_SLIDES"
                                :key="slide.src"
                                type="button"
                                :aria-label="slide.label[activeLocale]"
                                class="h-2 rounded-full transition-all duration-300"
                                :class="
                                    activeSlideIndex === idx
                                        ? 'w-6 bg-asbu-gold'
                                        : 'w-2 bg-white/40 hover:bg-white/75'
                                "
                                @click="activeSlideIndex = idx"
                            ></button>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Interactive Form Panel -->
            <main class="relative z-20 flex flex-col justify-center p-7 sm:p-10 lg:col-span-7">
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold tracking-tight text-asbu-primary sm:text-[1.75rem] dark:text-white">
                        {{ copy.formTitle }}
                    </h1>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm dark:text-slate-300">
                        {{ copy.formSubtitle }}
                    </p>
                </div>

                <!-- Enterprise Security Compliance Pill -->
                <div
                    class="mb-6 flex items-start gap-2.5 rounded-2xl border border-sky-200/80 bg-gradient-to-r from-blue-50/90 via-cyan-50/70 to-indigo-50/80 p-3.5 text-xs font-medium leading-relaxed text-asbu-primary shadow-2xs dark:border-sky-900/60 dark:from-sky-950/60 dark:via-slate-900/80 dark:to-indigo-950/60 dark:text-sky-200"
                >
                    <ShieldCheck class="mt-0.5 h-4 w-4 shrink-0 text-cyan-600 dark:text-cyan-400" />
                    <span>{{ copy.securityBanner }}</span>
                </div>

                <form class="space-y-4.5" @submit.prevent="submit">
                    <div>
                        <label
                            for="asbu-login-email"
                            class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200"
                        >
                            {{ copy.emailLabel }}
                        </label>
                        <div class="group relative">
                            <Mail
                                class="pointer-events-none absolute top-1/2 start-3.5 h-4 w-4 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-asbu-primary dark:group-focus-within:text-asbu-gold"
                            />
                            <input
                                id="asbu-login-email"
                                v-model="form.email"
                                dir="ltr"
                                type="email"
                                required
                                autocomplete="username"
                                :placeholder="copy.emailPlaceholder"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/90 py-3 ps-10 pe-4 text-sm font-medium text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:border-asbu-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-asbu-primary/10 dark:border-slate-700 dark:bg-slate-800/80 dark:text-white dark:focus:border-asbu-gold dark:focus:bg-slate-900 dark:focus:ring-asbu-gold/15"
                            />
                        </div>
                        <p v-if="form.errors.email" class="mt-1.5 text-xs font-semibold text-rose-600 dark:text-rose-400">
                            {{ form.errors.email }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="asbu-login-password"
                            class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200"
                        >
                            {{ copy.passwordLabel }}
                        </label>
                        <div class="group relative">
                            <KeyRound
                                class="pointer-events-none absolute top-1/2 start-3.5 h-4 w-4 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-asbu-primary dark:group-focus-within:text-asbu-gold"
                            />
                            <input
                                id="asbu-login-password"
                                v-model="form.password"
                                dir="ltr"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                :placeholder="copy.passwordPlaceholder"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/90 py-3 ps-10 pe-11 text-sm font-medium text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:border-asbu-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-asbu-primary/10 dark:border-slate-700 dark:bg-slate-800/80 dark:text-white dark:focus:border-asbu-gold dark:focus:bg-slate-900 dark:focus:ring-asbu-gold/15"
                            />
                            <button
                                type="button"
                                class="absolute top-1/2 end-3 -translate-y-1/2 rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-200/70 hover:text-asbu-primary dark:hover:bg-slate-700 dark:hover:text-asbu-gold"
                                :aria-label="showPassword ? copy.hidePasswordAria : copy.showPasswordAria"
                                @click="showPassword = !showPassword"
                            >
                                <EyeOff v-if="showPassword" class="h-4 w-4" />
                                <Eye v-else class="h-4 w-4" />
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="mt-1.5 text-xs font-semibold text-rose-600 dark:text-rose-400">
                            {{ form.errors.password }}
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="group relative flex w-full items-center justify-center gap-2.5 overflow-hidden rounded-2xl bg-gradient-to-r from-asbu-primary via-asbu-secondary to-cyan-600 px-5 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-asbu-primary/25 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-asbu-primary/35 disabled:cursor-not-allowed disabled:opacity-65"
                    >
                        <span
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/25 to-transparent transition-transform duration-700 group-hover:translate-x-full"
                        ></span>
                        <Lock v-if="!form.processing" class="h-4 w-4 transition-transform group-hover:scale-110" />
                        <LogIn v-else class="h-4 w-4 animate-spin" />
                        <span>{{ form.processing ? copy.submittingLabel : copy.submitLabel }}</span>
                    </button>
                </form>

                <!-- Local Environment Quick-Fill Accounts Selector (No passwords in client bundle) -->
                <div
                    v-if="isLocalDemo"
                    class="mt-6 rounded-2xl border border-amber-300/60 bg-gradient-to-br from-amber-50/90 via-white/80 to-emerald-50/70 p-4 shadow-xs dark:border-asbu-gold/30 dark:from-amber-950/35 dark:via-slate-900/70 dark:to-emerald-950/30"
                >
                    <div class="mb-2.5 flex items-center gap-2 text-xs font-bold text-amber-900 dark:text-amber-200">
                        <UserCheck class="h-4 w-4 shrink-0 text-asbu-gold" />
                        <span>{{ copy.localDemoTitle }}</span>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="account in DEMO_ACCOUNTS"
                            :key="account.email"
                            type="button"
                            class="inline-flex items-center gap-2 rounded-xl border px-3 py-1.5 text-xs font-bold transition-all hover:-translate-y-0.5"
                            :class="[
                                account.accentClass,
                                form.email === account.email ? 'ring-2 ring-asbu-primary ring-offset-1 dark:ring-asbu-gold dark:ring-offset-slate-900' : '',
                            ]"
                            @click="selectDemoAccount(account.email)"
                        >
                            <span>{{ account.role[activeLocale] }}</span>
                            <code dir="ltr" class="font-mono text-[11px] font-semibold opacity-85">{{ account.email }}</code>
                        </button>
                    </div>

                    <p class="mt-2.5 text-[11px] text-slate-600 dark:text-slate-300">
                        {{ copy.localDemoHint }}
                        <code
                            dir="ltr"
                            class="ms-1 inline-block rounded-md bg-white/90 px-1.5 py-0.5 font-mono text-[11px] font-semibold text-asbu-primary ring-1 ring-slate-200 dark:bg-slate-800 dark:text-amber-200 dark:ring-slate-700"
                        >
                            {{ copy.localDemoEnvPrefix }}
                        </code>
                    </p>
                </div>
            </main>
        </div>
    </div>
</template>

<style scoped>
.asbu-login-shimmer {
    background-size: 200% 100%;
    animation: asbuLoginShimmer 5s ease-in-out infinite;
}

.asbu-ken-burns {
    animation: asbuKenBurns 14s ease-in-out infinite alternate;
}

.asbu-slide-fade-enter-active,
.asbu-slide-fade-leave-active {
    transition: opacity 0.65s ease;
}

.asbu-slide-fade-enter-from,
.asbu-slide-fade-leave-to {
    opacity: 0;
}

@keyframes asbuLoginShimmer {
    0%,
    100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}

@keyframes asbuKenBurns {
    from {
        transform: scale(1);
    }
    to {
        transform: scale(1.07);
    }
}

@media (prefers-reduced-motion: reduce) {
    .asbu-login-shimmer,
    .asbu-ken-burns {
        animation: none;
    }
}
</style>
