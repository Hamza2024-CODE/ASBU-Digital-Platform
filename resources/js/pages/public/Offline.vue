<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { WifiOff } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import { useLocale } from '@/composables/useLocale';

defineOptions({ layout: PublicLayout });

const { pathFor, pick } = useLocale();
</script>

<template>
    <Head title="Offline — ASBU Digital Platform" />

    <section class="mx-auto flex max-w-xl flex-col items-center px-4 py-20 text-center">
        <div class="mb-5 rounded-full bg-asbu-primary/10 p-5 text-asbu-primary dark:bg-sky-900/40 dark:text-sky-300">
            <WifiOff class="h-10 w-10" />
        </div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
            {{ pick({ ar: 'الاتصال بالإنترنت غير متوفر حالياً', en: 'You Are Currently Offline', fr: 'Vous êtes actuellement hors ligne' }) }}
        </h1>
        <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
            {{ pick({ ar: 'يمكنك متابعة قراءة الأخبار العامة المخزنة مسبقاً في التطبيق عند توفرها في الذاكرة المحلية. لا يتم تخزين صفحات الإدارة أو البيانات الخاصة مطلقاً.', en: 'Previously cached public news pages remain readable offline when stored on your device. Administrative pages are never cached.', fr: 'Les pages publiques déjà mises en cache restent lisibles hors ligne. L’administration n’est jamais mise en cache.' }) }}
        </p>
        <Link :href="pathFor('')" class="mt-6 rounded-xl bg-asbu-primary px-5 py-2.5 text-sm font-bold text-white">
            {{ pick({ ar: 'العودة للرئيسية', en: 'Return Home', fr: 'Retour à l’accueil' }) }}
        </Link>
    </section>
</template>
