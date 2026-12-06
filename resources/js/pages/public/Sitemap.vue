<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    Network,
    ArrowLeft,
    ArrowRight,
    Building2,
    Radio,
    Newspaper,
    LogIn,
} from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
import { useLocale } from '@/composables/useLocale';
import type { InstitutionalProfile, NavItem, NavSection } from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
    nav: {
        primary: NavItem[];
        sections: NavSection[];
    };
}>();

const { dir, dict, pick } = useLocale();

const cardStyles: Record<string, { header: string; iconBg: string }> = {
    institution: {
        header: 'from-[#1B365D] to-[#395789]',
        iconBg: 'bg-white/15 text-asbu-gold',
    },
    exchange: {
        header: 'from-[#0F4C5C] to-[#0D9488]',
        iconBg: 'bg-white/15 text-amber-200',
    },
    media: {
        header: 'from-[#92400E] to-[#B45309]',
        iconBg: 'bg-white/15 text-amber-100',
    },
};
</script>

<template>
    <Head :title="pick({ ar: 'خريطة أقسام الموقع', en: 'Platform Sitemap', fr: 'Plan du site' })" />

    <PageHeroBanner
        accent="teal"
        image="/images/official/asbu-center-hq.webp"
        :title="pick({ ar: 'خريطة أقسام البوابة الرقمية', en: 'ASBU Digital Portal Sitemap', fr: 'Plan complet du portail ASBU' })"
        :description="pick({ ar: 'الهيكل الرسمي الكامل باللغات الثلاث (العربية والإنجليزية والفرنسية) والوصول السريع لجميع بوابات المركز.', en: 'Official 10-section portal architecture across Arabic, English, and French alongside rapid section access.', fr: 'Architecture officielle en 10 sections (AR/EN/FR) et accès rapide à chaque rubrique du Centre.' })"
    >
        <template #badge>
            <Network class="h-3.5 w-3.5 text-asbu-gold" />
            <span>{{ pick({ ar: 'دليل البوابة الكامل', en: 'Full Portal Directory', fr: 'Répertoire du portail' }) }}</span>
        </template>
        <template #actions>
            <div class="flex flex-wrap gap-2">
                <span class="rounded-full border border-white/25 bg-white/10 px-3.5 py-1.5 text-xs font-bold backdrop-blur-md">
                    10 {{ pick({ ar: 'بوابات رئيسية', en: 'Sections', fr: 'Sections' }) }}
                </span>
                <span class="rounded-full border border-white/25 bg-white/10 px-3.5 py-1.5 text-xs font-bold backdrop-blur-md">
                    AR · EN · FR
                </span>
            </div>
        </template>
    </PageHeroBanner>

    <section class="mx-auto w-full px-4 py-12 sm:px-6 lg:px-10 xl:px-14">
        <!-- Color-Coded Animated Section Columns -->
        <div class="grid gap-6 md:grid-cols-3">
            <div
                v-for="(group, idx) in nav.sections"
                :key="group.key"
                v-reveal="{ delay: idx * 90 }"
                class="asbu-glass group overflow-hidden rounded-2xl transition duration-300 hover:-translate-y-1.5 hover:border-asbu-gold/60 hover:shadow-xl"
            >
                <div
                    class="flex items-center gap-3 bg-gradient-to-r px-6 py-4 text-white"
                    :class="cardStyles[group.key]?.header ?? 'from-[#1B365D] to-[#395789]'"
                >
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl backdrop-blur-sm"
                        :class="cardStyles[group.key]?.iconBg ?? 'bg-white/15 text-asbu-gold'"
                    >
                        <Building2 v-if="group.key === 'institution'" class="h-5 w-5" />
                        <Radio v-else-if="group.key === 'exchange'" class="h-5 w-5" />
                        <Newspaper v-else class="h-5 w-5" />
                    </div>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-white/75">
                            0{{ idx + 1 }}
                        </div>
                        <h2 class="text-sm font-extrabold">{{ group.title }}</h2>
                    </div>
                </div>

                <ul class="space-y-2.5 p-5 text-sm">
                    <li v-for="item in group.items" :key="item.key">
                        <Link
                            :href="item.href"
                            class="group/item flex items-center justify-between rounded-xl border border-slate-200/70 bg-white/60 px-4 py-2.5 font-semibold text-slate-800 transition hover:border-asbu-gold/60 hover:bg-white hover:text-asbu-primary dark:border-white/10 dark:bg-slate-900/50 dark:text-slate-100 dark:hover:bg-slate-800"
                        >
                            <span>{{ item.label }}</span>
                            <ArrowLeft
                                v-if="dir === 'rtl'"
                                class="h-4 w-4 text-slate-400 transition group-hover/item:-translate-x-1 group-hover/item:text-asbu-primary dark:group-hover/item:text-asbu-gold"
                            />
                            <ArrowRight
                                v-else
                                class="h-4 w-4 text-slate-400 transition group-hover/item:translate-x-1 group-hover/item:text-asbu-primary dark:group-hover/item:text-asbu-gold"
                            />
                        </Link>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Visual Quick Grid of All 10 Primary Routes -->
        <div v-reveal="{ delay: 140 }" class="asbu-glass mt-10 rounded-2xl p-6">
            <h3 class="mb-4 text-sm font-extrabold text-slate-900 dark:text-white">
                {{ pick({ ar: 'الوصول المباشر لجميع الصفحات', en: 'Direct Access to All Portal Pages', fr: 'Accès direct à toutes les pages' }) }}
            </h3>
            <div class="flex flex-wrap gap-2.5">
                <Link
                    v-for="item in nav.primary"
                    :key="`chip-${item.key}`"
                    :href="item.href"
                    class="rounded-full border border-asbu-primary/20 bg-asbu-primary/5 px-4 py-2 text-xs font-bold text-asbu-primary transition hover:border-asbu-gold hover:bg-asbu-primary hover:text-white dark:border-white/15 dark:bg-white/5 dark:text-slate-200 dark:hover:bg-asbu-gold dark:hover:text-[#0B1626]"
                >
                    {{ item.label }}
                </Link>
            </div>
        </div>

        <!-- Localized Login / Editorial Portal Banner -->
        <div
            v-reveal="{ delay: 180 }"
            class="relative mt-8 overflow-hidden rounded-2xl bg-gradient-to-l from-[#0B1626] via-[#1B365D] to-[#0F4C5C] p-6 text-white shadow-xl sm:p-8"
        >
            <div class="pointer-events-none absolute -end-10 -top-10 h-40 w-40 rounded-full bg-asbu-gold/20 blur-2xl" aria-hidden="true"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-asbu-gold backdrop-blur-md">
                        <LogIn class="h-6 w-6" />
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-white">
                            {{ pick({ ar: 'بوابة التحرير وإدارة المحتوى المحمية', en: 'Editorial & Administration Portal', fr: 'Portail éditorial et administration sécurisée' }) }}
                        </h3>
                        <p class="mt-0.5 text-xs text-slate-200">
                            {{ pick({ ar: 'بيئة معزولة بصلاحيات الأدوار والمصادقة الثنائية MFA وضبط حقوق النشر.', en: 'Isolated RBAC workflow plane with mandatory MFA and media rights clearance.', fr: 'Espace isolé avec RBAC, authentification MFA et validation des droits.' }) }}
                        </p>
                    </div>
                </div>
                <Link
                    href="/admin"
                    class="inline-flex items-center gap-2 rounded-full bg-asbu-gold px-5 py-2.5 text-xs font-extrabold text-[#0B1626] shadow-md transition hover:bg-amber-200"
                >
                    <LogIn class="h-4 w-4" />
                    <span>{{ dict.adminPortal }}</span>
                </Link>
            </div>
        </div>
    </section>
</template>
