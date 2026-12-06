import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';
import { adminMessages, type AdminDictionary } from '@/i18n/adminMessages';
import type { LocaleCode } from '@/types/portal';

export function useAdminLocale() {
    const { current, dir, supported, pathFor, pick } = useLocale();
    const adminDict = computed<AdminDictionary>(() => adminMessages[current.value] ?? adminMessages.ar);

    function switchAdminLocale(nextLocale: LocaleCode): void {
        if (nextLocale === current.value) return;
        router.post(
            '/admin/locale',
            { locale: nextLocale },
            { preserveScroll: true },
        );
    }

    return {
        current,
        dir,
        supported,
        adminDict,
        pathFor,
        pick,
        switchAdminLocale,
    };
}
