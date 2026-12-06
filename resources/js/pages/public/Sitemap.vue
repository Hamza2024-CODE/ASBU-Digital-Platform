<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Network, Shield } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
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

const { pick } = useLocale();
</script>

<template>
    <Head :title="pick({ ar: 'خريطة أقسام الموقع', en: 'Platform Sitemap', fr: 'Plan du site' })" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="profile.heroEyebrow"
            :title="pick({ ar: 'خريطة أقسام البوابة الرقمية (Sitemap)', en: 'ASBU Digital Portal Sitemap', fr: 'Plan complet du portail ASBU' })"
            :description="pick({ ar: 'الهيكل الرسمي الكامل باللغات الثلاث (العربية والإنجليزية والفرنسية) ومسار الإدارة المحمي.', en: 'Official 10-section public portal hierarchy across AR/EN/FR alongside the isolated CMS administration plane.', fr: 'Architecture officielle en 10 sections (AR/EN/FR) et espace d’administration CMS isolé.' })"
        />

        <div class="grid gap-6 md:grid-cols-3">
            <div
                v-for="group in nav.sections"
                :key="group.key"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark"
            >
                <div class="mb-4 flex items-center gap-2 text-sm font-bold text-asbu-primary dark:text-sky-400">
                    <Network class="h-4 w-4" />
                    <span>{{ group.title }}</span>
                </div>
                <ul class="space-y-2.5 text-sm">
                    <li v-for="item in group.items" :key="item.key">
                        <Link
                            :href="item.href"
                            class="block rounded-lg border border-slate-100 px-3 py-2 font-medium text-slate-800 transition hover:border-asbu-secondary hover:bg-slate-50 dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-900"
                        >
                            {{ item.label }}
                        </Link>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-8 rounded-2xl border border-asbu-primary/20 bg-white p-6 dark:border-slate-800 dark:bg-asbu-surface-dark">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <Shield class="h-6 w-6 text-asbu-primary dark:text-sky-400" />
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white">/admin — CMS Administration Prototype</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-300">Isolated RBAC, MFA, Rights Clearance & Editorial Workflow Plane</p>
                    </div>
                </div>
                <Link href="/admin" class="rounded-xl bg-asbu-primary px-4 py-2 text-xs font-bold text-white hover:bg-asbu-secondary">
                    Open Admin Prototype
                </Link>
            </div>
        </div>
    </section>
</template>
