<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { FileText, ShieldCheck, Mail, Eye, Activity } from '@lucide/vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

defineProps<{
    stats: {
        articles: { published: number; draft: number; inReview: number; scheduled: number };
        media: { total: number; clearedPublic: number; restricted: number };
        openInquiries: number;
        totalPageViews: number;
        auditLogsCount: number;
    };
    recentWorkflows: Array<{
        id: number;
        articleTitle: string;
        fromStatus: string | null;
        toStatus: string;
        actorName: string | null;
        createdAt: string | null;
    }>;
    recentLogins: Array<{
        email: string;
        ip: string | null;
        succeeded: boolean;
        attemptedAt: string | null;
    }>;
}>();
</script>

<template>
    <Head title="CMS Dashboard — ASBU Digital Platform" />

    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Published Articles</span>
                    <FileText class="h-4 w-4 text-asbu-primary" />
                </div>
                <div class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">{{ stats.articles.published }}</div>
                <div class="mt-1 text-xs text-slate-500">
                    Draft: {{ stats.articles.draft }} · Review: {{ stats.articles.inReview }} · Scheduled: {{ stats.articles.scheduled }}
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Cleared Media Assets</span>
                    <ShieldCheck class="h-4 w-4 text-emerald-600" />
                </div>
                <div class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">{{ stats.media.clearedPublic }}</div>
                <div class="mt-1 text-xs text-slate-500">Total: {{ stats.media.total }} · Restricted: {{ stats.media.restricted }}</div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Tracked Page Views</span>
                    <Eye class="h-4 w-4 text-asbu-secondary" />
                </div>
                <div class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">{{ stats.totalPageViews }}</div>
                <div class="mt-1 text-xs text-slate-500">Privacy-first daily metric counter</div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Open Inquiries</span>
                    <Mail class="h-4 w-4 text-asbu-gold" />
                </div>
                <div class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">{{ stats.openInquiries }}</div>
                <div class="mt-1 text-xs text-slate-500">Audit Events: {{ stats.auditLogsCount }}</div>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <Link href="/admin/articles/create" class="rounded-xl bg-asbu-primary px-4 py-2 text-xs font-bold text-white hover:bg-asbu-secondary">
                + New Trilingual Article
            </Link>
            <Link href="/admin/media" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-800 dark:border-slate-700 dark:bg-asbu-surface-dark dark:text-white">
                Upload & Verify Media Rights
            </Link>
            <Link href="/admin/security" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-800 dark:border-slate-700 dark:bg-asbu-surface-dark dark:text-white">
                Configure TOTP MFA
            </Link>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <div class="mb-4 flex items-center gap-2 text-sm font-bold text-slate-900 dark:text-white">
                    <Activity class="h-4 w-4 text-asbu-primary" />
                    <span>Recent Editorial Transitions</span>
                </div>
                <div class="space-y-3 text-xs">
                    <div v-for="wf in recentWorkflows" :key="wf.id" class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2.5 dark:border-slate-800">
                        <div>
                            <div class="font-semibold text-slate-900 dark:text-white">{{ wf.articleTitle }}</div>
                            <div class="text-slate-500">{{ wf.actorName }} · {{ wf.fromStatus || 'new' }} → {{ wf.toStatus }}</div>
                        </div>
                        <span class="shrink-0 text-slate-400">{{ wf.createdAt }}</span>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                <div class="mb-4 flex items-center gap-2 text-sm font-bold text-slate-900 dark:text-white">
                    <ShieldCheck class="h-4 w-4 text-asbu-primary" />
                    <span>Recent Admin Logins</span>
                </div>
                <div class="space-y-3 text-xs">
                    <div v-for="(login, i) in recentLogins" :key="i" class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2.5 dark:border-slate-800">
                        <div>
                            <div class="font-semibold text-slate-900 dark:text-white">{{ login.email }}</div>
                            <div class="font-mono text-slate-500">{{ login.ip }}</div>
                        </div>
                        <span
                            class="rounded-full px-2 py-0.5 font-semibold"
                            :class="login.succeeded ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-50 text-rose-700'"
                        >
                            {{ login.succeeded ? 'OK' : 'Denied' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
