import { describe, it, expect, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import { uiMessages } from '@/i18n/messages';
import { adminMessages } from '@/i18n/adminMessages';
import { revealDirective } from '@/directives/reveal';
import KpiDashboardPanel from '@/components/interactive/KpiDashboardPanel.vue';
import InteractiveCooperationMap from '@/components/interactive/InteractiveCooperationMap.vue';

vi.mock('@inertiajs/vue3', () => ({
    usePage: () => ({
        props: {
            locale: {
                current: 'ar',
                dir: 'rtl',
                supported: [],
            },
        },
    }),
}));

describe('ASBU Trilingual Design System & Interactive Widgets', () => {
    it('provides complete UI dictionaries for Arabic, English, and French', () => {
        const keys = Object.keys(uiMessages.ar);
        expect(Object.keys(uiMessages.en)).toEqual(keys);
        expect(Object.keys(uiMessages.fr)).toEqual(keys);

        const adminKeys = Object.keys(adminMessages.ar);
        expect(Object.keys(adminMessages.en)).toEqual(adminKeys);
        expect(Object.keys(adminMessages.fr)).toEqual(adminKeys);
        expect(Object.keys(adminMessages.en.nav)).toEqual(Object.keys(adminMessages.ar.nav));
        expect(Object.keys(adminMessages.fr.profile)).toEqual(Object.keys(adminMessages.ar.profile));
    });

    it('renders verified and sample badges clearly in KpiDashboardPanel with reveal directive', () => {
        const wrapper = mount(KpiDashboardPanel, {
            global: {
                directives: {
                    reveal: revealDirective,
                },
            },
            props: {
                indicators: [
                    {
                        code: 'founded',
                        value: '1980',
                        unit: '',
                        isSample: false,
                        label: 'Center Founded',
                        trend: [1980, 1987, 2026],
                    },
                    {
                        code: 'sample',
                        value: '20+',
                        unit: 'Sample KPI',
                        isSample: true,
                        label: 'Contributing Broadcasters',
                        trend: [10, 15, 20],
                    },
                ],
            },
        });

        expect(wrapper.text()).toContain('1980');
        expect(wrapper.text()).toContain('20+');
        expect(wrapper.text()).toContain('Sample KPI');
        expect(wrapper.text()).toContain('بيان موثق');
    });

    it('filters and selects network nodes in InteractiveCooperationMap', async () => {
        const wrapper = mount(InteractiveCooperationMap, {
            props: {
                nodes: [
                    {
                        id: 'algiers',
                        region: 'arab',
                        x: 48,
                        y: 44,
                        isHeadquarters: true,
                        name: 'Algiers HQ',
                        role: 'HQ',
                        details: 'Regional exchange hub',
                    },
                    {
                        id: 'ebu',
                        region: 'international',
                        x: 50,
                        y: 31,
                        isHeadquarters: false,
                        name: 'EBU Europe',
                        role: 'Partner Union',
                        details: 'European partner union',
                    },
                ],
            },
        });

        expect(wrapper.text()).toContain('Algiers HQ');
        expect(wrapper.text()).toContain('EBU Europe');

        const buttons = wrapper.findAll('button');
        const intlFilterButton = buttons.find((b) => b.text().includes('الاتحادات الدولية'));
        expect(intlFilterButton).toBeDefined();
        await intlFilterButton!.trigger('click');

        expect(wrapper.text()).toContain('EBU Europe');
        expect(wrapper.text()).not.toContain('Regional exchange hub');
    });
});
