<script setup lang="ts">
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import { Cpu, CheckCircle2, Sparkles } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import { useLocale } from '@/composables/useLocale';
import type { InnovationProjectItem, InstitutionalProfile, TechnicalSystemItem } from '@/types/portal';

defineOptions({ layout: PublicLayout });

const props = defineProps<{
    profile: InstitutionalProfile;
    systems: TechnicalSystemItem[];
    innovation: InnovationProjectItem[];
}>();

const { pick } = useLocale();
const activeTab = ref(props.systems[0]?.code ?? 'asbu-cloud');
</script>

<template>
    <Head :title="pick({ ar: 'الخدمات والمنظومات التقنية', en: 'Technical Services & Systems', fr: 'Services & Systèmes Techniques' })" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="profile.heroEyebrow"
            :title="pick({ ar: 'الخدمات والمنظومات التقنية', en: 'Technical Services & Broadcast Systems', fr: 'Services et systèmes techniques' })"
            :description="pick({ ar: 'الركائز التكنولوجية التي يعتمدها المركز في تشغيل التبادل الإعلامي العربي والدولي.', en: 'Core engineering platforms powering regional and international audiovisual exchange.', fr: 'Infrastructures technologiques soutenant les échanges audiovisuels régionaux et internationaux.' })"
        />

        <div v-reveal class="mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 shadow-sm dark:border-slate-800">
            <img src="/images/editorial/tech-menos-cloud.webp" alt="ASBU Technical Systems" class="h-64 w-full object-cover sm:h-80" />
        </div>

        <!-- Interactive Systems Switcher -->
        <div class="mb-6 flex flex-wrap gap-2">
            <button
                v-for="sys in systems"
                :key="sys.code"
                type="button"
                class="rounded-xl px-4 py-2.5 text-sm font-bold transition"
                :class="
                    activeTab === sys.code
                        ? 'bg-asbu-primary text-white shadow-sm'
                        : 'border border-slate-200 bg-white text-slate-700 hover:border-asbu-secondary dark:border-slate-800 dark:bg-asbu-surface-dark dark:text-slate-200'
                "
                @click="activeTab = sys.code"
            >
                {{ sys.name }}
            </button>
        </div>

        <div
            v-for="sys in systems"
            v-show="activeTab === sys.code"
            :key="`panel-${sys.code}`"
            class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 dark:border-slate-800 dark:bg-asbu-surface-dark"
        >
            <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-asbu-primary/10 px-3 py-1 text-xs font-semibold text-asbu-primary dark:bg-sky-900/40 dark:text-sky-300">
                <Cpu class="h-4 w-4" />
                <span>{{ sys.tag }}</span>
            </div>
            <h3 class="text-2xl font-bold text-slate-900 dark:text-white">{{ sys.name }}</h3>
            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-300">
                {{ sys.summary }}
            </p>
            <ul class="mt-6 grid gap-3 sm:grid-cols-3">
                <li
                    v-for="cap in sys.capabilities"
                    :key="cap"
                    class="flex items-start gap-2 rounded-xl bg-slate-50 p-4 text-sm text-slate-700 dark:bg-slate-900 dark:text-slate-200"
                >
                    <CheckCircle2 class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600 dark:text-emerald-400" />
                    <span>{{ cap }}</span>
                </li>
            </ul>
        </div>

        <!-- Innovation & Development Space (Section 7.5 of Guiding Document) -->
        <div class="mt-14">
            <SectionHeader
                :eyebrow="pick({ ar: 'فضاء الابتكار والتطوير', en: 'Innovation & Development Space', fr: 'Espace Innovation & Développement' })"
                :title="pick({ ar: 'المشاريع الرقمية وتطبيقات الذكاء الاصطناعي في التبادل الإعلامي', en: 'Digital Projects & AI Directions in Media Exchange', fr: 'Projets numériques et IA dans l’échange médiatique' })"
            />

            <div class="grid gap-5 md:grid-cols-3">
                <div
                    v-for="item in innovation"
                    :key="item.slug"
                    class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark"
                >
                    <div class="mb-3 inline-flex items-center gap-1.5 rounded-full bg-asbu-gold/15 px-3 py-1 text-xs font-semibold text-amber-800 dark:text-amber-300">
                        <Sparkles class="h-3.5 w-3.5" />
                        <span>{{ item.status }}</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ item.title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ item.description }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
