<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Film, Users2, Layers, TrendingUp } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
import RightsPolicyBanner from '@/components/public/RightsPolicyBanner.vue';
import AsbuExchangesHubCard from '@/components/public/AsbuExchangesHubCard.vue';
import { useLocale } from '@/composables/useLocale';
import type { InstitutionalProfile } from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
}>();

const { pick } = useLocale();
</script>

<template>
    <Head :title="pick({ ar: 'التبادل البرامجي والإنتاج المشترك', en: 'Program Exchange & Co-Production', fr: 'Échange de programmes et coproduction' })" />

    <PageHeroBanner
        accent="gold"
        image="/images/editorial/program-studio.webp"
        :title="pick({ ar: 'التبادل البرامجي والإنتاج المشترك', en: 'Program Exchange & Co-Production', fr: 'Échange de programmes et coproduction' })"
        :description="pick({ ar: 'تنسيق تبادل البرامج الثقافية والدينية والوثائقية والاجتماعية ومختارات شهر رمضان ومشاريع الإنتاج المشترك بين الهيئات العربية الأعضاء.', en: 'Coordinating cultural, religious, documentary, Ramadan, and thematic program exchanges alongside joint production initiatives across ASBU members.', fr: 'Coordination des échanges de programmes thématiques, culturels, documentaires et des projets de coproduction entre organismes membres.' })"
    >
        <template #badge>
            <Film class="h-3.5 w-3.5 text-asbu-gold" />
            <span>600+ {{ pick({ ar: 'برنامج متبادل سنوياً', en: 'Annual Exchanged Programs', fr: 'Programmes échangés/an' }) }}</span>
        </template>
    </PageHeroBanner>

    <section class="mx-auto w-full px-4 py-10 sm:px-6 lg:px-10 xl:px-14">

        <div v-reveal="{ delay: 80 }" class="mb-8">
            <RightsPolicyBanner :notice="profile.rightsPolicyNotice" />
        </div>

        <!-- Documented Annual Program Exchange Milestone -->
        <div v-reveal class="asbu-glass mb-8 rounded-2xl p-6 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200/70 pb-4 dark:border-white/10">
                <div class="flex items-center gap-2.5">
                    <TrendingUp class="h-5 w-5 text-emerald-600 dark:text-emerald-400" />
                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                        {{ pick({ ar: 'الحوصلة السنوية للتبادلات البرامجية التلفزيونية', en: 'Annual Television Program Exchange Review', fr: 'Bilan annuel des échanges de programmes TV' }) }}
                    </h3>
                </div>
                <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-bold text-emerald-700 dark:text-emerald-300">
                    {{ pick({ ar: '+200% نمو سنوي', en: '+200% YoY Growth', fr: '+200 % croissance annuelle' }) }}
                </span>
            </div>
            <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                {{
                    pick({
                        ar: 'شهدت التبادلات البرامجية انتعاشاً كبيراً بتجاوز عتبة 600 برنامج متبادل سنوياً (مقابل 201 برنامج في السنة السابقة)، بمبادرة مميزة من هيئات قطر والكويت والعراق والاتحاد عبر مختارات برامجية لشهر رمضان وبرامج دينية وقصصية واجتماعية وثقافية وتوعوية.',
                        en: 'Annual TV program circulation surpassed 600 programs (up +200% from 201 in 2021), driven by active Ramadan, cultural, religious, and social packages from member broadcasters including Qatar, Kuwait, Iraq, and ASBU.',
                        fr: 'Plus de 600 programmes échangés (+200 % par rapport aux 201 de 2021), incluant les collections du Ramadan, soirées arabes et documentaires.',
                    })
                }}
            </p>
            <div class="mt-5 grid gap-4 sm:grid-cols-4">
                <div class="rounded-xl bg-white/60 p-4 dark:bg-slate-900/60">
                    <div class="text-2xl font-extrabold text-asbu-primary dark:text-asbu-gold">600+</div>
                    <div class="text-xs font-semibold text-slate-600 dark:text-slate-300">{{ pick({ ar: 'إجمالي البرامج المتبادلة', en: 'Exchanged Programs', fr: 'Programmes échangés' }) }}</div>
                </div>
                <div class="rounded-xl bg-white/60 p-4 dark:bg-slate-900/60">
                    <div class="text-2xl font-extrabold text-asbu-primary dark:text-asbu-gold">17</div>
                    <div class="text-xs font-semibold text-slate-600 dark:text-slate-300">{{ pick({ ar: 'سهرة عربية', en: 'Arab Evening Specials', fr: 'Soirées arabes' }) }}</div>
                </div>
                <div class="rounded-xl bg-white/60 p-4 dark:bg-slate-900/60">
                    <div class="text-2xl font-extrabold text-asbu-primary dark:text-asbu-gold">12</div>
                    <div class="text-xs font-semibold text-slate-600 dark:text-slate-300">{{ pick({ ar: 'البرنامج الوثائقي السنوي', en: 'Annual Documentaries', fr: 'Documentaires annuels' }) }}</div>
                </div>
                <div class="rounded-xl bg-white/60 p-4 dark:bg-slate-900/60">
                    <div class="text-2xl font-extrabold text-asbu-primary dark:text-asbu-gold">11</div>
                    <div class="text-xs font-semibold text-slate-600 dark:text-slate-300">{{ pick({ ar: 'حلقات «في ربوع الوطن العربي»', en: 'Across the Arab World', fr: 'À travers le monde arabe' }) }}</div>
                </div>
            </div>
        </div>

        <div v-reveal="{ delay: 100 }" class="mb-10">
            <AsbuExchangesHubCard
                :exchanges-url="profile.exchangesWebUrl"
                :facebook-url="profile.facebookUrl"
                compact
            />
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div v-reveal="{ delay: 0 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Film class="mb-3 h-6 w-6 text-asbu-primary dark:text-asbu-gold" />
                <h3 class="font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'مجالات تبادل البرامج', en: 'Program Exchange Domains', fr: 'Domaines d’échange' }) }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'توفير منصة تنسيق موحدة لتبادل البرامج الإذاعية والتلفزيونية العربية وفق الخطة البرامجية السنوية واللوائح المعتمدة لدى الاتحاد.', en: 'Structured coordination for circulating member radio and TV programs under ASBU annual plans and regulations.', fr: 'Coordination structurée des échanges de programmes radio et TV selon les plans annuels de l’ASBU.' }) }}
                </p>
            </div>

            <div v-reveal="{ delay: 80 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Users2 class="mb-3 h-6 w-6 text-asbu-primary dark:text-asbu-gold" />
                <h3 class="font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'التعاون الإنتاجي المشترك', en: 'Co-Production Cooperation', fr: 'Coopération en coproduction' }) }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'تيسير الشراكات الإنتاجية العربية والأوروبية المشتركة لإنجاز سلاسل وبرامج إذاعية وتلفزيونية ذات جودة مهنية عالية.', en: 'Facilitating Arab and Euro-Arab co-production initiatives across member radio and television organizations.', fr: 'Facilitation de projets de coproduction arabes et euro-arabes entre les organismes membres.' }) }}
                </p>
            </div>

            <div v-reveal="{ delay: 160 }" class="asbu-glass rounded-2xl p-6 transition hover:-translate-y-1 hover:border-asbu-gold/60">
                <Layers class="mb-3 h-6 w-6 text-asbu-gold" />
                <h3 class="font-bold text-slate-900 dark:text-white">
                    {{ pick({ ar: 'اللجنة الدائمة للبرامج وتنسيقها', en: 'Standing Committee & Coordination', fr: 'Comité permanent & coordination' }) }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ pick({ ar: 'متابعة توصيات اللجنة الدائمة للبرامج والمهرجان العربي للإذاعة والتلفزيون وتوثيق الأدلة البرامجية المصرح بنشرها.', en: 'Following up Standing Program Committee milestones alongside the Arab Radio & TV Festival and approved documentation.', fr: 'Suivi des travaux du Comité permanent des programmes et du Festival arabe de la radio et télévision.' }) }}
                </p>
            </div>
        </div>
    </section>
</template>
