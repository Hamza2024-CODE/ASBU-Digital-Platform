import { ref, onMounted } from 'vue';
import type { ThemeMode } from '@/types/portal';

const STORAGE_KEY = 'asbu-theme';
const themeMode = ref<ThemeMode>('system');

function applyThemeToDom(mode: ThemeMode): void {
    if (typeof window === 'undefined') {
        return;
    }

    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const isDark = mode === 'dark' || (mode === 'system' && prefersDark);
    document.documentElement.classList.toggle('dark', isDark);
}

export function useTheme() {
    onMounted(() => {
        const stored = localStorage.getItem(STORAGE_KEY) as ThemeMode | null;
        if (stored === 'light' || stored === 'dark' || stored === 'system') {
            themeMode.value = stored;
        }
        applyThemeToDom(themeMode.value);

        const media = window.matchMedia('(prefers-color-scheme: dark)');
        const onChange = () => {
            if (themeMode.value === 'system') {
                applyThemeToDom('system');
            }
        };
        media.addEventListener('change', onChange);
    });

    function setTheme(next: ThemeMode): void {
        themeMode.value = next;
        if (typeof localStorage !== 'undefined') {
            localStorage.setItem(STORAGE_KEY, next);
        }
        applyThemeToDom(next);
    }

    function cycleTheme(): void {
        const order: ThemeMode[] = ['light', 'dark', 'system'];
        const currentIndex = order.indexOf(themeMode.value);
        setTheme(order[(currentIndex + 1) % order.length]);
    }

    return {
        themeMode,
        setTheme,
        cycleTheme,
    };
}
