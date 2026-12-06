import '../css/app.css';

import { createApp, h, type DefineComponent } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { registerPublicServiceWorker } from '@/pwa/registerSw';
import { revealDirective } from '@/directives/reveal';

const appName = import.meta.env.VITE_APP_NAME || 'ASBU Digital Platform';

registerPublicServiceWorker();

createInertiaApp({
    title: (title) => (title ? `${title} — ${appName}` : appName),
    resolve: (name) =>
        resolvePageComponent(
            `./pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .directive('reveal', revealDirective)
            .mount(el);
    },
    progress: {
        color: '#395789',
        showSpinner: false,
    },
});
