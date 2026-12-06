<?php

namespace App\Domain\Settings\Services;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Settings\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

final class GlobalSettingsService
{
    public const CACHE_KEY_PUBLIC = 'asbu_public_settings_v1';

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Structured Enterprise Settings across all 12 governance domains.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function defaultsByGroup(): array
    {
        return [
            'site' => [
                'site_name_ar' => 'المركز العربي لتبادل الأخبار والبرامج',
                'site_name_en' => 'Arab News & Programs Exchange Center',
                'site_name_fr' => 'Centre Arabe d’Échange d’Informations et de Programmes',
                'tagline_ar' => 'مركز متخصص تابع لاتحاد إذاعات الدول العربية (ASBU)',
                'tagline_en' => 'Specialized Center Affiliated with ASBU',
                'tagline_fr' => 'Centre Spécialisé Affilié à l’ASBU',
                'description_ar' => 'منظومة التبادل الإخباري والبرامجي عبر MENOS وASBU Cloud وDTV.',
                'description_en' => 'Official Arab & international radio/TV news and program exchange portal via MENOS & ASBU Cloud.',
                'description_fr' => 'Portail officiel d’échange d’informations et de programmes via MENOS et ASBU Cloud.',
            ],
            'contact' => [
                'address_ar' => 'مركز التبادل — مركز بوشاوي، مؤسسة البث الجزائري (TDA)، الجزائر',
                'address_en' => 'Exchange Center — Bouchaoui Center, TDA Algeria, Algiers',
                'address_fr' => 'Centre d’Échange — Centre de Bouchaoui, TDA Algérie, Alger',
                'phone_primary' => '(+213) 20 27 81 16',
                'phone_secondary' => '(+213) 20 40 67 86',
                'official_email' => 'dir@asbucenter.dz',
                'latitude' => '36.7519',
                'longitude' => '2.8936',
            ],
            'branding' => [
                'emblem_path' => '/images/brand/asbu-emblem.png',
                'logo_ar_path' => '/images/brand/asbu-logo-ar.png',
                'logo_en_path' => '/images/brand/asbu-logo-en.png',
                'copyright_ar' => '© المركز العربي لتبادل الأخبار والبرامج — اتحاد إذاعات الدول العربية',
                'copyright_en' => '© ASBU Arab News & Programs Exchange Center',
                'copyright_fr' => '© Centre Arabe d’Échange ASBU',
            ],
            'languages' => [
                'default_locale' => 'ar',
                'enabled_locales' => ['ar', 'en', 'fr'],
                'auto_detect_browser' => false,
            ],
            'seo' => [
                'meta_title_suffix' => 'ASBU Digital Platform',
                'default_robots' => 'index,follow',
                'sitemap_enabled' => true,
                'google_verification' => '',
            ],
            'social' => [
                'exchanges_web_url' => 'https://www.asbucenter.org/apps/asbu_exchanges/index.html',
                'facebook_url' => 'https://www.facebook.com/asbucenter.net/',
                'youtube_url' => 'https://www.youtube.com/@menosasbu8222',
                'x_url' => '',
                'linkedin_url' => '',
            ],
            'mail' => [
                'from_name' => 'ASBU Center Digital Portal',
                'from_address' => 'no-reply@asbucenter.dz',
                'notify_inquiries_email' => 'dir@asbucenter.dz',
                'notify_editorial_workflow' => true,
            ],
            'storage' => [
                'max_upload_mb' => 100,
                'allowed_extensions' => 'jpg,jpeg,png,webp,pdf,mp3,mp4',
                'strip_image_exif' => true,
                'auto_generate_webp' => true,
            ],
            'privacy' => [
                'cookie_banner_enabled' => true,
                'privacy_analytics_enabled' => true,
                'retention_days' => 365,
            ],
            'security' => [
                'enforce_admin_mfa' => false,
                'session_lifetime_minutes' => 120,
                'login_max_attempts' => 5,
                'password_min_length' => 10,
            ],
            'maintenance' => [
                'enabled' => false,
                'message_ar' => 'البوابة الرقمية للمركز قيد التحديث التقني المجدول حالياً، وسنعود للعمل خلال دقائق.',
                'message_en' => 'ASBU Digital Portal is currently undergoing scheduled maintenance and will be back shortly.',
                'message_fr' => 'Le portail numérique ASBU est actuellement en maintenance programmée.',
            ],
            'backup' => [
                'auto_backup_enabled' => true,
                'frequency' => 'daily',
                'retention_count' => 14,
            ],
            'chatbot' => [
                'enabled' => true,
                'allow_visitor_escalation' => true,
                'show_quick_prompts' => true,
                'accent_tone' => 'navy_gold',
                'bot_name_ar' => 'مساعد ASBU الرقمي',
                'bot_name_en' => 'ASBU Digital Assistant',
                'bot_name_fr' => 'Assistant Numérique ASBU',
                'welcome_ar' => 'مرحباً بك في المركز العربي لتبادل الأخبار والبرامج (ASBU). كيف يمكنني مساعدتك اليوم حول منظومات MENOS أو ASBU Cloud أو الفعاليات والمنشورات؟',
                'welcome_en' => 'Welcome to the Arab News & Programs Exchange Center (ASBU). How can I assist you today with MENOS, ASBU Cloud, events, or publications?',
                'welcome_fr' => 'Bienvenue au Centre Arabe d’Échange (ASBU). Comment puis-je vous aider concernant MENOS, ASBU Cloud, les événements ou nos publications ?',
                'offline_ar' => 'شكراً لتواصلك مع المساعد الآلي لمركز ASBU. لم أجد تطابقاً دقيقاً في القاعدة الفورية، ويمكنك إرسال سؤالك مباشرة إلى فريق الإدارة للرد عليك من لوحة التحكم.',
                'offline_en' => 'Thank you for reaching out to the ASBU Assistant. I could not find an exact match, so feel free to escalate your inquiry directly to our Admin team.',
                'offline_fr' => 'Merci de votre message. Aucune correspondance exacte trouvée — vous pouvez transmettre directement votre demande à l’équipe administrative.',
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function allByGroup(): array
    {
        $defaults = self::defaultsByGroup();
        $rows = Setting::query()->whereIn('group', array_keys($defaults))->get();

        foreach ($rows as $row) {
            if (! isset($defaults[$row->group])) {
                continue;
            }
            $shortKey = str_starts_with($row->key, "{$row->group}.")
                ? substr($row->key, strlen($row->group) + 1)
                : $row->key;

            $decoded = $this->decodeValue($row->value, $defaults[$row->group][$shortKey] ?? null);
            $defaults[$row->group][$shortKey] = $decoded;
        }

        return $defaults;
    }

    /**
     * @return array<string, mixed>
     */
    public function publicSnapshot(): array
    {
        $extract = static fn (array $all): array => [
            'site' => $all['site'],
            'contact' => $all['contact'],
            'branding' => $all['branding'],
            'languages' => $all['languages'],
            'seo' => $all['seo'],
            'social' => $all['social'],
            'privacy' => $all['privacy'],
            'maintenance' => $all['maintenance'],
            'chatbot' => $all['chatbot'],
        ];

        try {
            return Cache::remember(self::CACHE_KEY_PUBLIC, 180, fn (): array => $extract($this->allByGroup()));
        } catch (\Throwable) {
            return $extract(self::defaultsByGroup());
        }
    }

    public function updateGroup(string $group, array $values, ?User $actor = null): void
    {
        $defaults = self::defaultsByGroup();
        if (! isset($defaults[$group])) {
            return;
        }

        $publicGroups = ['site', 'contact', 'branding', 'languages', 'seo', 'social', 'privacy', 'maintenance', 'chatbot'];
        $isPublic = in_array($group, $publicGroups, true);

        foreach ($values as $key => $val) {
            if (! array_key_exists($key, $defaults[$group])) {
                continue;
            }
            $fullKey = "{$group}.{$key}";
            $serialized = is_array($val) || is_bool($val)
                ? json_encode($val, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                : (string) $val;

            Setting::query()->updateOrCreate(
                ['key' => $fullKey],
                [
                    'group' => $group,
                    'value' => $serialized,
                    'is_public' => $isPublic,
                    'updated_by' => $actor?->id,
                    'updated_at' => now(),
                ],
            );
        }

        Cache::forget(self::CACHE_KEY_PUBLIC);
        $this->audit->log('settings.updated', $actor, null, null, ['group' => $group]);
    }

    private function decodeValue(?string $raw, mixed $template): mixed
    {
        if ($raw === null) {
            return $template;
        }
        if (is_bool($template)) {
            $trimmed = strtolower(trim($raw));

            return $trimmed === 'true' || $trimmed === '1';
        }
        if (is_int($template)) {
            return (int) $raw;
        }
        if (is_array($template)) {
            $decoded = json_decode($raw, true);

            return is_array($decoded) ? $decoded : $template;
        }

        return $raw;
    }
}
