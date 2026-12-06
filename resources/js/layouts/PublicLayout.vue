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
    Shield,
    Mail,
    Phone,
    MapPin,
    Network,
    Video,
} from '@lucide/vue';
import { useLocale } from '@/composables/useLocale';
import { useTheme } from '@/composables/useTheme';

const page = usePage();
const { current, dict, pathFor } = useLocale();
const { themeMode, cycleTheme } = useTheme();

const mobileMenuOpen = ref(false);
const searchInput = ref('');

const branding = computed(() => page.props.branding);
const navigation = computed(() => page.props.navigation);
const supportedLocales = computed(() => page.props.locale.supported);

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
    <div class="asbu-ambient-canvas min-h-screen flex flex-col text-slate-900 dark:text-slate-100">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-asbu-primary focus:px-4 focus:py-2 focus:text-white"
        >
            {{ dict.skipToContent }}
        </a>

        <!-- Top Institutional Affiliation Strip (Deep Diplomatic Slate + Gold Hairline) -->
        <div class="no-print border-b border-asbu-gold/30 bg-[#0B1626] text-xs text-slate-200 dark:bg-black/80">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 sm:px-6 lg:px-8">
                <div class="flex items-center gap-2 font-semibold tracking-wide">
                    <span class="inline-block h-2 w-2 rounded-full bg-asbu-gold"></span>
                    <span>{{ branding.fullTitle }}</span>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <Link :href="pathFor('sitemap')" class="inline-flex items-center gap-1 text-slate-300 transition hover:text-asbu-gold">
                        <Network class="h-3.5 w-3.5" />
                        <span>{{ dict.sitemap }}</span>
                    </Link>

                    <Link
                        href="/admin"
                        class="inline-flex items-center gap-1 rounded-md border border-white/15 bg-white/5 px-2.5 py-0.5 font-medium text-slate-100 transition hover:border-asbu-gold/50 hover:bg-white/10"
                    >
                        <Shield class="h-3.5 w-3.5 text-asbu-gold" />
                        <span>{{ dict.adminPortal }}</span>
                    </Link>

                    <!-- Language Switcher (AR / EN / FR) -->
                    <div class="flex items-center gap-1 rounded-md border border-white/10 bg-white/5 p-0.5">
                        <Globe class="mx-1 h-3.5 w-3.5 text-slate-300" />
                        <Link
                            v-for="loc in supportedLocales"
                            :key="loc.code"
                            :href="navigation.localeUrls[loc.code]"
                            class="rounded px-2 py-0.5 text-[11px] font-bold transition"
                            :class="
                                current === loc.code
                                    ? 'bg-asbu-gold text-[#0B1626]'
                                    : 'text-slate-200 hover:bg-white/10'
                            "
                        >
                            {{ loc.native }}
                        </Link>
                    </div>

                    <!-- Theme Switcher (Light / Dark / System) -->
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-md border border-white/10 bg-white/5 px-2.5 py-1 text-[11px] font-medium text-slate-100 transition hover:bg-white/10"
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
                        <Monitor v-else class="h-3.5 w-3.5 text-slate-300" />
                        <span class="hidden sm:inline">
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

        <!-- Main Institutional Masthead (Frosted Glass) -->
        <header class="no-print sticky top-0 z-40 border-b border-white/60 bg-white/78 shadow-xs backdrop-blur-xl dark:border-white/10 dark:bg-[#0E1A2B]/80">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
                <Link :href="pathFor('')" class="flex items-center gap-3.5">
                    <div class="rounded-lg bg-white px-2 py-1 dark:shadow-sm">
                        <img
                            v-if="current === 'ar'"
                            :src="branding.logos.ar"
                            :alt="branding.centerName"
                            class="h-14 w-auto object-contain sm:h-16"
                        />
                        <img
                            v-else-if="current === 'en'"
                            :src="branding.logos.en"
                            :alt="branding.centerName"
                            class="h-14 w-auto object-contain sm:h-16"
                        />
                        <img
                            v-else
                            :src="branding.logos.emblem"
                            :alt="branding.centerName"
                            class="h-14 w-14 object-contain sm:h-16 sm:w-16"
                        />
                    </div>
                    <div v-if="current === 'fr'" class="hidden sm:block">
                        <div class="text-sm font-bold text-asbu-primary dark:text-white">{{ branding.centerName }}</div>
                        <div class="text-xs text-slate-600 dark:text-slate-300">{{ branding.affiliation }}</div>
                    </div>
                </Link>

                <!-- Search bar (Desktop) -->
                <form class="hidden max-w-xs flex-1 items-center lg:flex" @submit.prevent="submitSearch">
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
                    class="inline-flex items-center rounded-xl border border-slate-200 p-2 text-slate-700 hover:bg-slate-100 xl:hidden dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                    :aria-expanded="mobileMenuOpen"
                    aria-label="Toggle Menu"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                >
                    <X v-if="mobileMenuOpen" class="h-5 w-5" />
                    <Menu v-else class="h-5 w-5" />
                </button>
            </div>

            <!-- Desktop 10-Section Navigation Bar -->
            <nav class="hidden border-t border-slate-100 bg-slate-50/80 xl:block dark:border-slate-800 dark:bg-[#0D1829]/80" aria-label="Main Navigation">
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
            <div v-if="mobileMenuOpen" class="border-t border-slate-200 bg-white px-4 py-4 xl:hidden dark:border-slate-800 dark:bg-asbu-surface-dark">
                <form class="mb-4 flex gap-2" @submit.prevent="submitSearch">
                    <input
                        v-model="searchInput"
                        type="search"
                        :placeholder="dict.searchPlaceholder"
                        class="flex-1 rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900"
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

        <!-- Main Page Content -->
        <main id="main-content" class="flex-1">
            <slot />
        </main>

        <!-- Institutional Footer -->
        <footer class="no-print mt-16 border-t border-asbu-gold/30 bg-[#0B1626] text-slate-300 dark:bg-black/90">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <div class="mb-4 flex items-center gap-3">
                            <img :src="branding.emblemPath" :alt="branding.centerName" class="h-12 w-12 rounded-lg bg-white p-1" />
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
