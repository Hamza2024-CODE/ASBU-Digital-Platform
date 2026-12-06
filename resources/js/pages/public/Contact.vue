<script setup lang="ts">
import { computed } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Mail, Phone, MapPin, Send, CheckCircle2, Building2, Globe, ExternalLink } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PageHeroBanner from '@/components/public/PageHeroBanner.vue';
import { useLocale } from '@/composables/useLocale';
import type { InstitutionalProfile } from '@/types/portal';

defineOptions({ layout: PublicLayout });

defineProps<{
    profile: InstitutionalProfile;
}>();

const page = usePage();
const { dict, pathFor, pick } = useLocale();
const successFlash = computed(() => page.props.flash?.success);

const form = useForm({
    name: '',
    organization: '',
    email: '',
    subject: '',
    message: '',
});

function submit(): void {
    form.post(pathFor('contact'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <Head :title="pick({ ar: 'اتصل بالمركز', en: 'Contact the Center', fr: 'Contacter le Centre' })" />

    <PageHeroBanner
        accent="teal"
        :image="profile.hqImage || '/images/official/asbu-center-hq.webp'"
        :title="pick({ ar: 'اتصل بالمركز العربي لتبادل الأخبار والبرامج', en: 'Contact ASBU News & Programs Exchange Center', fr: 'Contacter le Centre ASBU' })"
        :description="pick({ ar: 'الدليل الرسمي الكامل لدوائر وأقسام المركز في مركز بوشاوي — مؤسسة البث الجزائري، الجزائر.', en: 'Official department directory at Bouchaoui Exchange Center — TDA, Algiers, alongside the professional correspondence form.', fr: 'Annuaire officiel des départements au Centre de Bouchaoui — TDA, Alger, et formulaire de correspondance.' })"
    >
        <template #badge>
            <Building2 class="h-3.5 w-3.5 text-asbu-gold" />
            <span>{{ profile.contact.departments.length }} {{ pick({ ar: 'دوائر رسمية متخصصة', en: 'Official Departments', fr: 'Départements officiels' }) }}</span>
        </template>
    </PageHeroBanner>

    <section class="mx-auto w-full px-4 py-10 sm:px-6 lg:px-10 xl:px-14">

        <!-- 6 Official ASBU Departmental Glassmorphic Cards -->
        <div class="mb-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div
                v-for="(dept, idx) in profile.contact.departments"
                :key="dept.key"
                v-reveal="{ delay: idx * 80, variant: 'scale' }"
                class="asbu-glass group flex flex-col justify-between rounded-2xl p-6 transition duration-300 hover:-translate-y-1.5 hover:border-asbu-gold/70 hover:shadow-xl"
            >
                <div>
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <div class="rounded-xl bg-asbu-primary/10 p-2.5 text-asbu-primary dark:bg-white/10 dark:text-asbu-gold">
                            <Building2 class="h-5 w-5" />
                        </div>
                        <span class="h-1.5 w-8 rounded-full bg-asbu-gold/70 transition-all group-hover:w-12"></span>
                    </div>

                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                        {{ dept.title }}
                    </h3>

                    <div class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                        <MapPin class="mt-0.5 h-4 w-4 shrink-0 text-asbu-secondary dark:text-asbu-gold" />
                        <span>{{ dept.location }}</span>
                    </div>
                </div>

                <div class="mt-5 space-y-2 border-t border-slate-200/70 pt-4 text-sm dark:border-white/10">
                    <div v-for="phone in dept.phones" :key="phone" class="flex items-center gap-2">
                        <Phone class="h-4 w-4 shrink-0 text-asbu-primary dark:text-sky-300" />
                        <a
                            :href="`tel:${phone.replace(/[^+\d]/g, '')}`"
                            dir="ltr"
                            class="font-semibold text-slate-800 hover:text-asbu-secondary dark:text-slate-100"
                        >
                            {{ phone }}
                        </a>
                    </div>
                    <div class="flex items-center gap-2">
                        <Mail class="h-4 w-4 shrink-0 text-asbu-primary dark:text-asbu-gold" />
                        <a
                            :href="`mailto:${dept.email}`"
                            dir="ltr"
                            class="font-bold text-asbu-primary hover:underline dark:text-asbu-gold"
                        >
                            {{ dept.email }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            <div v-reveal class="lg:col-span-5">
                <div class="asbu-glass rounded-2xl p-6 sm:p-8">
                    <div class="mb-4 flex items-center gap-3">
                        <img src="/images/brand/asbu-emblem.png" alt="ASBU" class="h-12 w-12 rounded-xl bg-white p-1 shadow-xs" />
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900 dark:text-white">{{ profile.contact.parentUnion }}</h3>
                            <p class="text-xs text-slate-600 dark:text-slate-300">{{ profile.contact.city }}</p>
                        </div>
                    </div>

                    <div class="mt-4 overflow-hidden rounded-xl border border-white/40 bg-slate-900">
                        <img
                            :src="profile.hqImage || '/images/official/asbu-center-hq.webp'"
                            :alt="profile.heroTitle"
                            class="h-48 w-full object-cover"
                        />
                    </div>

                    <dl class="mt-5 space-y-3 text-sm">
                        <div class="flex items-center justify-between border-b border-slate-200/60 pb-2 dark:border-white/10">
                            <dt class="font-semibold text-slate-600 dark:text-slate-300">{{ pick({ ar: 'التأسيس', en: 'Founded', fr: 'Fondation' }) }}</dt>
                            <dd class="font-bold text-slate-900 dark:text-white">{{ profile.foundedYear }}</dd>
                        </div>
                        <div class="flex items-center justify-between border-b border-slate-200/60 pb-2 dark:border-white/10">
                            <dt class="font-semibold text-slate-600 dark:text-slate-300">{{ pick({ ar: 'المقر بالجزائر', en: 'Algiers HQ', fr: 'Siège à Alger' }) }}</dt>
                            <dd class="font-bold text-slate-900 dark:text-white">March 1987</dd>
                        </div>
                        <div class="flex items-center justify-between border-b border-slate-200/60 pb-2 dark:border-white/10">
                            <dt class="font-semibold text-slate-600 dark:text-slate-300">{{ pick({ ar: 'البريد الرئيسي', en: 'Primary Email', fr: 'E-mail principal' }) }}</dt>
                            <dd><a :href="`mailto:${profile.contact.email}`" class="font-bold text-asbu-primary dark:text-asbu-gold">{{ profile.contact.email }}</a></dd>
                        </div>
                        <div class="flex items-center justify-between border-b border-slate-200/60 pb-2 dark:border-white/10">
                            <dt class="font-semibold text-slate-600 dark:text-slate-300">{{ pick({ ar: 'منصة التبادلات على الويب', en: 'ASBU Exchanges Web', fr: 'ASBU Exchanges Web' }) }}</dt>
                            <dd>
                                <a
                                    :href="profile.exchangesWebUrl || 'https://www.asbucenter.org/apps/asbu_exchanges/index.html'"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 font-bold text-asbu-primary hover:underline dark:text-asbu-gold"
                                    dir="ltr"
                                >
                                    <Globe class="h-3.5 w-3.5" />
                                    <span>ASBU Exchanges</span>
                                    <ExternalLink class="h-3 w-3" />
                                </a>
                            </dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="font-semibold text-slate-600 dark:text-slate-300">{{ pick({ ar: 'الصفحة الرسمية على فيسبوك', en: 'Official Facebook', fr: 'Page Facebook' }) }}</dt>
                            <dd>
                                <a
                                    :href="profile.facebookUrl || 'https://www.facebook.com/asbucenter.net/'"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 font-bold text-blue-700 hover:underline dark:text-sky-300"
                                    dir="ltr"
                                >
                                    <span>@asbucenter.net</span>
                                    <ExternalLink class="h-3 w-3" />
                                </a>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div v-reveal="{ delay: 120 }" class="lg:col-span-7">
                <form
                    class="asbu-glass rounded-2xl p-6 sm:p-8"
                    @submit.prevent="submit"
                >
                    <h2 class="mb-5 text-lg font-extrabold text-slate-900 dark:text-white">
                        {{ pick({ ar: 'نموذج المراسلات والاستفسارات المهنية', en: 'Professional Inquiry Form', fr: 'Formulaire de correspondance professionnelle' }) }}
                    </h2>

                    <div
                        v-if="successFlash"
                        class="mb-6 flex items-start gap-2 rounded-xl border border-emerald-200 bg-emerald-50/90 p-4 text-sm text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200"
                    >
                        <CheckCircle2 class="mt-0.5 h-5 w-5 shrink-0" />
                        <span>{{ successFlash }}</span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-200">
                                {{ pick({ ar: 'الاسم الكامل', en: 'Full Name', fr: 'Nom complet' }) }}
                            </label>
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                class="w-full rounded-xl border border-slate-300/80 bg-white/80 px-3.5 py-2.5 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900/70"
                            />
                            <p v-if="form.errors.name" class="mt-1 text-xs text-rose-600">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-200">
                                {{ pick({ ar: 'الهيئة / المؤسسة (اختياري)', en: 'Organization (Optional)', fr: 'Organisme (Optionnel)' }) }}
                            </label>
                            <input
                                v-model="form.organization"
                                type="text"
                                class="w-full rounded-xl border border-slate-300/80 bg-white/80 px-3.5 py-2.5 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900/70"
                            />
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-200">
                                {{ pick({ ar: 'البريد الإلكتروني', en: 'Email Address', fr: 'Adresse e-mail' }) }}
                            </label>
                            <input
                                v-model="form.email"
                                type="email"
                                required
                                class="w-full rounded-xl border border-slate-300/80 bg-white/80 px-3.5 py-2.5 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900/70"
                            />
                            <p v-if="form.errors.email" class="mt-1 text-xs text-rose-600">{{ form.errors.email }}</p>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-200">
                                {{ pick({ ar: 'موضوع المراسلة', en: 'Subject', fr: 'Objet' }) }}
                            </label>
                            <input
                                v-model="form.subject"
                                type="text"
                                required
                                class="w-full rounded-xl border border-slate-300/80 bg-white/80 px-3.5 py-2.5 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900/70"
                            />
                            <p v-if="form.errors.subject" class="mt-1 text-xs text-rose-600">{{ form.errors.subject }}</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-200">
                            {{ pick({ ar: 'نص الرسالة', en: 'Message', fr: 'Message' }) }}
                        </label>
                        <textarea
                            v-model="form.message"
                            rows="5"
                            required
                            class="w-full rounded-xl border border-slate-300/80 bg-white/80 px-3.5 py-2.5 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900/70"
                        ></textarea>
                        <p v-if="form.errors.message" class="mt-1 text-xs text-rose-600">{{ form.errors.message }}</p>
                    </div>

                    <div class="mt-6">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center gap-2 rounded-xl bg-asbu-primary px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-asbu-secondary disabled:opacity-60"
                        >
                            <Send class="h-4 w-4" />
                            <span>{{ form.processing ? dict.contactSending : dict.contactSend }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</template>
