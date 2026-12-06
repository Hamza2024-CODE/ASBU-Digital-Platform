<script setup lang="ts">
import { computed } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Mail, Phone, MapPin, Send, CheckCircle2 } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SectionHeader from '@/components/public/SectionHeader.vue';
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

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeader
            :eyebrow="profile.heroEyebrow"
            :title="pick({ ar: 'اتصل بالمركز العربي لتبادل الأخبار والبرامج', en: 'Contact ASBU News & Programs Exchange Center', fr: 'Contacter le Centre ASBU' })"
            :description="pick({ ar: 'قنوات الاتصال الرسمية المعتمدة والمراسلات المهنية مع المركز بالجزائر.', en: 'Official institutional contact details and professional correspondence form.', fr: 'Coordonnées officielles du Centre à Alger et formulaire de correspondance professionnelle.' })"
        />

        <div class="grid gap-8 lg:grid-cols-12">
            <div class="space-y-4 lg:col-span-5">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                    <h3 class="mb-4 text-base font-bold text-slate-900 dark:text-white">
                        {{ pick({ ar: 'بيانات الاتصال الرسمية', en: 'Official Contact Details', fr: 'Coordonnées officielles' }) }}
                    </h3>

                    <dl class="space-y-4 text-sm">
                        <div class="flex items-start gap-3">
                            <MapPin class="mt-0.5 h-5 w-5 shrink-0 text-asbu-primary dark:text-sky-400" />
                            <div>
                                <dt class="font-semibold text-slate-900 dark:text-white">{{ profile.contact.parentUnion }}</dt>
                                <dd class="text-slate-600 dark:text-slate-300">{{ profile.contact.city }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <Phone class="mt-0.5 h-5 w-5 shrink-0 text-asbu-primary dark:text-sky-400" />
                            <div dir="ltr" class="space-y-1 text-slate-700 dark:text-slate-200">
                                <div v-for="phone in profile.contact.phones" :key="phone">{{ phone }}</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <Mail class="mt-0.5 h-5 w-5 shrink-0 text-asbu-primary dark:text-sky-400" />
                            <a :href="`mailto:${profile.contact.email}`" class="font-medium text-asbu-primary hover:underline dark:text-sky-400">
                                {{ profile.contact.email }}
                            </a>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="lg:col-span-7">
                <form
                    class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 dark:border-slate-800 dark:bg-asbu-surface-dark"
                    @submit.prevent="submit"
                >
                    <div
                        v-if="successFlash"
                        class="mb-6 flex items-start gap-2 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200"
                    >
                        <CheckCircle2 class="mt-0.5 h-5 w-5 shrink-0" />
                        <span>{{ successFlash }}</span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                {{ pick({ ar: 'الاسم الكامل', en: 'Full Name', fr: 'Nom complet' }) }}
                            </label>
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900"
                            />
                            <p v-if="form.errors.name" class="mt-1 text-xs text-rose-600">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                {{ pick({ ar: 'الهيئة / المؤسسة (اختياري)', en: 'Organization (Optional)', fr: 'Organisme (Optionnel)' }) }}
                            </label>
                            <input
                                v-model="form.organization"
                                type="text"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900"
                            />
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                {{ pick({ ar: 'البريد الإلكتروني', en: 'Email Address', fr: 'Adresse e-mail' }) }}
                            </label>
                            <input
                                v-model="form.email"
                                type="email"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900"
                            />
                            <p v-if="form.errors.email" class="mt-1 text-xs text-rose-600">{{ form.errors.email }}</p>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                {{ pick({ ar: 'موضوع المراسلة', en: 'Subject', fr: 'Objet' }) }}
                            </label>
                            <input
                                v-model="form.subject"
                                type="text"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900"
                            />
                            <p v-if="form.errors.subject" class="mt-1 text-xs text-rose-600">{{ form.errors.subject }}</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">
                            {{ pick({ ar: 'نص الرسالة', en: 'Message', fr: 'Message' }) }}
                        </label>
                        <textarea
                            v-model="form.message"
                            rows="5"
                            required
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-asbu-primary focus:outline-none dark:border-slate-700 dark:bg-slate-900"
                        ></textarea>
                        <p v-if="form.errors.message" class="mt-1 text-xs text-rose-600">{{ form.errors.message }}</p>
                    </div>

                    <div class="mt-6">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center gap-2 rounded-xl bg-asbu-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-asbu-secondary disabled:opacity-60"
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
