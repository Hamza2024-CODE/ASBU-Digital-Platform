<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ExternalLink, Globe2, CheckCircle2 } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
import InteractiveCooperationMap from '@/components/interactive/InteractiveCooperationMap.vue';
import { useLocale } from '@/composables/useLocale';
import type {
    CooperationNode,
    InstitutionalProfile,
    InternationalCoopItem,
    PartnerProfileItem,
} from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
    nodes: CooperationNode[];
    partnerProfiles: PartnerProfileItem[];
    internationalCooperation: InternationalCoopItem[];
}>();

const { pick } = useLocale();
</script>

<template>
    <Head :title="pick({ ar: 'التعاون والشراكات العربية والدولية', en: 'Arab & International Cooperation', fr: 'Coopération arabe et internationale' })" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="profile.heroEyebrow"
            :title="pick({ ar: 'التعاون والشراكات العربية والدولية', en: 'Arab & International Cooperation & Partnerships', fr: 'Coopération et partenariats arabes et internationaux' })"
            :description="pick({ ar: 'خريطة التعاون الإعلامي التفاعلية وشبكة الشركاء الفضائيين والاتحادات السمعية البصرية الدولية.', en: 'Interactive Media Cooperation Map alongside our strategic satellite and international broadcasting union partners.', fr: 'Carte interactive de coopération reliant nos partenaires satellitaires et les unions audiovisuelles internationales.' })"
        />

        <div v-reveal class="mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 shadow-sm dark:border-slate-800">
            <img src="/images/editorial/cooperation-summit.webp" alt="ASBU International Cooperation" class="h-64 w-full object-cover sm:h-72" />
        </div>

        <InteractiveCooperationMap :nodes="nodes" />

        <!-- Strategic Partners Grid with Official Logos -->
        <div class="mt-14">
            <SectionHeader
                :eyebrow="pick({ ar: 'شركاؤنا الاستراتيجيون', en: 'Our Strategic Partners', fr: 'Nos partenaires stratégiques' })"
                :title="pick({ ar: 'الشراكة مع عرب سات والاتحادات الدولية الشريكة', en: 'Arabsat & International Broadcasting Unions', fr: 'Arabsat & Unions internationales partenaires' })"
            />

            <div class="grid gap-6 lg:grid-cols-2">
                <div
                    v-for="(partner, idx) in partnerProfiles"
                    :key="partner.code"
                    v-reveal="{ delay: idx * 70 }"
                    class="asbu-glass flex flex-col justify-between rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60"
                >
                    <div>
                        <div class="mb-4 flex flex-wrap items-center justify-between gap-4 border-b border-slate-200/70 pb-4 dark:border-white/10">
                            <div class="flex h-16 items-center rounded-xl bg-white px-4 py-2 shadow-xs">
                                <img :src="partner.logo" :alt="partner.shortName" class="max-h-11 w-auto object-contain" />
                            </div>
                            <span class="rounded-full bg-asbu-primary/10 px-3 py-1 text-xs font-bold text-asbu-primary dark:bg-asbu-gold/15 dark:text-asbu-gold">
                                {{ partner.founded }}
                            </span>
                        </div>

                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">{{ partner.name }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ partner.description }}</p>

                        <ul class="mt-4 space-y-2">
                            <li
                                v-for="point in partner.highlights"
                                :key="point"
                                class="flex items-start gap-2 text-xs text-slate-700 dark:text-slate-200"
                            >
                                <CheckCircle2 class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600 dark:text-emerald-400" />
                                <span>{{ point }}</span>
                            </li>
                        </ul>
                    </div>

                    <div v-if="partner.url" class="mt-4 pt-2">
                        <a
                            :href="partner.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-asbu-primary hover:text-asbu-secondary dark:text-asbu-gold"
                        >
                            <span>{{ partner.url }}</span>
                            <ExternalLink class="h-3.5 w-3.5" />
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- International Exchanges Highlights -->
        <div class="mt-14">
            <SectionHeader
                :eyebrow="pick({ ar: 'برامج التعاون الإخباري والإذاعي', en: 'Inter-Union Exchange Initiatives', fr: 'Programmes d’échanges inter-unions' })"
                :title="pick({ ar: 'الحقائب الدولية والأخبار الناعمة والتبادل المتوسطي والإذاعي', en: 'Eurovision, Soft News, Asiavision, ERNM & Euroradio Cooperation', fr: 'Eurovision, Soft News, Asiavision, ERNM & Euroradio' })"
            />

            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="(coop, idx) in internationalCooperation"
                    :key="coop.key"
                    v-reveal="{ delay: idx * 70 }"
                    class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60"
                >
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <Globe2 class="h-5 w-5 text-asbu-primary dark:text-asbu-gold" />
                        <span v-if="coop.stat" class="rounded-full bg-asbu-gold/15 px-2.5 py-0.5 text-xs font-bold text-amber-800 dark:text-asbu-gold">
                            {{ coop.stat }}
                        </span>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">{{ coop.title }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ coop.description }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
