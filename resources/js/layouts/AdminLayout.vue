<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    ShieldCheck,
    ArrowUpRight,
    LayoutDashboard,
    FileText,
    Image,
    Users,
    BarChart3,
    Lock,
    Globe2,
    CalendarDays,
    ScrollText,
    LogOut,
} from '@lucide/vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);

function can(permission: string): boolean {
    const perms = user.value?.permissions ?? [];
    return perms.includes('*') || perms.includes(permission);
}

function isActive(prefix: string): boolean {
    const path = page.url.split('?')[0];
    if (prefix === '/admin') return path === '/admin';
    return path === prefix || path.startsWith(`${prefix}/`);
}
</script>

<template>
    <div class="min-h-screen bg-slate-100 text-slate-900 dark:bg-asbu-dark dark:text-slate-100">
        <header class="border-b border-slate-200 bg-asbu-primary text-white dark:border-slate-800 dark:bg-slate-950">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <img src="/images/brand/asbu-emblem.png" alt="ASBU" class="h-10 w-10 rounded-lg bg-white p-1" />
                    <div>
                        <div class="text-sm font-bold">ASBU Digital Platform — CMS Administration</div>
                        <div class="text-xs text-sky-200">
                            {{ user ? `${user.name} (${user.roles.join(', ')})` : 'Isolated Admin Plane' }}
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <span class="hidden items-center gap-1 rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-medium text-emerald-200 sm:inline-flex">
                        <ShieldCheck class="h-4 w-4" />
                        Noindex · PWA Excluded
                    </span>
                    <Link
                        href="/ar"
                        class="inline-flex items-center gap-1 rounded-lg bg-white/10 px-3 py-1.5 text-xs font-semibold hover:bg-white/20"
                    >
                        <span>Public Website</span>
                        <ArrowUpRight class="h-3.5 w-3.5" />
                    </Link>
                    <Link
                        href="/admin/logout"
                        method="post"
                        as="button"
                        class="inline-flex items-center gap-1 rounded-lg bg-rose-600/80 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-600"
                    >
                        <LogOut class="h-3.5 w-3.5" />
                        <span>Sign Out</span>
                    </Link>
                </div>
            </div>
        </header>

        <div class="mx-auto grid max-w-7xl gap-6 px-4 py-8 sm:px-6 lg:grid-cols-12 lg:px-8">
            <aside class="lg:col-span-3">
                <nav class="space-y-1 rounded-2xl border border-slate-200 bg-white p-3 shadow-xs dark:border-slate-800 dark:bg-asbu-surface-dark">
                    <Link
                        href="/admin"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-semibold transition"
                        :class="isActive('/admin') ? 'bg-asbu-primary text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'"
                    >
                        <LayoutDashboard class="h-4 w-4" />
                        <span>Dashboard</span>
                    </Link>

                    <Link
                        v-if="can('articles.view')"
                        href="/admin/articles"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="isActive('/admin/articles') ? 'bg-asbu-primary text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'"
                    >
                        <FileText class="h-4 w-4" />
                        <span>News & Editorial</span>
                    </Link>

                    <Link
                        v-if="can('media.view')"
                        href="/admin/media"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="isActive('/admin/media') ? 'bg-asbu-primary text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'"
                    >
                        <Image class="h-4 w-4" />
                        <span>Media & Rights</span>
                    </Link>

                    <Link
                        v-if="can('indicators.manage')"
                        href="/admin/indicators"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="isActive('/admin/indicators') ? 'bg-asbu-primary text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'"
                    >
                        <BarChart3 class="h-4 w-4" />
                        <span>KPIs & Statistics</span>
                    </Link>

                    <Link
                        v-if="can('partners.manage')"
                        href="/admin/partners"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="isActive('/admin/partners') ? 'bg-asbu-primary text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'"
                    >
                        <Globe2 class="h-4 w-4" />
                        <span>Partners & Map</span>
                    </Link>

                    <Link
                        v-if="can('events.manage')"
                        href="/admin/events"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="isActive('/admin/events') ? 'bg-asbu-primary text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'"
                    >
                        <CalendarDays class="h-4 w-4" />
                        <span>Events, Reports & Inbox</span>
                    </Link>

                    <Link
                        v-if="can('users.manage')"
                        href="/admin/users"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="isActive('/admin/users') ? 'bg-asbu-primary text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'"
                    >
                        <Users class="h-4 w-4" />
                        <span>Users & RBAC</span>
                    </Link>

                    <Link
                        v-if="can('audit.view')"
                        href="/admin/audit-logs"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="isActive('/admin/audit-logs') ? 'bg-asbu-primary text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'"
                    >
                        <ScrollText class="h-4 w-4" />
                        <span>Audit Logs</span>
                    </Link>

                    <Link
                        href="/admin/security"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="isActive('/admin/security') ? 'bg-asbu-primary text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'"
                    >
                        <Lock class="h-4 w-4" />
                        <span>MFA & Security</span>
                    </Link>
                </nav>
            </aside>

            <main class="lg:col-span-9">
                <slot />
            </main>
        </div>
    </div>
</template>
