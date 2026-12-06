import type { Directive } from 'vue';
import type { RevealOptions } from '@/directives/reveal';

declare module 'vue' {
    export interface ComponentCustomProperties {
        vReveal: Directive<HTMLElement, RevealOptions | number | undefined>;
    }
}
