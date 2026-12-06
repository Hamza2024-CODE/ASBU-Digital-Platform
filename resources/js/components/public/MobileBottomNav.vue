<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    Home,
    Newspaper,
    Menu,
    X,
    Radio,
    Phone,
    Search,
    LogIn,
    Network,
    Sun,
    Moon,
    Monitor,
    Globe,
    Building2,
    Tv,
    Cpu,
    Globe2,
    Award,
    FileText,
} from '@lucide/vue';
import { useLocale } from '@/composables/useLocale';
import { useTheme } from '@/composables/useTheme';

const page = usePage();
const { current, dict, pathFor, pick } = useLocale();
const { themeMode, cycleTheme } = useTheme();

const drawerOpen = ref(false);
const quickSearch = ref('');

const navigation = computed(() => page.props.navigation);
const supportedLocales = computed(() => page.props.locale.supported);

function isRouteActive(prefix: string): boolean {
    const url = page.url.split('?')[0];
    const base = `/${current.value}`;
    if (prefix === '') {
        return url === base;
    }
    const target = `${base}/${prefix}`;
    return url === target || url.startsWith(`${target}/`);
}

function isTechOrExchangeActive(): boolean {
    return (
        isRouteActive('technical-services') ||
        isRouteActive('news-exchange') ||
        isRouteActive('program-exchange')
    );
}

function iconForNavKey(key: string) {
    switch (key) {
        case 'home':
            return Home;
        case 'about':
            return Building2;
        case 'news-exchange':
            return Radio;
        case 'program-exchange':
            return Tv;
        case 'technical-services':
            return Cpu;
        case 'cooperation':
            return Globe2;
        case 'news':
            return Newspaper;
        case 'achievements':
            return Award;
        case 'publications':
            return FileText;
        case 'contact':
            return Phone;
        default:
            return Globe;
    }
}

function submitMobileSearch(): void {
    const q = quickSearch.value.trim();
    drawerOpen.value = false;
    router.get(pathFor('search'), q ? { q } : {});
}
</script>

<template>
    <div class="no-print xl:hidden">
        <!-- Backdrop Overlay when Sheet is Open -->
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="drawerOpen"
                class="fixed inset-0 z-40 bg-[#07111E]/60 backdrop-blur-xs"
                @click="drawerOpen = false"
            ></div>
        </Transition>

        <!-- Expandable Glassmorphic Mobile Sheet Above the Dock -->
        <Transition name="asbu-phrase">
            <div
                v-if="drawerOpen"
                class="fixed inset-x-3 bottom-24 z-50 mx-auto max-h-[72vh] max-w-md overflow-y-auto rounded-3xl border border-white/75 bg-white/90 p-5 shadow-2xl backdrop-blur-2xl dark:border-white/15 dark:bg-[#0E1A2B]/95"
            >
                <!-- Mobile Quick Search -->
                <form class="mb-4 flex gap-2" @submit.prevent="submitMobileSearch">
                    <div class="relative flex-1">
                        <Search class="pointer-events-none absolute start-3.5 top-2.5 h-4 w-4 text-slate-400" />
                        <input
                            v-model="quickSearch"
                            type="search"
                            :placeholder="dict.searchPlaceholder"
                            class="w-full rounded-full border border-slate-200 bg-white/90 py-2 pe-4 ps-10 text-xs text-slate-900 focus:border-asbu-primary focus:outline-none dark:border-white/15 dark:bg-slate-900 dark:text-white"
                        />
                    </div>
                    <button
                        type="submit"
                        class="rounded-full bg-gradient-to-r from-[#1B365D] to-[#0F4C5C] px-4 py-2 text-xs font-bold text-white"
                    >
                        {{ dict.searchButton }}
                    </button>
                </form>

                <!-- All 10 Official Routes Grid with Matched Icons -->
                <div class="grid grid-cols-2 gap-2">
                    <Link
                        v-for="item in navigation.primary"
                        :key="`mob-${item.key}`"
                        :href="item.href"
                        class="flex items-center gap-2.5 rounded-2xl border px-3 py-2.5 text-xs font-bold transition"
                        :class="
                            isRouteActive(item.key === 'home' ? '' : item.key)
                                ? 'border-asbu-gold/70 bg-gradient-to-r from-[#1B365D] to-[#0F4C5C] text-white shadow-sm'
                                : 'border-slate-200/70 bg-white/60 text-slate-800 hover:border-asbu-gold/60 dark:border-white/10 dark:bg-white/5 dark:text-slate-100'
                        "
                        @click="drawerOpen = false"
                    >
                        <component :is="iconForNavKey(item.key)" class="h-4 w-4 shrink-0 text-asbu-gold" />
                        <span class="truncate">{{ item.label }}</span>
                    </Link>
                </div>

                <!-- Utility Strip Inside Mobile Sheet: Sitemap, Login Page, Language & Theme -->
                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-200/70 pt-3.5 dark:border-white/10">
                    <div class="flex items-center gap-2">
                        <Link
                            :href="pathFor('sitemap')"
                            class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-bold text-slate-700 dark:border-white/15 dark:bg-white/10 dark:text-slate-200"
                            @click="drawerOpen = false"
                        >
                            <Network class="h-3.5 w-3.5 text-asbu-primary dark:text-asbu-gold" />
                            <span>{{ dict.sitemap }}</span>
                        </Link>

                        <Link
                            href="/admin"
                            class="inline-flex items-center gap-1 rounded-full border border-asbu-gold/50 bg-asbu-gold/15 px-3 py-1.5 text-[11px] font-bold text-amber-900 dark:text-asbu-gold"
                            @click="drawerOpen = false"
                        >
                            <LogIn class="h-3.5 w-3.5" />
                            <span>{{ dict.adminPortal }}</span>
                        </Link>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <div class="flex items-center gap-0.5 rounded-full border border-slate-200 bg-slate-100 p-0.5 dark:border-white/15 dark:bg-white/10">
                            <Link
                                v-for="loc in supportedLocales"
                                :key="`mob-loc-${loc.code}`"
                                :href="navigation.localeUrls[loc.code]"
                                class="rounded-full px-2 py-0.5 text-[10px] font-extrabold transition"
                                :class="
                                    current === loc.code
                                        ? 'bg-asbu-primary text-white dark:bg-asbu-gold dark:text-[#0B1626]'
                                        : 'text-slate-600 dark:text-slate-200'
                                "
                                @click="drawerOpen = false"
                            >
                                {{ loc.code.toUpperCase() }}
                            </Link>
                        </div>

                        <button
                            type="button"
                            class="flex h-7 w-7 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 dark:border-white/15 dark:bg-white/10 dark:text-slate-100"
                            :aria-label="dict.themeSystem"
                            @click="cycleTheme"
                        >
                            <Sun v-if="themeMode === 'light'" class="h-3.5 w-3.5 text-amber-500" />
                            <Moon v-else-if="themeMode === 'dark'" class="h-3.5 w-3.5 text-sky-400" />
                            <Monitor v-else class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>
            </div>
        </Transition>

        <!-- Floating Glassmorphic Mobile Bottom Dock (Combined Glassmorphism + Floating Detached + Pill Highlight) -->
        <nav
            aria-label="Mobile Bottom Navigation"
            class="fixed inset-x-3 bottom-3 z-50 pb-[env(safe-area-inset-bottom)]"
        >
            <div class="mx-auto flex max-w-md items-center justify-between rounded-[26px] border border-white/75 bg-white/80 px-2 py-1.5 shadow-[0_14px_40px_-8px_rgba(11,22,38,0.28)] backdrop-blur-2xl dark:border-white/15 dark:bg-[#0E1A2B]/88 dark:shadow-[0_14px_40px_-8px_rgba(0,0,0,0.65)]">
                <!-- 1. Home -->
                <Link
                    :href="pathFor('')"
                    class="flex min-h-[48px] min-w-[56px] flex-col items-center justify-center gap-0.5 rounded-2xl px-2 py-1 text-[10px] font-bold transition"
                    :class="
                        isRouteActive('')
                            ? 'bg-asbu-primary/10 text-asbu-primary dark:bg-asbu-gold/15 dark:text-asbu-gold'
                            : 'text-slate-600 hover:text-asbu-primary dark:text-slate-300 dark:hover:text-white'
                    "
                >
                    <Home class="h-5 w-5" />
                    <span>{{ pick({ ar: 'الرئيسية', en: 'Home', fr: 'Accueil' }) }}</span>
                </Link>

                <!-- 2. News -->
                <Link
                    :href="pathFor('news')"
                    class="flex min-h-[48px] min-w-[56px] flex-col items-center justify-center gap-0.5 rounded-2xl px-2 py-1 text-[10px] font-bold transition"
                    :class="
                        isRouteActive('news') || isRouteActive('events')
                            ? 'bg-asbu-primary/10 text-asbu-primary dark:bg-asbu-gold/15 dark:text-asbu-gold'
                            : 'text-slate-600 hover:text-asbu-primary dark:text-slate-300 dark:hover:text-white'
                    "
                >
                    <Newspaper class="h-5 w-5" />
                    <span>{{ pick({ ar: 'الأخبار', en: 'News', fr: 'Actus' }) }}</span>
                </Link>

                <!-- 3. Floating Center Portal Menu Button -->
                <button
                    type="button"
                    class="-mt-6 flex h-14 w-14 flex-col items-center justify-center rounded-full bg-gradient-to-br from-[#1B365D] via-[#0F4C5C] to-[#1B365D] text-asbu-gold shadow-xl ring-4 ring-white/95 transition duration-300 active:scale-95 dark:ring-[#0A1320]"
                    :aria-expanded="drawerOpen"
                    :aria-label="pick({ ar: 'القائمة والبحث', en: 'Menu & Search', fr: 'Menu & Recherche' })"
                    @click="drawerOpen = !drawerOpen"
                >
                    <X v-if="drawerOpen" class="h-5 w-5 text-white transition-transform duration-300" />
                    <Menu v-else class="h-5 w-5 transition-transform duration-300" />
                </button>

                <!-- 4. Tech & Exchange -->
                <Link
                    :href="pathFor('technical-services')"
                    class="flex min-h-[48px] min-w-[56px] flex-col items-center justify-center gap-0.5 rounded-2xl px-2 py-1 text-[10px] font-bold transition"
                    :class="
                        isTechOrExchangeActive()
                            ? 'bg-asbu-primary/10 text-asbu-primary dark:bg-asbu-gold/15 dark:text-asbu-gold'
                            : 'text-slate-600 hover:text-asbu-primary dark:text-slate-300 dark:hover:text-white'
                    "
                >
                    <Radio class="h-5 w-5" />
                    <span>{{ pick({ ar: 'التبادل', en: 'Systems', fr: 'Systèmes' }) }}</span>
                </Link>

                <!-- 5. Contact -->
                <Link
                    :href="pathFor('contact')"
                    class="flex min-h-[48px] min-w-[56px] flex-col items-center justify-center gap-0.5 rounded-2xl px-2 py-1 text-[10px] font-bold transition"
                    :class="
                        isRouteActive('contact')
                            ? 'bg-asbu-primary/10 text-asbu-primary dark:bg-asbu-gold/15 dark:text-asbu-gold'
                            : 'text-slate-600 hover:text-asbu-primary dark:text-slate-300 dark:hover:text-white'
                    "
                >
                    <Phone class="h-5 w-5" />
                    <span>{{ pick({ ar: 'اتصل بنا', en: 'Contact', fr: 'Contact' }) }}</span>
                </Link>
            </div>
        </nav>
    </div>
</template>
