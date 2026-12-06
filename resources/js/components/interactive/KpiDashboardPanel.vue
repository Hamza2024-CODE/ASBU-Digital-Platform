<script setup lang="ts">
import { BarChart3, CheckCircle2, Newspaper, Radio, Sparkles, TrendingUp, Trophy, Tv } from '@lucide/vue';
import type { Component } from 'vue';
import { computed, ref } from 'vue';
import { useLocale } from '@/composables/useLocale';
import type { IndicatorMetric } from '@/types/portal';

const props = defineProps<{
    indicators: IndicatorMetric[];
}>();

const { dict } = useLocale();

let instanceSeq = 0;
const chartNamespace = `asbu-kpi-${++instanceSeq}`;

interface KpiTheme {
    topBar: string;
    orb: string;
    iconBox: string;
    valueText: string;
    unitPill: string;
    borderHover: string;
    strokeStart: string;
    strokeEnd: string;
    glowRgba: string;
    dotColor: string;
}

const KPI_THEMES: KpiTheme[] = [
    {
        topBar: 'from-blue-600 via-indigo-500 to-cyan-400',
        orb: 'bg-blue-500/20 dark:bg-blue-400/20',
        iconBox: 'bg-blue-500/15 text-blue-600 ring-1 ring-blue-500/25 dark:bg-blue-400/15 dark:text-blue-300 dark:ring-blue-400/30',
        valueText: 'from-asbu-primary via-blue-700 to-indigo-600 dark:from-white dark:via-blue-100 dark:to-cyan-300',
        unitPill: 'bg-blue-50/90 text-blue-800 border-blue-200/70 dark:bg-blue-950/50 dark:text-blue-200 dark:border-blue-800/60',
        borderHover: 'hover:border-blue-400/60 dark:hover:border-blue-400/50',
        strokeStart: '#2563EB',
        strokeEnd: '#06B6D4',
        glowRgba: 'rgba(37, 99, 235, 0.18)',
        dotColor: '#06B6D4',
    },
    {
        topBar: 'from-emerald-500 via-teal-500 to-cyan-400',
        orb: 'bg-emerald-500/20 dark:bg-emerald-400/20',
        iconBox: 'bg-emerald-500/15 text-emerald-600 ring-1 ring-emerald-500/25 dark:bg-emerald-400/15 dark:text-emerald-300 dark:ring-emerald-400/30',
        valueText: 'from-asbu-primary via-teal-700 to-emerald-600 dark:from-white dark:via-emerald-100 dark:to-teal-200',
        unitPill: 'bg-emerald-50/90 text-emerald-800 border-emerald-200/70 dark:bg-emerald-950/50 dark:text-emerald-200 dark:border-emerald-800/60',
        borderHover: 'hover:border-emerald-400/60 dark:hover:border-emerald-400/50',
        strokeStart: '#059669',
        strokeEnd: '#14B8A6',
        glowRgba: 'rgba(16, 185, 129, 0.18)',
        dotColor: '#10B981',
    },
    {
        topBar: 'from-amber-500 via-asbu-gold to-orange-400',
        orb: 'bg-asbu-gold/25 dark:bg-amber-400/20',
        iconBox: 'bg-amber-500/15 text-amber-600 ring-1 ring-amber-500/30 dark:bg-amber-400/15 dark:text-amber-300 dark:ring-amber-400/30',
        valueText: 'from-asbu-primary via-amber-700 to-asbu-gold dark:from-white dark:via-amber-100 dark:to-asbu-gold',
        unitPill: 'bg-amber-50/90 text-amber-800 border-amber-200/70 dark:bg-amber-950/50 dark:text-amber-200 dark:border-amber-800/60',
        borderHover: 'hover:border-asbu-gold/70 dark:hover:border-asbu-gold/60',
        strokeStart: '#D97706',
        strokeEnd: '#C4A462',
        glowRgba: 'rgba(196, 164, 98, 0.24)',
        dotColor: '#F59E0B',
    },
    {
        topBar: 'from-violet-600 via-fuchsia-500 to-sky-400',
        orb: 'bg-violet-500/20 dark:bg-violet-400/20',
        iconBox: 'bg-violet-500/15 text-violet-600 ring-1 ring-violet-500/25 dark:bg-violet-400/15 dark:text-violet-300 dark:ring-violet-400/30',
        valueText: 'from-asbu-primary via-violet-700 to-fuchsia-600 dark:from-white dark:via-violet-100 dark:to-fuchsia-200',
        unitPill: 'bg-violet-50/90 text-violet-800 border-violet-200/70 dark:bg-violet-950/50 dark:text-violet-200 dark:border-violet-800/60',
        borderHover: 'hover:border-violet-400/60 dark:hover:border-violet-400/50',
        strokeStart: '#7C3AED',
        strokeEnd: '#EC4899',
        glowRgba: 'rgba(139, 92, 246, 0.18)',
        dotColor: '#A855F7',
    },
];

const CODE_THEME_INDEX: Record<string, number> = {
    'news-exchanged-annual': 0,
    'programs-exchanged-annual': 1,
    'sports-news-exchanged': 2,
    'bilateral-daily-hours': 3,
};

const ICON_BY_CODE: Record<string, Component> = {
    'news-exchanged-annual': Newspaper,
    'programs-exchanged-annual': Tv,
    'sports-news-exchanged': Trophy,
    'bilateral-daily-hours': Radio,
};

const FALLBACK_ICONS: Component[] = [Newspaper, Tv, Trophy, BarChart3];

function themeFor(code: string, index: number): KpiTheme {
    const mapped = CODE_THEME_INDEX[code];
    return KPI_THEMES[mapped ?? index % KPI_THEMES.length];
}

function iconFor(code: string, index: number): Component {
    return ICON_BY_CODE[code] ?? FALLBACK_ICONS[index % FALLBACK_ICONS.length];
}

interface SparkPoint {
    x: number;
    y: number;
    barHeight: number;
}

interface SparklineGeometry {
    linePath: string;
    areaPath: string;
    points: SparkPoint[];
    lastPoint: SparkPoint;
}

function buildSparkline(series: number[]): SparklineGeometry {
    const raw = series.length >= 2 ? series : series.length === 1 ? [series[0], series[0]] : [1, 1];
    const width = 180;
    const height = 52;
    const padX = 8;
    const padTop = 9;
    const padBottom = 6;
    const usableH = height - padTop - padBottom;

    const min = Math.min(...raw);
    const max = Math.max(...raw);
    const span = max - min;

    const points: SparkPoint[] = raw.map((val, idx) => {
        const x = padX + (idx / (raw.length - 1)) * (width - padX * 2);
        const norm = span === 0 ? 0.55 : 0.18 + ((val - min) / span) * 0.78;
        const y = height - padBottom - norm * usableH;
        const barHeight = Math.max(8, Math.round(norm * (height - 8)));
        return { x: Number(x.toFixed(1)), y: Number(y.toFixed(1)), barHeight };
    });

    let linePath = `M ${points[0].x},${points[0].y}`;
    for (let i = 1; i < points.length; i++) {
        const prev = points[i - 1];
        const curr = points[i];
        const midX = Number(((prev.x + curr.x) / 2).toFixed(1));
        linePath += ` C ${midX},${prev.y} ${midX},${curr.y} ${curr.x},${curr.y}`;
    }

    const lastPoint = points[points.length - 1];
    const areaPath = `${linePath} L ${lastPoint.x},${height} L ${points[0].x},${height} Z`;

    return { linePath, areaPath, points, lastPoint };
}

const cards = computed(() =>
    props.indicators.map((item, index) => ({
        item,
        index,
        theme: themeFor(item.code, index),
        icon: iconFor(item.code, index),
        spark: buildSparkline(item.trend),
    })),
);

const hoveredCard = ref<number | null>(null);
const pointerCoords = ref<{ x: number; y: number }>({ x: 50, y: 50 });

function onCardPointerMove(event: MouseEvent, index: number): void {
    const el = event.currentTarget as HTMLElement | null;
    if (!el) return;
    const rect = el.getBoundingClientRect();
    hoveredCard.value = index;
    pointerCoords.value = {
        x: Math.max(0, Math.min(100, ((event.clientX - rect.left) / rect.width) * 100)),
        y: Math.max(0, Math.min(100, ((event.clientY - rect.top) / rect.height) * 100)),
    };
}

function onCardPointerLeave(): void {
    hoveredCard.value = null;
}

function cardHoverGlowStyle(theme: KpiTheme, index: number): Record<string, string> {
    if (hoveredCard.value !== index) {
        return { opacity: '0' };
    }
    return {
        opacity: '1',
        background: `radial-gradient(240px circle at ${pointerCoords.value.x}% ${pointerCoords.value.y}%, ${theme.glowRgba}, transparent 72%)`,
    };
}
</script>

<template>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <article
            v-for="{ item, index, theme, icon, spark } in cards"
            :key="item.code"
            v-reveal="{ delay: index * 100, variant: 'scale' }"
            class="group relative flex flex-col justify-between overflow-hidden rounded-3xl border border-slate-200/80 bg-white/85 p-6 shadow-sm backdrop-blur-xl transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl dark:border-slate-800/80 dark:bg-slate-900/80"
            :class="theme.borderHover"
            @mousemove="onCardPointerMove($event, index)"
            @mouseleave="onCardPointerLeave"
        >
            <!-- Top colorful gradient accent strip -->
            <div
                aria-hidden="true"
                class="asbu-kpi-shimmer absolute inset-x-0 top-0 h-1 bg-gradient-to-r opacity-90 transition-all duration-300 group-hover:h-1.5"
                :class="theme.topBar"
            ></div>

            <!-- Ambient colored glow orb -->
            <div
                aria-hidden="true"
                class="pointer-events-none absolute -top-10 end-4 h-28 w-28 rounded-full blur-2xl opacity-50 transition-all duration-500 group-hover:scale-125 group-hover:opacity-80"
                :class="theme.orb"
            ></div>

            <!-- Cursor-tracking interactive aurora -->
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 transition-opacity duration-300"
                :style="cardHoverGlowStyle(theme, index)"
            ></div>

            <div class="relative z-10">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <span
                        class="inline-flex h-11 w-11 items-center justify-center rounded-2xl shadow-sm transition-transform duration-300 group-hover:-rotate-3 group-hover:scale-110"
                        :class="theme.iconBox"
                    >
                        <component :is="icon" class="h-5 w-5" />
                    </span>

                    <span
                        v-if="item.isSample"
                        class="inline-flex items-center gap-1 rounded-full border border-amber-200/80 bg-amber-50/90 px-2.5 py-1 text-[11px] font-semibold text-amber-800 shadow-xs dark:border-amber-800/60 dark:bg-amber-950/70 dark:text-amber-200"
                    >
                        <Sparkles class="h-3 w-3 animate-pulse" />
                        {{ item.unit || dict.sampleBadge }}
                    </span>
                    <span
                        v-else
                        class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200/80 bg-emerald-50/90 px-2.5 py-1 text-[11px] font-semibold text-emerald-800 shadow-xs dark:border-emerald-800/60 dark:bg-emerald-950/70 dark:text-emerald-300"
                    >
                        <CheckCircle2 class="h-3.5 w-3.5 text-emerald-600 dark:text-emerald-400" />
                        {{ dict.verifiedBadge }}
                    </span>
                </div>

                <div class="flex items-baseline gap-2">
                    <span
                        dir="ltr"
                        class="inline-block bg-gradient-to-br bg-clip-text text-3xl font-extrabold tracking-tight text-transparent transition-transform duration-300 group-hover:scale-[1.03] sm:text-[2rem]"
                        :class="theme.valueText"
                    >
                        {{ item.value }}
                    </span>
                </div>

                <p class="mt-2 min-h-[2.6rem] text-sm font-medium leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ item.label }}
                </p>

                <div v-if="!item.isSample && item.unit" class="mt-2.5">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-xl border px-2.5 py-1 text-[11px] font-semibold"
                        :class="theme.unitPill"
                    >
                        <TrendingUp class="h-3 w-3 shrink-0" />
                        <span>{{ item.unit }}</span>
                    </span>
                </div>
            </div>

            <!-- Smooth animated SVG area sparkline & translucent accent columns -->
            <div
                class="relative z-10 mt-4 border-t border-slate-100/90 pt-3 dark:border-slate-800/80"
                aria-hidden="true"
            >
                <svg
                    viewBox="0 0 180 52"
                    preserveAspectRatio="none"
                    class="h-14 w-full overflow-visible"
                >
                    <defs>
                        <linearGradient
                            :id="`${chartNamespace}-stroke-${index}`"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="0%"
                        >
                            <stop offset="0%" :stop-color="theme.strokeStart" />
                            <stop offset="100%" :stop-color="theme.strokeEnd" />
                        </linearGradient>

                        <linearGradient
                            :id="`${chartNamespace}-fill-${index}`"
                            x1="0%"
                            y1="0%"
                            x2="0%"
                            y2="100%"
                        >
                            <stop offset="0%" :stop-color="theme.strokeEnd" stop-opacity="0.32" />
                            <stop offset="100%" :stop-color="theme.strokeStart" stop-opacity="0.02" />
                        </linearGradient>
                    </defs>

                    <!-- Subtle dashed baseline -->
                    <line
                        x1="4"
                        y1="26"
                        x2="176"
                        y2="26"
                        stroke="currentColor"
                        stroke-opacity="0.08"
                        stroke-dasharray="3 4"
                        stroke-width="1"
                        class="text-slate-500"
                    />

                    <!-- Soft translucent backdrop columns aligned under data points -->
                    <rect
                        v-for="(pt, pIdx) in spark.points"
                        :key="`bar-${pIdx}`"
                        :x="pt.x - 5"
                        :y="52 - pt.barHeight"
                        width="10"
                        :height="pt.barHeight"
                        rx="3"
                        :fill="`url(#${chartNamespace}-stroke-${index})`"
                        class="opacity-15 transition-opacity duration-300 group-hover:opacity-25"
                    />

                    <!-- Gradient area fill under the smooth curve -->
                    <path
                        :d="spark.areaPath"
                        :fill="`url(#${chartNamespace}-fill-${index})`"
                    />

                    <!-- Smooth glowing sparkline curve -->
                    <path
                        :d="spark.linePath"
                        fill="none"
                        :stroke="`url(#${chartNamespace}-stroke-${index})`"
                        stroke-width="2.6"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="asbu-kpi-curve transition-all duration-300"
                    />

                    <!-- Intermediate subtle nodes -->
                    <circle
                        v-for="(pt, pIdx) in spark.points.slice(0, -1)"
                        :key="`dot-${pIdx}`"
                        :cx="pt.x"
                        :cy="pt.y"
                        r="2.2"
                        :fill="theme.strokeStart"
                        class="opacity-70 transition-opacity duration-300 group-hover:opacity-100"
                    />

                    <!-- Pulsing outer halo on latest datapoint -->
                    <circle
                        :cx="spark.lastPoint.x"
                        :cy="spark.lastPoint.y"
                        r="6.5"
                        :fill="theme.dotColor"
                        class="asbu-kpi-pulse opacity-30"
                    />

                    <!-- Latest datapoint crisp core -->
                    <circle
                        :cx="spark.lastPoint.x"
                        :cy="spark.lastPoint.y"
                        r="3.4"
                        fill="#FFFFFF"
                        :stroke="theme.dotColor"
                        stroke-width="2.2"
                    />
                </svg>
            </div>
        </article>
    </div>
</template>

<style scoped>
.asbu-kpi-shimmer {
    background-size: 200% 100%;
    animation: asbuKpiShimmer 6s ease-in-out infinite;
}

.asbu-kpi-pulse {
    transform-origin: center;
    transform-box: fill-box;
    animation: asbuKpiPulse 2.4s ease-in-out infinite;
}

.group:hover .asbu-kpi-curve {
    filter: drop-shadow(0 2px 6px rgba(15, 23, 42, 0.16));
}

@keyframes asbuKpiShimmer {
    0%,
    100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}

@keyframes asbuKpiPulse {
    0%,
    100% {
        transform: scale(0.85);
        opacity: 0.25;
    }
    50% {
        transform: scale(1.35);
        opacity: 0.55;
    }
}

@media (prefers-reduced-motion: reduce) {
    .asbu-kpi-shimmer,
    .asbu-kpi-pulse {
        animation: none;
    }
}
</style>
