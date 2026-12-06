import { watchEffect } from 'vue';
import { usePage } from '@inertiajs/vue3';

export function useDynamicTheme() {
    const page = usePage();

    watchEffect(() => {
        if (typeof document === 'undefined') return;
        const theme = page.props.theme;
        if (!theme) return;

        const root = document.documentElement.style;
        root.setProperty('--color-asbu-primary', theme.primaryColor || '#1B365D');
        root.setProperty('--color-asbu-secondary', theme.secondaryColor || '#395789');
        root.setProperty('--color-asbu-gold', theme.goldColor || '#C4A462');
        root.setProperty('--color-asbu-bg', theme.bgLight || '#EEF2F7');
        root.setProperty('--color-asbu-dark', theme.bgDark || '#0A1320');
    });
}
