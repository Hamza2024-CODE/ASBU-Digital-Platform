<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { WifiOff, Home } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
import { useLocale } from '@/composables/useLocale';

defineOptions({ layout: PublicLayout });

const { pathFor, pick } = useLocale();
</script>

<template>
    <Head title="Offline — ASBU Digital Platform" />

    <PageHeroBanner
        accent="crimson"
        image="/images/editorial/hero-broadcast-hub.webp"
        :title="pick({ ar: 'الاتصال بالإنترنت غير متوفر حالياً', en: 'You Are Currently Offline', fr: 'Vous êtes actuellement hors ligne' })"
    >
        <template #badge>
            <WifiOff class="h-3.5 w-3.5 text-amber-200" />
            <span>{{ pick({ ar: 'وضع عدم الاتصال (PWA)', en: 'Offline Cache Mode', fr: 'Mode hors ligne' }) }}</span>
        </template>
    </PageHeroBanner>

    <section class="mx-auto max-w-2xl px-4 py-12 text-center">
        <div v-reveal class="asbu-glass rounded-3xl p-8 sm:p-10">
            <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-[#1B365D] to-[#0F4C5C] text-asbu-gold shadow-lg">
                <WifiOff class="h-9 w-9" />
            </div>
            <p class="text-sm leading-relaxed text-slate-700 dark:text-slate-200 sm:text-base">
                {{ pick({ ar: 'يمكنك متابعة قراءة الأخبار العامة المخزنة مسبقاً في التطبيق عند توفرها في الذاكرة المحلية. لا يتم تخزين صفحات الإدارة أو البيانات الخاصة مطلقاً.', en: 'Previously cached public news pages remain readable offline when stored on your device. Administrative pages are never cached.', fr: 'Les pages publiques déjà mises en cache restent lisibles hors ligne. L’administration n’est jamais mise en cache.' }) }}
            </p>
            <Link
                :href="pathFor('')"
                class="mt-7 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#1B365D] to-[#0F4C5C] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:brightness-110"
            >
                <Home class="h-4 w-4 text-asbu-gold" />
                <span>{{ pick({ ar: 'العودة للرئيسية', en: 'Return Home', fr: 'Retour à l’accueil' }) }}</span>
            </Link>
        </div>
    </section>
</template>
