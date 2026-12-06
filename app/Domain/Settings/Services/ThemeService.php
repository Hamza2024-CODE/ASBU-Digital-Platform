<?php

namespace App\Domain\Settings\Services;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Settings\Models\Setting;
use App\Domain\Settings\Models\ThemePreset;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

final class ThemeService
{
    public const CACHE_KEY_ACTIVE = 'asbu_theme_active_v1';

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Official ASBU Visual Identity Guidelines default palette and assets.
     *
     * @return array<string, mixed>
     */
    public static function officialDefaultConfig(): array
    {
        return [
            'primaryColor' => '#1B365D',
            'secondaryColor' => '#395789',
            'goldColor' => '#C4A462',
            'accentCyan' => '#0EA5E9',
            'bgLight' => '#EEF2F7',
            'bgDark' => '#0A1320',
            'surfaceLight' => '#FFFFFF',
            'surfaceDark' => '#111C2F',
            'textLight' => '#0F172A',
            'textDark' => '#F1F5F9',
            'fontAr' => 'Cairo',
            'fontEn' => 'Plus Jakarta Sans',
            'fontFr' => 'Plus Jakarta Sans',
            'logoAr' => '/images/brand/asbu-logo-ar.png',
            'logoEn' => '/images/brand/asbu-logo-en.png',
            'emblem' => '/images/brand/asbu-emblem.png',
            'favicon' => '/images/brand/asbu-emblem.png',
            'pwaIcon' => '/icons/apple-touch-icon.png',
            'heroBgImage' => '/images/editorial/hero-broadcast-hub.webp',
            'footerBgImage' => '/images/official/asbu-center-hq.webp',
            'buttonRadius' => 'rounded-2xl',
            'cardRadius' => 'rounded-3xl',
            'borderStyle' => 'glass',
            'defaultColorMode' => 'system',
            'headerStyle' => 'glass',
            'footerStyle' => 'wave-photo',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getActiveConfig(): array
    {
        try {
            return Cache::remember(self::CACHE_KEY_ACTIVE, 300, function (): array {
                $row = Setting::query()->where('key', 'theme.active')->first();
                $decoded = is_string($row?->value) ? json_decode($row->value, true) : null;

                return is_array($decoded)
                    ? array_replace(self::officialDefaultConfig(), $decoded)
                    : self::officialDefaultConfig();
            });
        } catch (\Throwable) {
            return self::officialDefaultConfig();
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function getDraftConfig(): array
    {
        $row = Setting::query()->where('key', 'theme.draft')->first();
        $decoded = is_string($row?->value) ? json_decode($row->value, true) : null;

        return is_array($decoded)
            ? array_replace($this->getActiveConfig(), $decoded)
            : $this->getActiveConfig();
    }

    /**
     * @return array<string, mixed>
     */
    public function resolveForRequest(bool $wantsPreview, ?User $user): array
    {
        if ($wantsPreview && $user !== null && ($user->hasPermission('theme.manage') || $user->hasPermission('settings.manage'))) {
            return $this->getDraftConfig();
        }

        return $this->getActiveConfig();
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function saveDraft(array $input, ?User $actor = null): array
    {
        $merged = array_replace(self::officialDefaultConfig(), $this->getDraftConfig(), $input);

        Setting::query()->updateOrCreate(
            ['key' => 'theme.draft'],
            [
                'group' => 'theme',
                'value' => json_encode($merged, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'is_public' => false,
                'updated_by' => $actor?->id,
                'updated_at' => now(),
            ],
        );

        $this->audit->log('theme.draft_saved', $actor, null, null, ['primaryColor' => $merged['primaryColor']]);

        return $merged;
    }

    /**
     * @param  array<string, mixed>|null  $overrideConfig
     */
    public function publish(?User $actor = null, ?array $overrideConfig = null): array
    {
        $config = $overrideConfig !== null
            ? array_replace(self::officialDefaultConfig(), $overrideConfig)
            : $this->getDraftConfig();

        $old = $this->getActiveConfig();

        Setting::query()->updateOrCreate(
            ['key' => 'theme.active'],
            [
                'group' => 'theme',
                'value' => json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'is_public' => true,
                'updated_by' => $actor?->id,
                'updated_at' => now(),
            ],
        );

        Setting::query()->updateOrCreate(
            ['key' => 'theme.draft'],
            [
                'group' => 'theme',
                'value' => json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'is_public' => false,
                'updated_by' => $actor?->id,
                'updated_at' => now(),
            ],
        );

        Cache::forget(self::CACHE_KEY_ACTIVE);
        $this->audit->log('theme.published', $actor, null, ['primaryColor' => $old['primaryColor'] ?? null], ['primaryColor' => $config['primaryColor']]);

        return $config;
    }

    public function savePreset(array $meta, array $config, ?User $actor = null): ThemePreset
    {
        $cleanConfig = array_replace(self::officialDefaultConfig(), $config);
        $slug = Str::slug($meta['name_en']).'-'.Str::lower(Str::random(4));

        $preset = ThemePreset::query()->create([
            'slug' => $slug,
            'name_ar' => $meta['name_ar'],
            'name_en' => $meta['name_en'],
            'name_fr' => $meta['name_fr'],
            'is_official_asbu' => false,
            'is_active' => false,
            'config_json' => $cleanConfig,
            'created_by' => $actor?->id,
        ]);

        $this->audit->log('theme.preset_created', $actor, $preset, null, ['slug' => $preset->slug]);

        return $preset;
    }

    public function activatePreset(ThemePreset $preset, ?User $actor = null): array
    {
        ThemePreset::query()->where('id', '!=', $preset->id)->update(['is_active' => false]);
        ThemePreset::query()->whereKey($preset->id)->update(['is_active' => true]);
        $preset->setAttribute('is_active', true);

        return $this->publish($actor, $preset->config_json);
    }

    public function resetToOfficial(?User $actor = null): array
    {
        $official = ThemePreset::query()->where('is_official_asbu', true)->first();
        if ($official !== null) {
            return $this->activatePreset($official, $actor);
        }

        return $this->publish($actor, self::officialDefaultConfig());
    }
}
