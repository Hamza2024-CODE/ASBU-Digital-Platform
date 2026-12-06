import { computed, watchEffect } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { uiMessages, type UiDictionary } from '@/i18n/messages';
import type { LocaleCode } from '@/types/portal';

export function useLocale() {
    const page = usePage();

    const current = computed<LocaleCode>(() => page.props.locale?.current ?? 'ar');
    const dir = computed(() => page.props.locale?.dir ?? 'rtl');
    const supported = computed(() => page.props.locale?.supported ?? []);
    const dict = computed<UiDictionary>(() => uiMessages[current.value] ?? uiMessages.ar);

    watchEffect(() => {
        if (typeof document !== 'undefined') {
            document.documentElement.lang = current.value;
            document.documentElement.dir = dir.value;
        }
    });

    function pathFor(segment = ''): string {
        const clean = segment.replace(/^\/+/, '');
        return clean === '' ? `/${current.value}` : `/${current.value}/${clean}`;
    }

    function pick<T>(values: Record<LocaleCode, T>): T {
        return values[current.value] ?? values.en;
    }

    return {
        current,
        dir,
        supported,
        dict,
        pathFor,
        pick,
    };
}
