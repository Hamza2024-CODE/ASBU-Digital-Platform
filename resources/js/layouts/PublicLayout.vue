<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    Menu,
    X,
    Search,
    Sun,
    Moon,
    Monitor,
    Globe,
    LogIn,
    Mail,
    Phone,
    MapPin,
    Network,
    Video,
    Zap,
} from '@lucide/vue';
import { useLocale } from '@/composables/useLocale';
import { useTheme } from '@/composables/useTheme';

const page = usePage();
const { current, dict, pathFor, pick } = useLocale();
const { themeMode, cycleTheme } = useTheme();

const mobileMenuOpen = ref(false);
const searchInput = ref('');

const branding = computed(() => page.props.branding);
const navigation = computed(() => page.props.navigation);
const supportedLocales = computed(() => page.props.locale.supported);
const isHeroOverlay = computed(() => page.component === 'public/Home');

function submitSearch(): void {
    const q = searchInput.value.trim();
    router.get(pathFor('search'), q ? { q } : {});
    mobileMenuOpen.value = false;
}

function isActive(href: string): boolean {
    const currentUrl = page.url.split('?')[0];
    if (href === `/${current.value}`) {
        return currentUrl === href;
    }
    return currentUrl === href || currentUrl.startsWith(`${href}/`);
}
</script>

<template>
    <div class="asbu-ambient-canvas relative min-h-screen flex flex-col text-slate-900 dark:text-slate-100">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-asbu-primary focus:px-4 focus:py-2 focus:text-white"
        >
            {{ dict.skipToContent }}
        </a>

        <!-- Top Wrapper: Transparent Overlay on Home Hero, Frosted Glass on Inner Pages -->
        <div
            :class="
                isHeroOverlay
                    ? 'no-print absolute inset-x-0 top-0 z-40 bg-gradient-to-b from-[#07111E]/90 via-[#0B1626]/60 to-transparent text-white'
                    : 'no-print sticky top-0 z-40'
            "
        >
            <!-- Top-End Curved Corner Badge (FLASH INFOS / عاجل) on Home -->
            <a
                v-if="isHeroOverlay"
                href="#asbu-ticker"
                class="hidden sm:flex absolute top-0 end-0 z-50 h-24 w-24 lg:h-28 lg:w-28 flex-col items-center justify-center rounded-bl-full rtl:rounded-bl-none rtl:rounded-br-full bg-gradient-to-br from-[#0EA5E9] via-[#0D9488] to-[#0F766E] pb-3 pe-2 ps-4 rtl:ps-2 rtl:pe-4 pt-1 text-center text-white shadow-xl transition hover:brightness-110"
            >
                <Zap class="mb-0.5 h-3.5 w-3.5 text-amber-200" />
                <span class="text-[11px] font-extrabold leading-tight tracking-wide">
                    {{ pick({ ar: 'عاجل', en: 'FLASH', fr: 'FLASH' }) }}
                </span>
                <span class="text-[10px] font-bold opacity-90">
                    {{ pick({ ar: 'الأخبار', en: 'INFOS', fr: 'INFOS' }) }}
                </span>
            </a>

            <!-- Slim Institutional Utility Bar -->
            <div
                :class="
                    isHeroOverlay
                        ? 'border-b border-white/15 text-[11px] text-slate-200/95'
                        : 'border-b border-asbu-gold/30 bg-[#0B1626] text-xs text-slate-200 dark:bg-black/80'
                "
            >
                <div
                    class="mx-auto flex max-w-7xl flex-wrap items-center justify-end gap-2 px-4 py-1.5 sm:px-6 lg:px-8"
                    :class="isHeroOverlay ? 'sm:pe-28 lg:pe-32' : ''"
                >
                    <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                        <Link :href="pathFor('sitemap')" class="inline-flex items-center gap-1 text-slate-200 transition hover:text-asbu-gold">
                            <Network class="h-3.5 w-3.5" />
                            <span class="hidden sm:inline">{{ dict.sitemap }}</span>
                        </Link>

                        <Link
                            href="/admin"
                            :title="dict.adminPortal"
                            class="inline-flex items-center gap-1 rounded-full border border-white/20 bg-white/10 px-2 py-0.5 text-[10.5px] font-medium text-white/90 transition hover:border-asbu-gold/60 hover:bg-white/20"
                        >
                            <LogIn class="h-3 w-3 text-asbu-gold" />
                            <span>{{ dict.adminPortal }}</span>
                        </Link>

                        <!-- Language Switcher (AR / EN / FR) -->
                        <div class="flex items-center gap-1 rounded-md border border-white/15 bg-white/10 p-0.5">
                            <Globe class="mx-1 hidden h-3.5 w-3.5 text-slate-200 sm:block" />
                            <Link
                                v-for="loc in supportedLocales"
                                :key="loc.code"
                                :href="navigation.localeUrls[loc.code]"
                                class="rounded px-2 py-0.5 text-[11px] font-bold transition"
                                :class="
                                    current === loc.code
                                        ? 'bg-asbu-gold text-[#0B1626]'
                                        : 'text-slate-100 hover:bg-white/15'
                                "
                            >
                                {{ loc.native }}
                            </Link>
                        </div>

                        <!-- Theme Switcher (Light / Dark / System) -->
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-md border border-white/15 bg-white/10 px-2 py-0.5 text-[11px] font-medium text-white transition hover:bg-white/20"
                            :title="
                                themeMode === 'light'
                                    ? dict.themeLight
                                    : themeMode === 'dark'
                                      ? dict.themeDark
                                      : dict.themeSystem
                            "
                            @click="cycleTheme"
                        >
                            <Sun v-if="themeMode === 'light'" class="h-3.5 w-3.5 text-amber-300" />
                            <Moon v-else-if="themeMode === 'dark'" class="h-3.5 w-3.5 text-sky-300" />
                            <Monitor v-else class="h-3.5 w-3.5 text-slate-200" />
                            <span class="hidden md:inline">
                                {{
                                    themeMode === 'light'
                                        ? dict.themeLight
                                        : themeMode === 'dark'
                                          ? dict.themeDark
                                          : dict.themeSystem
                                }}
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Institutional Header & Overlay Single-Row Navbar -->
            <header
                :class="
                    isHeroOverlay
                        ? 'bg-transparent'
                        : 'border-b border-white/60 bg-white/80 shadow-xs backdrop-blur-xl dark:border-white/10 dark:bg-[#0E1A2B]/85'
                "
            >
                <div
                    class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8"
                    :class="isHeroOverlay ? 'sm:pe-28 lg:pe-32' : ''"
                >
                    <Link :href="pathFor('')" class="flex shrink-0 items-center gap-3">
                        <div class="rounded-xl bg-white/95 px-2.5 py-1 shadow-sm">
                            <img
                                v-if="current === 'ar'"
                                :src="branding.logos.ar"
                                :alt="branding.centerName"
                                :class="isHeroOverlay ? 'h-11 w-auto sm:h-12 object-contain' : 'h-14 w-auto object-contain sm:h-16'"
                            />
                            <img
                                v-else-if="current === 'en'"
                                :src="branding.logos.en"
                                :alt="branding.centerName"
                                :class="isHeroOverlay ? 'h-11 w-auto sm:h-12 object-contain' : 'h-14 w-auto object-contain sm:h-16'"
                            />
                            <img
                                v-else
                                :src="branding.logos.emblem"
                                :alt="branding.centerName"
                                :class="isHeroOverlay ? 'h-11 w-11 object-contain' : 'h-14 w-14 object-contain sm:h-16 sm:w-16'"
                            />
                        </div>
                        <div v-if="current === 'fr'" class="hidden sm:block">
                            <div
                                class="text-sm font-bold"
                                :class="isHeroOverlay ? 'text-white' : 'text-asbu-primary dark:text-white'"
                            >
                                {{ branding.centerName }}
                            </div>
                            <div
                                class="text-xs"
                                :class="isHeroOverlay ? 'text-slate-200' : 'text-slate-600 dark:text-slate-300'"
                            >
                                {{ branding.affiliation }}
                            </div>
                        </div>
                    </Link>

                    <!-- Centered Overlay Navigation Links on Home Desktop -->
                    <nav v-if="isHeroOverlay" class="hidden flex-1 flex-wrap items-center justify-center gap-x-1 gap-y-1 xl:flex" aria-label="Main Navigation">
                        <Link
                            v-for="item in navigation.primary"
                            :key="item.key"
                            :href="item.href"
                            class="whitespace-nowrap rounded-lg px-2 py-1 text-[12px] font-bold tracking-wide transition"
                            :class="
                                isActive(item.href)
                                    ? 'bg-white/15 text-asbu-gold backdrop-blur-sm'
                                    : 'text-white/95 hover:bg-white/10 hover:text-asbu-gold'
                            "
                        >
                            {{ item.label }}
                        </Link>
                    </nav>

                    <!-- Inner-Page Desktop Search Bar -->
                    <form v-else class="hidden max-w-xs flex-1 items-center lg:flex" @submit.prevent="submitSearch">
                        <div class="relative w-full">
                            <input
                                v-model="searchInput"
                                type="search"
                                :placeholder="dict.searchPlaceholder"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 py-2 pe-9 ps-3.5 text-xs text-slate-900 placeholder:text-slate-400 focus:border-asbu-secondary focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white"
                            />
                            <button
                                type="submit"
                                :aria-label="dict.searchButton"
                                class="absolute inset-y-0 end-0 flex items-center pe-3 text-slate-500 hover:text-asbu-primary"
                            >
                                <Search class="h-4 w-4" />
                            </button>
                        </div>
                    </form>

                    <!-- Mobile Drawer Toggle -->
                    <button
                        type="button"
                        class="inline-flex items-center rounded-xl border p-2 transition xl:hidden"
                        :class="
                            isHeroOverlay
                                ? 'border-white/30 bg-white/10 text-white hover:bg-white/20'
                                : 'border-slate-200 text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800'
                        "
                        :aria-expanded="mobileMenuOpen"
                        aria-label="Toggle Menu"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                    >
                        <X v-if="mobileMenuOpen" class="h-5 w-5" />
                        <Menu v-else class="h-5 w-5" />
                    </button>
                </div>

                <!-- Inner-Page Desktop Navigation Bar -->
                <nav
                    v-if="!isHeroOverlay"
                    class="hidden border-t border-slate-100 bg-slate-50/80 xl:block dark:border-slate-800 dark:bg-[#0D1829]/80"
                    aria-label="Main Navigation"
                >
                    <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-1 px-4 py-1.5 sm:px-6 lg:px-8">
                        <Link
                            v-for="item in navigation.primary"
                            :key="item.key"
                            :href="item.href"
                            class="rounded-lg px-3 py-1.5 text-[13px] font-bold transition"
                            :class="
                                isActive(item.href)
                                    ? 'bg-asbu-primary text-white shadow-xs dark:bg-asbu-secondary'
                                    : 'text-slate-700 hover:bg-slate-200/70 hover:text-asbu-primary dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-white'
                            "
                        >
                            {{ item.label }}
                        </Link>
                    </div>
                </nav>

                <!-- Mobile Navigation Drawer -->
                <div v-if="mobileMenuOpen" class="border-t border-slate-200 bg-white px-4 py-4 text-slate-900 shadow-xl xl:hidden dark:border-slate-800 dark:bg-asbu-surface-dark dark:text-slate-100">
                    <form class="mb-4 flex gap-2" @submit.prevent="submitSearch">
                        <input
                            v-model="searchInput"
                            type="search"
                            :placeholder="dict.searchPlaceholder"
                            class="flex-1 rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-white"
                        />
                        <button type="submit" class="rounded-xl bg-asbu-primary px-4 py-2 text-xs font-bold text-white">
                            {{ dict.searchButton }}
                        </button>
                    </form>
                    <div class="grid gap-1 sm:grid-cols-2">
                        <Link
                            v-for="item in navigation.primary"
                            :key="item.key"
                            :href="item.href"
                            class="rounded-lg px-3 py-2 text-sm font-semibold transition"
                            :class="
                                isActive(item.href)
                                    ? 'bg-asbu-primary text-white'
                                    : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'
                            "
                            @click="mobileMenuOpen = false"
                        >
                            {{ item.label }}
                        </Link>
                    </div>
                </div>
            </header>
        </div>

        <!-- Main Page Content -->
        <main id="main-content" class="flex-1">
            <slot />
        </main>

        <!-- Photographic Wave-Capped Institutional Footer -->
        <footer class="no-print relative mt-20 overflow-hidden bg-[#07111E] text-slate-300">
            <!-- Top Organic Wave Transition -->
            <div class="pointer-events-none relative z-10 -mt-px w-full overflow-hidden leading-none">
                <svg viewBox="0 0 1440 80" preserveAspectRatio="none" class="h-10 w-full sm:h-14" aria-hidden="true">
                    <path
                        d="M0,0 L1440,0 L1440,36 C1200,74 960,12 720,44 C480,76 240,18 0,48 Z"
                        class="fill-[#eef2f7] dark:fill-[#0a1320]"
                    />
                    <path
                        d="M0,48 C240,18 480,76 720,44 C960,12 1200,74 1440,36"
                        fill="none"
                        stroke="rgba(196,164,98,0.55)"
                        stroke-width="2"
                    />
                </svg>
            </div>

            <!-- Subtle Background Building Photo Overlay -->
            <img
                src="/images/official/asbu-center-hq.webp"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-15"
            />
            <div
                class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#07111E]/90 via-[#0B1626]/88 to-[#050C17]/98"
                aria-hidden="true"
            ></div>

            <div class="relative z-10 mx-auto max-w-7xl px-4 pb-10 pt-8 sm:px-6 lg:px-8">
                <!-- Official Center Facilities & Accredited Strategic Partners Strip -->
                <div class="mb-10 grid gap-6 rounded-2xl border border-white/15 bg-white/5 p-5 backdrop-blur-md lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-5">
                        <div class="mb-3 text-xs font-extrabold uppercase tracking-wider text-asbu-gold">
                            {{ pick({ ar: 'صور ومرافق المركز المعتمدة', en: 'Accredited Center & Union Facilities', fr: 'Sites officiels et infrastructures' }) }}
                        </div>
                        <div class="grid grid-cols-3 gap-2.5">
                            <Link :href="pathFor('about')" class="group relative overflow-hidden rounded-xl border border-white/20 bg-slate-900">
                                <img
                                    src="/images/official/asbu-center-hq.webp"
                                    alt="Bouchaoui HQ"
                                    loading="lazy"
                                    class="h-16 w-full object-cover transition duration-500 group-hover:scale-110"
                                />
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 to-transparent px-1.5 py-1 text-[10px] font-bold text-white truncate">
                                    {{ pick({ ar: 'مقر بوشاوي', en: 'Algiers HQ', fr: 'Siège Alger' }) }}
                                </div>
                            </Link>
                            <Link :href="pathFor('about')" class="group relative overflow-hidden rounded-xl border border-white/20 bg-slate-900">
                                <img
                                    src="/images/official/asbu-union-hq.webp"
                                    alt="ASBU Union Tunis HQ"
                                    loading="lazy"
                                    class="h-16 w-full object-cover transition duration-500 group-hover:scale-110"
                                />
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 to-transparent px-1.5 py-1 text-[10px] font-bold text-white truncate">
                                    {{ pick({ ar: 'مقر الاتحاد بتونس', en: 'Tunis Union HQ', fr: 'Siège Tunis' }) }}
                                </div>
                            </Link>
                            <Link :href="pathFor('technical-services')" class="group relative overflow-hidden rounded-xl border border-white/20 bg-slate-900">
                                <img
                                    src="/images/editorial/tech-menos-cloud.webp"
                                    alt="MENOS Cloud Operations"
                                    loading="lazy"
                                    class="h-16 w-full object-cover transition duration-500 group-hover:scale-110"
                                />
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 to-transparent px-1.5 py-1 text-[10px] font-bold text-white truncate">
                                    MENOS & Cloud
                                </div>
                            </Link>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="mb-3 flex items-center justify-between gap-2">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-asbu-gold">
                                {{ pick({ ar: 'الشركاء والاتحادات الدولية المعتمدة', en: 'Accredited Partners & Broadcasting Unions', fr: 'Partenaires et unions accréditées' }) }}
                            </span>
                            <Link :href="pathFor('cooperation')" class="text-[11px] font-bold text-slate-300 transition hover:text-asbu-gold">
                                {{ dict.viewAll }} →
                            </Link>
                        </div>
                        <div class="grid grid-cols-3 gap-2.5 sm:grid-cols-5">
                            <Link
                                v-for="partner in [
                                    { name: 'Arabsat', src: '/images/partners/arabsat.png' },
                                    { name: 'ABU', src: '/images/partners/abu.png' },
                                    { name: 'AUB', src: '/images/partners/aub.png' },
                                    { name: 'EBU', src: '/images/partners/ebu.png' },
                                    { name: 'COPEAM', src: '/images/partners/copeam.png' },
                                ]"
                                :key="partner.name"
                                :href="pathFor('cooperation')"
                                class="flex h-14 items-center justify-center rounded-xl bg-white/95 p-2 shadow-xs transition duration-300 hover:-translate-y-0.5 hover:bg-white hover:shadow-md"
                            >
                                <img :src="partner.src" :alt="partner.name" loading="lazy" class="max-h-9 w-auto object-contain" />
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Main Footer Columns -->
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <div class="mb-4 flex items-center gap-3">
                            <img :src="branding.emblemPath" :alt="branding.centerName" class="h-12 w-12 rounded-xl bg-white p-1.5 shadow-sm" />
                            <div>
                                <div class="text-sm font-bold text-white">{{ branding.centerName }}</div>
                                <div class="text-xs font-semibold text-asbu-gold">{{ branding.affiliation }}</div>
                            </div>
                        </div>
                        <ul class="space-y-2 text-xs text-slate-300">
                            <li class="flex items-center gap-2">
                                <MapPin class="h-4 w-4 shrink-0 text-asbu-gold" />
                                <span>مركز بوشاوي – مؤسسة البث الجزائري (Algiers)</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <Phone class="h-4 w-4 shrink-0 text-asbu-gold" />
                                <span dir="ltr">(+213) 20 27 81 16 / 20 40 67 86</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <Mail class="h-4 w-4 shrink-0 text-asbu-gold" />
                                <a href="mailto:dir@asbucenter.dz" class="hover:text-white">dir@asbucenter.dz</a>
                            </li>
                            <li class="flex items-center gap-2">
                                <Video class="h-4 w-4 shrink-0 text-asbu-gold" />
                                <a
                                    href="https://www.youtube.com/@menosasbu8222"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="hover:text-white"
                                    dir="ltr"
                                >
                                    @menosasbu8222 (YouTube)
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div v-for="section in navigation.sections" :key="section.key">
                        <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-white">
                            {{ section.title }}
                        </h3>
                        <ul class="space-y-2 text-xs">
                            <li v-for="link in section.items" :key="link.key">
                                <Link :href="link.href" class="text-slate-300 transition hover:text-asbu-gold">
                                    {{ link.label }}
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-10 flex flex-col items-start justify-between gap-3 border-t border-white/10 pt-6 text-xs text-slate-400 sm:flex-row sm:items-center">
                    <p>{{ branding.fullTitle }}</p>
                    <div class="flex items-center gap-4">
                        <Link :href="pathFor('sitemap')" class="hover:text-white">{{ dict.sitemap }}</Link>
                        <Link href="/admin" class="hover:text-white">{{ dict.adminPortal }}</Link>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
