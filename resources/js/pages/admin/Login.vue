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
    returnPortal: string;
    themeLabels: { light: string; dark: string; system: string };
}

const LOGIN_COPY: Record<LocaleCode, LoginCopy> = {
    ar: {
        pageTitle: 'تسجيل الدخول — المركز العربي لتبادل الأخبار والبرامج',
        brandTitle: 'المركز العربي لتبادل الأخبار والبرامج',
        brandSubtitle: 'اتحاد إذاعات الدول العربية (ASBU) · الجزائر',
        emailLabel: 'البريد الإلكتروني',
        emailPlaceholder: 'admin@asbucenter.local',
        passwordLabel: 'كلمة المرور',
        passwordPlaceholder: '••••••••••••',
        showPasswordAria: 'إظهار كلمة المرور',
        hidePasswordAria: 'إخفاء كلمة المرور',
        submitLabel: 'تسجيل الدخول',
        submittingLabel: 'جارٍ تسجيل الدخول...',
        localDemoTitle: 'حسابات البيئة المحلية:',
        localDemoHint: '.env → ASBU_DEV_SEED_PASSWORD',
        returnPortal: 'العودة إلى البوابة العامة',
        themeLabels: { light: 'نهاري', dark: 'ليلي', system: 'حسب النظام' },
    },
    en: {
        pageTitle: 'Sign In — ASBU News & Programs Exchange Center',
        brandTitle: 'ASBU Center CMS',
        brandSubtitle: 'Arab States Broadcasting Union · Algiers',
        emailLabel: 'Email',
        emailPlaceholder: 'admin@asbucenter.local',
        passwordLabel: 'Password',
        passwordPlaceholder: '••••••••••••',
        showPasswordAria: 'Show password',
        hidePasswordAria: 'Hide password',
        submitLabel: 'Sign In',
        submittingLabel: 'Signing in...',
        localDemoTitle: 'Local Environment Accounts:',
        localDemoHint: '.env → ASBU_DEV_SEED_PASSWORD',
        returnPortal: 'Return to Public Portal',
        themeLabels: { light: 'Light', dark: 'Dark', system: 'System' },
    },
    fr: {
        pageTitle: 'Connexion — Centre ASBU',
        brandTitle: 'CMS Centre ASBU',
        brandSubtitle: 'Union de Radiodiffusion des États Arabes · Alger',
        emailLabel: 'Adresse e-mail',
        emailPlaceholder: 'admin@asbucenter.local',
        passwordLabel: 'Mot de passe',
        passwordPlaceholder: '••••••••••••',
        showPasswordAria: 'Afficher le mot de passe',
        hidePasswordAria: 'Masquer le mot de passe',
        submitLabel: 'Se connecter',
        submittingLabel: 'Connexion...',
        localDemoTitle: 'Comptes locaux :',
        localDemoHint: '.env → ASBU_DEV_SEED_PASSWORD',
        returnPortal: 'Retour au portail public',
        themeLabels: { light: 'Clair', dark: 'Sombre', system: 'Système' },
    },
};

const copy = computed(() => LOGIN_COPY[activeLocale.value]);

const BACKDROP_SLIDES = [
    '/images/editorial/hero-broadcast-hub.webp',
    '/images/editorial/tech-menos-cloud.webp',
    '/images/official/asbu-center-hq.webp',
];

const activeSlideIndex = ref(0);
let slideTimer: number | null = null;

onMounted(() => {
    slideTimer = window.setInterval(() => {
        activeSlideIndex.value = (activeSlideIndex.value + 1) % BACKDROP_SLIDES.length;
    }, 6000);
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
        role: { ar: 'مدير النظام', en: 'Super Admin', fr: 'Super Admin' },
        accentClass: 'border-asbu-gold/60 bg-asbu-gold/15 text-amber-900 hover:bg-asbu-gold/25 dark:text-amber-200',
    },
    {
        email: 'editor@asbucenter.local',
        role: { ar: 'رئيس التحرير', en: 'Chief Editor', fr: 'Rédacteur' },
        accentClass: 'border-emerald-400/60 bg-emerald-500/15 text-emerald-900 hover:bg-emerald-500/25 dark:text-emerald-200',
    },
    {
        email: 'journalist@asbucenter.local',
        role: { ar: 'صحفي', en: 'Journalist', fr: 'Journaliste' },
        accentClass: 'border-cyan-400/60 bg-cyan-500/15 text-cyan-900 hover:bg-cyan-500/25 dark:text-cyan-200',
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

const cardGlowStyle = computed(() => {
    if (!isCardHovered.value) return { opacity: '0' };
    return {
        opacity: '1',
        background: `radial-gradient(280px circle at ${pointerX.value}% ${pointerY.value}%, rgba(6, 182, 212, 0.14), rgba(196, 164, 98, 0.12) 45%, transparent 72%)`,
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
        class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-[#0A172B] px-4 py-10 sm:px-6"
    >
        <!-- Full-bleed vibrant ASBU photography backdrop with smooth animated color washes -->
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
            <Transition name="asbu-slide-fade" mode="out-in">
                <img
                    :key="BACKDROP_SLIDES[activeSlideIndex]"
                    :src="BACKDROP_SLIDES[activeSlideIndex]"
                    alt=""
                    class="asbu-ken-burns h-full w-full object-cover opacity-55"
                />
            </Transition>
            <div
                class="absolute inset-0 bg-gradient-to-br from-[#0A172B]/80 via-[#152E52]/65 to-[#0D213B]/80"
            ></div>
            <div
                class="asbu-orb-float absolute -top-28 start-[-6%] h-96 w-96 rounded-full bg-cyan-500/25 blur-3xl"
            ></div>
            <div
                class="asbu-orb-float absolute -bottom-28 end-[-6%] h-[26rem] w-[26rem] rounded-full bg-asbu-gold/25 blur-3xl"
                style="animation-delay: -4s"
            ></div>
        </div>

        <!-- Top floating utility bar -->
        <div class="relative z-20 mb-6 flex w-full max-w-md flex-wrap items-center justify-between gap-2.5 sm:max-w-lg">
            <Link
                :href="portalHref"
                class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/15 px-3.5 py-2 text-xs font-bold text-white shadow-sm backdrop-blur-md transition hover:-translate-y-0.5 hover:border-asbu-gold/70 hover:bg-white/20"
            >
                <ArrowRight v-if="activeDir === 'rtl'" class="h-3.5 w-3.5 text-asbu-gold" />
                <ArrowLeft v-else class="h-3.5 w-3.5 text-asbu-gold" />
                <span>{{ copy.returnPortal }}</span>
            </Link>

            <div class="flex items-center gap-2">
                <div class="inline-flex items-center gap-1 rounded-full border border-white/20 bg-white/15 p-1 backdrop-blur-md">
                    <Globe class="mx-1 h-3.5 w-3.5 text-asbu-gold" />
                    <button
                        v-for="loc in LOCALES"
                        :key="loc.code"
                        type="button"
                        class="rounded-full px-2.5 py-1 text-[11px] font-bold transition"
                        :class="
                            activeLocale === loc.code
                                ? 'bg-asbu-gold text-asbu-dark shadow-xs'
                                : 'text-white/90 hover:bg-white/15'
                        "
                        @click="activeLocale = loc.code"
                    >
                        {{ loc.label }}
                    </button>
                </div>

                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/15 p-2 text-xs font-semibold text-white backdrop-blur-md transition hover:border-asbu-gold/70 hover:bg-white/20"
                    :title="copy.themeLabels[themeMode]"
                    @click="cycleTheme"
                >
                    <Sun v-if="themeMode === 'light'" class="h-4 w-4 text-amber-300" />
                    <Moon v-else-if="themeMode === 'dark'" class="h-4 w-4 text-sky-300" />
                    <Monitor v-else class="h-4 w-4 text-emerald-300" />
                </button>
            </div>
        </div>

        <!-- Sleek Luminous Glassmorphic Login Card -->
        <main
            class="relative z-20 w-full max-w-md overflow-hidden rounded-3xl border border-white/60 bg-white/90 p-7 shadow-2xl shadow-black/35 backdrop-blur-2xl sm:max-w-lg sm:p-9 dark:border-slate-700/80 dark:bg-slate-900/88"
            @mousemove="onCardPointerMove"
            @mouseleave="onCardPointerLeave"
        >
            <!-- Top colorful gradient accent beam -->
            <div
                aria-hidden="true"
                class="asbu-login-shimmer pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-asbu-primary via-cyan-400 to-asbu-gold"
            ></div>

            <!-- Interactive cursor aurora inside card -->
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 transition-opacity duration-300"
                :style="cardGlowStyle"
            ></div>

            <div class="relative z-10">
                <!-- Clean Emblem + Institutional Header -->
                <div class="mb-7 flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white p-1.5 shadow-md ring-2 ring-asbu-gold/60">
                        <img
                            src="/images/brand/asbu-emblem.png"
                            alt="ASBU"
                            class="h-full w-full object-contain"
                        />
                    </div>
                    <div>
                        <h1 class="text-lg font-extrabold text-asbu-primary sm:text-xl dark:text-white">
                            {{ copy.brandTitle }}
                        </h1>
                        <p class="mt-0.5 text-xs font-semibold text-asbu-secondary dark:text-asbu-gold">
                            {{ copy.brandSubtitle }}
                        </p>
                    </div>
                </div>

                <form class="space-y-4" @submit.prevent="submit">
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

                <!-- Local Quick-Fill Role Selector -->
                <div
                    v-if="isLocalDemo"
                    class="mt-5 rounded-2xl border border-amber-300/60 bg-gradient-to-br from-amber-50/90 via-white/80 to-emerald-50/70 p-3.5 dark:border-asbu-gold/30 dark:from-amber-950/35 dark:via-slate-900/70 dark:to-emerald-950/30"
                >
                    <div class="mb-2 flex items-center justify-between gap-2 text-[11px] font-bold text-amber-900 dark:text-amber-200">
                        <span class="inline-flex items-center gap-1.5">
                            <UserCheck class="h-3.5 w-3.5 text-asbu-gold" />
                            {{ copy.localDemoTitle }}
                        </span>
                        <code dir="ltr" class="font-mono text-[10px] opacity-80">{{ copy.localDemoHint }}</code>
                    </div>

                    <div class="flex flex-wrap gap-1.5">
                        <button
                            v-for="account in DEMO_ACCOUNTS"
                            :key="account.email"
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-xl border px-2.5 py-1 text-[11px] font-bold transition-all hover:-translate-y-0.5"
                            :class="[
                                account.accentClass,
                                form.email === account.email ? 'ring-2 ring-asbu-primary ring-offset-1 dark:ring-asbu-gold dark:ring-offset-slate-900' : '',
                            ]"
                            @click="selectDemoAccount(account.email)"
                        >
                            <span>{{ account.role[activeLocale] }}</span>
                            <code dir="ltr" class="font-mono text-[10px] opacity-85">{{ account.email }}</code>
                        </button>
                    </div>
                </div>
            </div>
        </main>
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
